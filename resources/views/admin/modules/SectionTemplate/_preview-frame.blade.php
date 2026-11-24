{{--
    Section preview: device-size toolbar + iframe of section-templates.preview.
    Usage: @include('admin.modules.SectionTemplate._preview-frame', ['frameId' => 'x', 'src' => $url])
    $src may be empty and set later with window.SectionPreview.load(frameId, url).
--}}
<div class="section-preview" data-preview="{{ $frameId }}">
    <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
        <div class="btn-group btn-group-sm" role="group" aria-label="Preview size">
            <button type="button" class="btn btn-outline-primary active" data-device="100%">Desktop</button>
            <button type="button" class="btn btn-outline-primary" data-device="768px">Tablet</button>
            <button type="button" class="btn btn-outline-primary" data-device="390px">Mobile</button>
        </div>
        <a href="{{ $src ?? '#' }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-secondary ms-auto" data-preview-open>Open in new tab</a>
    </div>
    <div class="section-preview__stage">
        <div class="section-preview__loading">Loading preview…</div>
        <iframe id="{{ $frameId }}" title="Section preview" loading="lazy" @if(!empty($src)) src="{{ $src }}" @endif></iframe>
    </div>
</div>

@once
@push('styles')
<style>
    .section-preview__stage {
        position: relative;
        background: repeating-conic-gradient(#f1f3f7 0% 25%, #ffffff 0% 50%) 50% / 20px 20px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 12px;
        overflow: auto;
        min-height: 160px;
    }
    .section-preview__stage iframe {
        display: block;
        width: 100%;
        height: 400px;
        margin: 0 auto;
        border: 0;
        background: #ffffff;
        box-shadow: 0 2px 12px rgba(15, 23, 42, 0.12);
        transition: width 0.25s ease;
    }
    .section-preview__loading {
        position: absolute;
        inset: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #64748b;
        pointer-events: none;
    }
    .section-preview.is-loaded .section-preview__loading { display: none; }
</style>
@endpush

@push('scripts')
<script>
    window.SectionPreview = (function () {
        function fit(frame) {
            try {
                var doc = frame.contentDocument;
                if (!doc || !doc.body) return;
                frame.style.height = Math.max(160, doc.documentElement.scrollHeight) + 'px';
            } catch (e) { /* cross-origin: keep the default height */ }
        }

        function wire(box) {
            var frame = box.querySelector('iframe');
            frame.addEventListener('load', function () {
                var src = frame.getAttribute('src');
                if (!src || src === 'about:blank') return;
                box.classList.add('is-loaded');
                fit(frame);
                // late fonts / images / sliders change the height
                [300, 1000, 2500].forEach(function (ms) { setTimeout(function () { fit(frame); }, ms); });
            });
            box.querySelectorAll('[data-device]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    box.querySelectorAll('[data-device]').forEach(function (b) { b.classList.remove('active'); });
                    btn.classList.add('active');
                    frame.style.width = btn.dataset.device;
                    setTimeout(function () { fit(frame); }, 350);
                });
            });
        }

        document.querySelectorAll('.section-preview').forEach(wire);

        return {
            load: function (frameId, url) {
                var box = document.querySelector('[data-preview="' + frameId + '"]');
                var frame = document.getElementById(frameId);
                if (!box || !frame) return;
                box.classList.remove('is-loaded');
                frame.style.height = '400px';
                frame.src = url;
                box.querySelector('[data-preview-open]').href = url;
            }
        };
    })();
</script>
@endpush
@endonce
