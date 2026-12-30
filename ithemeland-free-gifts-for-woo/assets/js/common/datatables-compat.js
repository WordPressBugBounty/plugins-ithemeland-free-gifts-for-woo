/* Keep GIFTiT's established table presentation while using current DataTables. */
(function (window, $) {
    'use strict';
    var DT = $.fn.dataTable;
    if (!DT) return;

    DT.ext.renderer.pagingButton.wgblClassic = function (settings, type, content, active, disabled) {
        var node = document.createElement(type === 'ellipsis' ? 'span' : 'a');
        node.className = type === 'ellipsis' ? 'ellipsis' : 'paginate_button' + (active ? ' current' : '') + (disabled ? ' disabled' : '');
        node.textContent = content;
        if (type !== 'ellipsis') {
            node.setAttribute('aria-controls', new DT.Api(settings).table().node().id);
            node.setAttribute('role', 'link');
            node.tabIndex = disabled ? -1 : 0;
        }
        return { display: node, clicker: node };
    };

    DT.ext.renderer.pagingContainer.wgblClassic = function (settings, buttons) {
        var result = [], numbers = null;
        buttons.forEach(function (button) {
            var numbered = !button.classList.contains('previous') && !button.classList.contains('next') && !button.classList.contains('first') && !button.classList.contains('last');
            if (numbered) {
                if (!numbers) { numbers = document.createElement('span'); result.push(numbers); }
                numbers.appendChild(button);
            } else { numbers = null; result.push(button); }
        });
        return result;
    };

    window.WGBLDataTables = {
        options: function (options) {
            var previousRow = options && options.rowCallback;
            var previousInit = options && options.initComplete;
            var result = $.extend(true, {}, {
                dom: 'lfrtip',
                pagingType: 'simple_numbers',
                orderDescReverse: true,
                classes: {
                    container: 'dataTables_wrapper no-footer wgbl-datatable',
                    empty: { row: 'dataTables_empty' },
                    info: { container: 'dataTables_info' },
                    length: { container: 'dataTables_length', select: '' },
                    search: { container: 'dataTables_filter', input: '' },
                    processing: { container: 'dataTables_processing' },
                    order: { canAsc: 'sorting', canDesc: 'sorting', isAsc: 'sorting_asc', isDesc: 'sorting_desc', none: 'sorting_disabled', position: 'sorting_' },
                    paging: { container: 'dataTables_paginate paging_simple_numbers', button: 'paginate_button', active: 'current', disabled: 'disabled', nav: '' }
                },
                language: {
                    lengthMenu: 'Show _MENU_ entries',
                    info: 'Showing _START_ to _END_ of _TOTAL_ entries',
                    infoEmpty: 'Showing 0 to 0 of 0 entries',
                    infoFiltered: '(filtered from _MAX_ total entries)',
                    emptyTable: 'No data available in table',
                    zeroRecords: 'No matching records found',
                    search: 'Search:',
                    paginate: { first: 'First', previous: 'Previous', next: 'Next', last: 'Last' }
                },
                renderer: { pagingButton: 'wgblClassic', pagingContainer: 'wgblClassic' },
                orderSequence: ['asc', 'desc'],
                columnDefs: [{ targets: '_all', orderSequence: ['asc', 'desc'] }]
            }, options || {});
            result.rowCallback = function (row) {
                row.classList.toggle('odd', arguments[2] % 2 === 0);
                row.classList.toggle('even', arguments[2] % 2 !== 0);
                if (previousRow) previousRow.apply(this, arguments);
            };
            result.initComplete = function (settings, json) {
                var api = new DT.Api(settings);
                var filter = $(api.table().container()).find('.dataTables_filter');
                // DataTables 3 separates label/input; retain the established CSS structure.
                var label = filter.find('label').first(), input = filter.children('input');
                if (label.length && input.length) label.append(input);
                if (previousInit) previousInit.call(this, settings, json);
            };
            if (result.buttons) {
                // Explicitly retain the previous PDF paper size and omit added footer rows.
                result.buttons = result.buttons.map(function normalize(button) {
                    if (typeof button === 'string') return { extend: button, footer: false, pageSize: 'A4', orientation: 'portrait' };
                    var copy = $.extend(true, {}, button);
                    if (copy.buttons) copy.buttons = copy.buttons.map(normalize);
                    return copy;
                });
            }
            return result;
        }
    };
})(window, jQuery);
