@extends('admin.layouts.app')

@push('styles')
<style>
    .sl-field { margin-bottom: 14px; }
    .sl-field > label { font-weight: 600; font-size: 14px; margin-bottom: 4px; display: block; }
    .sl-help { font-size: 12px; color: #6b7280; margin-top: 3px; }
    .sl-items { display: flex; flex-direction: column; gap: 8px; }
    .sl-item { border: 1px solid #dfe3ea; border-radius: 8px; background: #fff; }
    .sl-item .sl-item { background: #f8fafc; }
    .sl-item-head { display: flex; align-items: center; gap: 8px; padding: 8px 10px; cursor: pointer; user-select: none; }
    .sl-item-head .sl-item-title { flex: 1; font-weight: 600; font-size: 14px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .sl-item-head .sl-caret { transition: transform .15s; color: #6b7280; }
    .sl-item.is-open > .sl-item-head .sl-caret { transform: rotate(90deg); }
    .sl-item-body { padding: 10px 12px 2px; border-top: 1px solid #eef1f5; display: none; }
    .sl-item.is-open > .sl-item-body { display: block; }
    .sl-icon-preview { width: 22px; height: 22px; color: #074fae; flex-shrink: 0; }
    .sl-image-preview { max-height: 48px; max-width: 240px; background: #f1f5f9; padding: 4px; border-radius: 4px; }
    .sl-count { font-size: 12px; color: #6b7280; font-weight: 400; }
</style>
@endpush

@section('content')
<section class="section">
    <div class="container-fluid">
        <div class="title-wrapper pt-30">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <div class="title">
                        <h2>Header &amp; Footer</h2>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="breadcrumb-wrapper">
                        <a href="{{ url('/') }}" target="_blank" class="btn btn-outline-primary">View Site</a>
                    </div>
                </div>
            </div>
        </div>

        <ul class="nav nav-tabs mb-3">
            @foreach($groups as $key => $label)
                <li class="nav-item">
                    <a class="nav-link {{ $key === $group ? 'active' : '' }}" href="{{ route('site-layout.edit', $key) }}">{{ $label }}</a>
                </li>
            @endforeach
        </ul>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('site-layout.update', $group) }}" method="POST" enctype="multipart/form-data" id="siteLayoutForm">
            @csrf
            @method('PUT')
            <input type="hidden" name="data" id="siteLayoutData">

            <div class="card-style mb-30">
                <p class="text-muted small mb-3">The design stays the same; only this content changes. Click an item to expand it.</p>
                <div id="siteLayoutEditor"></div>
            </div>

            <div class="d-flex gap-2 mb-30">
                <button type="submit" class="btn btn-primary btn-lg flex-grow-1">Save {{ $groups[$group] }}</button>
            </div>
        </form>

        <form action="{{ route('site-layout.reset', $group) }}" method="POST" class="mb-30"
              onsubmit="return confirm('Reset {{ $groups[$group] }} to the original content? Your changes will be lost.');">
            @csrf
            <button type="submit" class="btn btn-outline-danger btn-sm">Reset {{ $groups[$group] }} to defaults</button>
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
            input = el('input', { type: 'text', class: 'form-control sl-input', placeholder: 'e.g. seo-stroke-rounded' });
            input.value = value ?? '';
            const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
            svg.setAttribute('class', 'sl-icon-preview');
            svg.setAttribute('viewBox', '0 0 24 24');
            svg.setAttribute('fill', 'none');
            svg.setAttribute('stroke', 'currentColor');
            svg.setAttribute('stroke-width', '1.8');
            const use = document.createElementNS('http://www.w3.org/2000/svg', 'use');
            svg.appendChild(use);
            const sync = () => use.setAttribute('href', input.value ? iconSprite + '#' + input.value : '');
            input.addEventListener('input', sync);
            sync();
            wrap.appendChild(el('div', { class: 'd-flex align-items-center gap-2' }, [svg, input]));
            wrap.appendChild(help(field) || el('div', { class: 'sl-help', text: 'Icon id from icons.svg' }));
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
            if (confirm('Remove "' + title.textContent + '"?')) item.remove();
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

        const add = el('button', { type: 'button', class: 'btn btn-sm btn-outline-primary mt-2', text: '+ Add ' + field.label.replace(/s$/, '') });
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
})();
</script>
@endpush
