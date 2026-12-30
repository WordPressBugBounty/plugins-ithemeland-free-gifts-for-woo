(function(){'use strict';
function init(){var page=document.querySelector('.wgbl-templates-page');if(!page)return;var dirty=false;page.addEventListener('change',function(e){if(e.target.closest('form.wgbl-classic-template') && e.target.name)dirty=true;});
page.addEventListener('click',function(e){
var option=e.target.closest('.wgb-template-option');if(option&&!e.ctrlKey&&!e.metaKey&&!e.shiftKey){e.preventDefault();e.stopImmediatePropagation();if(option.getAttribute('aria-current')==='true')return;if(!dirty||window.confirm('Open another template? Unsaved changes will be lost.'))location.href=option.href;return;}
},true);
var form=page.querySelector('form.wgbl-classic-template'),layout=form&&form.querySelector('#wgb-settings-layout');
function sync(){if(!layout)return;var classic=['grid','carousel','datatable','dropdown'].indexOf(layout.value)!==-1,card=form.querySelector('.wgb-gift-legacy-display-settings'),carousel=form.querySelector('.wgb-carousel-fields');card.hidden=!classic;card.classList.toggle('is-hidden',!classic);if(carousel)carousel.hidden=layout.value!=='carousel';}
if(layout){jQuery(layout).on('change',sync);sync();}
}if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',init);else init();})();
