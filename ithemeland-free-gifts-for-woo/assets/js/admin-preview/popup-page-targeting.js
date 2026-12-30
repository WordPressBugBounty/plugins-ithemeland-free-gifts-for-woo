(function($){
'use strict';
$(function(){
var root=document.querySelector('.wgb-page-targeting');if(!root)return;
var source=root.querySelector('select'),picker=root.querySelector('.wgb-page-picker'),add=root.querySelector('.wgb-add-pages'),search=root.querySelector('.wgb-page-search'),results=root.querySelector('.wgb-page-results'),chips=root.querySelector('.wgb-page-chips');
var pages=Array.from(source.options).filter(function(o){return o.value.indexOf('page_')===0||o.value.indexOf('system_')===0;}),pending=new Set();
function sync(){chips.replaceChildren();pages.filter(function(o){return o.selected;}).forEach(function(o){var chip=document.createElement('span'),label=document.createElement('span'),remove=document.createElement('button');chip.className='wgb-page-chip';label.textContent=o.textContent;remove.type='button';remove.className='wgb-page-chip-remove';remove.textContent='×';remove.setAttribute('aria-label',chips.dataset.removeLabel+': '+o.textContent);remove.addEventListener('click',function(){o.selected=false;$(source).trigger('change');});chip.append(label,remove);chips.appendChild(chip);});root.querySelectorAll('[data-popup-page]').forEach(function(input){input.checked=Array.from(source.options).some(function(o){return o.value===input.dataset.popupPage&&o.selected;});});}
function render(){results.replaceChildren();var query=search.value.trim().toLocaleLowerCase(),lastGroup=null,count=0;pages.filter(function(o){return (o.textContent+' '+(o.dataset.group||'')).toLocaleLowerCase().includes(query);}).forEach(function(o){var group=o.dataset.group||'';if(group!==lastGroup){var heading=document.createElement('h5');heading.className='wgb-page-result-group';heading.textContent=group;results.appendChild(heading);lastGroup=group;}count++;var label=document.createElement('label'),input=document.createElement('input'),text=document.createElement('span');input.type='checkbox';input.checked=pending.has(o.value);input.addEventListener('change',function(){if(input.checked)pending.add(o.value);else pending.delete(o.value);});text.textContent=o.textContent;label.append(input,text);results.appendChild(label);});root.querySelector('.wgb-page-empty').hidden=!!count;}
// Keep the picker inside the visible area, above fixed WordPress/save bars.
function positionPicker(){
    if(picker.hidden)return;
    var viewport=window.visualViewport, top=(viewport?viewport.offsetTop:0)+8, bottom=(viewport?viewport.offsetTop+viewport.height:window.innerHeight)-8;
    ['#wpadminbar','.wgb-settings-save-bar'].forEach(function(selector){var bar=document.querySelector(selector);if(!bar)return;var rect=bar.getBoundingClientRect(),style=getComputedStyle(bar);if(style.display==='none'||!rect.height||style.position!=='fixed')return;if(rect.top<=top&&rect.bottom>top)top=rect.bottom+8;else if(rect.bottom>=bottom&&rect.top<bottom)bottom=rect.top-8;});
    var anchor=add.getBoundingClientRect(),gap=8,listScroll=results.scrollTop;
    picker.style.maxHeight='none';
    picker.style.width=Math.min(360,window.innerWidth-24)+'px';
    var height=picker.getBoundingClientRect().height,below=Math.max(0,bottom-anchor.bottom-gap),above=Math.max(0,anchor.top-gap-top);
    var upward=height>below&&above>below,available=upward?above:below;
    picker.style.maxHeight=Math.max(0,available)+'px';
    height=picker.getBoundingClientRect().height;
    picker.style.top=Math.max(top,upward?anchor.top-gap-height:anchor.bottom+gap)+'px';
    picker.style.left=Math.max(12,Math.min(anchor.left,window.innerWidth-picker.getBoundingClientRect().width-12))+'px';
    picker.dataset.placement=upward?'above':'below';
    results.scrollTop=listScroll;
}
var positionFrame;
function schedulePosition(event){if(picker.hidden||(event&&event.target instanceof Node&&picker.contains(event.target)))return;cancelAnimationFrame(positionFrame);positionFrame=requestAnimationFrame(positionPicker);}
window.addEventListener('resize',schedulePosition);window.addEventListener('scroll',schedulePosition,true);
if(window.visualViewport){window.visualViewport.addEventListener('resize',schedulePosition);window.visualViewport.addEventListener('scroll',schedulePosition);}
function close(){picker.hidden=true;add.setAttribute('aria-expanded','false');}
add.addEventListener('click',function(){if(!picker.hidden){close();return;}pending=new Set(pages.filter(function(o){return o.selected;}).map(function(o){return o.value;}));search.value='';render();picker.hidden=false;add.setAttribute('aria-expanded','true');positionPicker();search.focus({preventScroll:true});});
root.querySelector('.wgb-page-picker-close').addEventListener('click',function(){close();add.focus();});
root.querySelector('.wgb-page-apply').addEventListener('click',function(){pages.forEach(function(o){o.selected=pending.has(o.value);});$(source).trigger('change');close();add.focus();});
search.addEventListener('input',function(){render();positionPicker();});
root.querySelectorAll('[data-popup-page]').forEach(function(input){input.addEventListener('change',function(){Array.from(source.options).find(function(o){return o.value===input.dataset.popupPage;}).selected=input.checked;$(source).trigger('change');});});
document.addEventListener('click',function(e){if(!root.contains(e.target))close();});root.addEventListener('keydown',function(e){if(e.key==='Escape'){close();add.focus();}if(e.key==='Enter'&&e.target===search)e.preventDefault();});$(source).on('change',sync);sync();
});})(jQuery);
