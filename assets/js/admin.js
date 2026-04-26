(function ($) {
    'use strict';

    // ─── Tab Switching ──────────────────────────────────────────────────────
    $(document).on('click', '.fleexkit-tab-btn', function () {
        var target = $(this).data('tab');
        $('.fleexkit-tab-btn').removeClass('active');
        $('.fleexkit-tab-content').removeClass('active');
        $(this).addClass('active');
        $('#fk-tab-' + target).addClass('active');
    });

    // ─── Open Create Modal ──────────────────────────────────────────────────
    $(document).on('click', '.fk-open-create-modal', function () {
        var type = $(this).data('builder-type') || 'theme';
        $('#fk-create-modal').attr('data-builder-type', type).addClass('open');
        $('#fk-modal-title').text(type === 'popup' ? 'Create New Popup' : 'Create New Template');
        $('#fk-template-name').val('').focus();
        var activeTab = $('.fleexkit-tab-btn.active').data('tab');
        if (activeTab) $('#fk-template-type').val(activeTab);
    });

    // ─── Close Modals ───────────────────────────────────────────────────────
    $(document).on('click', '.fk-modal-close, .fk-btn-cancel, .fk-modal-overlay', function (e) {
        if (e.target === this) {
            $('.fk-modal-overlay').removeClass('open');
        }
    });

    $(document).on('click', '.fk-modal', function (e) {
        e.stopPropagation();
    });

    // ─── Create Template ────────────────────────────────────────────────────
    $(document).on('click', '#fk-submit-create', function () {
        var name        = $.trim($('#fk-template-name').val());
        var type        = $('#fk-template-type').val();
        var builderType = $('#fk-create-modal').attr('data-builder-type');

        if (!name) {
            showNotice('#fk-create-notice', 'error', 'Please enter a template name.');
            return;
        }

        var $btn = $(this).prop('disabled', true).text('Creating…');

        $.post(fleexkitAdmin.ajax_url, {
            action  : 'fleexkit_create_template',
            nonce   : fleexkitAdmin.nonce,
            name    : name,
            type    : type,
            builder : builderType
        }, function (res) {
            $btn.prop('disabled', false).text('Create Template');
            if (res.success) {
                $('.fk-modal-overlay').removeClass('open');
                appendTemplateRow(res.data, type);
                showTabEmpty(type);
            } else {
                showNotice('#fk-create-notice', 'error', res.data || 'Something went wrong.');
            }
        });
    });

    // ─── Delete Template ────────────────────────────────────────────────────
    $(document).on('click', '.fk-btn-delete', function () {
        if (!confirm('Delete this template?')) return;

        var $item  = $(this).closest('.fleexkit-template-item');
        var postId = $(this).data('id');
        var type   = $item.data('type');

        $.post(fleexkitAdmin.ajax_url, {
            action : 'fleexkit_delete_template',
            nonce  : fleexkitAdmin.nonce,
            id     : postId
        }, function (res) {
            if (res.success) {
                $item.fadeOut(250, function () {
                    $(this).remove();
                    showTabEmpty(type);
                });
            } else {
                alert(res.data || 'Could not delete template.');
            }
        });
    });

    // ─── Conditions Modal ───────────────────────────────────────────────────
    $(document).on('click', '.fk-btn-conditions', function () {
        var postId = $(this).data('id');
        var name   = $(this).data('name');
        $('#fk-conditions-modal').addClass('open');
        $('#fk-conditions-post-id').val(postId);
        $('#fk-conditions-title').text('Conditions: ' + name);
        loadConditions(postId);
    });

    function loadConditions(postId) {
        $('#fk-conditions-body').html('<p style="color:#888;text-align:center;padding:20px">Loading…</p>');
        $.post(fleexkitAdmin.ajax_url, {
            action : 'fleexkit_get_conditions',
            nonce  : fleexkitAdmin.nonce,
            id     : postId
        }, function (res) {
            if (res.success) renderConditions(res.data);
        });
    }

    function renderConditions(conditions) {
        var $body = $('#fk-conditions-body');
        $body.empty();

        if (!conditions || conditions.length === 0) {
            conditions = [{ rule: 'entire_site', sub_rule: '', sub_value: '' }];
        }

        var $list = $('<div class="fk-conditions-list"></div>');
        $.each(conditions, function (i, cond) {
            $list.append(buildConditionRow(cond));
        });
        $body.append($list);
        $body.append('<button type="button" class="fk-add-condition">+ Add Condition</button>');
    }

    // ── Condition rule definitions ──────────────────────────────────────────
    var conditionRules = [
        { value: 'entire_site',     label: 'Entire Site',          sub: false },
        { value: 'front_page',      label: 'Front Page',           sub: false },
        { value: 'blog_page',       label: 'Blog / Posts Page',    sub: false },
        { value: '404',             label: '404 Page',             sub: false },
        { value: 'search',          label: 'Search Results',       sub: false },

        { value: 'separator_posts', label: '── Posts ──',          sub: false, disabled: true },
        { value: 'all_posts',       label: 'All Posts',            sub: false },
        { value: 'specific_post',   label: 'Specific Post',        sub: 'post_id',   placeholder: 'Post ID' },
        
        { value: 'separator_pages', label: '── Pages ──',          sub: false, disabled: true },
        { value: 'all_pages',       label: 'All Pages',            sub: false },
        { value: 'specific_page',   label: 'Specific Page',        sub: 'page_id',   placeholder: 'Page ID' },

        { value: 'separator_archive', label: '── Archives ──',      sub: false, disabled: true },
        { value: 'archive_all',     label: 'All Archives',         sub: false },
        { value: 'archive_cat',     label: 'Category',             sub: 'slug',      placeholder: 'Category slug' },
        { value: 'archive_tag',     label: 'Tag',                  sub: 'slug',      placeholder: 'Tag slug' },
        { value: 'archive_type',    label: 'Post Type Archive',    sub: 'post_type', placeholder: 'Post type slug' },

        { value: 'separator_woo',   label: '── WooCommerce ──',    sub: false, disabled: true },
        { value: 'woo_shop',        label: 'WooCommerce: Shop',       sub: false },
        { value: 'woo_product',     label: 'WooCommerce: Product',    sub: 'product_id', placeholder: 'product ID (blank = all products)' },
        { value: 'woo_product_cat', label: 'WooCommerce: Product Cat',sub: 'cat_slug',   placeholder: 'category slug (blank = all)' },
        { value: 'woo_cart',        label: 'WooCommerce: Cart',       sub: false },
        { value: 'woo_checkout',    label: 'WooCommerce: Checkout',   sub: false },
    ];

    function buildConditionRow(cond) {
        var rule      = cond.rule      || 'entire_site';
        var sub_value = cond.sub_value || '';

        // Main rule select
        var optHtml = '';
        $.each(conditionRules, function (i, def) {
            var disabled = def.disabled ? ' disabled' : '';
            optHtml += '<option value="' + def.value + '"' + (def.value === rule ? ' selected' : '') + disabled + '>' + def.label + '</option>';
        });

        var $row = $(
            '<div class="fk-condition-row">' +
            '  <select class="fk-rule-select">' + optHtml + '</select>' +
            '  <input class="fk-sub-value" type="text" placeholder="" />' +
            '  <button type="button" class="fk-remove-condition">×</button>' +
            '</div>'
        );

        $row.find('.fk-sub-value').val(sub_value);
        updateSubInput($row, rule);

        $row.on('change', '.fk-rule-select', function () {
            updateSubInput($row, $(this).val());
        });

        return $row;
    }

    function updateSubInput($row, rule) {
        var def = null;
        $.each(conditionRules, function (i, d) {
            if (d.value === rule) { def = d; return false; }
        });

        var $sub = $row.find('.fk-sub-value');
        
        // Destroy existing select2 if any
        destroySelect2($sub);

        if (def && def.sub) {
            // Determine if we need a searchable select or a plain input
            var isSearchable = (rule === 'specific_post' || rule === 'specific_page' || rule === 'woo_product');

            if (isSearchable) {
                if ($sub.is('input')) {
                    var $newSub = $('<select class="fk-sub-value"></select>').val($sub.val());
                    $sub.replaceWith($newSub);
                    $sub = $newSub;
                }
                var postType = 'post';
                if (rule === 'specific_page') postType = 'page';
                if (rule === 'woo_product')  postType = 'product';
                initSearchableSelect($sub, postType);
            } else {
                if ($sub.is('select')) {
                    var $newSub = $('<input class="fk-sub-value" type="text" />').val($sub.val());
                    $sub.replaceWith($newSub);
                    $sub = $newSub;
                }
                $sub.attr('placeholder', def.placeholder || '').show();
            }
        } else {
            $sub.val('').hide();
        }
    }

    function destroySelect2($el) {
        if ($el.hasClass('select2-hidden-accessible')) {
            $el.select2('destroy');
            $el.next('.select2-container').remove();
        }
    }

    function initSearchableSelect($el, postType) {
        var currentVal = $el.val();

        $el.select2({
            width: '100%',
            dropdownParent: $('#fk-conditions-modal .fk-modal'),
            ajax: {
                url: fleexkitAdmin.ajax_url,
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    return {
                        action: 'fleexkit_search_posts',
                        nonce: fleexkitAdmin.nonce,
                        search: params.term,
                        post_type: postType
                    };
                },
                processResults: function (res) {
                    return { results: res.data || [] };
                },
                cache: true
            },
            minimumInputLength: 1,
            placeholder: 'Search for ' + postType + '...'
        });

        // If we have a value but it's just an ID, fetch the title
        if (currentVal && !isNaN(currentVal)) {
            $.post(fleexkitAdmin.ajax_url, {
                action: 'fleexkit_get_post_title',
                nonce: fleexkitAdmin.nonce,
                id: currentVal
            }, function (res) {
                if (res.success) {
                    var option = new Option(res.data, currentVal, true, true);
                    $el.append(option).trigger('change');
                }
            });
        }
    }

    $(document).on('click', '.fk-add-condition', function () {
        var $row = buildConditionRow({ rule: 'entire_site', sub_value: '' });
        $(this).before($row);
    });

    $(document).on('click', '.fk-remove-condition', function () {
        $(this).closest('.fk-condition-row').remove();
    });

    $(document).on('click', '#fk-save-conditions', function () {
        var postId     = $('#fk-conditions-post-id').val();
        var conditions = [];

        $('#fk-conditions-body .fk-condition-row').each(function () {
            var rule      = $(this).find('.fk-rule-select').val();
            var sub_value = $.trim($(this).find('.fk-sub-value').val());

            // Determine sub_rule from the definition
            var sub_rule = '';
            $.each(conditionRules, function (i, d) {
                if (d.value === rule && d.sub) { sub_rule = d.sub; return false; }
            });

            conditions.push({ rule: rule, sub_rule: sub_rule, sub_value: sub_value });
        });

        var $btn = $(this).prop('disabled', true).text('Saving…');

        $.post(fleexkitAdmin.ajax_url, {
            action     : 'fleexkit_save_conditions',
            nonce      : fleexkitAdmin.nonce,
            id         : postId,
            conditions : JSON.stringify(conditions)
        }, function (res) {
            $btn.prop('disabled', false).text('Save Conditions');
            if (res.success) {
                $('.fk-modal-overlay').removeClass('open');
                showNotice('#fk-create-notice', 'success', 'Conditions saved!');
            } else {
                alert(res.data || 'Could not save conditions.');
            }
        });
    });

    // ─── Helpers ────────────────────────────────────────────────────────────
    function appendTemplateRow(data, type) {
        var $item = $(
            '<div class="fleexkit-template-item" data-type="' + type + '">' +
            '    <div class="fleexkit-template-name">' + data.name + '</div>' +
            '    <div class="fleexkit-template-actions">' +
            '        <button class="fk-btn-conditions" data-id="' + data.id + '" data-name="' + data.name + '">Manage Conditions</button>' +
            '        <a class="fk-btn-edit" href="' + data.edit_url + '" target="_blank">Edit Template</a>' +
            '        <button class="fk-btn-delete" data-id="' + data.id + '">×</button>' +
            '    </div>' +
            '</div>'
        );

        var $tab = $('#fk-tab-' + type);
        $tab.find('.fleexkit-empty').hide();
        var $list = $tab.find('.fleexkit-template-list');
        if (!$list.length) {
            $tab.prepend('<div class="fleexkit-template-list"></div>');
            $list = $tab.find('.fleexkit-template-list');
        }
        $list.append($item);
    }

    function showTabEmpty(type) {
        var $tab   = $('#fk-tab-' + type);
        var $items = $tab.find('.fleexkit-template-item');
        if ($items.length === 0) {
            $tab.find('.fleexkit-empty').show();
        }
    }

    function showNotice(selector, cls, msg) {
        $(selector)
            .removeClass('success error').addClass(cls)
            .text(msg).css('display', 'block');
        setTimeout(function () { $(selector).fadeOut(); }, 4000);
    }

    // ─── Widgets Management ──────────────────────────────────────────────────

    // Sync the bulk toggle to reflect whether all individual items are checked
    function syncWidgetsBulkToggle() {
        var total   = $('.fk-widget-checkbox').length;
        var checked = $('.fk-widget-checkbox:checked').length;
        $('#fk-widgets-bulk-toggle').prop('checked', total > 0 && checked === total);
    }

    // Individual toggle
    $(document).on('change', '.fk-widget-checkbox', function() {
        var $card   = $(this).closest('.fk-widget-card');
        var $status = $card.find('.fk-widget-status');
        var isActive = $(this).is(':checked');

        if (isActive) {
            $status.removeClass('off').addClass('on').text('Active');
        } else {
            $status.removeClass('on').addClass('off').text('Inactive');
        }

        syncWidgetsBulkToggle();
    });

    // Bulk toggle (Enable/Disable All) — does NOT re-trigger individual change to avoid loop
    $(document).on('change', '#fk-widgets-bulk-toggle', function() {
        var isChecked = $(this).is(':checked');
        $('.fk-widget-checkbox').each(function() {
            var $cb     = $(this);
            var $card   = $cb.closest('.fk-widget-card');
            var $status = $card.find('.fk-widget-status');
            $cb.prop('checked', isChecked);
            if (isChecked) {
                $status.removeClass('off').addClass('on').text('Active');
            } else {
                $status.removeClass('on').addClass('off').text('Inactive');
            }
        });
    });

    // Save Widgets via AJAX
    $(document).on('click', '#fk-save-widgets', function() {
        var activeWidgets = [];
        $('.fk-widget-checkbox:checked').each(function() {
            activeWidgets.push($(this).data('slug'));
        });

        var $btn = $(this).prop('disabled', true).text('Saving…');

        $.post(fleexkitAdmin.ajax_url, {
            action : 'fleexkit_save_widgets',
            nonce  : fleexkitAdmin.nonce,
            widgets: JSON.stringify(activeWidgets)
        }, function(res) {
            $btn.prop('disabled', false).text('Save Changes');
            if (res.success) {
                showNotice('#fk-widgets-notice', 'success', 'Widget settings saved successfully!');
            } else {
                showNotice('#fk-widgets-notice', 'error', res.data || 'Failed to save settings.');
            }
        });
    });

    // Set initial bulk toggle state on page load
    syncWidgetsBulkToggle();

    // ─── Modules Management ──────────────────────────────────────────────────

    // Sync the bulk toggle to reflect whether all individual items are checked
    function syncModulesBulkToggle() {
        var total   = $('.fleexkit-module-item-toggle').length;
        var checked = $('.fleexkit-module-item-toggle:checked').length;
        $('#fleexkit-bulk-toggle').prop('checked', total > 0 && checked === total);
    }

    // Individual toggle
    $(document).on('change', '.fleexkit-module-item-toggle', function() {
        var $card   = $(this).closest('.fk-widget-card');
        var $status = $card.find('.fk-widget-status');
        var isActive = $(this).is(':checked');

        if (isActive) {
            $status.removeClass('off').addClass('on').text('ON');
        } else {
            $status.removeClass('on').addClass('off').text('OFF');
        }

        syncModulesBulkToggle();
    });

    // Bulk toggle (Enable/Disable All) — does NOT re-trigger individual change to avoid loop
    $(document).on('change', '#fleexkit-bulk-toggle', function() {
        var isChecked = $(this).is(':checked');
        $('.fleexkit-module-item-toggle').each(function() {
            var $cb     = $(this);
            var $card   = $cb.closest('.fk-widget-card');
            var $status = $card.find('.fk-widget-status');
            $cb.prop('checked', isChecked);
            if (isChecked) {
                $status.removeClass('off').addClass('on').text('ON');
            } else {
                $status.removeClass('on').addClass('off').text('OFF');
            }
        });
    });

    // Save Modules via AJAX
    $(document).on('click', '#fleexkit-save-modules', function() {
        var activeModules = [];
        $('.fleexkit-module-item-toggle:checked').each(function() {
            activeModules.push($(this).val());
        });

        var $btn = $(this).prop('disabled', true).text('Saving…');
        $('#fleexkit-save-spinner').css('display', 'inline-block');

        $.post(fleexkitAdmin.ajax_url, {
            action : 'fleexkit_save_modules',
            nonce  : fleexkitAdmin.nonce,
            modules: JSON.stringify(activeModules)
        }, function(res) {
            $btn.prop('disabled', false).text('Save Changes');
            $('#fleexkit-save-spinner').css('display', 'none');
            if (res.success) {
                showNotice('#fk-modules-notice', 'success', 'Modules updated! Reload Elementor page completely to see changes.');
            } else {
                showNotice('#fk-modules-notice', 'error', res.data || 'Failed to save settings.');
            }
        });
    });

    // Set initial bulk toggle state on page load
    syncModulesBulkToggle();

})(jQuery);
