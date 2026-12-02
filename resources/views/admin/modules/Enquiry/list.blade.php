@extends('admin.layouts.app')

@section('page-title', 'Enquiries')

@section('content')
<section class="section at-section">
    <div class="container-fluid">

        @include('admin.components.table.header', [
            'title' => 'Enquiries',
            'showFilter' => true,
        ])

        @php
            $formOptions = collect($forms ?? [])->mapWithKeys(fn ($f) => [$f => $f])->all();
        @endphp

        @include('admin.components.table.filter', [
            'mode' => 'client',
            'searchPlaceholder' => 'Search name, email, phone, IP or URL...',
            'selects' => [
                ['name' => 'form', 'label' => 'Form', 'options' => $formOptions],
                ['name' => 'status', 'label' => 'Status', 'options' => ['pending' => 'Pending', 'in-progress' => 'In Progress', 'completed' => 'Completed']],
            ],
        ])

        {{-- ══ COMPACT KPI SUMMARY STRIP ══ --}}
        <div class="row g-3 mb-3">
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="af-card mb-0 p-3 d-flex align-items-center gap-3">
                    <div class="d-flex align-items-center justify-content-center rounded-3 flex-shrink-0" style="width:42px;height:42px;background:#E6F0FF;color:#2563EB;">
                        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                    </div>
                    <div class="min-w-0">
                        <div class="fw-bold fs-5 lh-1" style="color:#1E293B;" id="stat-total">—</div>
                        <div class="small text-muted fw-semibold mt-1">Total Enquiries</div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="af-card mb-0 p-3 d-flex align-items-center gap-3">
                    <div class="d-flex align-items-center justify-content-center rounded-3 flex-shrink-0" style="width:42px;height:42px;background:#FFEDD5;color:#C2410C;">
                        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    </div>
                    <div class="min-w-0">
                        <div class="fw-bold fs-5 lh-1" style="color:#1E293B;" id="stat-pending">—</div>
                        <div class="small text-muted fw-semibold mt-1">Pending</div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="af-card mb-0 p-3 d-flex align-items-center gap-3">
                    <div class="d-flex align-items-center justify-content-center rounded-3 flex-shrink-0" style="width:42px;height:42px;background:#F3E8FF;color:#7C3AED;">
                        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 4 23 10 17 10"/><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"/></svg>
                    </div>
                    <div class="min-w-0">
                        <div class="fw-bold fs-5 lh-1" style="color:#1E293B;" id="stat-progress">—</div>
                        <div class="small text-muted fw-semibold mt-1">In Progress</div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="af-card mb-0 p-3 d-flex align-items-center gap-3">
                    <div class="d-flex align-items-center justify-content-center rounded-3 flex-shrink-0" style="width:42px;height:42px;background:#FCE7F3;color:#DB2777;">
                        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                    </div>
                    <div class="min-w-0">
                        <div class="fw-bold fs-5 lh-1" style="color:#1E293B;" id="stat-completed">—</div>
                        <div class="small text-muted fw-semibold mt-1">Completed</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ══ COMMON TABLE CARD ══ --}}
        <div class="at-card">
            <div class="at-card__body">
                <div class="at-table-wrap">
                    <table id="enquiryTable" class="at-table">
                        <thead>
                            <tr>
                                <th>Service</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Website URL</th>
                                <th>Page / Form</th>
                                <th>IP Address</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>

    </div>
</section>

