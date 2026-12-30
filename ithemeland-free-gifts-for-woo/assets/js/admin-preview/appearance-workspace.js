(function ($) {
    'use strict';
    $(function () {
        var labels = window.WGB_APPEARANCE_WORKSPACE || {};
        var typeFamilies = {system:'system-ui, sans-serif',arial:'Arial, sans-serif',helvetica:'Helvetica, Arial, sans-serif',verdana:'Verdana, sans-serif',tahoma:'Tahoma, sans-serif',georgia:'Georgia, serif',times:'"Times New Roman", serif'};
        function syncTypography() {
            $('.wgb-typography-fields').each(function () {
                var panel = this.closest('.wgb-cart-theme-settings,.wgb-popup-theme-settings,.wgb-promotion-theme-fields,.wgb-notice-appearance,.wgb-floating-widget-settings-layout');
                if (!panel) return;
                var target = panel.querySelector('.wgb-cart-theme-preview__stage,.wgb-popup-preview__modal,.wgb-notice-preview-message,.wgb-panel-preview');
                if (panel.classList.contains('wgb-promotion-theme-fields')) {
                    if (panel.hidden) return;
                    target = panel.closest('.wgb-promotion-theme-manager').querySelector('.wgb-promotion-preview-box');
                }
                if (!target) return;
                this.querySelectorAll('[data-typography]').forEach(function (field) {
                    var key = field.dataset.typography, value = field.value;
                    if (key === 'family') value = typeFamilies[value] || '';
                    if (value !== '' && (key === 'size' || key === 'spacing')) value += 'px';
                    if (value === '') target.style.removeProperty('--wgb-type-' + key);
                    else target.style.setProperty('--wgb-type-' + key, value);
                });
            });
        }
        $(document).on('input change click', 'input,select,.wgb-promotion-theme-card,.wgb-promotion-reset,.wgb-layout-reset,.wgb-popup-layout-reset', function () { requestAnimationFrame(syncTypography); });
        requestAnimationFrame(syncTypography);

        // Standalone shortcode samples share typography only, without editor actions or canvas fitting.
        if (document.body.classList.contains('wgb-shortcode-preview-document')) return;

        var activeEditor = null;
        function addFullscreen(root) {
            var toolbar = root.querySelector(':scope > .wgb-editor-screen-toolbar');
            if (!toolbar) return;
            var button = toolbar.querySelector('.wgb-editor-fullscreen-button');
            function restore() {
                root.classList.remove('is-editor-fullscreen');
                document.body.classList.remove('wgb-appearance-is-fullscreen');
                button.textContent = labels.fullscreen || 'Full Screen';
                button.setAttribute('aria-pressed', 'false');
                activeEditor = null;
                button.focus({ preventScroll: true });
            }
            function close() {
                if (document.fullscreenElement === root && document.exitFullscreen) document.exitFullscreen().catch(function () {}).then(restore);
                else restore();
            }
            button.addEventListener('click', function () {
                if (activeEditor) { activeEditor.close(); return; }
                activeEditor = { root: root, close: close };
                root.classList.add('is-editor-fullscreen');
                document.body.classList.add('wgb-appearance-is-fullscreen');
                button.textContent = labels.exitFullscreen || 'Exit Full Screen';
                button.setAttribute('aria-pressed', 'true');
                // Keep every input in its original form and preserve delegated events.
                // The fixed-position layout also works when the browser denies fullscreen.
                if (root.requestFullscreen) root.requestFullscreen().catch(function () {});
            });
            document.addEventListener('fullscreenchange', function () {
                if (activeEditor && activeEditor.root === root && !document.fullscreenElement) restore();
            });
            new MutationObserver(function () {
                if (activeEditor && activeEditor.root === root && root.hidden) close();
            }).observe(root, { attributes: true, attributeFilter: ['hidden'] });
        }
        document.addEventListener('keydown', function (event) {
            if (!activeEditor) return;
            if (event.key === 'Escape') { event.preventDefault(); activeEditor.close(); return; }
            if (event.key !== 'Tab') return;
            var items = Array.from(activeEditor.root.querySelectorAll('button,input,select,textarea,a[href],[tabindex]')).filter(function (el) { return !el.disabled && el.tabIndex >= 0 && el.getClientRects().length; });
            var first = items[0], last = items[items.length - 1];
            if (event.shiftKey && document.activeElement === first) { event.preventDefault(); last.focus(); }
            else if (!event.shiftKey && document.activeElement === last) { event.preventDefault(); first.focus(); }
        });
        function bindWorkspace(root) {
            if (!root) return;
            addFullscreen(root);
            var preview = root.querySelector('.wgb-design-preview');
            if (root.classList.contains('wgb-promotion-design-workspace') && preview) {
                function syncLayout() { root.hidden = preview.hidden; }
                new MutationObserver(syncLayout).observe(preview, {attributes:true, attributeFilter:['hidden']});
                syncLayout();
            }
        }
        // Reset only editor fields; keep the form and its existing update handlers intact.
        $(document).on('click', '.wgb-design-workspace .wgb-editor-reset[data-editor-defaults]', function () {
            var root = this.closest('.wgb-design-workspace');
            var defaults = JSON.parse(this.getAttribute('data-editor-defaults'));
            var prefix = this.getAttribute('data-field-prefix');
            var fields = Array.from(root.querySelectorAll('.wgb-design-controls input,.wgb-design-controls select,.wgb-design-controls textarea'));
            function resetValues(values, path) {
                Object.keys(values).forEach(function (key) {
                    var name = path + '[' + key + ']', value = values[key];
                    if (value && typeof value === 'object') { resetValues(value, name); return; }
                    fields.filter(function (field) { return (field.getAttribute('data-preview-name') || field.name) === name; }).forEach(function (field) {
                        if (field.type === 'radio' || field.type === 'checkbox') field.checked = field.value === String(value);
                        else field.value = value;
                    });
                });
            }
            resetValues(defaults, prefix);
            fields.forEach(function (field) {
                if (field.type !== 'hidden' && (field.type !== 'radio' || field.checked)) $(field).trigger('change');
            });
        });
        $('.wgb-design-workspace').each(function () { bindWorkspace(this); });
        $('.wgb-template-switcher').each(function () {
            var root = this, trigger = root.querySelector('.wgb-template-trigger'), popover = root.querySelector('.wgb-template-popover'), search = root.querySelector('input[type="search"]');
            var options = Array.from(root.querySelectorAll('.wgb-template-option'));
            function filter() {
                var query = search.value.trim().toLocaleLowerCase(), count = 0;
                options.forEach(function (item) { item.hidden = item.textContent.toLocaleLowerCase().indexOf(query) < 0; if (!item.hidden) count++; });
                root.querySelector('.wgb-template-no-results').hidden = count > 0;
            }
            function close(restore) { popover.hidden = true; trigger.setAttribute('aria-expanded', 'false'); if (restore) trigger.focus(); }
            function open() { popover.hidden = false; trigger.setAttribute('aria-expanded', 'true'); search.value = ''; filter(); search.focus(); root.querySelector('.wgb-template-results').scrollTop = 0; }
            trigger.addEventListener('click', function () { if (popover.hidden) open(); else close(false); });
            var switching = false;
            root.addEventListener('click', function (event) {
                var option = event.target.closest('.wgb-template-option');
                if (!option || !root.contains(option)) return;
                event.preventDefault();
                if (switching) return;
                if (option.getAttribute('aria-current') === 'true') { close(true); return; }
                switching = true;
                close(false);
                swal({
                    title: labels.switchTitle || 'Switch template?',
                    text: labels.switchMessage || 'You are about to open another template. Any unsaved changes to the current template will be lost.',
                    type: 'warning',
                    showCancelButton: true,
                    cancelButtonClass: 'wgb-button wgb-button-lg wgb-button-white',
                    confirmButtonClass: 'wgb-button wgb-button-lg wgb-button-blue',
                    confirmButtonText: labels.switchConfirm || 'Switch template',
                    cancelButtonText: labels.switchCancel || 'Cancel',
                    closeOnConfirm: true,
                    closeOnCancel: true
                }, function (confirmed) {
                    switching = false;
                    if (confirmed) window.location.assign(option.href);
                    else trigger.focus();
                });
            });
            search.addEventListener('input', filter);
            search.addEventListener('search', filter);
            root.addEventListener('keydown', function (event) {
                if (event.key === 'Escape' && !popover.hidden) { event.preventDefault(); event.stopPropagation(); close(true); }
                if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
                    event.preventDefault(); if (popover.hidden) { open(); return; }
                    var visible = options.filter(function (item) { return !item.hidden; });
                    if (!visible.length) return;
                    var index = visible.indexOf(document.activeElement), next = event.key === 'ArrowDown' ? (index + 1) % visible.length : (index < 0 ? visible.length - 1 : (index - 1 + visible.length) % visible.length);
                    visible[next].focus();
                }
                if (event.key === 'Enter' && document.activeElement === search) {
                    var first = options.find(function (item) { return !item.hidden; });
                    if (first) { event.preventDefault(); first.click(); }
                }
            });
            document.addEventListener('click', function (event) { if (!root.contains(event.target)) close(false); });
            document.addEventListener('focusin', function (event) { if (!root.contains(event.target)) close(false); });
        });
        $('.wgb-design-controls').each(function () {
            var controls = this, queued = false;
            function updateScrollRail() {
                var height = controls.clientHeight;
                if (!height) return;
                var thumb = Math.min(height - 4, Math.max(32, height * height / Math.max(height, controls.scrollHeight)));
                var distance = Math.max(0, controls.scrollHeight - height);
                var hasScroll = distance > 1;
                if (controls.classList.contains('wgb-has-scroll') !== hasScroll) controls.classList.toggle('wgb-has-scroll', hasScroll);
                var top = 2 + (height - thumb - 4) * (distance ? controls.scrollTop / distance : 0);
                var properties = {'--wgb-scroll-thumb-height':thumb + 'px','--wgb-scroll-thumb-top':top + 'px'};
                Object.keys(properties).forEach(function (key) {
                    if (controls.style.getPropertyValue(key) !== properties[key]) controls.style.setProperty(key, properties[key]);
                });
            }
            controls.addEventListener('scroll', updateScrollRail, {passive:true});
            function updateDividers() {
                queued = false;
                updateScrollRail();
                controls.querySelectorAll('fieldset,section,.wgb-notice-card,.wgb-floating-widget-settings-card,.wgb-component-theme-group').forEach(function (section) {
                    var populated = Array.from(section.querySelectorAll('input:not([type=hidden]),select,textarea,button,summary')).some(function (field) {
                        if (field.closest('[hidden]')) return false;
                        return field.getClientRects().length > 0 && getComputedStyle(field).visibility !== 'hidden';
                    });
                    if (section.classList.contains('wgb-control-section-empty') === populated) section.classList.toggle('wgb-control-section-empty', !populated);
                });
            }
            function scheduleDividers() {
                if (!queued) { queued = true; requestAnimationFrame(updateDividers); }
            }
            new MutationObserver(scheduleDividers).observe(controls, {subtree:true,childList:true,attributes:true,attributeFilter:['hidden','style','class','open']});
            new ResizeObserver(scheduleDividers).observe(controls);
            $(controls).on('input change click toggle', scheduleDividers);
            window.addEventListener('resize', scheduleDividers);
            scheduleDividers();
        });

        // A small storefront scene provides context. Fit the entire scene, including
        // the configured component, into the available canvas without scrollbars.

        var stages = '.wgb-cart-theme-preview__stage,.wgb-popup-preview__overlay,.wgb-promotion-preview-stage,.wgb-notice-preview-stage,.wgb-offer-preview-stage,.wgb-floating-widget-preview-stage';
        $(stages).each(function () {
            var stage = this, preview = stage.closest('.wgb-design-preview');
            if (!preview) return;
            var kind = stage.classList.contains('wgb-cart-theme-preview__stage') ? 'gift' :
                stage.classList.contains('wgb-popup-preview__overlay') ? 'popup' :
                stage.classList.contains('wgb-promotion-preview-stage') ? 'promotion' :
                stage.classList.contains('wgb-floating-widget-preview-stage') ? 'widget' :
                stage.classList.contains('wgb-offer-preview-stage') ? 'offer' : 'notice';
            var canvas = stage.closest('.wgb-preview-canvas');
            var scene = stage.closest('.wgb-preview-scene') || preview.querySelector('.wgb-preview-scene');
            var deviceViewport = preview.querySelector('.wgb-preview-device-viewport');
            var context = scene && scene.querySelector('.wgb-preview-context');
            var toolbar = preview.querySelector('.wgb-design-canvas-tools');
            var note = preview.querySelector('.wgb-preview-scale-note');
            if (!canvas || !scene || !deviceViewport || !context || !note) return;
            if (toolbar) toolbar.querySelectorAll('[data-canvas-device]').forEach(function (button) {
                button.addEventListener('click', function () {
                    preview.dataset.canvasDevice = button.dataset.canvasDevice;
                    toolbar.querySelectorAll('button').forEach(function (item) { item.setAttribute('aria-pressed', item === button ? 'true' : 'false'); });
                    schedule();
                });
            });
            preview.dataset.canvasDevice = 'desktop';
            var frame;
            function schedule() { if (!frame) frame = requestAnimationFrame(fit); }
            function fit() {
                frame = null;
                if (!canvas.clientWidth || !canvas.clientHeight) return;
                var device = kind === 'gift' ? stage.dataset.previewDevice : preview.dataset.canvasDevice;
                var deviceMode = device === 'mobile' || device === 'tablet';
                if (canvas.dataset.device !== device) canvas.scrollTop = 0;
                canvas.dataset.device = device || 'desktop';
                var width = device === 'mobile' ? 430 : device === 'tablet' ? 820 : (kind === 'notice' || kind === 'offer' || (kind === 'promotion' && !stage.classList.contains('is-popup'))) ? canvas.clientWidth : 1000;
                var modal = stage.querySelector('.wgb-popup-preview__modal');
                var promotion = stage.querySelector('.wgb-promotion-preview-box');
                var offer = stage.querySelector('.wgb-offer-preview-bar');
                if (!deviceMode && modal) width = Math.max(width, (parseFloat(modal.style.width) || 820) + 100);
                if (promotion && /px$/.test(promotion.style.maxWidth)) width = Math.max(width, parseFloat(promotion.style.maxWidth) + 100);
                if (offer && /px$/.test(offer.style.width)) width = Math.max(width, parseFloat(offer.style.width) + 100);
                scene.style.width = width + 'px';
                scene.style.setProperty('--wgb-scene-content-width', width + 'px');
                scene.dataset.device = device || 'desktop';
                scene.classList.toggle('is-compact-product', kind === 'offer' && width < 560);
                var overlay = kind === 'popup' || kind === 'widget' || (kind === 'promotion' && stage.classList.contains('is-popup'));
                scene.classList.toggle('has-overlay', overlay);
                var panel = preview.closest('.wgb-popup-theme-settings');
                var columns = panel && panel.querySelector('[data-preview-name$="[mobile_columns]"]');
                preview.style.setProperty('--wgb-design-mobile-columns', columns ? Math.max(1, Math.min(3, parseInt(columns.value, 10) || 1)) : 1);
                var tabletColumns = panel && panel.querySelector('[data-preview-name$="[tablet_columns]"]');
                preview.style.setProperty('--wgb-design-tablet-columns', tabletColumns ? Math.max(1, Math.min(6, parseInt(tabletColumns.value, 10) || 2)) : 2);
                if (kind === 'promotion' && stage.classList.contains('has-gift-products')) {
                    // Keep desktop full-width; device modes retain their own viewport.
                    var promotionWidth = device === 'mobile' ? 430 : device === 'tablet' ? 820 : canvas.clientWidth;
                    scene.style.width = promotionWidth + 'px';
                    scene.style.setProperty('--wgb-scene-content-width', promotionWidth + 'px');
                    scene.style.transform = 'none';
                    scene.style.height = 'auto';
                    var products = stage.querySelector('.wgb-promo-gifts--preview');
                    if (products) {
                        var productStyles = getComputedStyle(products);
                        var columnKey = device === 'mobile' ? 'mobile' : device === 'tablet' ? 'tablet' : 'desktop';
                        var visibleProducts = Math.max(1, parseInt(productStyles.getPropertyValue('--wgb-gifts-' + columnKey), 10) || 1);
                        products.querySelectorAll('.wgb-promo-gifts__card').forEach(function (card, index) { var hide = index >= visibleProducts; if (card.hidden !== hide) card.hidden = hide; });
                    }
                    var promotionScale = Math.min(1, canvas.clientWidth / promotionWidth);
                    var promotionHeight = Math.max(scene.scrollHeight, canvas.clientHeight / promotionScale);
                    scene.style.height = promotionHeight + 'px';
                    scene.style.transform = 'scale(' + promotionScale + ')';
                    deviceViewport.style.width = promotionWidth * promotionScale + 'px';
                    deviceViewport.style.height = Math.max(canvas.clientHeight, promotionHeight * promotionScale) + 'px';
                    canvas.dataset.scale = String(promotionScale);
                    note.textContent = deviceMode ? (labels.devicePreview || 'Scroll vertically to explore') : (labels.fit || 'Scaled to fit');
                    return;
                }
                // Allow tall layouts to establish their natural height before scaling.
                scene.style.height = 'auto';
                var height = overlay ? Math.max(620, stage.scrollHeight + 40, context.offsetHeight,
                    modal ? modal.offsetHeight + 120 : 0, promotion ? promotion.offsetHeight + 100 : 0) : Math.max(460, scene.scrollHeight + 28);
                if (kind === 'offer') height = context.offsetHeight + 16;
                scene.style.height = height + 'px';
                if (kind === 'notice' || (kind === 'promotion' && !overlay)) {
                    // A responsive page excerpt: configured Notice dimensions stay in CSS pixels.
                    scene.style.height = Math.max(height, canvas.clientHeight) + 'px';
                    scene.style.transform = 'none';
                    deviceViewport.style.width = canvas.clientWidth + 'px';
                    deviceViewport.style.height = canvas.clientHeight + 'px';
                    canvas.dataset.scale = '1';
                    return;
                }
                if (kind === 'promotion' && overlay) {
                    // Show the promotion message at native size instead of shrinking a desktop page.
                    scene.style.width = canvas.clientWidth + 'px';
                    scene.style.height = canvas.clientHeight + 'px';
                    scene.style.transform = 'none';
                    deviceViewport.style.width = canvas.clientWidth + 'px';
                    deviceViewport.style.height = canvas.clientHeight + 'px';
                    canvas.dataset.scale = '1';
                    return;
                }
                if (kind === 'widget') {
                    var zoom = 1;
                    var sceneWidth = Math.max(1000, canvas.clientWidth / zoom);
                    var sceneHeight = Math.max(620, canvas.clientHeight / zoom);
                    var left = stage.classList.contains('is-left');
                    scene.style.width = sceneWidth + 'px';
                    scene.style.height = sceneHeight + 'px';
                    scene.style.transform = 'translate(' + (left ? 0 : canvas.clientWidth - sceneWidth * zoom) + 'px,' + (canvas.clientHeight - sceneHeight * zoom) + 'px) scale(' + zoom + ')';
                    deviceViewport.style.width = canvas.clientWidth + 'px';
                    deviceViewport.style.height = canvas.clientHeight + 'px';
                    canvas.dataset.scale = String(zoom);
                    canvas.dataset.focus = left ? 'bottom-left' : 'bottom-right';
                    note.textContent = labels.zoomedCorner || 'Zoomed corner preview';
                    return;
                }
                var scale = Math.max(0.01, deviceMode ? Math.min(canvas.clientWidth / width, 1.1) : Math.min(canvas.clientWidth / width, canvas.clientHeight / height, 1));
                // Extend the backdrop to the canvas edges while preserving a single
                // uniform scale for products, typography, the popup and the widget.
                scene.style.setProperty('--wgb-scene-content-width', width + 'px');
                scene.style.width = (deviceMode ? width : canvas.clientWidth / scale) + 'px';
                scene.style.height = Math.max(height, canvas.clientHeight / scale) + 'px';
                scene.style.transform = 'scale(' + scale + ')';
                deviceViewport.style.width = (deviceMode ? width * scale : canvas.clientWidth) + 'px';
                deviceViewport.style.height = (deviceMode ? Math.max(height * scale, canvas.clientHeight) : canvas.clientHeight) + 'px';
                note.textContent = deviceMode ? (labels.devicePreview || 'Scroll vertically to explore') : (labels.fit || 'Scaled to fit');
                canvas.dataset.scale = String(scale);
            }
            new ResizeObserver(schedule).observe(canvas);
            new ResizeObserver(schedule).observe(stage);
            new MutationObserver(function (records) {
                var layoutChanged = records.some(function (record) {
                    if (record.type === 'attributes' && record.attributeName === 'style' &&
                        record.target.matches('.wgb-widget-preview-button')) {
                        // The attention loop changes only transform; it must not refit the scene.
                        function withoutTransform(value) {
                            return (value || '').replace(/(^|;)\s*transform\s*:[^;]*(;|$)/gi, '$1').trim();
                        }
                        return withoutTransform(record.oldValue) !== withoutTransform(record.target.getAttribute('style'));
                    }
                    return true;
                });
                if (layoutChanged) schedule();
            }).observe(stage, { subtree: true, attributes: true, attributeOldValue: true, childList: true, characterData: true });
            stage.addEventListener('load', schedule, true);
            // A preview may start inside a disabled feature or an inactive layout.
            $(preview).parents().addBack().each(function () { new MutationObserver(schedule).observe(this, { attributes: true, attributeFilter: ['hidden', 'class'] }); });
            schedule();
        });
    });
})(jQuery);

