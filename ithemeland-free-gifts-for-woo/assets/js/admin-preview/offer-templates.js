(function($){
    'use strict';
    $(function(){
        var form=$('.wgb-preset-editor[data-preset-type="offer"]');
        if(!form.length)return;
        var stage=form.find('.wgb-offer-preview-stage'),bar=stage.find('.wgb-offer-preview-bar');
        var content=bar.children(),image=content.find('img'),text=content.find('span');
        var fonts={inherit:'inherit',system:'system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif',arial:'Arial, sans-serif',helvetica:'Helvetica, Arial, sans-serif',verdana:'Verdana, sans-serif',tahoma:'Tahoma, sans-serif',georgia:'Georgia, serif',times:'"Times New Roman", serif'};
        var shadows={none:'none',soft:'0 2px 4px rgba(0,0,0,0.10)',medium:'0 4px 12px rgba(0,0,0,0.16)',strong:'0 8px 24px rgba(0,0,0,0.24)'};
        function value(key){var fields=form.find('[data-preview-name="preset[offer_bar]['+key+']"]');return fields.is(':radio')?fields.filter(':checked').val():fields.val();}
        function update(){
            var css={width:value('width')+'%',backgroundColor:value('bg_color'),color:value('text_color'),textAlign:value('text_align'),borderRadius:value('border_radius')+'px',border:value('border_style')==='none'?'none':value('border_width')+'px '+value('border_style')+' '+value('border_color'),boxShadow:shadows[value('box_shadow')]};
            ['top','right','bottom','left'].forEach(function(side){css['padding-'+side]=value('padding_'+side)+'px';css['margin-'+side]=value('margin_'+side)+'px';});
            bar.attr('style','').css(css);
            // Only declarations supported by CSSStyleDeclaration; never inject markup.
            var extra=document.createElement('div');extra.style.cssText=value('custom_css')||'';
            for(var i=0;i<extra.style.length;i++){var key=extra.style[i],v=extra.style.getPropertyValue(key);if(!/url\s*\(|expression\s*\(|@import/i.test(v))bar[0].style.setProperty(key,v);}
            bar.attr('class','wgb-offer-preview-bar '+(value('css_class')||''));
            content.css({gap:value('icon_gap')+'px',fontFamily:fonts[value('font_family')],fontSize:value('font_size')+'px',fontWeight:value('font_weight'),lineHeight:value('line_height'),letterSpacing:value('letter_spacing')+'px',textTransform:value('text_transform')});
            text.text(stage.attr('data-preview-message') || 'Buy $100 and Get this product as Free Gift');
            var icon=value('icon'),src=icon==='custom'?form.find('.wgb-custom-icon-preview').attr('src'):(/^(?:[1-9]|1[0-2])$/.test(icon)?stage.data('icons-url')+icon+'.png':'');
            image.attr('src',src||'').prop('hidden',!src).css({width:value('icon_size')+'px',flex:'0 0 '+value('icon_size')+'px',order:value('icon_position')==='right'?2:0});text.css('order',1);
        }
        form.on('input change','input,select,textarea',update);
        form.on('click','.wgb-offer-rule-text-align-button',function(){ $(this).siblings().removeClass('active');$(this).addClass('active').find('input').prop('checked',true);update();});
        form.on('change','.wgb-offer-icon-picker input[type="radio"]',function(){form.find('.wgb-offer-icon-picker .active').removeClass('active');$(this).closest('label,.wgb-custom-icon-option').addClass('active');update();});
        form.on('click','.wgb-upload-icon-button',function(){
            var option=$(this).closest('.wgb-custom-icon-option');
            var frame=wp.media({title:$(this).data('media-title'),button:{text:$(this).data('media-button')},library:{type:'image'},multiple:false});
            frame.on('select',function(){var item=frame.state().get('selection').first().toJSON();option.find('.wgb-custom-icon-id').val(item.id);option.find('.wgb-custom-icon-preview').attr('src',item.url).removeClass('is-hidden');option.find('.wgb-custom-icon-placeholder').addClass('is-hidden');option.find('.wgb-remove-custom-icon').removeClass('is-hidden');option.find(':radio').prop('checked',true).trigger('change');});frame.open();
        });
        form.on('click','.wgb-remove-custom-icon',function(){var option=$(this).closest('.wgb-custom-icon-option');option.find('.wgb-custom-icon-id').val('');option.find('.wgb-custom-icon-preview').attr('src','').addClass('is-hidden');option.find('.wgb-custom-icon-placeholder').removeClass('is-hidden');$(this).addClass('is-hidden');form.find('[data-preview-name="preset[offer_bar][icon]"][value="none"]').prop('checked',true).trigger('change');});
        update();
    });
})(jQuery);
