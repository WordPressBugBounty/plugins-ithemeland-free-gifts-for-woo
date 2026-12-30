(function ($) {
    'use strict';
    $(function () {
        var $select = $('#wgb-settings-layout-popup'), $root = $('.wgb-popup-layout-themes'), $appearance = $root.find('.wgb-popup-layout-appearance'), $classicColors = $root.find('.wgb-popup-classic-button-colors');
        var custom = ['carousel_new_1', 'grid_new_1', 'list_new_1'];
        var colorPalettes = {
            ocean:{overlay_color:'#081f33',modal_background:'#f7fbff',card_background:'#ffffff',text_color:'#102a43',muted_color:'#627d98',accent_color:'#1687d9',soft_color:'#dff2ff',border_color:'#d4e6f2',free_text_color:'#ffffff',button_background:'#1687d9',button_text_color:'#ffffff',button_border_color:'#1687d9',disabled_background:'#e8eef2',disabled_text_color:'#829ab1',shadow_color:'#163a5f',carousel_nav_hover_background:'#1687d9',carousel_nav_hover_icon_color:'#ffffff'},
            emerald:{overlay_color:'#0d281d',modal_background:'#f7fcf9',card_background:'#ffffff',text_color:'#12372a',muted_color:'#61776d',accent_color:'#18a66a',soft_color:'#dcf7e9',border_color:'#d4e9dd',free_text_color:'#ffffff',button_background:'#18a66a',button_text_color:'#ffffff',button_border_color:'#18a66a',disabled_background:'#e7eee9',disabled_text_color:'#84948b',shadow_color:'#164c36',carousel_nav_hover_background:'#18a66a',carousel_nav_hover_icon_color:'#ffffff'},
            sunset:{overlay_color:'#301611',modal_background:'#fff9f6',card_background:'#ffffff',text_color:'#3b1f1a',muted_color:'#8a6a62',accent_color:'#f06449',soft_color:'#ffebe5',border_color:'#f1d9d1',free_text_color:'#ffffff',button_background:'#f06449',button_text_color:'#ffffff',button_border_color:'#f06449',disabled_background:'#f2e9e6',disabled_text_color:'#9b8984',shadow_color:'#73372b',carousel_nav_hover_background:'#f06449',carousel_nav_hover_icon_color:'#ffffff'},
            midnight:{overlay_color:'#05050a',modal_background:'#171724',card_background:'#232334',text_color:'#f7f4ff',muted_color:'#aaa5bd',accent_color:'#e8b84a',soft_color:'#3d3420',border_color:'#3b3b50',free_text_color:'#211a0d',button_background:'#e8b84a',button_text_color:'#211a0d',button_border_color:'#e8b84a',disabled_background:'#323243',disabled_text_color:'#77778c',shadow_color:'#000000',carousel_nav_hover_background:'#e8b84a',carousel_nav_hover_icon_color:'#211a0d'}
        };
    $('.wgb-popup-color-preset').each(function(){ $(this).data('palette-options', $.extend({signature:$(this).closest('.wgb-popup-theme-settings').data('defaults') || {}}, colorPalettes)); });
    $(document).trigger('wgb:palette-options-ready');

        if (!$select.length || !$root.length) return;
        function value($panel, key, fallback) { var $field = $panel.find('[data-preview-name$="[' + key + ']"]:not([type=hidden])').first(); return $field.length ? $field.val() : fallback; }
        function rgba(hex, opacity) { hex = (hex || '#000000').replace('#', ''); return hex.length === 6 ? 'rgba(' + parseInt(hex.substr(0, 2), 16) + ',' + parseInt(hex.substr(2, 2), 16) + ',' + parseInt(hex.substr(4, 2), 16) + ',' + opacity + ')' : 'rgba(0,0,0,' + opacity + ')'; }
        function automaticModalWidth($panel, layout, columns) {
            var cardWidth = parseInt($panel.attr('data-auto-card-width'), 10) || (layout === 'grid_new_1' ? 220 : 200);
            var extra = parseInt($panel.attr('data-auto-width-extra'), 10) || 0;
            var padding = Math.max(8, Math.min(80, parseInt(value($panel, 'content_padding', 38), 10) || 38));
            var gap = Math.max(0, Math.min(60, parseInt(value($panel, 'item_gap', 12), 10) || 0));
            columns = layout === 'list_new_1' ? 1 : Math.max(1, columns);
            return Math.max(320, Math.min(1400, (cardWidth * columns) + (gap * Math.max(0, columns - 1)) + (padding * 2) + extra));
        }
        function syncColorPalette($panel, apply) { var preset=$panel.find('.wgb-popup-color-preset').val()||'signature';$panel.find('.wgb-color-fields').prop('hidden',preset!=='custom');if(!apply||preset==='custom')return;var colors=preset==='signature'?($panel.data('defaults')||{}):(colorPalettes[preset]||{});$.each(colors,function(key,color){if(!/^#[0-9a-f]{6}$/i.test(String(color)))return;var $input=$panel.find('.wgb-color-fields [data-preview-name$="['+key+']"]');if($input.length)$input.val(color);});update($panel); }
        function iconUrl($panel) {
            var choice = $panel.find('[data-preview-name$="[icon]"]:checked').val() || '1';
            if (/^(?:[1-9]|1[0-2])$/.test(choice)) return $root.data('icon-base') + choice + '.png';
            if (choice === 'custom') return $panel.find('.wgb-popup-custom-icon-preview').attr('src') || '';
            return '';
        }
        function update($panel) {
            var layout = $panel.data('popup-theme'), $preview = $panel.find('.wgb-popup-theme-preview'), $overlay = $preview.find('.wgb-popup-preview__overlay'), $modal = $preview.find('.wgb-popup-preview__modal');
            var columns = parseInt(value($panel, 'desktop_columns', 3), 10) || 3, button = value($panel, 'button_style', 'filled'), showDescription = $panel.find('[data-preview-name$="[show_description]"]:checkbox').is(':checked');
            var selectedIconUrl = iconUrl($panel), iconSize = parseInt(value($panel, 'icon_size', 34), 10) || 34, iconContainerSize = parseInt(value($panel, 'icon_container_size', 72), 10) || 72;
            $overlay.css('background', rgba(value($panel, 'overlay_color', '#000000'), parseInt(value($panel, 'overlay_opacity', 40), 10) / 100));
            $modal.css({ width: automaticModalWidth($panel, layout, columns) + 'px', maxWidth: '100%', maxHeight: 'none', height: 'auto', padding: value($panel, 'content_padding', 38) + 'px', borderRadius: value($panel, 'modal_radius', 14) + 'px', background: value($panel, 'modal_background', '#fff'), color: value($panel, 'text_color', '#151515'), borderColor: value($panel, 'border_color', '#e9e7eb'), boxShadow: '0 18px 55px ' + rgba(value($panel, 'shadow_color', '#000'), parseInt(value($panel, 'shadow_opacity', 12), 10) / 100) });
            var headingColor = value($panel, 'color_preset', 'signature') === 'midnight' ? value($panel, 'accent_color', '#e8b84a') : value($panel, 'text_color', '#151515');
            $modal.find('h3').text(value($panel, 'heading_text', '')).css({ fontSize: value($panel, 'heading_size', 25) + 'px', color: headingColor });
            $modal.children('p').text(value($panel, 'description_text', '')).css({ fontSize: value($panel, 'description_size', 12) + 'px', color: value($panel, 'muted_color', '#777') });
            $modal.children('a').text(value($panel, 'no_thanks_text', '')).css('color', value($panel, 'muted_color', '#777'));
            $modal.find('.wgb-popup-preview__orb').prop('hidden', !selectedIconUrl).css({ width: iconContainerSize + 'px', height: iconContainerSize + 'px', top: (-iconContainerSize / 2) + 'px', background: value($panel, 'soft_color', '#e9f8f3') }).find('img').attr('src', selectedIconUrl).css({ width: iconSize + 'px', height: iconSize + 'px' });
            $preview.css({ '--wgb-popup-preview-accent': value($panel, 'accent_color', '#12ad72'), '--wgb-popup-preview-border': value($panel, 'border_color', '#e9e7eb'), '--wgb-popup-preview-nav-hover': value($panel, 'carousel_nav_hover_background', '#12ad72'), '--wgb-popup-preview-nav-hover-text': value($panel, 'carousel_nav_hover_icon_color', '#ffffff') });
            $preview.find('.wgb-popup-preview__items').css({ gridTemplateColumns: layout === 'list_new_1' ? '1fr' : 'repeat(' + columns + ',minmax(0,1fr))', gap: value($panel, 'item_gap', 12) + 'px' });
            // A compact sample keeps the complete popup visible in the fitted scene.
            var visibleItems = layout === 'list_new_1' ? 2 : columns;
            $preview.find('.wgb-popup-preview__items article').each(function (index) { $(this).prop('hidden', index >= visibleItems); });
            $preview.removeClass('is-hover-none is-hover-lift is-hover-shadow').addClass('is-hover-' + value($panel, 'hover_effect', 'lift')).css('--wgb-popup-preview-shadow', rgba(value($panel, 'shadow_color', '#000'), parseInt(value($panel, 'shadow_opacity', 12), 10) / 100));
            $preview.find('article').css({ background: value($panel, 'card_background', '#fff'), borderColor: value($panel, 'border_color', '#e9e7eb'), borderRadius: value($panel, 'card_radius', 12) + 'px' });
            $preview.find('.wgb-popup-preview__image').css('border-radius', value($panel, 'image_radius', 10) + 'px');
            $preview.find('article b').css({ fontSize: value($panel, 'title_size', 16) + 'px', color: value($panel, 'text_color', '#151515') });
            $preview.find('article p').toggle(showDescription).css({ fontSize: value($panel, 'description_size', 12) + 'px', color: value($panel, 'muted_color', '#777') });
            $preview.find('article small').css('font-size', value($panel, 'price_size', 12) + 'px');
            $preview.find('ins').css({ background: value($panel, 'accent_color', '#12ad72'), color: value($panel, 'free_text_color', '#fff') });
            $preview.find('em').css(button === 'outline' ? { background: 'transparent', color: value($panel, 'button_border_color', '#12ad72'), borderColor: value($panel, 'button_border_color', '#12ad72') } : { background: value($panel, 'button_background', '#12ad72'), color: value($panel, 'button_text_color', '#fff'), borderColor: value($panel, 'button_border_color', '#12ad72') });
            $preview.find('.wgb-popup-preview-item--disabled em').css({ background: value($panel, 'disabled_background', '#e5e7eb'), color: value($panel, 'disabled_text_color', '#8a9099'), borderColor: value($panel, 'disabled_background', '#e5e7eb') });
            var entrance = value($panel, 'entrance_animation', 'scale');
            $preview.removeClass('wgb-popup-preview-animation--none wgb-popup-preview-animation--fade wgb-popup-preview-animation--scale wgb-popup-preview-animation--slide-up');
            if ($modal[0]) { void $modal[0].offsetWidth; }
            $preview.addClass('wgb-popup-preview-animation--' + entrance);
            $panel.find('.wgb-popup-color input').each(function () { $(this).siblings('code').text($(this).val()); });
        }
        function sync() {
            var layout = $select.val(), isCustom = custom.indexOf(layout) !== -1;
            $root.find('.wgb-popup-layout-card').removeClass('is-selected').filter('[data-layout="' + layout + '"]').addClass('is-selected');
            $appearance.prop('hidden', !isCustom); $classicColors.prop('hidden', isCustom); $root.find('.wgb-popup-theme-settings').prop('hidden', true);
            if (isCustom) { var $panel = $root.find('[data-popup-theme="' + layout + '"]'); $panel.prop('hidden', false); update($panel); }
        }
        $root.on('click', '.wgb-popup-layout-card', function () { $select.val($(this).data('layout')).trigger('change'); });
        $root.on('input change', '.wgb-popup-theme-settings input,.wgb-popup-theme-settings select', function () { update($(this).closest('.wgb-popup-theme-settings')); });
        $root.on('change', '.wgb-popup-color-preset', function () { syncColorPalette($(this).closest('.wgb-popup-theme-settings'), true); });
        $root.on('input change', '.wgb-popup-classic-button-colors input[type=color]', function () { $(this).siblings('code').text($(this).val()); });
        $root.on('change', '.wgb-popup-icon-options input[type=radio]', function () { var $options = $(this).closest('.wgb-popup-icon-options'); $options.find('.wgb-popup-icon-option,.wgb-popup-icon-custom').removeClass('is-selected'); $(this).closest('.wgb-popup-icon-option,.wgb-popup-icon-custom').addClass('is-selected'); });
        $root.on('click', '.wgb-popup-upload-icon', function (event) {
            event.preventDefault(); var $button = $(this), $custom = $button.closest('.wgb-popup-icon-custom'); if (typeof wp === 'undefined' || !wp.media) return;
            var frame = wp.media({ title: $button.data('media-title'), button: { text: $button.data('media-button') }, library: { type: 'image' }, multiple: false });
            frame.on('select', function () {
                var attachment = frame.state().get('selection').first().toJSON(), url = attachment.sizes && attachment.sizes.thumbnail ? attachment.sizes.thumbnail.url : attachment.url, $options = $custom.closest('.wgb-popup-icon-options');
                $options.find('.wgb-popup-icon-option,.wgb-popup-icon-custom').removeClass('is-selected'); $options.find('input[type=radio]').prop('checked', false); $custom.addClass('is-selected').find('.wgb-popup-custom-icon-radio').prop('checked', true);
                $custom.find('.wgb-popup-custom-icon-id').val(attachment.id); $custom.find('.wgb-popup-custom-icon-preview').attr('src', url).prop('hidden', false); $custom.find('.wgb-popup-upload-placeholder').prop('hidden', true); $custom.find('.wgb-popup-remove-icon').prop('hidden', false); update($custom.closest('.wgb-popup-theme-settings'));
            }); frame.open();
        });
        $root.on('click', '.wgb-popup-remove-icon', function (event) {
            event.preventDefault(); event.stopPropagation(); var $custom = $(this).closest('.wgb-popup-icon-custom'), $options = $custom.closest('.wgb-popup-icon-options');
            var $customRadio = $custom.find('.wgb-popup-custom-icon-radio'), customWasSelected = $customRadio.is(':checked');
            $custom.find('.wgb-popup-custom-icon-id').val(''); $custom.find('.wgb-popup-custom-icon-preview').attr('src', '').prop('hidden', true); $custom.find('.wgb-popup-upload-placeholder').prop('hidden', false); $(this).prop('hidden', true);
            if (customWasSelected) { $custom.removeClass('is-selected'); $customRadio.prop('checked', false); $options.find('.wgb-popup-icon-none').addClass('is-selected').find('input[type=radio]').prop('checked', true); }
            update($custom.closest('.wgb-popup-theme-settings'));
        });
        $root.on('click', '.wgb-popup-layout-reset', function () {
            var $panel = $root.find('.wgb-popup-theme-settings:not([hidden])'), defaults = $panel.data('defaults') || {};
            $.each(defaults, function (key, val) {
                var $fields = $panel.find('[data-preview-name$="[' + key + ']"]'), $field = $fields.not('[type=hidden]').first();
                if ($field.is(':radio')) { $fields.filter(':radio').prop('checked', false).filter('[value="' + val + '"]').prop('checked', true); $panel.find('.wgb-popup-icon-option,.wgb-popup-icon-custom').removeClass('is-selected'); $fields.filter(':radio:checked').closest('.wgb-popup-icon-option,.wgb-popup-icon-custom').addClass('is-selected'); }
                else if ($field.is(':checkbox')) $field.prop('checked', val === 'true'); else if (key === 'custom_icon_id') $fields.filter('[type=hidden]').val(''); else $field.val(val);
            });
            $panel.find('.wgb-popup-custom-icon-preview').attr('src', '').prop('hidden', true); $panel.find('.wgb-popup-upload-placeholder').prop('hidden', false); $panel.find('.wgb-popup-remove-icon').prop('hidden', true); syncColorPalette($panel, false); update($panel);
        });
        $root.find('.wgb-popup-theme-settings').each(function(){syncColorPalette($(this),false);});
        $select.on('change', sync); sync();
    });
})(jQuery);
