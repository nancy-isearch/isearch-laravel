@extends('admin.layouts.app')

@section('page-title', 'Header & Footer')

@push('styles')
<style>
    .af-tabs {
        display: inline-flex;
        flex-wrap: wrap;
        gap: 6px;
        padding: 5px;
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 12px;
        margin-bottom: 16px;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
    }
    .af-tabs__link {
        padding: 8px 16px;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 600;
        color: #475569;
        text-decoration: none !important;
        transition: all 0.16s ease;
    }
    .af-tabs__link:hover {
        background: #F8FAFC;
        color: #1E293B;
    }
    .af-tabs__link.active {
        background: #E6F0FF;
        color: #2563EB;
        font-weight: 700;
    }

    .sl-field { margin-bottom: 16px; }
    .sl-field > label { font-weight: 700; font-size: 12.5px; color: #1E293B; margin-bottom: 6px; display: block; }
    .sl-field .form-control,
    .sl-field .form-select {
        border-radius: 9px;
        border: 1px solid #E2E8F0;
        font-size: 13.5px;
        padding: 9px 12px;
        color: #1E293B;
    }
    .sl-field .form-control:focus,
    .sl-field .form-select:focus {
        border-color: #60A5FA;
        box-shadow: 0 0 0 3px rgba(96, 165, 250, 0.16);
        outline: none;
    }
    .sl-help { font-size: 11.5px; color: #64748B; margin-top: 4px; }
    .sl-items { display: flex; flex-direction: column; gap: 10px; }
    .sl-item { border: 1px solid #E2E8F0; border-radius: 11px; background: #FFFFFF; overflow: hidden; }
    .sl-item .sl-item { background: #F8FAFC; }
    .sl-item-head { display: flex; align-items: center; gap: 10px; padding: 10px 14px; cursor: pointer; user-select: none; background: #F8FAFC; }
    .sl-item-head .sl-item-title { flex: 1; font-weight: 700; font-size: 13.5px; color: #1E293B; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .sl-item-head .sl-caret { transition: transform .15s; color: #64748B; font-size: 11px; }
    .sl-item.is-open > .sl-item-head { border-bottom: 1px solid #E2E8F0; }
    .sl-item.is-open > .sl-item-head .sl-caret { transform: rotate(90deg); color: #2563EB; }
    .sl-item-body { padding: 14px 16px 4px; background: #FFFFFF; display: none; }
    .sl-item.is-open > .sl-item-body { display: block; }
    .sl-icon-box {
        width: 39px; height: 39px; border-radius: 9px;
        border: 1px solid #E2E8F0; background: #F8FAFC;
        display: inline-flex; align-items: center; justify-content: center;
        flex-shrink: 0; color: #2563EB;
    }
    .sl-icon-preview { width: 20px; height: 20px; color: #2563EB; flex-shrink: 0; }
    .sl-image-preview { max-height: 52px; max-width: 240px; background: #F8FAFC; padding: 6px; border: 1px solid #E2E8F0; border-radius: 8px; }
    .sl-count { font-size: 12px; color: #64748B; font-weight: 600; }

    /* Match common 36x36 moving & cross pills */
    .sl-item-head .btn-group { display: inline-flex; align-items: center; gap: 6px; }
    .sl-item-head .btn-group > .btn {
        width: 34px; height: 34px; padding: 0; border-radius: 9px !important;
        display: inline-flex; align-items: center; justify-content: center;
        font-size: 13px; font-weight: 700; margin-left: 0 !important;
    }
    .sl-item-head .btn-outline-secondary { background: #FFFFFF; border-color: #E2E8F0; color: #475569; }
    .sl-item-head .btn-outline-secondary:hover { background: #E6F0FF; color: #2563EB; border-color: #60A5FA; }
    .sl-item-head .btn-outline-danger { background: #FEE2E2; border-color: rgba(220, 38, 38, 0.22); color: #DC2626; }
    .sl-item-head .btn-outline-danger:hover { background: #DC2626; color: #FFFFFF; }
    .sl-add-btn {
        background: #E6F0FF !important; border: 1px solid rgba(59, 130, 246, 0.25) !important;
        color: #2563EB !important; border-radius: 8px !important; font-weight: 600 !important;
        font-size: 12.5px !important; padding: 6px 14px !important;
    }
    .sl-add-btn:hover { background: #60A5FA !important; border-color: #60A5FA !important; color: #FFFFFF !important; }
</style>
@endpush

@section('content')
<section class="section af-section">
    <div class="container-fluid">
        <div class="af-header">
            <div>
                <h2 class="af-header__title">Header &amp; Footer</h2>
                <p class="af-header__sub">Manage global brand logo, social links, navigation menu, and footer content</p>
            </div>
            <a href="{{ url('/') }}" target="_blank" rel="noopener" class="at-btn at-btn--outline">View Site</a>
        </div>

        <div class="af-tabs" role="tablist">
            @foreach($groups as $key => $label)
                <a class="af-tabs__link {{ $key === $group ? 'active' : '' }}" href="{{ route('site-layout.edit', $key) }}">{{ $label }}</a>
            @endforeach
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <form action="{{ route('site-layout.update', $group) }}" method="POST" enctype="multipart/form-data" id="siteLayoutForm">
            @csrf
            @method('PUT')
            <input type="hidden" name="data" id="siteLayoutData">

            <div class="af-card">
                <div class="af-card__head">
                    <h4 class="af-card__title">{{ $groups[$group] }} Settings</h4>
                </div>
                <div class="af-card__body">
                    <p class="text-muted small mb-3">The design stays the same; only this content changes. Click an item to expand it.</p>
                    <div id="siteLayoutEditor"></div>

                    <div class="af-actions-inline justify-content-between flex-wrap">
                        <div class="d-flex align-items-center gap-2">
                            <button type="submit" class="at-btn at-btn--primary">Update {{ $groups[$group] }}</button>
                        </div>
                        <button type="button"
                                class="at-btn"
                                style="background:#FEE2E2; color:#DC2626; border:1px solid rgba(220,38,38,0.22);"
                                onclick="document.getElementById('siteLayoutResetForm').requestSubmit ? document.getElementById('siteLayoutResetForm').requestSubmit() : document.getElementById('siteLayoutResetForm').submit();">
                            Reset to Defaults
                        </button>
                    </div>
                </div>
            </div>
        </form>

        <form id="siteLayoutResetForm"
              action="{{ route('site-layout.reset', $group) }}"
              method="POST"
              class="d-none"
              onsubmit="return confirm('Reset {{ $groups[$group] }} to the original content? Your changes will be lost.');">
            @csrf
        </form>
    </div>
</section>
@endsection

@push('scripts')
<script>
(function () {
    const schema = @json($schema);
    const values = @json(old('data') ? (json_decode(old('data'), true) ?: $values) : $values);
    const iconSprite = @json(local_asset('assets/frontend/icons.svg'));
    const assetBase = @json(rtrim(asset('/'), '/'));

    const editor = document.getElementById('siteLayoutEditor');
    const form = document.getElementById('siteLayoutForm');

    function el(tag, attrs = {}, children = []) {
        const node = document.createElement(tag);
        Object.entries(attrs).forEach(([k, v]) => {
            if (k === 'class') node.className = v;
            else if (k === 'text') node.textContent = v;
            else if (v !== null && v !== undefined) node.setAttribute(k, v);
        });
        children.forEach(c => c && node.appendChild(c));
        return node;
    }

    function imageSrc(value) {
        if (!value) return '';
        return /^https?:\/\//.test(value) ? value : assetBase + '/' + value.replace(/^\/+/, '');
    }

    function help(field) {
        return field.help ? el('div', { class: 'sl-help', text: field.help }) : null;
    }

    function renderScalar(field, value) {
        const wrap = el('div', { class: 'sl-field', 'data-field': field.name, 'data-type': field.type });
        wrap.appendChild(el('label', { text: field.label }));
        let input;

        if (field.type === 'textarea') {
            input = el('textarea', { class: 'form-control sl-input', rows: 3 });
            input.value = value ?? '';
        } else if (field.type === 'select') {
            input = el('select', { class: 'form-select sl-input' });
            Object.entries(field.options || {}).forEach(([v, label]) => {
                const opt = el('option', { value: v, text: label });
                if (v === value) opt.selected = true;
                input.appendChild(opt);
            });
        } else if (field.type === 'image') {
            const preview = el('img', { class: 'sl-image-preview me-2', alt: '' });
            if (value) preview.src = imageSrc(value); else preview.classList.add('d-none');
            input = el('input', { type: 'file', class: 'form-control sl-file', accept: '.png,.jpg,.jpeg,.webp,.svg' });
            input.addEventListener('change', () => {
                if (input.files[0]) {
                    preview.src = URL.createObjectURL(input.files[0]);
                    preview.classList.remove('d-none');
                }
            });
            wrap.appendChild(el('div', { class: 'd-flex align-items-center mb-2' }, [preview, el('small', { class: 'text-muted', text: value ? 'Current image. Choose a file to replace it.' : 'No image yet.' })]));
        } else if (field.type === 'icon') {
            input = el('select', { class: 'form-select', 'data-icon-picker': '', 'data-value': value ?? '' });
            const iconBox = el('div', { class: 'sl-icon-box', title: 'Icon preview' });
            const sync = () => {
                const v = (input.value || '').trim();
                if (v.endsWith('-stroke-rounded')) {
                    iconBox.innerHTML = `<svg class="sl-icon-preview" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><use href="${iconSprite}#${v}"></use></svg>`;
                } else if (v && window.lucideSvgHtml) {
                    iconBox.innerHTML = window.lucideSvgHtml(v, 18);
                } else {
                    iconBox.innerHTML = '';
                }
            };
            input.addEventListener('change', sync);
            if (window.jQuery) window.jQuery(input).on('change', sync);
            setTimeout(() => {
                if (window.initLucideIconPickers) window.initLucideIconPickers(wrap);
                sync();
            }, 0);
            const pickerWrap = el('div', { class: 'at-filter-field flex-grow-1' }, [input]);
            wrap.appendChild(el('div', { class: 'd-flex align-items-center gap-2' }, [iconBox, pickerWrap]));
            wrap.appendChild(help(field) || el('div', { class: 'sl-help', text: 'Select a Lucide icon' }));
            return wrap;
        } else {
            input = el('input', { type: 'text', class: 'form-control sl-input' });
            if (field.type === 'link') input.placeholder = '/page, https://..., tel:..., mailto:...';
            input.value = value ?? '';
        }

        wrap.appendChild(input);
        const h = help(field);
        if (h) wrap.appendChild(h);
        return wrap;
    }

    function itemTitle(field, data, index) {
        const key = field.item_label;
        let text = key && data ? data[key] : '';
        if (key && field.fields) {
            const sub = field.fields.find(f => f.name === key);
            if (sub && sub.type === 'select' && sub.options) text = sub.options[text] || text;
        }
        return text ? String(text) : `Item ${index + 1}`;
    }

    function renderItem(field, data, index) {
        const item = el('div', { class: 'sl-item' });
        const title = el('span', { class: 'sl-item-title', text: itemTitle(field, data, index) });
        const btn = (text, cls, t) => el('button', { type: 'button', class: `btn btn-sm ${cls}`, title: t, text });

        const up = btn('↑', 'btn-outline-secondary', 'Move up');
        const down = btn('↓', 'btn-outline-secondary', 'Move down');
        const remove = btn('×', 'btn-outline-danger', 'Remove');
        const head = el('div', { class: 'sl-item-head' }, [
            el('span', { class: 'sl-caret', text: '▶' }), title,
            el('div', { class: 'btn-group' }, [up, down, remove]),
        ]);
        const body = el('div', { class: 'sl-item-body' }, [renderFields(field.fields, data || {})]);
        item.append(head, body);

        head.addEventListener('click', (e) => {
            if (e.target.closest('button')) return;
            item.classList.toggle('is-open');
        });
        up.addEventListener('click', () => item.previousElementSibling && item.parentNode.insertBefore(item, item.previousElementSibling));
        down.addEventListener('click', () => item.nextElementSibling && item.parentNode.insertBefore(item.nextElementSibling, item));
        remove.addEventListener('click', () => {
            var labelText = title.textContent;
            if (typeof alertify !== 'undefined') {
                alertify.confirm('Confirm Remove', 'Remove "' + labelText + '"?',
                    function () { item.remove(); },
                    function () {}
                ).set({ labels: { ok: 'Yes, Remove', cancel: 'Cancel' }, defaultFocus: 'cancel', movable: false, transition: 'zoom' });
            } else if (confirm('Remove "' + labelText + '"?')) {
                item.remove();
            }
        });

        // Keep the title in sync with the field it is based on
        if (field.item_label) {
            const source = body.querySelector(`:scope > .sl-fields > [data-field="${field.item_label}"] .sl-input`);
            if (source) {
                const sync = () => {
                    const d = {};
                    d[field.item_label] = source.value;
                    title.textContent = itemTitle(field, d, [...item.parentNode.children].indexOf(item));
                };
                source.addEventListener('input', sync);
                source.addEventListener('change', sync);
            }
        }
        return item;
    }

    function renderRepeater(field, value) {
        const wrap = el('div', { class: 'sl-field', 'data-field': field.name, 'data-type': 'repeater' });
        const list = Array.isArray(value) ? value : [];
        const items = el('div', { class: 'sl-items' });
        list.forEach((data, i) => items.appendChild(renderItem(field, data, i)));

        const add = el('button', { type: 'button', class: 'btn btn-sm sl-add-btn mt-2', text: '+ Add ' + field.label.replace(/s$/, '') });
        add.addEventListener('click', () => {
            const item = renderItem(field, {}, items.children.length);
            item.classList.add('is-open');
            items.appendChild(item);
            const first = item.querySelector('.sl-input');
            if (first) first.focus();
        });

        wrap.appendChild(el('label', {}, [document.createTextNode(field.label + ' '), el('span', { class: 'sl-count', text: `(${list.length})` })]));
        const h = help(field);
        if (h) wrap.appendChild(h);
        wrap.append(items, add);
        return wrap;
    }

    function renderFields(fields, data) {
        const box = el('div', { class: 'sl-fields' });
        fields.forEach(field => {
            box.appendChild(field.type === 'repeater' ? renderRepeater(field, data[field.name]) : renderScalar(field, data[field.name]));
        });
        return box;
    }

    // Walk the DOM in order and rebuild the data object; file inputs get
    // named uploads[dot.path] so the server knows which field they belong to.
    function collect(box, fields, path) {
        const out = {};
        fields.forEach(field => {
            const node = box.querySelector(`:scope > [data-field="${field.name}"]`);
            const fieldPath = path ? `${path}.${field.name}` : field.name;
            if (!node) return;
            if (field.type === 'repeater') {
                out[field.name] = [...node.querySelectorAll(':scope > .sl-items > .sl-item')].map((item, i) =>
                    collect(item.querySelector(':scope > .sl-item-body > .sl-fields'), field.fields, `${fieldPath}.${i}`)
                );
            } else if (field.type === 'image') {
                const file = node.querySelector('.sl-file');
                if (file) file.name = file.files.length ? `uploads[${fieldPath}]` : '';
            } else {
                out[field.name] = node.querySelector('.sl-input').value;
            }
        });
        return out;
    }

    const root = renderFields(schema, values || {});
    editor.appendChild(root);

    form.addEventListener('submit', () => {
        document.getElementById('siteLayoutData').value = JSON.stringify(collect(root, schema, ''));
    });

    if (window.jQuery && jQuery.fn.select2) {
        function initLayoutSelect2(scope) {
            jQuery(scope || editor).find('select.sl-input').each(function () {
                var $s = jQuery(this);
                if (!$s.hasClass('select2-hidden-accessible')) {
                    $s.select2({ width: '100%', minimumResultsForSearch: 0 });
                    $s.on('select2:select', function () {
                        this.dispatchEvent(new Event('change', { bubbles: true }));
                    });
                }
            });
        }
        initLayoutSelect2(editor);
        if (typeof MutationObserver !== 'undefined') {
            new MutationObserver(function () { initLayoutSelect2(editor); }).observe(editor, { childList: true, subtree: true });
        }
    }
})();
</script>
@endpush
