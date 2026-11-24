{{--
    Shared create/edit form for a section: its details plus the fields the
    page builder shows for it. Fields are posted as fields[i][...] in DOM
    order, which becomes their sort_order.
--}}
@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card-style mb-30">
    <h4 class="mb-25">Section Details</h4>
    <div class="row">
        <div class="col-md-6 mb-3">
            <label>Name <span class="text-danger">*</span></label>
            <input type="text" name="name" id="sectionName" class="form-control" required value="{{ old('name', $sectionTemplate->name) }}">
        </div>
        <div class="col-md-6 mb-3">
            <label>Slug {{ $sectionTemplate->exists ? '' : '(Optional)' }}</label>
            <input type="text" name="slug" id="sectionSlug" class="form-control" value="{{ old('slug', $sectionTemplate->slug) }}" placeholder="auto from name">
            <small class="text-muted">Frontend view: <code>frontend/pages/sections/<span id="slugPreview">{{ old('slug', $sectionTemplate->slug) ?: '...' }}</span>.blade.php</code></small>
        </div>
        <div class="col-12 mb-1">
            @php
                $selectedCategories = old('categories', $sectionTemplate->exists ? $sectionTemplate->categoryNames() : []);
                $catBadges = \App\Models\SectionCategory::badgeClasses();
            @endphp
            <label class="d-block mb-2">Categories <small class="text-muted">(pick one or more; none = auto-detect from name)</small></label>
            <div class="d-flex flex-wrap gap-2 section-category-picks">
                @foreach($categories as $key => $catName)
                    <input type="checkbox" class="btn-check" name="categories[]" value="{{ $key }}"
                           id="cat-{{ \Illuminate\Support\Str::slug($key) }}" autocomplete="off"
                           @checked(in_array($key, $selectedCategories, true))>
                    <label class="btn btn-sm btn-outline-secondary rounded-pill" for="cat-{{ \Illuminate\Support\Str::slug($key) }}">
                        <span class="badge {{ $catBadges[$key] ?? 'bg-secondary text-white' }} me-1">&nbsp;</span>{{ $catName }}
                    </label>
                @endforeach
            </div>
            <small class="text-muted d-block mt-2">The section is listed under every picked category in the page builder.</small>

            {{-- Main category: the badge and the dropdown group in the page builder. Options follow the ticked categories (JS below). --}}
            <div class="d-flex align-items-center gap-2 mt-3">
                <label for="primaryCategory" class="mb-0 text-nowrap">Main Category</label>
                <select name="primary_category" id="primaryCategory" class="form-select form-select-sm w-auto"
                        data-selected="{{ old('primary_category', $sectionTemplate->exists ? $sectionTemplate->category : '') }}">
                    <option value="">Auto</option>
                    @foreach($categories as $key => $catName)
                        @if(in_array($key, $selectedCategories, true))
                            <option value="{{ $key }}" @selected(old('primary_category', $sectionTemplate->exists ? $sectionTemplate->category : '') === $key)>{{ $catName }}</option>
                        @endif
                    @endforeach
                </select>
                <small class="text-muted">Shown as the section's badge. Auto = the first ticked category other than Common.</small>
            </div>
        </div>
    </div>
</div>

<div class="card-style mb-30">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="mb-1">Fields</h4>
            <small class="text-muted">These inputs appear for this section on the page builder. The key is how the section's Blade view reads the value, e.g. <code>$content['title']</code>.</small>
        </div>
        <button type="button" class="btn btn-outline-primary" id="addFieldBtn">+ Add Field</button>
    </div>
    @if($sectionTemplate->exists)
        <div class="alert alert-warning py-2 small mb-3">
            Changing or removing a field key hides the content already saved under that key on existing pages.
        </div>
    @endif
    <div id="fieldsContainer"></div>
    <p class="text-muted mb-0 {{ count(old('fields', $fields)) ? 'd-none' : '' }}" id="noFieldsMsg">No fields yet. Click "+ Add Field".</p>
</div>

<div class="mb-30">
    <button type="submit" class="btn btn-primary btn-lg w-100">{{ $sectionTemplate->exists ? 'Update Section' : 'Save Section' }}</button>
</div>

