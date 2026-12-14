<?php
/**
 * Database Migration Handler
 *
 * Handles post type and taxonomy migrations when upgrading from older versions.
 *
 * @package Unstoppable_LMS
 * @since 1.8.0
 */

// Prevent direct access.
defined( 'ABSPATH' ) || exit;

/**
 * Migration class.
 *
 * @since 1.8.0
 */
class Unstoppable_LMS_Migration {

    /**
     * Migration version key.
     *
     * @var string
     */
    const MIGRATION_VERSION_KEY = 'unstoppable_lms_migration_version';

    /**
     * Current migration version.
     *
     * @var int
     */
    const CURRENT_MIGRATION_VERSION = 1;

    /**
     * Post type mappings (old => new).
     *
     * @var array
     */
    private static $post_type_map = array(
        'lms_course'      => 'unstlms_course',
        'lms_lesson'      => 'unstlms_lesson',
        'lms_topic'       => 'unstlms_topic',
        'lms_quiz'        => 'unstlms_quiz',
        'lms_certificate' => 'unstlms_certificate',
    );

    /**
     * Taxonomy mappings (old => new).
     *
     * @var array
     */
    private static $taxonomy_map = array(
        'lms_course_category' => 'unstlms_course_cat',
        'lms_course_tag'      => 'unstlms_course_tag',
        'lms_difficulty'      => 'unstlms_difficulty',
    );

    /**
     * Run migrations if needed.
     *
     * @since 1.8.0
     */
    public static function maybe_migrate() {
        $current_version = get_option( self::MIGRATION_VERSION_KEY, 0 );

        if ( $current_version < self::CURRENT_MIGRATION_VERSION ) {
            self::run_migrations( $current_version );
            update_option( self::MIGRATION_VERSION_KEY, self::CURRENT_MIGRATION_VERSION );
        }
    }

    /**
     * Capability mappings (old => new).
     *
     * @var array
     */
    private static $capability_map = array(
        'edit_lms_courses'           => 'edit_unstlms_courses',
        'publish_lms_courses'        => 'publish_unstlms_courses',
        'delete_lms_courses'         => 'delete_unstlms_courses',
        'edit_others_lms_courses'    => 'edit_others_unstlms_courses',
        'edit_published_lms_courses' => 'edit_published_unstlms_courses',
        'delete_others_lms_courses'  => 'delete_others_unstlms_courses',
        'edit_lms_lessons'           => 'edit_unstlms_lessons',
        'publish_lms_lessons'        => 'publish_unstlms_lessons',
        'delete_lms_lessons'         => 'delete_unstlms_lessons',
        'edit_others_lms_lessons'    => 'edit_others_unstlms_lessons',
        'edit_published_lms_lessons' => 'edit_published_unstlms_lessons',
        'delete_others_lms_lessons'  => 'delete_others_unstlms_lessons',
        'edit_lms_quizzes'           => 'edit_unstlms_quizzes',
        'publish_lms_quizzes'        => 'publish_unstlms_quizzes',
        'delete_lms_quizzes'         => 'delete_unstlms_quizzes',
        'edit_others_lms_quizzes'    => 'edit_others_unstlms_quizzes',
        'edit_published_lms_quizzes' => 'edit_published_unstlms_quizzes',
        'delete_others_lms_quizzes'  => 'delete_others_unstlms_quizzes',
        'manage_lms_students'        => 'manage_unstlms_students',
        'view_lms_reports'           => 'view_unstlms_reports',
        'manage_lms_settings'        => 'manage_unstlms_settings',
    );

    /**
     * Run all pending migrations.
     *
     * @since 1.8.0
     * @param int $from_version Version to migrate from.
     */
    private static function run_migrations( int $from_version ) {
        // Migration 1: Rename lms_ post types to unstlms_.
        if ( $from_version < 1 ) {
            self::migrate_post_types();
            self::migrate_taxonomies();
            self::migrate_capabilities();
            self::flush_rewrite_rules();
        }
    }

