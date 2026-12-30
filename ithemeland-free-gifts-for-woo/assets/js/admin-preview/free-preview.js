(function(){'use strict';
// Nameless preview radios still behave as a group, without joining a real settings submission.
function syncRadio(field){var key=field.getAttribute('data-preview-name');if(field.type==='radio'&&key&&field.checked)document.querySelectorAll('input[type=radio][data-preview-name]').forEach(function(other){if(other!==field&&other.getAttribute('data-preview-name')===key)other.checked=false;});}
document.addEventListener('change',function(e){syncRadio(e.target);},true);
document.addEventListener('submit',function(e){if(e.target.closest('.wgbl-pro-preview')){e.preventDefault();e.stopImmediatePropagation();}},true);
function init(){jQuery('input[type=radio][data-preview-name]').on('change.wgblPreview',function(){syncRadio(this);});var toggle=document.querySelector('#wgb-settings-show-popup'),dependent=document.querySelector('#wgb-popup-settings-dependent');if(toggle&&dependent){toggle.addEventListener('change',function(){dependent.hidden=!toggle.checked;});}}
if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',init);else init();
})();
