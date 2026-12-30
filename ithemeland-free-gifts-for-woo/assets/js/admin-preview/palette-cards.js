(function ($) {
    'use strict';
    var selector = '.wgb-gift-color-preset,.wgb-popup-color-preset,.wgb-promotion-color-preset,.wgb-notice-color-preset,.wgb-floating-color-preset,.wgb-component-color-preset';
    var words = window.WGB_PALETTE_CARDS || {};
    var componentPalettes = {
        signature: {"bg_color":"#eee7ff","text_color":"#302044","border_color":"#d8c7fc"},
        ocean: {bg_color:'#e7f6ff',text_color:'#102a43',border_color:'#b9e2fa'},
        emerald: {bg_color:'#e4f8ed',text_color:'#12372a',border_color:'#a6dfc6'},
        sunset: {bg_color:'#fff0e7',text_color:'#3b1f1a',border_color:'#f6cfb5'},
        midnight: {bg_color:'#171724',text_color:'#f7f4ff',border_color:'#e8b84a'}
    };
    // Badge presets retain their original hue, with stronger color on product photos.
    // Other component palettes and already saved custom colors remain unchanged.
    var badgePalettes = {
        signature: {bg_color:'#c8afff',text_color:'#302044',border_color:'#a782ec'},
        ocean: {bg_color:'#a4d8fa',text_color:'#102a43',border_color:'#64b7ed'},
        emerald: {bg_color:'#9bdfbd',text_color:'#12372a',border_color:'#60c592'},
        sunset: {bg_color:'#ffc3a6',text_color:'#3b1f1a',border_color:'#f29b77'},
        midnight: {bg_color:'#10101d',text_color:'#f7f4ff',border_color:'#d6a326'}
    };
    function text(key, fallback) { return words[key] || fallback; }
    function escape(value) { return $('<span>').text(value).html(); }
    function context($select) {
        if ($select.is('.wgb-component-color-preset')) return $select.data('component');
        if ($select.is('.wgb-notice-color-preset')) return 'notice';
        if ($select.is('.wgb-popup-color-preset')) return 'popup';
        if ($select.is('.wgb-floating-color-preset')) return $select.data('palette-scope') === 'panel' ? 'panel' : 'floating';
        if ($select.is('.wgb-promotion-color-preset')) {
            var type = $select.closest('[data-promotion-type]').data('promotion-type');
            return type === 'progressbar' ? 'progress' : (type === 'popup' ? 'promotion-popup' : 'promotion');
        }
        var layout = String($select.closest('[data-theme-settings]').data('theme-settings') || '');
        return layout === 'gift-table' ? 'table' : (layout === 'horizontal-gift-selector' ? 'horizontal' : 'gift');
    }
    function panel($select) {
        return $select.closest('.wgb-cart-theme-settings,.wgb-popup-theme-settings,.wgb-promotion-theme-fields,.wgb-notice-appearance,.wgb-offer-appearance-card');
    }
    function maps($select) {
        return $select.is('.wgb-component-color-preset') ? (context($select) === 'badge' ? badgePalettes : componentPalettes) : ($select.data('palette-options') || $select.data('palettes') || {});
    }
    function colors(values, type) {
        var prefix = type === 'floating' ? 'floating_gift_widget_' : 'floating_gift_panel_';
        function first(keys, fallback) { for(var i=0;i<keys.length;i++) if(/^#[0-9a-f]{6}$/i.test(String(values[keys[i]] || '')))return values[keys[i]];return fallback; }
        return {
            accent:first(['accent_color',prefix+'accent_color',prefix+'background_color','link_color','border_color'],'#7546ef'),
            background:first(['container_background','modal_background','background_color','background','bg_color',prefix+'background_color'],'#f1eaff'),
            surface:first(['item_background','card_background','background_color',prefix+'background_color'],'#ffffff'),
            ink:first(['text_color',prefix+'title_color',prefix+'icon_color'],'#28203c'),
            border:first(['border_color',prefix+'border_color','background_color_2'],'#d8c7fc'),
            button:first(['button_background',prefix+'button_background_color','accent_color','link_color','bg_color'],'#7546ef'),
            buttonText:first(['button_text_color',prefix+'button_text_color','text_color'],'#ffffff'),
            widgetEnd:first(['floating_gift_widget_background_color_2','floating_gift_widget_background_color'],'#5129d6'),
            widgetIcon:first(['floating_gift_widget_icon_color'],'#ffffff'),
            badge:first(['floating_gift_widget_badge_background_color'],'#ff0080'),
            badgeText:first(['floating_gift_widget_badge_text_color'],'#ffffff'),
            promoIcon:first(['icon_color','accent_color'],'#7546ef'),
            panelMuted:first(['floating_gift_panel_text_color'],'#81738f'),
            panelSeparator:first(['floating_gift_panel_separator_color'],'#eee7ff'),
            panelButtonBorder:first(['floating_gift_panel_button_border_color'],'#6842ff'),
            widgetAngle:(isFinite(parseFloat(values.floating_gift_widget_gradient_angle)) ? parseFloat(values.floating_gift_widget_gradient_angle) : 145) + 'deg'
        };
    }
    function paint($select) {
        var $grid=$select.data('palette-grid');if(!$grid)return;
        var type=context($select),paletteMaps=maps($select);
        $grid.find('.wgb-palette-card').each(function(){
            var $card=$(this),value=$card.attr('data-palette'),selected=$select.val()===value;
            $card.toggleClass('is-selected',selected).attr({'aria-checked':String(selected),tabindex:selected?'0':'-1'});
            if(value==='custom')return;
            var c=colors(paletteMaps[value] || {},type);
            ['accent','background','surface','ink','border','button','buttonText','widgetEnd','widgetIcon','badge','badgeText','widgetAngle','promoIcon','panelMuted','panelSeparator','panelButtonBorder'].forEach(function(key){$card[0].style.setProperty('--wgb-pc-'+key,c[key]);});
        });
        if(!$grid.find('[aria-checked="true"]').length)$grid.children().first().attr('tabindex','0');
    }
    function init() {
        $(selector).each(function () {
            var $select = $(this), $grid = $select.next('.wgb-palette-grid');
            if (!$grid.length) return;
            if ($select.data('palette-grid')) { paint($select); return; }
            $select.data('palette-grid', $grid);
            $grid.off('.wgbPaletteCards').on('click.wgbPaletteCards', '.wgb-palette-card', function () {
                $select.val($(this).attr('data-palette')).trigger('change'); paint($select);
            }).on('keydown.wgbPaletteCards', '.wgb-palette-card', function (event) {
                var keys = ['ArrowRight','ArrowLeft','ArrowUp','ArrowDown','Home','End'];
                if (keys.indexOf(event.key) < 0) return;
                event.preventDefault();
                var $cards = $grid.children(), index = $cards.index(this), rtl = $grid.css('direction') === 'rtl';
                if (event.key === 'Home') index = 0;
                else if (event.key === 'End') index = $cards.length - 1;
                else index = (index + ((event.key === 'ArrowRight' ? !rtl : event.key === 'ArrowLeft' ? rtl : event.key === 'ArrowDown') ? 1 : -1) + $cards.length) % $cards.length;
                $cards.eq(index).trigger('click').trigger('focus');
            });
            $select.off('change.wgbPaletteCards').on('change.wgbPaletteCards', function () { paint($select); });
            paint($select);
        });
    }
    $(document).on('change','.wgb-component-color-preset',function(){
        var $select=$(this),preset=$select.val();if(preset==='custom')return;
        var $panel=panel($select);$.each(maps($select)[preset] || {},function(key,color){$panel.find('[data-preview-name$="['+key+']"]').val(color).trigger('input').trigger('change');});
    });
    // Manually changing a component color is a custom design, never a preset.
    $(document).on('input','[data-preview-name$="[bg_color]"],[data-preview-name$="[text_color]"],[data-preview-name$="[border_color]"]',function(event){
        if(!event.originalEvent)return;
        var $select=$(this).closest('.wgb-offer-appearance-card').find('.wgb-component-color-preset');$select.val('custom').trigger('change');
    });
    $(function(){
        window.setTimeout(init,0);
        $(document).on('wgb:palette-options-ready',init);
        $(document).on('click','[class*="reset"]',function(){window.setTimeout(init,0);});
        var queued=false;
        new MutationObserver(function(records){
            var found=records.some(function(record){return Array.prototype.some.call(record.addedNodes,function(node){return node.nodeType===1 && ($(node).is(selector)||$(node).find(selector).length);});});
            if(found&&!queued){queued=true;window.setTimeout(function(){queued=false;init();},0);}
        }).observe(document.body,{childList:true,subtree:true});
    });
})(jQuery);
