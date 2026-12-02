{{--
    Section preview popup. Any element with class "js-section-preview" and
    data-url (+ optional data-name) opens it - also buttons added later by JS.
    Usage: @include('admin.modules.SectionTemplate._preview-modal')
--}}
<div class="modal fade" id="sectionPreviewModal" tabindex="-1" aria-labelledby="sectionPreviewTitle" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header" style="background:#F8FAFC;border-bottom:1px solid #E2E8F0;padding:14px 20px;">
                <div class="d-flex align-items-center gap-3 min-w-0">
                    <div class="d-inline-flex align-items-center justify-content-center rounded-3 flex-shrink-0"
                         style="width:38px;height:38px;background:#E6F0FF;color:#2563EB;">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <h5 class="modal-title text-truncate mb-0" id="sectionPreviewTitle" style="font-size:15.5px;font-weight:700;color:#1E293B;">Preview</h5>
                        <p class="mb-0 text-muted" style="font-size:12px;">Default section layout preview — your text and images replace it once filled.</p>
                    </div>
                </div>
                <button type="button" class="enq-modal__close flex-shrink-0" data-bs-dismiss="modal" aria-label="Close">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M18 6 6 18"/><path d="m6 6 12 12"/>
                    </svg>
                </button>
            </div>
            <div class="modal-body" style="padding:16px 20px;background:#FFFFFF;">
                @include('admin.modules.SectionTemplate._preview-frame', ['frameId' => 'sectionPreviewFrame', 'src' => ''])
            </div>
            <div class="modal-footer" style="background:#F8FAFC;border-top:1px solid #E2E8F0;padding:10px 20px;">
                <button type="button" class="btn btn-secondary btn-sm px-3" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    (function () {
        var modalEl = document.getElementById('sectionPreviewModal');
        if (!modalEl) return;
        var modal = bootstrap.Modal.getOrCreateInstance(modalEl);

        document.addEventListener('click', function (e) {
            var btn = e.target.closest('.js-section-preview');
            if (!btn || !btn.dataset.url) return;
            e.preventDefault();
            e.stopPropagation(); // e.g. don't toggle the section's collapse in the page builder
            document.getElementById('sectionPreviewTitle').textContent = 'Preview: ' + (btn.dataset.name || '');
            modal.show();
            window.SectionPreview.load('sectionPreviewFrame', btn.dataset.url);
        }, true);

        // stop sliders / animations of the previewed section when the popup closes
        modalEl.addEventListener('hidden.bs.modal', function () {
            document.getElementById('sectionPreviewFrame').src = 'about:blank';
        });
    })();
</script>
@endpush
