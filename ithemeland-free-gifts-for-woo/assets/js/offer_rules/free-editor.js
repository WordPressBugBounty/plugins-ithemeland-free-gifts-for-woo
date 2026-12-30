(function ($) {
    'use strict';
    var words = window.WGB_OFFER_EDITOR || {};
    function label(key) { return words[key] || key; }
    function value(card, key, fallback) {
        var fields = card.find('[data-preview-name$="[product_badge][' + key + ']"]');
        var field = fields.filter(':radio,:checkbox').length ? fields.filter(':checked') : fields;
        return field.length && field.val() !== '' ? String(field.val()) : (fallback || '');
    }
    function render(card) {
        var badge = card.find('.wgb-editor-product .wgb-product-badge');
        if (!badge.length) return;
        var style = value(card, 'style', 'classic'), position = value(card, 'position', 'left');
        badge.attr('class', 'wgb-product-badge wgb-product-badge--style-' + style + ' wgb-product-badge--position-' + position + ' wgb-product-badge--icon-position-' + value(card, 'icon_position', 'left') + ' wgb-product-badge--text-align-' + value(card, 'text_align', 'center'));
        badge[0].style.cssText = '';
        var css = badge[0].style;
        ['bg_color','text_color','icon_gap'].forEach(function (key, i) {
            css.setProperty('--wgb-product-badge-' + ['bg','color','icon-gap'][i], value(card, key, ['#e83e8c','#ffffff','5'][i]) + (i === 2 ? 'px' : ''));
        });
        ['top','right','bottom','left'].forEach(function (side) { css.setProperty('--wgb-product-badge-margin-' + side, value(card, 'margin_' + side, '0') + 'px'); });
        var families = {inherit:'inherit',system:'system-ui, sans-serif',arial:'Arial, sans-serif',helvetica:'Helvetica, Arial, sans-serif',verdana:'Verdana, sans-serif',tahoma:'Tahoma, sans-serif',georgia:'Georgia, serif',times:'"Times New Roman", serif'};
        css.fontFamily = families[value(card, 'font_family', 'inherit')] || 'inherit';
        css.fontSize = value(card, 'font_size', '12') + 'px';
        css.fontWeight = value(card, 'font_weight', '600');
        css.lineHeight = value(card, 'line_height', '1.5');
        css.letterSpacing = value(card, 'letter_spacing', '0') + 'px';
        css.textTransform = value(card, 'text_transform', 'none');
        var shadows = {none:'none',soft:'0 2px 4px rgba(0,0,0,.10)',medium:'0 4px 12px rgba(0,0,0,.16)',strong:'0 8px 24px rgba(0,0,0,.24)'};
        css.setProperty('--wgb-product-badge-box-shadow', shadows[value(card, 'box_shadow', 'none')]);
        var border = value(card, 'border_style', 'default');
        if (border !== 'default') {
            badge.addClass('wgb-product-badge--custom-border');
            css.setProperty('--wgb-product-badge-border', border === 'none' ? 'none' : value(card, 'border_width', '1') + 'px ' + border + ' ' + value(card, 'border_color', '#e83e8c'));
        }
        css.cssText += ';' + value(card, 'custom_css');
        badge.find('.wgb-product-badge__text').text(value(card, 'text'));
        var icon = value(card, 'icon', 'none'), src = '';
        if (icon === 'custom') src = card.find('.wgb-custom-icon-preview').attr('src') || '';
        else if (/^(?:[1-9]|1[0-2])$/.test(icon)) src = words.images + 'gift_icons/' + icon + '.png';
        var img = badge.find('.wgb-product-badge__icon');
        if (src) img.attr('src', src).show(); else img.removeAttr('src').hide();
        card.find('.wgb-editor-current').text(card.find('.wgb-component-color-preset option:selected').text() + ' · ' + card.find('.wgb-product-badge-style-option input:checked').closest('label').find('.wgb-product-badge-style-name').text());
    }
    function refreshRule(rule) {
        rule.find('[data-preview-name]').each(function(){this.setAttribute('data-preview-name',this.getAttribute('data-preview-name').replace(/^rule\[[^\]]+\]/,'rule['+rule.attr('data-id')+']'));});
        // A duplicated rule has no copied palette event bindings.
        rule.find('.wgb-component-color-preset').removeData('palette-grid');
        rule.find('.wgb-product-badge-icon-none').removeAttr('for').find('input').removeAttr('id');
        $(document).trigger('wgb:palette-options-ready');
        render(rule.find('.wgb-product-badge-card'));
    }
    $(function () {
        var form = document.getElementById('wgb-offer-rules-form');
        var saveBar = form && form.querySelector('.wgb-offer-save-bar');
        if (saveBar) {
            var saveAnchor = saveBar.parentNode;
            var pending = false;
            function placeSaveBar() {
                pending = false;
                saveAnchor.style.height = saveBar.offsetHeight + 'px';
                var original = saveAnchor.getBoundingClientRect();
                var fixed = original.bottom > window.innerHeight || original.top < 0;
                var content = document.getElementById('wpcontent');
                var bounds = (content || form).getBoundingClientRect();
                var viewportWidth = document.documentElement.clientWidth;
                var left = Math.max(0, bounds.left);
                var right = content ? Math.min(viewportWidth, bounds.right) : bounds.right;
                saveBar.classList.toggle('is-fixed', fixed);
                saveBar.style.left = fixed ? left + 'px' : '';
                saveBar.style.width = fixed ? Math.max(0, right - left) + 'px' : '';
            }
            function queueSaveBar() {
                if (!pending) { pending = true; window.requestAnimationFrame(placeSaveBar); }
            }
            placeSaveBar();
            window.addEventListener('resize', queueSaveBar);
            window.addEventListener('scroll', queueSaveBar, {passive:true,capture:true});
            if (window.ResizeObserver) {
                var saveObserver = new ResizeObserver(queueSaveBar);
                saveObserver.observe(form);
                var wpContent = document.getElementById('wpcontent');
                if (wpContent) saveObserver.observe(wpContent);
            }
        }
        var container = document.getElementById('wgb-offer-rules');
        if (!container) return;
        
        // Observe only direct rule insertions: no work during preview updates or typing.
        new MutationObserver(function (records) {
            records.forEach(function (record) { Array.from(record.addedNodes).forEach(function (node) {
                if (node.nodeType === 1 && node.matches('.wgb-offer-rule-item')) refreshRule($(node));
            }); });
        }).observe(container, {childList:true});
    });
    $(document).on('click', '.wgb-badge-preview-devices button', function () {
        var button = $(this), preview = button.closest('.wgb-editor-preview');
        preview.attr('data-badge-device', button.attr('data-badge-device'));
        preview.find('.wgb-badge-preview-devices button').attr('aria-pressed', 'false');
        button.attr('aria-pressed', 'true');
    });
    $(document).on('click', '.wgb-editor-reset', function () {
        var card = $(this).closest('.wgb-product-badge-card');
        var defaults = {text:label('Free Gift Available'),position:'left',icon_position:'left',icon:'none',custom_icon_id:'0',color_preset:'custom',bg_color:'#e83e8c',text_color:'#ffffff',text_align:'center',style:'classic',font_family:'inherit',font_size:'12',font_weight:'600',line_height:'1.5',letter_spacing:'0',text_transform:'none',border_style:'default',border_width:'1',border_color:'#e83e8c',box_shadow:'none',icon_gap:'5',margin_top:'0',margin_right:'0',margin_bottom:'0',margin_left:'0',css_class:'',custom_css:''};
        Object.keys(defaults).forEach(function (key) {
            var fields = card.find('[data-preview-name$="[product_badge][' + key + ']"]');
            if (fields.is(':radio')) fields.each(function () { $(this).prop('checked', this.value === defaults[key]); });
            else fields.val(defaults[key]);
        });
        card.find('.wgb-product-badge-style-option,.wgb-product-badge-icon-item,.wgb-offer-rule-text-align-button,.wgb-custom-icon-option').each(function () { $(this).toggleClass('active', !!$(this).find(':radio:checked').length); });
        card.find('.wgb-remove-custom-icon').trigger('click');
        card.find('.wgb-component-color-preset,.wgb-product-badge-position-field select,.wgb-product-badge-style-option input:checked').trigger('change');
        card.find('.wgb-product-badge-style-option input:checked').closest('label').trigger('click');
        render(card);
    }).on('input change', '.wgb-product-badge-card :input', function (event) {
        var card = $(this).closest('.wgb-product-badge-card'); render(card);
        // Media Library updates the image URL after its hidden attachment field.
        if (event.type === 'change') setTimeout(function () { render(card); }, 0);
    })
        .on('click', '.wgb-product-badge-card label,.wgb-product-badge-card .wgb-offer-rule-text-align-button', function () {
            var card = $(this).closest('.wgb-product-badge-card'); setTimeout(function () { render(card); }, 0);
        });
})(jQuery);

