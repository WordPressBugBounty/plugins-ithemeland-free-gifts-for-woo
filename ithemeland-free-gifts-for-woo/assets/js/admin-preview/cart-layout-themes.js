jQuery(function($){
    "use strict";
    var customLayouts=["modern-card-grid","horizontal-gift-selector","gift-table"];
    var $select=$("#wgb-settings-layout"),$themes=$(".wgb-cart-layout-themes"),$appearance=$(".wgb-cart-layout-appearance");
    var colorPalettes={
        ocean:{heading_icon_background:'#dff2ff',container_background:'#f4faff',item_background:'#ffffff',text_color:'#102a43',muted_color:'#627d98',accent_color:'#1687d9',free_text_color:'#0b5e99',free_background_color:'#dff2ff',border_color:'#d4e6f2',button_background:'#1687d9',button_text_color:'#ffffff',button_border_color:'#1687d9',disabled_background:'#e8eef2',disabled_text_color:'#829ab1',shadow_color:'#163a5f'},
        emerald:{heading_icon_background:'#dcf7e9',container_background:'#f4fbf7',item_background:'#ffffff',text_color:'#12372a',muted_color:'#61776d',accent_color:'#18a66a',free_text_color:'#117a4f',free_background_color:'#dcf7e9',border_color:'#d4e9dd',button_background:'#18a66a',button_text_color:'#ffffff',button_border_color:'#18a66a',disabled_background:'#e7eee9',disabled_text_color:'#84948b',shadow_color:'#164c36'},
        sunset:{heading_icon_background:'#ffebe5',container_background:'#fff8f5',item_background:'#ffffff',text_color:'#3b1f1a',muted_color:'#8a6a62',accent_color:'#f06449',free_text_color:'#a63e20',free_background_color:'#ffebe5',border_color:'#f1d9d1',button_background:'#f06449',button_text_color:'#ffffff',button_border_color:'#f06449',disabled_background:'#f2e9e6',disabled_text_color:'#9b8984',shadow_color:'#73372b'},
        midnight:{heading_icon_background:'#3d3420',container_background:'#171724',item_background:'#232334',text_color:'#f7f4ff',muted_color:'#aaa5bd',accent_color:'#e8b84a',free_text_color:'#ffd873',free_background_color:'#3d3420',border_color:'#3b3b50',button_background:'#e8b84a',button_text_color:'#211a0d',button_border_color:'#e8b84a',disabled_background:'#323243',disabled_text_color:'#77778c',shadow_color:'#000000'}
    };
    $('.wgb-gift-color-preset').each(function(){ $(this).data('palette-options', $.extend({signature:$(this).closest('.wgb-cart-theme-settings').data('defaults') || {}}, colorPalettes)); });
    $(document).trigger('wgb:palette-options-ready');

    function scrollContainer(element){var node=element.parentElement;while(node&&node!==document.body){var style=window.getComputedStyle(node);if(/(auto|scroll)/.test(style.overflowY)&&node.scrollHeight>node.clientHeight)return node;node=node.parentElement;}return window;}
    function keepCardInViewport($card,callback){
        var card=$card[0];
        if(!card){callback();return;}
        var scroller=scrollContainer(card),top=card.getBoundingClientRect().top,frames=6;
        function restore(){
            if(!document.documentElement.contains(card))return;
            var delta=card.getBoundingClientRect().top-top;
            if(Math.abs(delta)>0.5){
                if(scroller===window)window.scrollBy(0,delta);
                else scroller.scrollTop+=delta;
            }
        }
        callback();
        restore();
        function restoreFrame(){restore();if(frames-->0)window.requestAnimationFrame(restoreFrame);}
        window.requestAnimationFrame(restoreFrame);
        window.setTimeout(restore,0);
        window.setTimeout(restore,80);
    }
    function fieldValue($panel,key,fallback){var $field=$panel.find('[data-preview-name$="['+key+']"]').filter(':not([type=hidden])').first();if(!$field.length)return fallback;if($field.is(':checkbox'))return $field.is(':checked')?'true':'false';return $field.val()||fallback;}
    function hexRgba(hex,opacity){hex=String(hex||'').replace('#','');if(hex.length!==6)return 'rgba(20,24,32,'+opacity+')';return 'rgba('+parseInt(hex.slice(0,2),16)+','+parseInt(hex.slice(2,4),16)+','+parseInt(hex.slice(4,6),16)+','+opacity+')';}
    function syncColorPalette($panel,apply){var $select=$panel.find('.wgb-gift-color-preset'),preset=$select.val()||'signature';$panel.find('.wgb-color-fields').prop('hidden',preset!=='custom');if(!apply||preset==='custom')return;var colors=preset==='signature'?($panel.data('defaults')||{}):(colorPalettes[preset]||{});$.each(colors,function(key,color){if(!/^#[0-9a-f]{6}$/i.test(String(color)))return;var $input=$panel.find('.wgb-color-fields [data-preview-name$="['+key+']"]');if($input.length)$input.val(color);});updatePreview($panel);}
    function updateHeadingIcon($panel){var choice=$panel.find('[data-preview-name$="[heading_icon]"]:checked').val()||'none',$icon=$panel.find('.wgb-preview-heading__icon'),$content=$();$panel.find('.wgb-layout-heading-icon-option').removeClass('is-selected');$panel.find('[data-preview-name$="[heading_icon]"]:checked').closest('.wgb-layout-heading-icon-option').addClass('is-selected');if(choice==='default')$content=$('<span>',{'class':'wgb-layout-heading-icon__default','aria-hidden':'true'}).text('🎁');else if(/^([1-9]|1[0-2])$/.test(choice))$content=$('<img>',{src:String($themes.data('icon-base')||'')+choice+'.png',alt:''});else if(choice==='custom'){var src=$panel.find('.wgb-layout-heading-custom-icon-preview').attr('src');if(src)$content=$('<img>',{src:src,alt:''});}$icon.empty().append($content).prop('hidden',!$content.length);}
    function updatePreview($panel){
        if(!$panel.length)return;
        var $preview=$panel.find('.wgb-cart-theme-preview__stage');
        var buttonStyle=fieldValue($panel,'button_style','outline');
        var hoverEffect=fieldValue($panel,'hover_effect','lift');
        var showDescription=fieldValue($panel,'show_description','false')==='true';
        var headingText=$panel.find('[data-preview-name$="[heading_text]"]').first().val();
        var previewDevice=$preview.attr('data-preview-device')||'desktop';
        var fallbackColumns=previewDevice==='mobile'?1:2;
        var activeColumns=parseInt(fieldValue($panel,previewDevice+'_columns',fallbackColumns),10);
        activeColumns=Math.max(1,Math.min(6,activeColumns||fallbackColumns));
        $preview.css({'--preview-container':fieldValue($panel,'container_background','#fff'),'--preview-item':fieldValue($panel,'item_background','#fff'),'--preview-text':fieldValue($panel,'text_color','#171a21'),'--preview-muted':fieldValue($panel,'muted_color','#6f7580'),'--preview-accent':fieldValue($panel,'accent_color','#ff514b'),'--preview-free':fieldValue($panel,'free_text_color','#21813d'),'--preview-free-bg':fieldValue($panel,'free_background_color','#dff6e5'),'--preview-border':fieldValue($panel,'border_color','#e4e6ea'),'--preview-button-bg':fieldValue($panel,'button_background','#ff514b'),'--preview-button-text':fieldValue($panel,'button_text_color','#fff'),'--preview-button-border':fieldValue($panel,'button_border_color','#ff514b'),'--preview-disabled-bg':fieldValue($panel,'disabled_background','#e5e7eb'),'--preview-disabled-text':fieldValue($panel,'disabled_text_color','#8a9099'),'--preview-shadow':hexRgba(fieldValue($panel,'shadow_color','#141820'),parseFloat(fieldValue($panel,'shadow_opacity',8))/100),'--preview-container-radius':fieldValue($panel,'container_radius',20)+'px','--preview-radius':fieldValue($panel,'item_radius',15)+'px','--preview-image-radius':fieldValue($panel,'image_radius',13)+'px','--preview-gap':fieldValue($panel,'item_gap',16)+'px','--preview-padding':fieldValue($panel,'item_padding',16)+'px','--preview-heading':fieldValue($panel,'heading_size',29)+'px','--preview-title':fieldValue($panel,'title_size',17)+'px','--preview-price':fieldValue($panel,'price_size',15)+'px','--preview-columns-desktop':fieldValue($panel,'desktop_columns',2),'--preview-columns-tablet':fieldValue($panel,'tablet_columns',2),'--preview-columns-mobile':fieldValue($panel,'mobile_columns',1)});
        $preview.css('--preview-heading-icon-bg',fieldValue($panel,'heading_icon_background','#dff6e5'));
        $preview.css('--preview-active-columns',activeColumns);
        $preview.removeClass('wgb-preview-button--filled wgb-preview-button--outline wgb-preview-hover--none wgb-preview-hover--lift wgb-preview-hover--shadow').addClass('wgb-preview-button--'+buttonStyle+' wgb-preview-hover--'+hoverEffect);
        $preview.find('.wgb-preview-heading__text').text(headingText||'');
        updateHeadingIcon($panel);
        $preview.find('.wgb-preview-heading').prop('hidden',$.trim(headingText||'')==='');
        $preview.find('.wgb-preview-items article').each(function(index){$(this).prop('hidden',index>=activeColumns);});
        $preview.find('.wgb-preview-description').prop('hidden',!showDescription);
        $panel.find('.wgb-cart-color input[type=color]').each(function(){$(this).siblings('code').text($(this).val());});
    }
    function sync(){var layout=$select.val(),isCustom=customLayouts.indexOf(layout)!==-1,isShortcode=$themes.data('layout-context')==='shortcode',position=isShortcode?'bottom_cart':$("#wgb-settings-position-in-cart").val();$themes.prop('hidden',position!=='bottom_cart');$themes.find('.wgb-cart-layout-card').removeClass('is-selected').filter('[data-layout="'+layout+'"]').addClass('is-selected');$appearance.prop('hidden',!isCustom);$themes.find('.wgb-cart-theme-settings').prop('hidden',true);if(isCustom){var $panel=$themes.find('[data-theme-settings="'+layout+'"]');$panel.prop('hidden',false);updatePreview($panel);}}
    $(document).on('click','.wgb-cart-layout-card',function(event){event.preventDefault();var $card=$(this);keepCardInViewport($card,function(){$select.val($card.data('layout')).trigger('change');});});
    $(document).on('change','#wgb-settings-layout,#wgb-settings-position-in-cart',sync);
    $(document).on('input change','.wgb-cart-theme-settings input,.wgb-cart-theme-settings select',function(){var $panel=$(this).closest('.wgb-cart-theme-settings'),match=(this.getAttribute('data-preview-name')||this.name||'').match(/\[(desktop|tablet|mobile)_columns\]$/);if(match){$panel.find('.wgb-preview-devices button').removeClass('is-active').filter('[data-preview-device="'+match[1]+'"]').addClass('is-active');$panel.find('.wgb-cart-theme-preview__stage').attr('data-preview-device',match[1]);}updatePreview($panel);});
    $themes.on('change','.wgb-gift-color-preset',function(){syncColorPalette($(this).closest('.wgb-cart-theme-settings'),true);});
    $themes.on('click','.wgb-preview-devices button',function(){var $button=$(this),$panel=$button.closest('.wgb-cart-theme-settings');$button.addClass('is-active').siblings().removeClass('is-active');$panel.find('.wgb-cart-theme-preview__stage').attr('data-preview-device',$button.data('preview-device'));updatePreview($panel);});
    $themes.on('click','.wgb-layout-heading-upload-icon',function(event){event.preventDefault();var $button=$(this),$custom=$button.closest('.wgb-layout-heading-icon-custom');if(typeof wp==='undefined'||!wp.media)return;var frame=wp.media({title:$button.data('media-title'),button:{text:$button.data('media-button')},library:{type:'image'},multiple:false});frame.on('select',function(){var attachment=frame.state().get('selection').first().toJSON(),url=attachment.sizes&&attachment.sizes.thumbnail?attachment.sizes.thumbnail.url:attachment.url;$custom.find('.wgb-layout-heading-custom-icon-id').val(attachment.id);$custom.find('.wgb-layout-heading-custom-icon-preview').attr('src',url).prop('hidden',false);$custom.find('.wgb-layout-heading-upload-placeholder').prop('hidden',true);$custom.find('.wgb-layout-heading-remove-icon').prop('hidden',false);$custom.find('.wgb-layout-heading-custom-icon-radio').prop('checked',true).trigger('change');});frame.open();});
    $themes.on('click','.wgb-layout-heading-remove-icon',function(event){event.preventDefault();event.stopPropagation();var $custom=$(this).closest('.wgb-layout-heading-icon-custom'),$panel=$custom.closest('.wgb-cart-theme-settings'),$customRadio=$custom.find('.wgb-layout-heading-custom-icon-radio'),customWasSelected=$customRadio.is(':checked');$custom.find('.wgb-layout-heading-custom-icon-id').val('');$custom.find('.wgb-layout-heading-custom-icon-preview').attr('src','').prop('hidden',true);$custom.find('.wgb-layout-heading-upload-placeholder').prop('hidden',false);$(this).prop('hidden',true);if(customWasSelected){$customRadio.prop('checked',false);$panel.find('[data-preview-name$="[heading_icon]"][value="none"]').prop('checked',true).trigger('change');}else{updatePreview($panel);}});
    $(document).on('click','.wgb-layout-reset',function(){var $panel=$themes.find('.wgb-cart-theme-settings:not([hidden])'),defaults=$panel.data('defaults')||{};$.each(defaults,function(key,value){var $fields=$panel.find('[data-preview-name$="['+key+']"]');var $field=$fields.filter(':not([type=hidden])').first();if($field.is(':radio')){$fields.filter(':radio').prop('checked',false).filter('[value="'+value+'"]').prop('checked',true);}else if($field.is(':checkbox')){$field.prop('checked',value==='true');}else if(key==='heading_custom_icon_id'){$fields.filter('[type=hidden]').val('');}else{$field.val(value);}});$panel.find('.wgb-layout-heading-custom-icon-preview').attr('src','').prop('hidden',true);$panel.find('.wgb-layout-heading-upload-placeholder').prop('hidden',false);$panel.find('.wgb-layout-heading-remove-icon').prop('hidden',true);syncColorPalette($panel,false);updatePreview($panel);});
    $themes.find('.wgb-cart-theme-settings').each(function(){syncColorPalette($(this),false);});
    sync();
});