@push('scripts')
<script>
// Main Category dropdown only offers the ticked categories
(function () {
    const select = document.getElementById('primaryCategory');
    const boxes = document.querySelectorAll('.section-category-picks input[name="categories[]"]');
    if (!select) return;

    function refresh() {
        const current = select.value || select.dataset.selected || '';
        const picked = Array.from(boxes).filter((box) => box.checked);

        select.innerHTML = '<option value="">Auto</option>';
        picked.forEach((box) => {
            const option = new Option(document.querySelector(`label[for="${box.id}"]`).textContent.trim(), box.value);
            option.selected = box.value === current;
            select.add(option);
        });
        select.dataset.selected = picked.some((box) => box.value === current) ? current : '';
    }

    select.addEventListener('change', () => { select.dataset.selected = select.value; });
    boxes.forEach((box) => box.addEventListener('change', refresh));
})();

(function () {
    const fieldTypes = @json($fieldTypes);
    const subFieldTypes = @json($subFieldTypes);
    const initialFields = @json(array_values(old('fields', $fields->all())));

    const container = document.getElementById('fieldsContainer');
    const noFieldsMsg = document.getElementById('noFieldsMsg');
    let uid = 0;

    function esc(value) {
        return String(value ?? '')
            .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;').replace(/'/g, '&#039;');
    }

    function toKey(label) {
        return String(label).toLowerCase().trim()
            .replace(/[^a-z0-9]+/g, '_').replace(/^_+|_+$/g, '').replace(/^(\d)/, 'f_$1');
    }

    function options(types, selected) {
        return Object.entries(types)
            .map(([value, label]) => `<option value="${esc(value)}" ${value === selected ? 'selected' : ''}>${esc(label)}</option>`)
            .join('');
    }

    function subFieldRow(prefix, sub) {
        const i = uid++;
        const base = `${prefix}[sub_fields][${i}]`;
        return `
            <div class="row g-2 align-items-center sub-field-row mb-2">
                <div class="col-md-4"><input type="text" class="form-control form-control-sm js-label" name="${base}[field_label]" placeholder="Label (e.g. Question)" value="${esc(sub.field_label)}" required></div>
                <div class="col-md-4"><input type="text" class="form-control form-control-sm js-key" name="${base}[field_name]" placeholder="key (e.g. question)" value="${esc(sub.field_name)}" pattern="[a-z][a-z0-9_]*" required></div>
                <div class="col-md-3"><select class="form-select form-select-sm" name="${base}[field_type]">${options(subFieldTypes, sub.field_type || 'text')}</select></div>
                <div class="col-md-1 text-end"><button type="button" class="btn btn-sm btn-outline-danger js-remove-sub" title="Remove sub-field">&times;</button></div>
            </div>`;
    }

    function addField(field = {}) {
        const i = uid++;
        const prefix = `fields[${i}]`;
        const type = field.field_type || 'text';
        const isRequired = field.is_required === true || field.is_required === '1' || field.is_required === 1;

        const wrapper = document.createElement('div');
        wrapper.className = 'card border mb-3 field-row';
        wrapper.dataset.prefix = prefix;
        wrapper.innerHTML = `
            <div class="card-body p-3">
                ${field.id ? `<input type="hidden" name="${prefix}[id]" value="${esc(field.id)}">` : ''}
                <div class="row g-2 align-items-end">
                    <div class="col-md-3">
                        <label class="small mb-1">Label *</label>
                        <input type="text" class="form-control js-label" name="${prefix}[field_label]" value="${esc(field.field_label)}" placeholder="e.g. Heading" required>
                    </div>
                    <div class="col-md-3">
                        <label class="small mb-1">Key *</label>
                        <input type="text" class="form-control js-key" name="${prefix}[field_name]" value="${esc(field.field_name)}" placeholder="e.g. heading" pattern="[a-z][a-z0-9_]*" title="lowercase letters, numbers, underscore" required>
                    </div>
                    <div class="col-md-3">
                        <label class="small mb-1">Type *</label>
                        <select class="form-select js-type" name="${prefix}[field_type]">${options(fieldTypes, type)}</select>
                    </div>
                    <div class="col-md-1">
                        <div class="form-check mb-2">
                            <input type="hidden" name="${prefix}[is_required]" value="0">
                            <input type="checkbox" class="form-check-input" name="${prefix}[is_required]" value="1" id="req-${i}" ${isRequired ? 'checked' : ''}>
                            <label class="form-check-label small" for="req-${i}">Required</label>
                        </div>
                    </div>
                    <div class="col-md-2 text-end">
                        <div class="btn-group btn-group-sm">
                            <button type="button" class="btn btn-outline-secondary js-up" title="Move up">&uarr;</button>
                            <button type="button" class="btn btn-outline-secondary js-down" title="Move down">&darr;</button>
                            <button type="button" class="btn btn-outline-danger js-remove" title="Remove field">&times;</button>
                        </div>
                    </div>
                </div>
                <div class="sub-fields-box border rounded bg-light p-2 mt-3 ${type === 'repeater' ? '' : 'd-none'}">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <small class="fw-bold">Repeater item fields</small>
                        <button type="button" class="btn btn-sm btn-outline-primary js-add-sub">+ Add Sub-field</button>
                    </div>
                    <div class="sub-fields-list"></div>
                </div>
            </div>`;

        const list = wrapper.querySelector('.sub-fields-list');
        (field.sub_fields ? Object.values(field.sub_fields) : []).forEach(sub => {
            list.insertAdjacentHTML('beforeend', subFieldRow(prefix, sub));
        });
        setSubFieldsEnabled(wrapper, type === 'repeater');

        container.appendChild(wrapper);
        noFieldsMsg.classList.add('d-none');
        return wrapper;
    }

    // Sub-field inputs of non-repeater fields are disabled so they are not submitted/validated
    function setSubFieldsEnabled(wrapper, enabled) {
        wrapper.querySelectorAll('.sub-fields-list input, .sub-fields-list select').forEach(el => el.disabled = !enabled);
    }

    document.getElementById('addFieldBtn').addEventListener('click', function () {
        addField().querySelector('.js-label').focus();
    });

    container.addEventListener('click', function (e) {
        const row = e.target.closest('.field-row');
        if (!row) return;

        if (e.target.closest('.js-remove')) {
            if (!confirm('Remove this field?')) return;
            row.remove();
            noFieldsMsg.classList.toggle('d-none', container.children.length > 0);
        } else if (e.target.closest('.js-up') && row.previousElementSibling) {
            container.insertBefore(row, row.previousElementSibling);
        } else if (e.target.closest('.js-down') && row.nextElementSibling) {
            container.insertBefore(row.nextElementSibling, row);
        } else if (e.target.closest('.js-add-sub')) {
            row.querySelector('.sub-fields-list').insertAdjacentHTML('beforeend', subFieldRow(row.dataset.prefix, {}));
        } else if (e.target.closest('.js-remove-sub')) {
            e.target.closest('.sub-field-row').remove();
        }
    });

    container.addEventListener('change', function (e) {
        if (!e.target.classList.contains('js-type')) return;
        const row = e.target.closest('.field-row');
        const isRepeater = e.target.value === 'repeater';
        row.querySelector('.sub-fields-box').classList.toggle('d-none', !isRepeater);
        setSubFieldsEnabled(row, isRepeater);
        if (isRepeater && !row.querySelector('.sub-field-row')) {
            row.querySelector('.sub-fields-list').insertAdjacentHTML('beforeend', subFieldRow(row.dataset.prefix, {}));
        }
    });

    // Fill the key from the label until the user edits the key themselves
    container.addEventListener('input', function (e) {
        if (e.target.classList.contains('js-key')) {
            e.target.dataset.touched = '1';
            return;
        }
        if (!e.target.classList.contains('js-label')) return;
        const scope = e.target.closest('.sub-field-row') || e.target.closest('.row');
        const keyInput = scope.querySelector('.js-key');
        if (keyInput && !keyInput.dataset.touched && !keyInput.defaultValue) {
            keyInput.value = toKey(e.target.value);
        }
    });

    // Slug preview
    const nameInput = document.getElementById('sectionName');
    const slugInput = document.getElementById('sectionSlug');
    const slugPreview = document.getElementById('slugPreview');
    function updateSlugPreview() {
        const source = slugInput.value || nameInput.value;
        slugPreview.textContent = source ? source.toLowerCase().trim().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '') : '...';
    }
    nameInput.addEventListener('input', updateSlugPreview);
    slugInput.addEventListener('input', updateSlugPreview);

    initialFields.forEach(field => addField(field));
})();
</script>
@endpush