jQuery(function($){
    function updateProductBadgeColorFields(card, style) {
        let colorOnly = style === 'minimal' || style === 'outline';
        let colorLabel = card.find('.wgb-product-badge-background-color-label');

        card.attr('data-badge-style', style).toggleClass('wgb-product-badge-color-only', colorOnly);
        colorLabel.text(colorOnly ? colorLabel.data('color-label') : colorLabel.data('background-label'));
    }

    function updateProductBadgeVisibility(card) {
        let enabled = card.find('.wgb-product-badge-toggle input[type="checkbox"]').is(':checked');
        card.toggleClass('wgb-product-badge-enabled', enabled);
        card.find('.wgb-product-badge-options').prop('hidden', !enabled);
    }

    $('.wgb-product-badge-card').each(function () {
        let card = $(this);
        let selectedStyle = card.find('.wgb-product-badge-style-option input[type="radio"]:checked').val() || 'classic';
        updateProductBadgeColorFields(card, selectedStyle);
        updateProductBadgeVisibility(card);
    });

    $(document).on('change', '.wgb-product-badge-toggle input[type="checkbox"]', function () {
        updateProductBadgeVisibility($(this).closest('.wgb-product-badge-card'));
    });

    $(document).on("click", ".wgb-product-badge-icon-item", function () {
        $(this).closest('.wgb-product-badge-icon-picker').find('.wgb-product-badge-icon-item, .wgb-custom-icon-option').removeClass('active').find('input[type="radio"]').prop('checked', false).removeAttr('checked');
        $(this).addClass('active').find('input').prop('checked', true).attr('checked', 'checked');
    });

    $(document).on("click", ".wgb-product-badge-style-option", function () {
        let option = $(this);
        let styleGrid = option.closest('.wgb-product-badge-style-grid');
        let styleInput = option.find('input[type="radio"]');

        styleGrid.find('.wgb-product-badge-style-option').removeClass('active').find('input[type="radio"]').prop('checked', false).removeAttr('checked');
        option.addClass('active');
        styleInput.prop('checked', true).attr('checked', 'checked');
        updateProductBadgeColorFields(option.closest('.wgb-product-badge-card'), styleInput.val());
    });

    $(document).on("change", ".wgb-product-badge-position-field select", function () {
        $(this).closest('.wgb-product-badge-card').find('.wgb-product-badge-style-grid').attr('data-position', $(this).val());
    });

    $(document).on("click", ".wgb-upload-icon-button", function (event) {
        event.preventDefault();
        event.stopPropagation();

        let uploadButton = $(this);
        let customOption = uploadButton.closest('.wgb-custom-icon-option');
        let picker = customOption.closest('.wgb-offer-icon-picker, .wgb-product-badge-icon-picker');
        let mediaFrame = wp.media({
            title: uploadButton.data('media-title'),
            button: {
                text: uploadButton.data('media-button'),
            },
            library: {
                type: 'image',
            },
            multiple: false,
        });

        mediaFrame.on('select', function () {
            let attachment = mediaFrame.state().get('selection').first().toJSON();
            let previewUrl = attachment.url;

            if (attachment.sizes && attachment.sizes.thumbnail && attachment.sizes.thumbnail.url) {
                previewUrl = attachment.sizes.thumbnail.url;
            }

            picker.find('.wgb-offer-rule-item-icon-item, .wgb-product-badge-icon-item, .wgb-custom-icon-option')
                .removeClass('active')
                .find('input[type="radio"]')
                .prop('checked', false)
                .removeAttr('checked');

            customOption.addClass('active');
            customOption.find('.wgb-custom-icon-radio').prop('checked', true).attr('checked', 'checked');
            customOption.find('.wgb-custom-icon-id').val(attachment.id).trigger('change');
            customOption.find('.wgb-custom-icon-preview').attr('src', previewUrl).removeClass('is-hidden');
            customOption.find('.wgb-custom-icon-placeholder').addClass('is-hidden');
            customOption.find('.wgb-remove-custom-icon').removeClass('is-hidden');
        });

        mediaFrame.open();
    });

    $(document).on("click", ".wgb-remove-custom-icon", function (event) {
        event.preventDefault();
        event.stopPropagation();

        let customOption = $(this).closest('.wgb-custom-icon-option');
        let picker = customOption.closest('.wgb-offer-icon-picker, .wgb-product-badge-icon-picker');
        let noneOption = picker.find('.wgb-offer-rule-item-icon-none, .wgb-product-badge-icon-none').first();
        let customRadio = customOption.find('.wgb-custom-icon-radio');
        let customWasSelected = customRadio.is(':checked');

        customOption.find('.wgb-custom-icon-id').val('').trigger('change');
        customOption.find('.wgb-custom-icon-preview').attr('src', '').addClass('is-hidden');
        customOption.find('.wgb-custom-icon-placeholder').removeClass('is-hidden');
        $(this).addClass('is-hidden');

        if (customWasSelected) {
            customOption.removeClass('active');
            customRadio.prop('checked', false).removeAttr('checked');
            noneOption.addClass('active').find('input[type="radio"]').prop('checked', true).attr('checked', 'checked');
        }
    });

    $(document).on('click','.wgb-product-badge-card .wgb-offer-rule-text-align-button',function(){var group=$(this).closest('.wgb-offer-align-control');group.find('input').prop('checked',false);group.find('button').removeClass('active');$(this).addClass('active').find('input').prop('checked',true);});

});
