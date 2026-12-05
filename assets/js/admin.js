/**
 * Unstoppable LMS Admin Scripts
 *
 * @package Unstoppable_LMS
 * @since 1.0.0
 */

(function($) {
    'use strict';

    /**
     * Course Builder functionality
     */
    var CourseBuilder = {
        currentSection: '',
        attachments: [],
        mediaFrame: null,

        init: function() {
            this.bindEvents();
        },

        bindEvents: function() {
            var self = this;

            // Add item button - opens type modal
            $(document).on('click', '.add-item', function() {
                self.currentSection = $(this).data('sec');
                $('#type-modal').addClass('open');
            });

            // Type selection (lesson or quiz)
            $(document).on('click', '.lms-type', function() {
                $('#type-modal').removeClass('open');
                if ($(this).data('t') === 'lesson') {
                    $('#l-sec').val(self.currentSection);
                    self.attachments = [];
                    self.updateAttachmentList();
                    $('#lesson-modal').addClass('open');
                } else {
                    $('#q-sec').val(self.currentSection);
                    $('#quiz-modal').addClass('open');
                }
            });

            // Close modals
            $(document).on('click', '.lms-modal-close, .lms-modal-bg', function() {
                $(this).closest('.lms-modal').removeClass('open');
            });

            // Add attachment button
            $(document).on('click', '#add-attachment', function(e) {
                e.preventDefault();
                self.openMediaFrame();
            });

            // Toggle embed for individual files
            $(document).on('change', '.toggle-embed', function() {
                var id = parseInt($(this).data('id'), 10);
                var isChecked = $(this).is(':checked');

                self.attachments.forEach(function(att) {
                    if (att.id === id) {
                        att.embed = isChecked;
                    }
                });

                self.updateAttachmentList();
            });

            // Remove attachment
            $(document).on('click', '.remove-attachment', function() {
                var id = $(this).closest('.lms-attachment-item').data('id');
                self.attachments = self.attachments.filter(function(a) {
                    return a.id !== id;
                });
                self.updateAttachmentList();
            });

            // Enroll form toggle
            $('#show-enroll').on('click', function() {
                $('#enroll-form').slideDown();
            });

            $('#hide-enroll').on('click', function() {
                $('#enroll-form').slideUp();
            });
        },

        openMediaFrame: function() {
            var self = this;

            if (this.mediaFrame) {
                this.mediaFrame.open();
                return;
            }

            this.mediaFrame = wp.media({
                title: unstoppableLMSAdmin.i18n.selectFiles || 'Select or Upload Files',
                button: { text: unstoppableLMSAdmin.i18n.addToLesson || 'Add to Lesson' },
                multiple: true
            });

            this.mediaFrame.on('select', function() {
                var selection = self.mediaFrame.state().get('selection');
                selection.each(function(attachment) {
                    var att = attachment.toJSON();
                    if (!self.attachments.find(function(a) { return a.id === att.id; })) {
                        var isPdf = att.mime === 'application/pdf';
                        self.attachments.push({
                            id: att.id,
                            title: att.title || att.filename,
                            url: att.url,
                            icon: att.icon,
                            mime: att.mime,
                            embed: isPdf // PDFs default to embed, others to download
                        });
                    }
                });
                self.updateAttachmentList();
            });

            this.mediaFrame.open();
        },

        updateAttachmentList: function() {
            var $list = $('#attachment-list');
            $list.empty();
            var ids = [];
            var embedIds = [];
            var self = this;

            this.attachments.forEach(function(att) {
                ids.push(att.id);
                if (att.embed) {
                    embedIds.push(att.id);
                }

                var isPdf = att.mime === 'application/pdf';
                var embedToggle = '';

                if (isPdf) {
                    var checked = att.embed ? 'checked' : '';
                    embedToggle = '<label class="lms-embed-toggle" style="margin-left:auto;margin-right:12px;display:flex;align-items:center;gap:6px;font-size:12px;cursor:pointer;">' +
                        '<input type="checkbox" class="toggle-embed" data-id="' + att.id + '" ' + checked + ' style="margin:0"> Embed</label>';
                }

                var modeLabel = '';
                if (isPdf) {
                    modeLabel = att.embed ?
                        '<span style="background:#2271b1;color:#fff;font-size:10px;padding:2px 6px;border-radius:3px;margin-left:8px">Will Embed</span>' :
                        '<span style="background:#646970;color:#fff;font-size:10px;padding:2px 6px;border-radius:3px;margin-left:8px">Download Only</span>';
                } else {
                    modeLabel = '<span style="background:#646970;color:#fff;font-size:10px;padding:2px 6px;border-radius:3px;margin-left:8px">Download</span>';
                }

                $list.append(
                    '<div class="lms-attachment-item" data-id="' + att.id + '" style="flex-wrap:wrap;">' +
                        '<img src="' + att.icon + '" alt="" style="width:20px;height:20px;vertical-align:middle;margin-right:8px">' +
                        '<span style="flex:1">' + self.escapeHtml(att.title) + modeLabel + '</span>' +
                        embedToggle +
                        '<button type="button" class="remove-attachment" style="background:none;border:none;color:#b32d2e;cursor:pointer;font-size:18px">&times;</button>' +
                    '</div>'
                );
            });

            $('#attachment-ids').val(ids.join(','));
            $('#embed-ids').val(embedIds.join(','));
        },

        escapeHtml: function(text) {
            var div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }
    };

    /**
     * Lesson Materials Meta Box
     */
    var LessonMaterials = {
        frame: null,

        init: function() {
            this.bindEvents();
        },

        bindEvents: function() {
            var self = this;

            $('#lms-add-attachment').on('click', function(e) {
                e.preventDefault();
                self.openMediaFrame();
            });

            $(document).on('click', '.lms-remove-attachment', function() {
                $(this).closest('.lms-attachment-row').remove();
            });
        },

        openMediaFrame: function() {
            var self = this;

            if (this.frame) {
                this.frame.open();
                return;
            }

            this.frame = wp.media({
                title: unstoppableLMSAdmin.i18n.selectFiles || 'Select Files',
                button: { text: unstoppableLMSAdmin.i18n.addToLesson || 'Add to Lesson' },
                multiple: true
            });

            this.frame.on('select', function() {
                var selection = self.frame.state().get('selection');
                selection.each(function(attachment) {
                    var att = attachment.toJSON();
                    var existing = $('#lms-attachments-list').find('[data-id="' + att.id + '"]');
                    if (existing.length) {
                        return;
                    }

                    var isPdf = att.mime === 'application/pdf';
                    var embedCheckbox = isPdf ?
                        '<label style="font-size:12px;"><input type="checkbox" name="lms_embed_ids[]" value="' + att.id + '" checked> Embed</label>' :
                        '';

                    var html = '<div class="lms-attachment-row" data-id="' + att.id + '" style="display:flex;align-items:center;gap:10px;padding:8px;background:#f9f9f9;border:1px solid #ddd;border-radius:4px;margin-bottom:8px;">' +
                        '<img src="' + att.icon + '" style="width:32px;height:32px;">' +
                        '<span style="flex:1;">' + self.escapeHtml(att.title || att.filename) + '</span>' +
                        embedCheckbox +
                        '<button type="button" class="button button-small lms-remove-attachment" style="color:#b32d2e;">&times;</button>' +
                        '<input type="hidden" name="lms_attachment_ids[]" value="' + att.id + '">' +
                    '</div>';

                    $('#lms-attachments-list').append(html);
                });
            });

            this.frame.open();
        },

        escapeHtml: function(text) {
            var div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }
    };

    /**
     * Settings Page
     */
    var SettingsPage = {
        init: function() {
            this.bindEvents();
        },

        bindEvents: function() {
            // Toggle price field visibility based on access type
            $('#access_type').on('change', function() {
                if ($(this).val() === 'paid') {
                    $('.price-row').show();
                } else {
                    $('.price-row').hide();
                }
            });
        }
    };

    // Initialize when document is ready
    $(document).ready(function() {
        // Initialize Course Builder if on that page
        if ($('.add-item').length || $('#lesson-modal').length) {
            CourseBuilder.init();
        }

        // Initialize Lesson Materials if on lesson edit page
        if ($('#lms-add-attachment').length) {
            LessonMaterials.init();
        }

        // Initialize Settings if on settings page
        if ($('#access_type').length) {
            SettingsPage.init();
        }
    });

})(jQuery);
