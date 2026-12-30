(function ($) {
    'use strict';
    $(function () {
        var $manager = $('.wgb-promotion-theme-manager');
        if (!$manager.length) return;
        var $showProducts = $('#wgb-settings-promotion-get-products-template-visibility');
        var types = { notice: 'Notice', popup: 'Popup', progressbar: 'Progress Bar' };
        var themes = { classic: 'Classic', modern: 'Modern', minimal: 'Minimal', gradient: 'Gradient', bold: 'Bold', progress_popup: 'Progress Popup' };
        var colorPalettes = {
            ocean:{background_color:'#f4faff',background_color_2:'#dff2ff',accent_color:'#1687d9',text_color:'#102a43',border_color:'#b9d8ea',icon_color:'#1687d9',shadow_color:'#163a5f'},
            emerald:{background_color:'#f4fbf7',background_color_2:'#dcf7e9',accent_color:'#18a66a',text_color:'#12372a',border_color:'#bfe2cf',icon_color:'#18a66a',shadow_color:'#164c36'},
            sunset:{background_color:'#fff8f5',background_color_2:'#ffded4',accent_color:'#f06449',text_color:'#3b1f1a',border_color:'#f1c9bc',icon_color:'#f06449',shadow_color:'#73372b'},
            midnight:{background_color:'#171724',background_color_2:'#302b1d',accent_color:'#e8b84a',text_color:'#f7f4ff',border_color:'#3b3b50',icon_color:'#e8b84a',shadow_color:'#000000'}
        };
    $('.wgb-promotion-color-preset').each(function(){ $(this).data('palette-options', $.extend({signature:$(this).closest('.wgb-promotion-theme-fields').data('defaults') || {}}, colorPalettes)); });
    $(document).trigger('wgb:palette-options-ready');

        function scrollContainer(element) {
            var node = element.parentElement;
            while (node && node !== document.body) {
                var style = window.getComputedStyle(node);
                if (/(auto|scroll)/.test(style.overflowY) && node.scrollHeight > node.clientHeight) return node;
                node = node.parentElement;
            }
            return window;
        }
        function keepControlInViewport($control, callback) {
            var control = $control[0];
            if (!control) { callback(); return; }
            var scroller = scrollContainer(control), top = control.getBoundingClientRect().top, frames = 6;
            function restore() {
                if (!document.documentElement.contains(control)) return;
                var delta = control.getBoundingClientRect().top - top;
                if (Math.abs(delta) > 0.5) {
                    if (scroller === window) window.scrollBy(0, delta);
                    else scroller.scrollTop += delta;
                }
            }
            callback();
            restore();
            function restoreFrame() {
                restore();
                if (frames-- > 0) window.requestAnimationFrame(restoreFrame);
            }
            window.requestAnimationFrame(restoreFrame);
            window.setTimeout(restore, 0);
            window.setTimeout(restore, 80);
        }
        function field($panel, key, fallback) {
            var $el = $panel.find('[data-preview-name$="[' + key + ']"]:not([type=hidden])').first();
            if (!$el.length) $el = $panel.find('[data-preview-name$="[' + key + ']"]').first();
            return $el.length ? $el.val() : fallback;
        }
        function rgba(hex, alpha) {
            hex = (hex || '#000000').replace('#', '');
            return hex.length === 6 ? 'rgba(' + parseInt(hex.slice(0, 2), 16) + ',' + parseInt(hex.slice(2, 4), 16) + ',' + parseInt(hex.slice(4, 6), 16) + ',' + alpha + ')' : 'rgba(0,0,0,' + alpha + ')';
        }
        function state() {
            var type = $manager.closest('form,.wgb-preset-editor').find('.wgb-promotion-layout-input:checked').val() || $('input[data-preview-name="settings[promotion][promotion_layout]"]:checked').val() || 'notice';
            var $set = $manager.find('.wgb-promotion-theme-set[data-promotion-type="' + type + '"]');
            var theme = $set.find('.wgb-promotion-theme-value').val() || 'classic';
            return { type: type, theme: theme, set: $set, panel: $manager.find('.wgb-promotion-theme-fields[data-promotion-type="' + type + '"][data-theme="' + theme + '"]') };
        }
        function syncColorPalette($panel, apply) {
            var preset = $panel.find('.wgb-promotion-color-preset').val() || 'signature';
            $panel.find('.wgb-color-fields').prop('hidden', preset !== 'custom');
            if (!apply || preset === 'custom') return;
            var colors = preset === 'signature' ? ($panel.data('defaults') || {}) : (colorPalettes[preset] || {});
            $.each(colors, function (key, color) {
                if (!/^#[0-9a-f]{6}$/i.test(String(color))) return;
                var $input = $panel.find('.wgb-color-fields [data-preview-name$="[' + key + ']"]');
                if ($input.length) $input.val(color);
            });
            updatePreview();
        }
        function resetPreviewStyles($stage, $box) {
            $stage.removeAttr('style');
            $box.removeAttr('style');
            $stage.find('.wgb-promotion-preview-overlay,.wgb-promotion-preview-progress,.wgb-promotion-preview-progress em,.wgb-promotion-preview-box>i').removeAttr('style');
        }
        function classicPreview(s, $stage, $box) {
            resetPreviewStyles($stage, $box);
            if (s.type === 'progressbar') {
                var classicBg = $('#wgb-settings-promotion-progressbar-bg-color').val() || '#4CAF50';
                var classicFill = $('#wgb-settings-promotion-progressbar-fill-color').val() || '#ffffff';
                var classicText = $('#wgb-settings-promotion-progressbar-text-color').val() || '#ffffff';
                $box.css({ background: classicBg, color: classicText, borderColor: classicBg, boxShadow: '0 4px 15px rgba(0,0,0,.2)' });
                $stage.find('.wgb-promotion-preview-progress').css('background', 'rgba(255,255,255,.3)').find('em').css('background', classicFill);
            } else if (s.type === 'popup') {
                $stage.find('.wgb-promotion-preview-overlay').css('background', 'rgba(0,0,0,.7)');
                $box.css({ maxWidth: '420px', borderRadius: '5px', boxShadow: 'none' });
            } else {
                $box.css({ background: '#f7f6f7', borderColor: '#515151', borderTopWidth: '3px', borderRadius: 0, boxShadow: 'none' });
            }
        }
        function updatePreview() {
            var s = state(), $stage = $manager.find('.wgb-promotion-preview-stage'), $box = $stage.find('.wgb-promotion-preview-box');
            var progressPopup = s.type === 'popup' && s.theme === 'progress_popup';
            var themeLabel = progressPopup ? 'Progress Popup' : themes[s.theme];
            $stage.removeClass('is-notice is-popup is-progressbar is-progress-popup theme-classic theme-modern theme-minimal theme-gradient theme-bold theme-progress_popup align-left align-center align-right icon-right no-icon').addClass('is-' + s.type + ' theme-' + s.theme).toggleClass('is-progress-popup', progressPopup);
            $manager.find('.wgb-promotion-preview-theme-label').text(types[s.type] + ' · ' + themeLabel);
            if (s.theme === 'classic') { classicPreview(s, $stage, $box); return; }
            resetPreviewStyles($stage, $box);
            var bg = field(s.panel, 'background_color', '#fff'), bg2 = field(s.panel, 'background_color_2', '#f4f1ff'), accent = field(s.panel, 'accent_color', '#6544e8');
            var text = field(s.panel, 'text_color', '#191724'), border = field(s.panel, 'border_color', '#ded9ee'), shadow = field(s.panel, 'shadow_color', '#23184d');
            var opacity = (parseInt(field(s.panel, 'shadow_opacity', 16), 10) || 0) / 100, align = field(s.panel, 'alignment', 'left');
            var showIcon = s.panel.find('[data-preview-name$="[show_icon]"]:checkbox').is(':checked');
            s.panel.find('.wgb-promotion-icon-picker').prop('hidden', !showIcon);
            var iconChoice = s.panel.find('[data-preview-name$="[icon]"]:checked').val() || '1';
            var iconUrl = '';
            if (/^(?:[1-9]|1[0-2])$/.test(iconChoice)) iconUrl = $manager.data('icon-base') + iconChoice + '.png';
            if (iconChoice === 'custom') iconUrl = s.panel.find('.wgb-promotion-custom-icon-preview').attr('src') || '';
            $stage.addClass('align-' + align).toggleClass('icon-right', field(s.panel, 'icon_position', 'left') === 'right').toggleClass('no-icon', !showIcon || iconChoice === 'none' || !iconUrl).css({ '--p-bg': bg, '--p-bg2': bg2, '--p-accent': accent });
            var widthKey = s.type === 'popup' ? 'popup_max_width' : 'max_width';
            var widthUnit = field(s.panel, widthKey + '_unit', s.type === 'popup' ? 'px' : 'percent') === 'percent' ? '%' : 'px';
            s.panel.find('[data-preview-name$="[' + widthKey + ']"]').attr({ min: widthUnit === '%' ? 1 : 260, max: widthUnit === '%' ? 100 : 1600 });
            var marginTop = s.type === 'popup' ? 0 : field(s.panel, 'margin_top', s.type === 'progressbar' ? 20 : 0);
            var marginRight = s.type === 'popup' ? 0 : field(s.panel, 'margin_right', 0);
            var marginBottom = s.type === 'popup' ? 0 : field(s.panel, 'margin_bottom', s.type === 'progressbar' ? 20 : 0);
            var marginLeft = s.type === 'popup' ? 0 : field(s.panel, 'margin_left', 0);
            $box.css({ maxWidth: field(s.panel, widthKey, s.type === 'popup' ? 680 : 100) + widthUnit, margin: marginTop + 'px ' + (parseInt(marginRight, 10) > 0 ? marginRight + 'px' : 'auto') + ' ' + marginBottom + 'px ' + (parseInt(marginLeft, 10) > 0 ? marginLeft + 'px' : 'auto'), padding: field(s.panel, 'padding_y', 16) + 'px ' + field(s.panel, 'padding_x', 18) + 'px', background: bg, color: text, borderColor: border, borderWidth: field(s.panel, 'border_width', 1) + 'px', borderStyle: 'solid', borderRadius: field(s.panel, 'border_radius', 14) + 'px', fontSize: field(s.panel, 'font_size', 15) + 'px', boxShadow: '0 10px 28px ' + rgba(shadow, opacity) });
            var iconSize = parseInt(field(s.panel, 'icon_size', 28), 10) || 28;
            $box.children('.wgb-promotion-preview-icon').css({ width: iconSize + 'px', height: iconSize + 'px', flex: '0 0 ' + iconSize + 'px', fontSize: iconSize + 'px', lineHeight: iconSize + 'px', color: field(s.panel, 'icon_color', accent) }).find('img').attr('src', iconUrl).css({ width: '100%', height: '100%', objectFit: 'contain' });
            $box.css('gap', field(s.panel, 'icon_gap', 12) + 'px');
            $stage.find('.wgb-promotion-preview-progress').css('height', field(s.panel, 'progress_height', 10) + 'px').find('em').css('background', accent);
            if (s.type === 'popup') $stage.find('.wgb-promotion-preview-overlay').css('background', rgba('#000000', (parseInt(field(s.panel, 'popup_overlay_opacity', 55), 10) || 0) / 100));
            var productsPreview = s.panel.find('.wgb-promotion-products-enabled').is(':checked');
            s.panel.find('.wgb-promotion-products-options').prop('hidden', !productsPreview);
            var $products = $stage.find('.wgb-promo-gifts').prop('hidden', !productsPreview);
            $stage.toggleClass('has-gift-products', productsPreview).removeClass('has-products-preview');
            $products.attr('data-layout', field(s.panel, 'products_layout', 'cards')).attr('data-image-position', field(s.panel, 'products_image_position', 'left'));
            $products.toggleClass('hide-names', !s.panel.find('[data-preview-name$="[products_show_names]"]:checkbox').is(':checked'));
            var $cardMode = s.panel.find('[data-preview-name$="[products_card_color_mode]"]');
            if ($cardMode.val() !== 'custom') {
                var cardColors = {signature:'#f4efff',ocean:'#eaf6ff',emerald:'#eaf8f0',sunset:'#fff0e9',midnight:'#fff5da',custom:'#f6f5fa'};
                s.panel.find('[data-preview-name$="[products_card_color]"]').val(cardColors[field(s.panel,'color_preset','signature')] || cardColors.signature);
            }
            var imageBackground = field(s.panel,'products_image_background','transparent');
            s.panel.find('.wgb-promotion-image-background-mode').val(imageBackground === 'transparent' ? 'transparent' : 'color');
            if (/^#[0-9a-f]{6}$/i.test(imageBackground)) s.panel.find('.wgb-promotion-image-background-picker').val(imageBackground);
            var vars = {'products_image_background':'image-background','products_card_color':'card','products_name_color':'name','products_border_color':'border'};
            $.each(vars, function(key, name){ $products.css('--wgb-gifts-'+name, field(s.panel,key,'#ffffff')); });
            $.each({'products_desktop_columns':'desktop','products_tablet_columns':'tablet','products_mobile_columns':'mobile','products_font_weight':'weight'}, function(key,name){ $products.css('--wgb-gifts-'+name, field(s.panel,key,2)); });
            $.each({'products_image_height':'image','products_image_radius':'image-radius','products_card_radius':'radius','products_gap':'gap','products_padding':'padding','products_border_width':'border-width','products_font_size':'font','products_section_gap':'spacing'}, function(key,name){ $products.css('--wgb-gifts-'+name, field(s.panel,key,12)+'px'); });
            $products.css('--wgb-gifts-fit', field(s.panel,'products_image_fit','contain'));
            $products.css('--wgb-gifts-shadow', rgba(field(s.panel,'products_shadow_color','#d9dbe3'), Number(field(s.panel,'products_shadow_opacity',28))/100));
            s.panel.find('.wgb-promotion-color input').each(function () { $(this).siblings('code').text($(this).val()); });
        }
        function sync() {
            var s = state();
            $manager.find('.wgb-promotion-theme-set').prop('hidden', true);
            s.set.prop('hidden', false).find('.wgb-promotion-theme-card').removeClass('is-selected').filter('[data-theme="' + s.theme + '"]').addClass('is-selected');
            $manager.find('.wgb-promotion-theme-fields').prop('hidden', true);
            var custom = s.theme !== 'classic';
            var customNotice = custom && s.type === 'notice';
            $('#wgb-settings').toggleClass('wgb-custom-notice-theme-active', customNotice);
            $manager.find('.wgb-promotion-appearance,.wgb-promotion-live-preview').prop('hidden', !custom);
            if (custom) {
                s.panel.prop('hidden', false);
                s.panel.find('[data-only-type]').each(function () { $(this).toggle($(this).data('only-type') === s.type); });
                s.panel.find('[data-progress-control]').toggle(s.type === 'progressbar' || (s.type === 'popup' && s.theme === 'progress_popup'));

            }
            $('.wgb-promotion-classic-options').toggleClass('is-hidden-for-custom', custom);
            $('.wgb-promotion-classic-button-color').toggleClass('is-hidden', custom);
            updatePreview();
        }
        $manager.on('click', '.wgb-promotion-theme-card', function (event) {
            event.preventDefault();
            var $card = $(this);
            keepControlInViewport($card, function () {
                $card.closest('.wgb-promotion-theme-set').find('.wgb-promotion-theme-value').val($card.data('theme'));
                sync();
            });
        });
        $manager.on('input change', '.wgb-promotion-image-background-picker,.wgb-promotion-image-background-mode', function () {
            var $group = $(this).closest('.wgb-promotion-image-background-controls');
            if ($(this).hasClass('wgb-promotion-image-background-picker')) $group.find('select').val('color');
            $group.find('.wgb-promotion-image-background-value').val($group.find('select').val() === 'transparent' ? 'transparent' : $group.find('input[type=color]').val());
        });
        $manager.on('input change', '.wgb-promotion-theme-fields input,.wgb-promotion-theme-fields select', function (event) {
            if (this.getAttribute('data-preview-name') && this.getAttribute('data-preview-name').endsWith('[products_card_color]') && event.originalEvent) $(this).closest('.wgb-promotion-theme-fields').find('[data-preview-name$="[products_card_color_mode]"]').val('custom');
            if ($(this).hasClass('wgb-promotion-products-enabled')) {
                if (event.type === 'change') keepControlInViewport($(this).closest('label'), updatePreview);
            } else updatePreview();
        });
        $manager.on('change', '.wgb-promotion-color-preset', function () { syncColorPalette($(this).closest('.wgb-promotion-theme-fields'), true); });
        $showProducts.on('change', sync);
        $manager.on('change', '[data-preview-name$="[max_width_unit]"],[data-preview-name$="[popup_max_width_unit]"]', function () {
            var $width = $(this).closest('label').find('input[type=number]'), value = parseInt($width.val(), 10) || 0;
            if ($(this).val() === 'percent' && value > 100) $width.val(100);
            if ($(this).val() === 'px' && value < 260) $width.val(680);
            updatePreview();
        });
        $manager.on('change', '.wgb-promotion-icon-options input[type=radio]', function () {
            var $picker = $(this).closest('.wgb-promotion-icon-options');
            $picker.find('.wgb-promotion-icon-option,.wgb-promotion-icon-custom').removeClass('is-selected');
            $(this).closest('.wgb-promotion-icon-option,.wgb-promotion-icon-custom').addClass('is-selected');
            updatePreview();
        });
        $manager.on('click', '.wgb-promotion-upload-icon', function (event) {
            event.preventDefault();
            var $button = $(this), $custom = $button.closest('.wgb-promotion-icon-custom');
            if (typeof wp === 'undefined' || !wp.media) return;
            var frame = wp.media({ title: $button.data('media-title'), button: { text: $button.data('media-button') }, library: { type: 'image' }, multiple: false });
            frame.on('select', function () {
                var attachment = frame.state().get('selection').first().toJSON();
                var url = attachment.sizes && attachment.sizes.thumbnail ? attachment.sizes.thumbnail.url : attachment.url;
                var $picker = $custom.closest('.wgb-promotion-icon-options');
                $picker.find('.wgb-promotion-icon-option,.wgb-promotion-icon-custom').removeClass('is-selected');
                $picker.find('input[type=radio]').prop('checked', false);
                $custom.addClass('is-selected').find('.wgb-promotion-custom-icon-radio').prop('checked', true);
                $custom.find('.wgb-promotion-custom-icon-id').val(attachment.id);
                $custom.find('.wgb-promotion-custom-icon-preview').attr('src', url).prop('hidden', false);
                $custom.find('.wgb-promotion-upload-placeholder').prop('hidden', true);
                $custom.find('.wgb-promotion-remove-icon').prop('hidden', false);
                updatePreview();
            });
            frame.open();
        });
        $manager.on('click', '.wgb-promotion-remove-icon', function (event) {
            event.preventDefault(); event.stopPropagation();
            var $custom = $(this).closest('.wgb-promotion-icon-custom'), $picker = $custom.closest('.wgb-promotion-icon-options');
            var $customRadio = $custom.find('.wgb-promotion-custom-icon-radio'), customWasSelected = $customRadio.is(':checked');
            $custom.find('.wgb-promotion-custom-icon-id').val('');
            $custom.find('.wgb-promotion-custom-icon-preview').attr('src', '').prop('hidden', true);
            $custom.find('.wgb-promotion-upload-placeholder').prop('hidden', false);
            $(this).prop('hidden', true);
            if (customWasSelected) {
                $custom.removeClass('is-selected');
                $customRadio.prop('checked', false);
                $picker.find('.wgb-promotion-icon-none').addClass('is-selected').find('input[type=radio]').prop('checked', true);
            }
            updatePreview();
        });
        $(document).on('input change', '#wgb-settings-promotion-progressbar-bg-color,#wgb-settings-promotion-progressbar-fill-color,#wgb-settings-promotion-progressbar-text-color', updatePreview);
        $manager.on('click', '.wgb-promotion-reset', function () {
            var s = state(), defaults = s.panel.data('defaults') || {};
            $.each(defaults, function (key, value) {
                var $inputs = s.panel.find('[data-preview-name$="[' + key + ']"]');
                var $input = $inputs.not('[type=hidden]').first();
                if ($input.is(':radio')) {
                    $inputs.filter(':radio').prop('checked', false).filter('[value="' + value + '"]').prop('checked', true);
                    $inputs.filter(':radio:checked').closest('.wgb-promotion-icon-option,.wgb-promotion-icon-custom').addClass('is-selected').siblings().removeClass('is-selected');
                } else if ($input.is(':checkbox')) {
                    $input.prop('checked', value === 'true');
                } else if (key === 'custom_icon_id') {
                    $inputs.filter('[type=hidden]').val('');
                } else {
                    $input.val(value);
                }
            });
            s.panel.find('.wgb-promotion-custom-icon-preview').attr('src', '').prop('hidden', true);
            s.panel.find('.wgb-promotion-upload-placeholder').prop('hidden', false);
            s.panel.find('.wgb-promotion-remove-icon').prop('hidden', true);
            syncColorPalette(s.panel, false);
            updatePreview();
        });
        $('.wgb-promotion-layout-input,input[data-preview-name="settings[promotion][promotion_layout]"]').on('change', function () {
            var $control = $(this).closest('label');
            keepControlInViewport($control.length ? $control : $(this), sync);
        });
        $manager.find('.wgb-promotion-theme-fields').each(function () { syncColorPalette($(this), false); });
        sync();
    });
})(jQuery);
