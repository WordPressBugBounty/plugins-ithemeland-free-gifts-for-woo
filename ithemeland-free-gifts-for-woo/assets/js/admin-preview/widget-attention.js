(function (window) {
    "use strict";

    var controllers = new WeakMap();
    window.WGBAttention = {
        attach: function (button, root, enabled) {
            if (!button || !root) return null;
            if (controllers.has(button)) return controllers.get(button);
            var motion = window.matchMedia('(prefers-reduced-motion: reduce)');
            var original = button.style.getPropertyValue('transform');
            var priority = button.style.getPropertyPriority('transform');
            var frame = null, previous = null, elapsed = 0, active = false;
            var hovering = false, focused = false, destroyed = false;

            function restore() {
                if (original) button.style.setProperty('transform', original, priority);
                else button.style.removeProperty('transform');
            }
            function tick(time) {
                frame = null;
                if (!button.isConnected) { destroy(); return; }
                if (previous !== null) elapsed = (elapsed + time - previous) % 1200;
                previous = time;
                // A continuous cosine has no hold frames or abrupt direction changes.
                var scale = 1 + 0.035 * (1 - Math.cos(elapsed * Math.PI / 600));
                button.style.setProperty('transform', 'translate3d(0,0,0) scale(' + scale.toFixed(6) + ')', 'important');
                frame = window.requestAnimationFrame(tick);
            }
            function sync() {
                if (destroyed) return;
                var next = button.isConnected && enabled() && !root.closest('[hidden]') && !motion.matches;
                if (!next) {
                    active = false;
                    elapsed = 0;
                    restore();
                } else active = true;
                if (!active || document.hidden || hovering || focused) {
                    if (frame !== null) window.cancelAnimationFrame(frame);
                    frame = null;
                    previous = null;
                } else if (frame === null) {
                    previous = null;
                    frame = window.requestAnimationFrame(tick);
                }
            }
            function enter() { hovering = true; sync(); }
            function leave() { hovering = false; sync(); }
            function focus() { focused = true; sync(); }
            function blur() { focused = false; sync(); }
            function destroy() {
                destroyed = true;
                if (frame !== null) window.cancelAnimationFrame(frame);
                observer.disconnect();
                document.removeEventListener('visibilitychange', sync);
                if (motion.removeEventListener) motion.removeEventListener('change', sync);
                else motion.removeListener(sync);
                button.removeEventListener('mouseenter', enter);
                button.removeEventListener('mouseleave', leave);
                button.removeEventListener('focus', focus);
                button.removeEventListener('blur', blur);
                restore();
                controllers.delete(button);
            }
            var observer = new MutationObserver(sync);
            // Ignore style writes made on each frame; they must not restart the clock.
            var node = button;
            while (node && node !== document.documentElement) {
                observer.observe(node, { attributes: true, attributeFilter: ['class', 'hidden'] });
                node = node.parentElement;
            }
            document.addEventListener('visibilitychange', sync);
            if (motion.addEventListener) motion.addEventListener('change', sync);
            else motion.addListener(sync);
            button.addEventListener('mouseenter', enter);
            button.addEventListener('mouseleave', leave);
            button.addEventListener('focus', focus);
            button.addEventListener('blur', blur);
            var controller = { sync: sync, destroy: destroy };
            controllers.set(button, controller);
            sync();
            return controller;
        }
    };
})(window);
