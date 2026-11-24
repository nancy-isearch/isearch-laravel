{{--
    Section preview popup. Any element with class "js-section-preview" and
    data-url (+ optional data-name) opens it - also buttons added later by JS.
    Usage: @include('admin.modules.SectionTemplate._preview-modal')
--}}
<div class="modal fade" id="sectionPreviewModal" tabindex="-1" aria-labelledby="sectionPreviewTitle" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="sectionPreviewTitle">Preview</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted small mb-2">This is how the section looks on the website with its default content. Your own text and images replace it once you fill the fields.</p>
                @include('admin.modules.SectionTemplate._preview-frame', ['frameId' => 'sectionPreviewFrame', 'src' => ''])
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