{{-- ══ VIEW ENQUIRY MODAL ══ --}}
<div class="modal fade enq-modal" id="viewModal" tabindex="-1" aria-labelledby="viewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg" style="max-width: 720px;">
        <div class="modal-content">

            {{-- Modal Header --}}
            <div class="modal-header">
                <div class="enq-modal__header-left">
                    <div class="enq-modal__header-icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="2" y="4" width="20" height="16" rx="2"/>
                            <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                        </svg>
                    </div>
                    <div>
                        <h5 class="modal-title" id="viewModalLabel">Enquiry Details</h5>
                        <p class="enq-modal__header-sub">Full enquiry information</p>
                    </div>
                </div>
                <button type="button" class="enq-modal__close" data-bs-dismiss="modal" aria-label="Close">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M18 6 6 18"/><path d="m6 6 12 12"/>
                    </svg>
                </button>
            </div>

            {{-- Modal Body --}}
            <div class="modal-body">

                {{-- Top row — product + status --}}
                <div class="enq-modal__top-row">
                    <div class="enq-modal__field enq-modal__field--highlight">
                        <span class="enq-modal__field-label">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg>
                            Service
                        </span>
                        <span class="enq-modal__field-value" id="v_product">—</span>
                    </div>
                    <div class="enq-modal__field enq-modal__field--status">
                        <span class="enq-modal__field-label">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            Status
                        </span>
                        <span class="enq-modal__field-value" id="v_status">—</span>
                    </div>
                </div>

                {{-- Grid of fields --}}
                <div class="enq-modal__grid">

                    <div class="enq-modal__field">
                        <span class="enq-modal__field-label">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                            Name
                        </span>
                        <span class="enq-modal__field-value" id="v_name">—</span>
                    </div>

                    <div class="enq-modal__field">
                        <span class="enq-modal__field-label">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                            Email
                        </span>
                        <span class="enq-modal__field-value" id="v_email">—</span>
                    </div>

                    <div class="enq-modal__field">
                        <span class="enq-modal__field-label">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                            Phone
                        </span>
                        <span class="enq-modal__field-value" id="v_phone">—</span>
                    </div>

                    <div class="enq-modal__field">
                        <span class="enq-modal__field-label">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
                            Website URL
                        </span>
                        <span class="enq-modal__field-value" id="v_url">—</span>
                    </div>

                    <div class="enq-modal__field">
                        <span class="enq-modal__field-label">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18"/><path d="M9 21V9"/></svg>
                            Source Form
                        </span>
                        <span class="enq-modal__field-value" id="v_source_form">—</span>
                    </div>

                    <div class="enq-modal__field">
                        <span class="enq-modal__field-label">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
                            Source Page
                        </span>
                        <span class="enq-modal__field-value" id="v_source_url">—</span>
                    </div>

                    <div class="enq-modal__field">
                        <span class="enq-modal__field-label">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                            IP Address
                        </span>
                        <span class="enq-modal__field-value" id="v_ip">—</span>
                    </div>

                    <div class="enq-modal__field">
                        <span class="enq-modal__field-label">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                            Submitted
                        </span>
                        <span class="enq-modal__field-value" id="v_created">—</span>
                    </div>

                </div>

                {{-- Message — full width --}}
                <div class="enq-modal__field enq-modal__field--full">
                    <span class="enq-modal__field-label">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                        Message
                    </span>
                    <span class="enq-modal__field-value enq-modal__field-value--message" id="v_message">—</span>
                </div>

                {{-- Extra fields a form collected (company, budget, ...) — stored in extra_data --}}
                <div class="enq-modal__grid mt-3 d-none" id="v_extra_wrap"></div>

                <div class="enq-modal__field enq-modal__field--full mt-2">
                    <span class="enq-modal__field-label">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
                        Browser / Device
                    </span>
                    <span class="enq-modal__field-value small text-muted fw-normal" id="v_user_agent">—</span>
                </div>

            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm px-3" data-bs-dismiss="modal">Close</button>
            </div>

        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    $(document).ready(function () {

        // ── CSRF setup ──
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        // Everything below comes from website visitors - always render it as text
        const esc = (v) => String(v ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' }[c]));
        const safeUrl = (u) => /^https?:\/\//i.test(String(u || '')) ? esc(u) : '#';

        // ── DataTable Init ──
        let $enqFilterForm = $('[data-at-client-filter]');
        let table = $('#enquiryTable').DataTable({
            processing: true,
            serverSide: true,
            stripeClasses: [],
            pageLength: 10,
            lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
            dom: 'rt<"at-footer"<"at-footer__left"i><"at-footer__right"lp>>',
            language: {
                lengthMenu: 'Show _MENU_ entries',
                info: 'Showing _START_ to _END_ of _TOTAL_ entries',
                infoEmpty: 'Showing 0 to 0 of 0 entries',
                paginate: { previous: 'Previous', next: 'Next' },
                emptyTable: 'No enquiries found.'
            },
            ajax: {
                url: "{{ route('enquiries.index') }}",
                data: function (d) {
                    d.form = $enqFilterForm.find('[name="form"]').val() || '';
                    d.status = $enqFilterForm.find('[name="status"]').val() || '';
                    d.date_range = $enqFilterForm.find('[name="date_range"]').val() || '';
                }
            },

            columns: [
                {
                    data: 'product_name',
                    name: 'product_name',
                    render: function(data) {
                        if (!data) return '<span class="text-muted">—</span>';
                        let formatted = data.charAt(0).toUpperCase() + data.slice(1);
                        return `<span class="fw-semibold text-dark">${esc(formatted)}</span>`;
                    }
                },
                {
                    data: 'full_name',
                    name: 'full_name',
                    render: function(data) {
                        if (!data) return '<span class="text-muted">—</span>';
                        let formatted = data.charAt(0).toUpperCase() + data.slice(1);
                        let initials = formatted.split(' ').map(w => w[0]).join('').substring(0, 2).toUpperCase();
                        return `<div class="d-flex align-items-center gap-2">
                                    <span class="d-inline-flex align-items-center justify-content-center rounded-2 fw-bold flex-shrink-0" style="width:28px;height:28px;font-size:11px;background:#E6F0FF;color:#2563EB;">${esc(initials)}</span>
                                    <span class="fw-semibold text-dark text-truncate" style="max-width:130px;" title="${esc(formatted)}">${esc(formatted)}</span>
                                </div>`;
                    }
                },
                {
                    data: 'email',
                    name: 'email',
                    render: function(data) {
                        if (!data) return '<span class="text-muted">—</span>';
                        return `<span class="d-inline-block text-muted text-truncate" style="max-width:165px;" title="${esc(data)}">${esc(data)}</span>`;
                    }
                },
                {
                    data: 'phone',
                    name: 'phone',
                    render: function(data) {
                        return `<span class="text-muted text-nowrap">${esc(data)}</span>`;
                    }
                },
                {
                    data: 'url',
                    name: 'url',
                    render: function(data) {
                        if (!data || data === 'NA') return '<span class="text-muted">—</span>';
                        return `<a href="${safeUrl(data)}" target="_blank" rel="noopener noreferrer" class="d-inline-block text-truncate text-decoration-none px-2 py-1 rounded-2" style="max-width:160px;font-size:12px;background:#EFF6FF;color:#2563EB;border:1px solid #DBEAFE;" title="${esc(data)}">${esc(data)}</a>`;
                    }
                },
                {
                    data: 'page',
                    name: 'page',
                    render: function (page, type, row) {
                        const form = row.source && row.source.form ? row.source.form : 'Unknown Form';
                        let html = '';
                        if (page && page.url) {
                            const label = page.name ? esc(page.name) : esc(page.path || page.url);
                            html += `<div class="text-truncate" style="max-width:170px;"><a href="${safeUrl(page.url)}" target="_blank" rel="noopener noreferrer" class="fw-semibold text-decoration-none" style="color:#2563EB;" title="${esc(page.url)}">${label}</a></div>`;
                            if (page.name) html += `<div class="text-muted small text-truncate" style="max-width:170px;" title="${esc(page.path)}">${esc(page.path)}</div>`;
                        } else {
                            html += '<div class="text-muted small">Page not recorded</div>';
                        }
                        return html + `<span class="d-inline-block mt-1" style="background:#F1F5F9;color:#334155;border:1px solid #CBD5E1;font-size:11px;font-weight:600;padding:2px 8px;border-radius:6px;">${esc(form)}</span>`;
                    },
                    orderable: false
                },
                {
                    data: 'ip',
                    name: 'ip',
                    render: function (ip) {
                        return ip ? `<code class="small text-nowrap" style="color:#EC4899;">${esc(ip)}</code>` : '<span class="text-muted">—</span>';
                    },
                    orderable: false
                },
                {
                    data: 'status',
                    name: 'status',
                    render: function(data) {
                        let cls = 'at-status--pending', text = 'Pending';
                        if (data === 'in-progress') {
                            cls = 'at-status--progress';
                            text = 'In Progress';
                        } else if (data === 'completed') {
                            cls = 'at-status--completed';
                            text = 'Completed';
                        }
                        return `<span class="at-status ${cls} status-btn">${text}</span>`;
                    },
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'created_at',
                    name: 'created_at',
                    render: function(data) {
                        return `<span class="text-muted text-nowrap small">${esc(data)}</span>`;
                    }
                },
                { data: 'actions', orderable: false, searchable: false }
            ],

            createdRow: function (row, data, dataIndex) {
                if (data.status.includes('pending'))     $(row).addClass('row-pending');
                if (data.status.includes('in-progress')) $(row).addClass('row-progress');
                if (data.status.includes('completed'))   $(row).addClass('row-completed');
            },

            // Move .at-footer outside .at-table-wrap to match all other tables
            initComplete: function () {
                let api = this.api();
                let $wrap = $('#enquiryTable').closest('.at-table-wrap');
                let $footer = $wrap.find('.at-footer');
                if ($wrap.length && $footer.length) {
                    $wrap.after($footer);
                }
                updateStats(api);
            },

            drawCallback: function () {
                updateStats(this.api());
                if ($.fn.select2) {
                    $('#enquiryTable .statusChange').each(function () {
                        const $sel = $(this);
                        if ($sel.hasClass('select2-hidden-accessible')) {
                            $sel.select2('destroy');
                        }
                        $sel.select2({
                            minimumResultsForSearch: Infinity,
                            width: '122px',
                            dropdownCssClass: 'at-select2-dropdown'
                        });
                    });
                }
            }
        });

        $enqFilterForm.on('submit', function (e) {
            e.preventDefault();
            let q = $.trim($enqFilterForm.find('[name="search"]').val() || '');
            table.search(q).ajax.reload();
        });

        $enqFilterForm.on('click', '[data-at-reset]', function (e) {
            e.preventDefault();
            window.location.href = window.location.pathname;
        });

        // ── Stat card counter updater ──
        function updateStats(api) {
            // Totals for all enquiries come with the table data (EnquiryController@index)
            const stats = (api.ajax.json() || {}).stats;
            if (stats) {
                $('#stat-total').text(stats.total);
                $('#stat-pending').text(stats.pending);
                $('#stat-progress').text(stats['in-progress']);
                $('#stat-completed').text(stats.completed);
                return;
            }
            let info = api.page.info();
            $('#stat-total').text(info.recordsTotal);

            // Count by status from visible rows (approx — for full accuracy use server response)
            let pending = 0, progress = 0, completed = 0;
            api.rows({ search: 'applied' }).data().each(function(d) {
                if (d.status === 'pending')     pending++;
                if (d.status === 'in-progress') progress++;
                if (d.status === 'completed')   completed++;
            });
            $('#stat-pending').text(pending);
            $('#stat-progress').text(progress);
            $('#stat-completed').text(completed);
        }

        // ── View Modal ──
        $(document).on('click', '.viewBtn', function () {
            let id = $(this).data('id');
            $.get(`/admin/enquiries/${id}`, function (data) {
                $('#v_product').text(data.product ? data.product.name : 'NA');
                $('#v_name').text(data.full_name);
                $('#v_email').text(data.email);
                $('#v_phone').text(data.phone);
                $('#v_url').text(data.url !== 'NA' && data.url !== null ? data.url : 'NA');
                $('#v_message').text(data.message ? data.message : 'NA');
                $('#v_source_form').text(data.source_form || 'Unknown Form');
                const page = data.page || {};
                $('#v_source_url').empty();
                if (page.url) {
                    $('#v_source_url').append($('<a target="_blank" rel="noopener noreferrer"></a>')
                        .attr('href', /^https?:\/\//i.test(page.url) ? page.url : '#')
                        .text(page.name ? page.name + ' (' + page.path + ')' : page.url));
                } else {
                    $('#v_source_url').text('NA');
                }
                $('#v_created').text(data.created_at || 'NA');
                $('#v_user_agent').text(data.user_agent || 'NA');
                $('#v_ip').text(data.ip_address || 'NA');

                // Extra form fields: key => value, rendered as text (never HTML)
                const $extra = $('#v_extra_wrap').empty();
                const extra = data.extra_data || {};
                Object.keys(extra).forEach(function (key) {
                    const label = key.replace(/[_-]+/g, ' ').replace(/\b\w/g, c => c.toUpperCase());
                    const $field = $('<div class="enq-modal__field"></div>');
                    $field.append($('<span class="enq-modal__field-label"></span>').append(document.createTextNode(label)));
                    $field.append($('<span class="enq-modal__field-value"></span>').text(extra[key]));
                    $extra.append($field);
                });
                // Job applications: resume download
                if (data.resume_url) {
                    const $resume = $('<div class="enq-modal__field"></div>');
                    $resume.append('<span class="enq-modal__field-label">Resume</span>');
                    $resume.append($('<a class="enq-modal__field-value" target="_blank" rel="noopener">Download resume</a>').attr('href', data.resume_url));
                    $extra.append($resume);
                }
                $extra.toggleClass('d-none', $extra.children().length === 0);

                // Style status badge inside modal
                const statusMap = {
                    'pending': { cls: 'at-status--pending', label: 'Pending' },
                    'in-progress': { cls: 'at-status--progress', label: 'In Progress' },
                    'completed': { cls: 'at-status--completed', label: 'Completed' }
                };
                const st = statusMap[data.status] || { cls: 'at-status--pending', label: data.status || 'Pending' };
                $('#v_status').html(`<span class="at-status ${st.cls}">${esc(st.label)}</span>`);

                $('#viewModal').modal('show');
            });
        });

        // ── Status Change AJAX ──
        $(document).on('change', '.statusChange', function () {
            let id = $(this).data('id');
            let status = $(this).val();

            $.ajax({
                url: '/admin/enquiry/' + id + '/status',
                type: 'POST',
                data: { status: status },
                success: function (response) {
                    if (window.alertify) {
                        alertify.success(response.message || 'Status updated');
                    }
                    table.ajax.reload(null, false);
                }
            });
        });

    });
</script>
@endpush
