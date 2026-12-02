/**
 * iSearch Admin Table, Filter Bar & DateRangePicker Controller
 * Reusable across all admin list pages.
 */
(function ($) {
    'use strict';

    $(function () {
        /* ── 1. Collapsible Filter Panel Smooth Slide Toggle ── */
        $(document).on('click', '[data-at-filter-toggle]', function () {
            var $btn = $(this);
            var targetSelector = $btn.data('at-filter-toggle');
            var $panel = targetSelector ? $(targetSelector) : $btn.closest('.at-section').find('[data-at-filter-panel]').first();
            if (!$panel.length) return;

            var isOpen = $panel.is(':visible');
            $panel.stop(true, true).slideToggle(240, function () {
                $panel.toggleClass('is-open', !isOpen);
            });
            $btn.toggleClass('is-open', !isOpen);
            $btn.attr('aria-expanded', String(!isOpen));
        });

        /* ── 1b. Searchable Select2 Filter Dropdowns ── */
        if ($.fn.select2) {
            $('[data-at-select2]').each(function () {
                var $sel = $(this);
                $sel.select2({
                    width: '100%',
                    placeholder: $sel.data('placeholder') || 'Select',
                    allowClear: true
                });
            });

            // Ensure Reset button also clears Select2 UI
            $(document).on('click', '[data-at-reset]', function () {
                $(this).closest('form').find('[data-at-select2]').val('').trigger('change');
            });
        }

        /* ── 2. DateRangePicker Initialization ── */
        if ($.fn.daterangepicker && typeof moment !== 'undefined') {
            $('[data-at-daterange]').each(function () {
                var $input = $(this);
                var $clearBtn = $input.siblings('[data-at-date-clear]');
                var existing = $.trim($input.val());

                var syncClearBtn = function () {
                    if ($clearBtn.length) {
                        $clearBtn.toggleClass('is-visible', $.trim($input.val()).length > 0);
                    }
                };

                var options = {
                    autoUpdateInput: false,
                    opens: 'left',
                    drops: 'down',
                    locale: {
                        format: 'DD-MM-YYYY',
                        separator: ' - ',
                        applyLabel: 'Apply',
                        cancelLabel: 'Clear',
                        fromLabel: 'From',
                        toLabel: 'To',
                        customRangeLabel: 'Custom Range'
                    },
                    ranges: {
                        'Today': [moment(), moment()],
                        'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                        'Last 7 Days': [moment().subtract(6, 'days'), moment()],
                        'Last 30 Days': [moment().subtract(29, 'days'), moment()],
                        'This Month': [moment().startOf('month'), moment().endOf('month')],
                        'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
                    }
                };

                if (existing && existing.indexOf(' - ') !== -1) {
                    var parts = existing.split(' - ');
                    var start = moment(parts[0], 'DD-MM-YYYY', true);
                    var end = moment(parts[1], 'DD-MM-YYYY', true);
                    if (start.isValid() && end.isValid()) {
                        options.startDate = start;
                        options.endDate = end;
                    }
                }

                $input.daterangepicker(options);
                syncClearBtn();

                $input.on('apply.daterangepicker', function (ev, picker) {
                    $(this).val(
                        picker.startDate.format('DD-MM-YYYY') + ' - ' + picker.endDate.format('DD-MM-YYYY')
                    ).trigger('change');
                    syncClearBtn();
                });

                $input.on('cancel.daterangepicker', function () {
                    $(this).val('').trigger('change');
                    syncClearBtn();
                });

                if ($clearBtn.length) {
                    $clearBtn.on('click', function (e) {
                        e.stopPropagation();
                        $input.val('').trigger('change');
                        syncClearBtn();
                    });
                }
            });
        }

        /* ── 3. AJAX Pagination, Per-Page & Server Filter (No Page Reload) ── */
        function loadAjaxTable($section, targetUrl, pushHistory) {
            var $card = $section.find('.at-card').first();
            if (!$card.length) {
                window.location.href = targetUrl;
                return;
            }

            $card.addClass('is-loading');

            fetch(targetUrl, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
                .then(function (res) {
                    if (!res.ok) throw new Error('Request failed');
                    return res.text();
                })
                .then(function (html) {
                    var doc = new DOMParser().parseFromString(html, 'text/html');
                    var newCard = doc.querySelector('.at-section .at-card');
                    if (!newCard) {
                        window.location.href = targetUrl;
                        return;
                    }

                    $card.html(newCard.innerHTML);
                    upgradeConfirmForms($card[0]);

                    var newCount = doc.querySelector('.at-header__count');
                    var $curCount = $section.find('.at-header__count');
                    if (newCount && $curCount.length) {
                        $curCount.text(newCount.textContent);
                    }

                    var wrap = $card.find('.at-table-wrap')[0];
                    if (wrap) wrap.scrollTop = 0;

                    if (pushHistory !== false && window.history && window.history.pushState) {
                        window.history.pushState({ atAjaxUrl: targetUrl }, '', targetUrl);
                    }
                })
                .catch(function () {
                    window.location.href = targetUrl;
                })
                .finally(function () {
                    $card.removeClass('is-loading');
                });
        }

        $(document).on('change', '[data-at-per-page]', function () {
            var $section = $(this).closest('.at-section');
            var url = new URL(window.location.href);
            url.searchParams.set('per_page', $(this).val());
            url.searchParams.delete('page');
            loadAjaxTable($section, url.toString(), true);
        });

        $(document).on('click', '.at-pagination a.page-link', function (e) {
            var href = $(this).attr('href');
            if (!href || href === '#') return;
            e.preventDefault();
            loadAjaxTable($(this).closest('.at-section'), href, true);
        });

        $(document).on('submit', '[data-at-filter-form]', function (e) {
            e.preventDefault();
            var $form = $(this);
            var $section = $form.closest('.at-section');
            var url = new URL($form.attr('action') || window.location.href, window.location.origin);
            url.search = new URLSearchParams(new FormData(this)).toString();
            loadAjaxTable($section, url.toString(), true);
        });

        window.addEventListener('popstate', function () {
            var $section = $('.at-section').first();
            if ($section.length && $section.find('.at-pagination').length) {
                loadAjaxTable($section, window.location.href, false);
            }
        });

        /* ── 3b. Global SweetAlert2 Delete Confirmation (replaces native confirm()) ── */
        function upgradeConfirmForms(scope) {
            $(scope || document).find('form[onsubmit*="confirm("]').each(function () {
                var $form = $(this);
                var attr = $form.attr('onsubmit') || '';
                var match = attr.match(/confirm\((['"])(.*?)\1\)/);
                if (match && match[2]) {
                    $form.attr('data-at-confirm', match[2]);
                } else {
                    $form.attr('data-at-confirm', 'Are you sure you want to delete this item?');
                }
                $form.removeAttr('onsubmit');
            });
        }

        upgradeConfirmForms(document);

        $(document).on('click', '[data-at-blocked]', function (e) {
            e.preventDefault();
            var msg = $(this).attr('data-at-blocked') || 'This item cannot be deleted.';
            if (typeof alertify !== 'undefined') {
                alertify.alert('Cannot Delete', msg).set({ movable: false, transition: 'zoom' });
            } else {
                window.alert(msg);
            }
        });

        $(document).on('submit', 'form[data-at-confirm]', function (e) {
            var $form = $(this);
            if ($form.data('at-confirmed')) return true;

            e.preventDefault();
            var message = $form.attr('data-at-confirm') || 'Are you sure you want to delete this item?';

            if (typeof alertify !== 'undefined') {
                alertify.confirm('Confirm Delete', message,
                    function () {
                        $form.data('at-confirmed', true);
                        $form[0].submit();
                    },
                    function () {}
                ).set({
                    labels: { ok: 'Yes, Delete', cancel: 'Cancel' },
                    defaultFocus: 'cancel',
                    movable: false,
                    transition: 'zoom'
                });
            } else if (window.confirm(message)) {
                $form.data('at-confirmed', true);
                $form[0].submit();
            }
        });

        /* ── 4. Client-side DataTable + Filter + DateRange Support ── */
        if ($.fn.DataTable) {
            $('table[data-at-datatable]').each(function () {
                var $table = $(this);
                var $section = $table.closest('.at-section');
                var $filterForm = $section.find('[data-at-client-filter]');
                var dateColAttr = $table.data('date-col');
                var dateColIndex = (dateColAttr !== undefined && dateColAttr !== '') ? parseInt(dateColAttr, 10) : -1;

                var dt = $table.DataTable({
                    pageLength: 10,
                    lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
                    order: [],
                    dom: 'rt<"at-footer"<"at-footer__left"i><"at-footer__right"lp>>',
                    language: {
                        lengthMenu: 'Show _MENU_ entries',
                        info: 'Showing _START_ to _END_ of _TOTAL_ entries',
                        infoEmpty: 'Showing 0 to 0 of 0 entries',
                        paginate: {
                            previous: 'Previous',
                            next: 'Next'
                        },
                        emptyTable: 'No records found.'
                    },
                    columnDefs: [
                        { orderable: false, targets: -1 }
                    ],
                    initComplete: function () {
                        var $wrapper = $table.closest('.dataTables_wrapper');
                        var $wrap = $table.closest('.at-table-wrap');
                        var $footer = $wrapper.find('.at-footer');
                        if ($wrap.length && $footer.length) {
                            $wrap.after($footer);
                        }
                    }
                });

                if ($filterForm.length) {
                    // Register custom DataTable filter for this table
                    $.fn.dataTable.ext.search.push(function (settings, data, dataIndex) {
                        if (settings.nTable !== $table[0]) return true;

                        // Dropdown column filters: [data-col-filter="COL_INDEX"]
                        var match = true;
                        $filterForm.find('[data-col-filter]').each(function () {
                            var val = $.trim($(this).val()).toLowerCase();
                            var colIdx = parseInt($(this).data('col-filter'), 10);
                            if (val && !isNaN(colIdx)) {
                                var cellText = $.trim((data[colIdx] || '').replace(/<[^>]*>/g, '')).toLowerCase();
                                if (cellText.indexOf(val) === -1) {
                                    match = false;
                                    return false;
                                }
                            }
                        });
                        if (!match) return false;

                        // Date range filter
                        if (dateColIndex >= 0 && typeof moment !== 'undefined') {
                            var rangeVal = $.trim($filterForm.find('[data-at-daterange]').val());
                            if (rangeVal && rangeVal.indexOf(' - ') !== -1) {
                                var parts = rangeVal.split(' - ');
                                var start = moment(parts[0], 'DD-MM-YYYY', true).startOf('day');
                                var end = moment(parts[1], 'DD-MM-YYYY', true).endOf('day');
                                var rowNode = dt.row(dataIndex).node();
                                var rawDate = $(rowNode).find('td').eq(dateColIndex).data('date') || data[dateColIndex] || '';
                                var rowDate = moment($.trim(String(rawDate)), ['YYYY-MM-DD', 'DD-MM-YYYY', 'DD-MMM-YYYY'], true);

                                if (start.isValid() && end.isValid() && rowDate.isValid()) {
                                    if (rowDate.isBefore(start) || rowDate.isAfter(end)) {
                                        return false;
                                    }
                                }
                            }
                        }

                        return true;
                    });

                    // Submit / Search button
                    $filterForm.on('submit', function (e) {
                        e.preventDefault();
                        var searchVal = $.trim($filterForm.find('[name="search"]').val() || '');
                        dt.search(searchVal).draw();
                    });

                    // Reset button: reload page cleanly
                    $filterForm.on('click', '[data-at-reset]', function (e) {
                        e.preventDefault();
                        window.location.href = window.location.pathname;
                    });
                }
            });
        }
    });
})(jQuery);