    /**
     * Migrate capabilities from lms_ to unstlms_.
     *
     * @since 1.8.0
     */
    private static function migrate_capabilities() {
        global $wp_roles;

        if ( ! isset( $wp_roles ) ) {
            $wp_roles = new WP_Roles(); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- Initializing if not set
        }

        foreach ( $wp_roles->roles as $role_name => $role_data ) {
            $role = get_role( $role_name );
            if ( ! $role ) {
                continue;
            }

            foreach ( self::$capability_map as $old_cap => $new_cap ) {
                // If role has old capability, add new one.
                if ( isset( $role_data['capabilities'][ $old_cap ] ) && $role_data['capabilities'][ $old_cap ] ) {
                    $role->add_cap( $new_cap );
                }
            }
        }

        // Log the migration.
        // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log -- Intentional logging during migration
        error_log( 'Unstoppable LMS: Migrated capabilities from lms_ to unstlms_' );
    }

    /**
     * Migrate post types from lms_ to unstlms_.
     *
     * @since 1.8.0
     */
    private static function migrate_post_types() {
        global $wpdb;

        foreach ( self::$post_type_map as $old_type => $new_type ) {
            // Check if any posts exist with the old type.
            // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Migration query, runs once
            $count = $wpdb->get_var(
                $wpdb->prepare(
                    "SELECT COUNT(*) FROM {$wpdb->posts} WHERE post_type = %s",
                    $old_type
                )
            );

            if ( $count > 0 ) {
                // Rename all posts of this type.
                // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Migration query, runs once
                $wpdb->update(
                    $wpdb->posts,
                    array( 'post_type' => $new_type ),
                    array( 'post_type' => $old_type ),
                    array( '%s' ),
                    array( '%s' )
                );

                // Log the migration.
                // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log -- Intentional logging during migration
                error_log( sprintf(
                    'Unstoppable LMS: Migrated %d posts from %s to %s',
                    $count,
                    $old_type,
                    $new_type
                ) );
            }
        }
    }

    /**
     * Migrate taxonomies from lms_ to unstlms_.
     *
     * @since 1.8.0
     */
    private static function migrate_taxonomies() {
        global $wpdb;

        foreach ( self::$taxonomy_map as $old_tax => $new_tax ) {
            // Check if any terms exist with the old taxonomy.
            // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Migration query, runs once
            $count = $wpdb->get_var(
                $wpdb->prepare(
                    "SELECT COUNT(*) FROM {$wpdb->term_taxonomy} WHERE taxonomy = %s",
                    $old_tax
                )
            );

            if ( $count > 0 ) {
                // Rename all term taxonomies.
                // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Migration query, runs once
                $wpdb->update(
                    $wpdb->term_taxonomy,
                    array( 'taxonomy' => $new_tax ),
                    array( 'taxonomy' => $old_tax ),
                    array( '%s' ),
                    array( '%s' )
                );

                // Log the migration.
                // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log -- Intentional logging during migration
                error_log( sprintf(
                    'Unstoppable LMS: Migrated %d terms from %s to %s',
                    $count,
                    $old_tax,
                    $new_tax
                ) );
            }
        }
    }

    /**
     * Flush rewrite rules after migration.
     *
     * @since 1.8.0
     */
    private static function flush_rewrite_rules() {
        // Schedule a flush for the next request (after post types are registered).
        update_option( 'unstoppable_lms_flush_rewrite', true );
    }

    /**
     * Check if we need to flush rewrite rules.
     *
     * Called on init after post types are registered.
     *
     * @since 1.8.0
     */
    public static function maybe_flush_rewrite_rules() {
        if ( get_option( 'unstoppable_lms_flush_rewrite' ) ) {
            flush_rewrite_rules();
            delete_option( 'unstoppable_lms_flush_rewrite' );
        }
    }

    /**
     * Get the old post type name for a new one.
     *
     * Useful for backwards compatibility queries.
     *
     * @since 1.8.0
     * @param string $new_type New post type name.
     * @return string|null Old post type name or null.
     */
    public static function get_old_post_type( string $new_type ): ?string {
        $flipped = array_flip( self::$post_type_map );
        return $flipped[ $new_type ] ?? null;
    }

    /**
     * Get the new post type name for an old one.
     *
     * @since 1.8.0
     * @param string $old_type Old post type name.
     * @return string|null New post type name or null.
     */
    public static function get_new_post_type( string $old_type ): ?string {
        return self::$post_type_map[ $old_type ] ?? null;
    }
}
