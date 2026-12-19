=== Unstoppable LMS ===
Contributors: paramedic192
Tags: lms, learning management system, courses, elearning, education
Requires at least: 6.1
Tested up to: 7.2
Stable tag: 1.8.1
Requires PHP: 7.4
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A clean, reliable Learning Management System for WordPress. Create courses, track progress, and manage students — without the bloat.

== Description ==

**Unstoppable LMS** is a modern, performance-first Learning Management System built for WordPress. Create courses, organize content into lessons, and track student progress — all from a clean, intuitive interface.

= Why Unstoppable LMS? =

* **One Menu, Everything** — No more hunting through scattered admin locations
* **Actually Reliable** — Progress tracking that doesn't randomly disappear  
* **Cache Friendly** — Designed to work seamlessly with popular caching plugins
* **Clean Code** — No bloat, fast performance, developer friendly

= Free Features =

* ✅ Unlimited Courses
* ✅ Unlimited Lessons
* ✅ Unlimited Students
* ✅ Progress Tracking
* ✅ Mobile Responsive Design
* ✅ Clean Admin Interface
* ✅ REST API
* ✅ Developer Hooks & Filters

= Pro Features =

Upgrade to [Unstoppable LMS Pro](https://unstoppablesolutions.app/PluginDetail?slug=unstoppable-lms) for just **$29.99/year**:

* 🎓 **Advanced Gradebook** — Points (13/15), percentages (86.7%), letter grades (A+, B-, etc.), GPA calculation, CSV export
* 💬 **Discussion Forums** — Per-lesson student discussions with threaded replies
* 📅 **Classes** — Reuse courses for multiple semesters with separate enrollments, grades, and discussions
* 📊 **Quizzes** — Multiple question types with automatic grading synced to gradebook
* 🔄 **LearnDash Migration** — One-click migration of courses, students, and progress
* 📈 **Advanced Reports** — Detailed analytics and progress reports
* ⚡ **Priority Support** — Email support within 24 hours

= Who Is This For? =

* **Schools & Academies** — K-12, private schools, tutoring centers
* **Course Creators** — Solopreneurs and educators selling courses
* **Corporate Training** — Companies running internal training programs
* **Anyone** — Looking for a simple, reliable LMS solution

== Installation ==

1. Upload the plugin files to `/wp-content/plugins/unstoppable-lms/`
2. Activate the plugin through the 'Plugins' screen in WordPress
3. Go to **Unstoppable LMS → Courses** to create your first course
4. Add lessons using the Course Builder
5. Enroll students and track their progress

== Frequently Asked Questions ==

= Is this really free? =

Yes! The free version includes unlimited courses, lessons, and students. Pro adds advanced features like gradebook, discussions, and cohorts that educators and businesses need.

= Can I upgrade to Pro later? =

Absolutely. Your existing courses and data remain intact when you upgrade. Just purchase Pro, enter your license key, and all Pro features activate instantly.

= Does it work with caching plugins? =

Yes! Unstoppable LMS is designed to work seamlessly with popular caching plugins like WP Super Cache, W3 Total Cache, and LiteSpeed Cache.

= Can I migrate from LearnDash? =

Yes, Pro includes a one-click migration tool that transfers your courses, lessons, students, enrollments, and progress data from LearnDash.

= What's the difference between Free and Pro gradebook? =

Free tracks basic completion (done/not done). Pro gives you the full gradebook schools need: points (13/15), percentages (86.7%), letter grades (A+, B-, etc.), GPA calculation, weighted averages, manual grade entry, and CSV export.

= What are Cohorts? =

Cohorts (Pro feature) let you reuse course content for multiple classes or terms. Create "Biology 101 - Fall 2025" and "Biology 101 - Spring 2026" using the same lessons, but with separate student groups, progress, grades, and discussions. Essential for schools with recurring classes.

= Do I need any other plugins? =

No. Unstoppable LMS is a complete solution. You don't need separate add-ons for gradebooks, forums, or other features — they're all included in Pro.

= Is my data safe? =

Yes. All data stays on your server. We don't send student data anywhere. The only external connection in Pro is for license validation and updates.

== Screenshots ==

1. Course Builder - Create and organize your course content
2. Dashboard - Overview of your courses and students
3. Student Progress - Track completion across lessons
4. Clean Admin Interface - Everything in one place
5. Pro Gradebook - Points, percentages, and letter grades
6. Pro Classes - Reuse courses for multiple terms

== Changelog ==

= 1.8.1 =
* Fixed: Removed license activation notice from free version (WP.org compliance)

= 1.8.0 =
* Changed: Post types renamed from `lms_*` to `unstlms_*` for WordPress.org compliance (automatic migration included)
* Changed: Shortcodes renamed from `lms_*` to `unstlms_*` (old names still work for backwards compatibility)
* Security: REST API complete endpoint now verifies enrollment before allowing completion
* Security: REST API complete endpoint only allows published items
* Security: Quiz completion removed from generic complete endpoint (requires proper quiz submission)
* Security: Course structure endpoint now only includes published lessons, topics, and quizzes
* Added: Database migration system for seamless upgrades

= 1.7.5 =
* Added: `unstoppable_lms_menu_position` filter for customizing admin menu position

= 1.7.4 =
* Fixed: Admin menu position moved to standard location (Guideline 11 compliance)
* Fixed: License tab only shows when Pro is active (prevents fatal error)
* Fixed: Inline scripts converted to wp_add_inline_script for proper loading
* Fixed: CSS color values now properly validated before use
* Fixed: Lesson duration properly escaped in curriculum display
* Fixed: REST API course structure endpoint only exposes published courses
* Fixed: Self-enrollment REST endpoint only allows published courses
* Improved: Removed unfavorable comparisons from plugin description

= 1.7.3 =
* New: Unlimited courses — create as many courses as you need
* New: Unlimited lessons — no restrictions on lessons per course
* Improved: Full WordPress.org guidelines compliance
* Improved: Cleaner codebase with limits class removed

= 1.7.1 =
* Improved: Full WordPress Plugin Check compliance for WordPress.org submission
* Improved: All inline styles moved to properly enqueued CSS files
* Improved: All inline scripts moved to properly enqueued JavaScript files
* Improved: Proper output escaping on all dynamic content
* Improved: Added wp_unslash() before all sanitization functions
* Improved: Added translator comments for all i18n strings with placeholders
* Improved: Dashboard widget styles now properly enqueued
* Fixed: SQL queries now properly use $wpdb->prepare() where applicable
* Fixed: Missing escaping on date/time output in admin tables
* Fixed: Added proper phpcs:ignore comments with rationale for intentional patterns

= 1.7.0 =
* New: Course progress widget for dashboard - students see their active courses at a glance
* New: "Continue Learning" button takes students directly to their last lesson
* New: Course completion emails - automatic notification when students finish
* New: Improved admin dashboard with quick stats (enrolled students, completion rates)
* New: Bulk enroll students from CSV file
* New: PHP 8.3 compatibility verified
* Improved: Faster progress tracking with optimized database queries
* Improved: Better mobile responsiveness on course pages
* Improved: Cleaner lesson navigation with previous/next buttons
* Improved: Admin menu now shows unread count badges
* Fixed: Progress not saving on some hosting configurations
* Fixed: Course ordering now respects menu_order properly
* Tested: WordPress 6.8 compatibility confirmed

= 1.6.5 =
* New: "Preview as Student" mode - admins can view courses exactly as students see them
* Fixed: PHP 8.1+ deprecation warning in admin menu registration (null to string)
* Fixed: Fatal error from extra closing brace in admin menus
* Fixed: Fatal error from License class check in free version
* Changed: Renamed "Cohorts" to "Classes" in menu for clarity

= 1.6.1 =
* New: Settings link on Plugins page
* New: Go Pro link on Plugins page
* Improved: Menu branding color updated to gold (#f0b849)
* Improved: Full compliance with WordPress plugin standards

= 1.6.0 =
* Added free version limits (1 course, 5 lessons)
* Added upgrade prompts for Pro features
* Added Pro feature preview pages
* Improved admin interface

= 1.5.0 =
* Added discussion forums (Pro)
* Added cohorts / class instances (Pro)

= 1.4.0 =
* Added advanced gradebook system (Pro)
* Added reports dashboard

= 1.0.0 =
* Initial release

== Upgrade Notice ==

= 1.7.4 =
WordPress.org compliance update — fixes security and coding standards issues identified during plugin review.

= 1.7.3 =
Unlimited courses and lessons! No restrictions — create as much content as you need. Pro adds gradebook, discussions, cohorts, and other advanced features.

= 1.7.1 =
Full WordPress Plugin Check compliance - recommended update for all users. Improves code quality and security best practices.

= 1.7.0 =
Major update! New course progress widget, continue learning feature, completion emails, bulk enrollment, and WordPress 6.8 compatibility. Performance improvements throughout.

= 1.6.1 =
Minor improvements and plugin standards compliance.
