{{--
    Section preview: device-size toolbar + iframe of section-templates.preview.
    Usage: @include('admin.modules.SectionTemplate._preview-frame', ['frameId' => 'x', 'src' => $url])
    $src may be empty and set later with window.SectionPreview.load(frameId, url).
--}}
<div class="section-preview" data-preview="{{ $frameId }}">
    <div class="section-preview__toolbar">
        <div class="section-preview__devices" role="group" aria-label="Preview size">
            <button type="button" class="section-preview__device active" data-device="100%">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
                <span>Desktop</span>
            </button>
            <button type="button" class="section-preview__device" data-device="768px">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="2" width="16" height="20" rx="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg>
                <span>Tablet</span>
            </button>
            <button type="button" class="section-preview__device" data-device="390px">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="5" y="2" width="14" height="20" rx="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg>
                <span>Mobile</span>
            </button>
        </div>
        <a href="{{ $src ?? '#' }}" target="_blank" rel="noopener" class="section-preview__open" data-preview-open>
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
            <span>Open in new tab</span>
        </a>
    </div>
    <div class="section-preview__stage">
        <div class="section-preview__loading">
            <span class="spinner-border spinner-border-sm text-primary me-2" role="status" aria-hidden="true"></span>
            Loading preview…
        </div>
        <iframe id="{{ $frameId }}" title="Section preview" loading="lazy" @if(!empty($src)) src="{{ $src }}" @endif></iframe>
    </div>
</div>

@once
@push('styles')
<style>
    .section-preview__toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 12px;
    }
    .section-preview__devices {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 4px;
        background: #F1F5F9;
        border: 1px solid #E2E8F0;
        border-radius: 10px;
    }
    .section-preview__device {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        height: 30px;
        padding: 0 12px;
        border: none;
        border-radius: 7px;
        background: transparent;
        color: #64748B;
        font-size: 12.5px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.16s ease;
    }
    .section-preview__device:hover {
        color: #1E293B;
    }
    .section-preview__device.active {
        background: #FFFFFF;
        color: #2563EB;
        box-shadow: 0 1px 4px rgba(15, 23, 42, 0.08);
    }
    .section-preview__open {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        height: 34px;
        padding: 0 13px;
        border-radius: 9px;
        border: 1px solid #E2E8F0;
        background: #FFFFFF;
        color: #334155 !important;
        font-size: 12.5px;
        font-weight: 600;
        text-decoration: none !important;
        transition: all 0.16s ease;
    }
    .section-preview__open:hover {
        background: #EFF6FF;
        border-color: #60A5FA;
        color: #2563EB !important;
    }
    .section-preview__stage {
        position: relative;
        background-color: #F8FAFC;
        background-image: radial-gradient(#CBD5E1 1px, transparent 1px);
        background-size: 16px 16px;
        border: 1px solid #E2E8F0;
        border-radius: 12px;
        padding: 14px;
        overflow: auto;
        min-height: 180px;
    }
    .section-preview__stage iframe {
        display: block;
        width: 100%;
        height: 400px;
        margin: 0 auto;
        border: 1px solid #E2E8F0;
        border-radius: 10px;
        background: #ffffff;
        box-shadow: 0 6px 24px rgba(15, 23, 42, 0.08);
        transition: width 0.25s ease;
    }
    .section-preview__loading {
        position: absolute;
        inset: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        font-weight: 600;
        color: #64748B;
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
