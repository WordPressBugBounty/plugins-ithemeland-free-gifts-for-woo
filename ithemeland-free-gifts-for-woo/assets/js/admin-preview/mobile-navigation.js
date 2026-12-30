(function () {
    'use strict';
    function init() {
        document.querySelectorAll('#wgb-body .wgb-mobile-nav-select > select').forEach(function (select) {
            var list = select.parentElement.nextElementSibling;
            if (!list) return;
            var links = Array.from(list.querySelectorAll('a[href]'));
            var selected = select.value;
            select.addEventListener('change', function () {
                var link = links[Number(select.value)];
                select.value = selected;
                if (link && !link.matches('.selected,.active,[aria-current="page"]')) link.click();
            });
        });
    }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
    else init();
})();