// Keep the original submit button and its form validation when docked.
jQuery(function () {
    document.querySelectorAll('[data-wgb-settings-save]').forEach(function (button) {
        var form = button.form || button.closest('.wgbl-pro-preview');
        if (!form) return;
        var anchor = button.closest('.wgb-settings-save-anchor');
        var bar = anchor && anchor.nextElementSibling;
        if (!anchor || !bar || !bar.classList.contains('wgb-settings-save-bar')) return;
        var frame;
        function update() {
            frame = null;
            var bounds = anchor.getBoundingClientRect();
            var visible = bounds.bottom > 0 && bounds.top < window.innerHeight;
            var active = !!form.getClientRects().length && !document.querySelector('.is-editor-fullscreen');
            var dock = active && !visible;
            if (dock && bar.hidden) {
                anchor.style.height = Math.ceil(button.getBoundingClientRect().height + 20) + 'px';
                bar.appendChild(button);
                bar.hidden = false;
            } else if (!dock && !bar.hidden) {
                anchor.appendChild(button);
                anchor.style.height = '';
                bar.hidden = true;
            }
            var content = document.getElementById('wpcontent');
            var rect = content ? content.getBoundingClientRect() : {left:0,right:document.documentElement.clientWidth};
            bar.style.left = Math.max(0,rect.left) + 'px';
            bar.style.width = Math.max(0,Math.min(document.documentElement.clientWidth,rect.right)-Math.max(0,rect.left)) + 'px';
        }
        function schedule() { if (!frame) frame = requestAnimationFrame(update); }
        window.addEventListener('scroll', schedule, {passive:true});
        window.addEventListener('resize', schedule);
        if (window.IntersectionObserver) new IntersectionObserver(schedule).observe(anchor);
        if (window.ResizeObserver) new ResizeObserver(schedule).observe(document.getElementById('wpcontent') || form);
        new MutationObserver(schedule).observe(document.body, {attributes:true,subtree:true,attributeFilter:['hidden','class']});
        update();
    });
});
