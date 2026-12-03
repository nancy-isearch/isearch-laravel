@extends('admin.layouts.app')

@section('page-title', 'Edit Page')

@section('content')
<section class="section af-section">
    <div class="container-fluid">
        <div class="af-header">
            <div>
                <h2 class="af-header__title">Edit Page</h2>
                <p class="af-header__sub">Update page metadata, URL slug, and section content</p>
            </div>
            <a href="{{ route('pages.index') }}" class="at-btn at-btn--outline">
                <svg viewBox="0 0 24 24"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                <span>Back to Pages</span>
            </a>
        </div>

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <form action="{{ route('pages.update', $page->id) }}" method="POST" enctype="multipart/form-data" data-af-validate>
            @csrf
            @method('PUT')

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
                    <strong>Please fix the highlighted errors below:</strong>
                    <ul class="mb-0 mt-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="af-card">
                <div class="af-card__head">
                    <h4 class="af-card__title">Basic Information</h4>
                </div>
                <div class="af-card__body">
                    <div class="row">
                        <div class="col-md-6 af-field">
                            <label for="pageName">Page Name <span class="text-danger">*</span></label>
                            <input type="text"
                                   id="pageName"
                                   name="name"
                                   class="form-control @error('name') is-invalid @enderror"
                                   data-af-label="Page Name"
                                   required
                                   value="{{ old('name', $page->name) }}">
                            @error('name')
                                <div class="af-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 af-field">
                            <label for="pageSlug">Slug <span class="text-danger">*</span></label>
                            <input type="text"
                                   id="pageSlug"
                                   name="slug"
                                   class="form-control @error('slug') is-invalid @enderror"
                                   data-af-label="Slug"
                                   required
                                   value="{{ old('slug', $page->slug) }}">
                            <small class="text-muted d-block mt-1">End with <code>/</code> (e.g. <code>industries/</code>) to open the page as a folder URL: <code>/industries/</code></small>
                            @error('slug')
                                <div class="af-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 af-field">
                            <label for="metaTitle">Meta Title</label>
                            <input type="text"
                                   id="metaTitle"
                                   name="meta_title"
                                   class="form-control @error('meta_title') is-invalid @enderror"
                                   data-af-label="Meta Title"
                                   value="{{ old('meta_title', $page->meta_title) }}">
                            @error('meta_title')
                                <div class="af-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 af-field">
                            <label for="metaDescription">Meta Description</label>
                            <textarea id="metaDescription"
                                      name="meta_description"
                                      class="form-control @error('meta_description') is-invalid @enderror"
                                      data-af-label="Meta Description"
                                      rows="2">{{ old('meta_description', $page->meta_description) }}</textarea>
                            @error('meta_description')
                                <div class="af-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-12 af-field">
                            <label for="pageSchema">Schema (JSON)</label>
                            <textarea id="pageSchema"
                                      name="schema"
                                      class="form-control @error('schema') is-invalid @enderror"
                                      data-af-label="Schema (JSON)"
                                      data-af-json
                                      rows="3">{{ old('schema', $page->schema) }}</textarea>
                            @error('schema')
                                <div class="af-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-12 af-field">
                            @include('admin.pages.partials.section-selector')
                        </div>

                        <div class="col-md-12">
                            <div class="af-switch-wrap form-check form-switch">
                                <input type="checkbox" name="is_active" class="form-check-input" id="isActive" value="1" {{ old('is_active', $page->is_active) ? 'checked' : '' }}>
                                <label class="form-check-label" for="isActive">Is Active? (Publish on website)</label>
                            </div>
                        </div>
                    </div>

                    <div class="af-divider-head">Selected Sections Content</div>
                    <div id="sectionsContainer">
                        <!-- Dynamic sections will be appended here -->
                    </div>

                    <div class="af-actions-inline">
                        <button type="submit" class="at-btn at-btn--primary">Update</button>
                        <a href="{{ route('pages.index') }}" class="at-btn at-btn--outline">Back</a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>
@endsection

@push('scripts')
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
<script>
    const allSections     = @json($allSections->keyBy('id'));
    const existingSections = @json($page->pageSections);

    // Existing data map: section_template_id => section_data
    const existingDataMap = {};
    // section_template_id => page_section id, so Preview can show this page's saved content
    const existingPageSectionIdMap = {};
    const existingSectionIds = [];
    if (existingSections) {
        existingSections.forEach(section => {
            existingDataMap[section.section_template_id] = section.section_data;
            existingPageSectionIdMap[section.section_template_id] = section.id;
            existingSectionIds.push(String(section.section_template_id));
        });
    }

    const sectionsContainer    = document.getElementById('sectionsContainer');
    const customSectionSelector = document.getElementById('customSectionSelector');
    let sectionCount = 0;

    function rebuildSections(orderedIds) {
        sectionsContainer.innerHTML = '';
        sectionCount = 0;

        orderedIds.forEach(id => {
            const section = allSections[id];
            if (section) {
                const existingData = existingDataMap[id] || null;
                addSection(section, existingData);
            }
        });
    }

    // Select2's val() follows the <option> order, not the page order, so on add/remove
    // only drop the deselected blocks and append new ones - the dragged order and any
    // unsaved edits in the other blocks stay as they are
    function syncSectionBlocks(selectedIds) {
        const selected = selectedIds.map(String);
        const present = [];
        $('#sectionsContainer .section-block').each(function() {
            const id = String($(this).find('.card-header input[name$="[template_id]"]').val());
            if (selected.includes(id)) {
                present.push(id);
            } else {
                $(this).remove();
            }
        });

        selected.forEach(id => {
            if (!present.includes(id) && allSections[id]) {
                addSection(allSections[id], existingDataMap[id] || null);
            }
        });
    }

    // Show the Select2 tags in the same order as the section blocks
    function syncSelectionTags() {
        const $selection = $(customSectionSelector).parent().find("ul.select2-selection__rendered");
        $('#sectionsContainer .section-block').each(function() {
            const title = $(this).find('.section-title-text').text().trim();
            const li = $selection.find("li.select2-selection__choice").filter(function() {
                return $(this).attr("title") === title || $(this).text().includes(title);
            });
            $selection.append(li);
        });
    }

    const categoryStyles = {
        'Hero': { bg: '#e0edff', color: '#0052cc', border: '#b3d4ff' },
        'SEO & Technical': { bg: '#e3fcef', color: '#006644', border: '#abf5d1' },
        'Services & Solutions': { bg: '#e6fcff', color: '#008da6', border: '#b3f5ff' },
        'Social Proof & Trust': { bg: '#fffae6', color: '#ff8b00', border: '#ffe380' },
        'Forms & CTA': { bg: '#ffebe6', color: '#de350b', border: '#ffbdad' },
        'Pricing & Plans': { bg: '#eae6ff', color: '#403294', border: '#c0b6f2' },
        'Content & Process': { bg: '#f4f5f7', color: '#42526e', border: '#dfe1e6' },
        'General': { bg: '#eef2f6', color: '#475569', border: '#cbd5e1' },
        'Common': { bg: '#dcfce7', color: '#15803d', border: '#86efac' }
    };

    function getCatStyle(category) {
        return categoryStyles[category] || categoryStyles['General'];
    }

    // One coloured badge per category of the section (main category first)
    function categoryBadges(section, padding) {
        return window.sectionCategoryNames(section).map((category) => {
            const style = getCatStyle(category);
            return `<span class="badge" style="font-size: 10px; background-color: ${style.bg}; color: ${style.color}; border: 1px solid ${style.border}; padding: ${padding}; font-weight: 600;">${escapeHtml(category)}</span>`;
        }).join(' ');
    }

    function formatSectionDropdown(item) {
        // Hide rows (options and optgroup headers) outside the category picked in Step 1
        if (window.sectionMatchesActiveCategory && !window.sectionMatchesActiveCategory(item)) {
            return null;
        }
        if (!item.id) {
            return item.text;
        }
        const section = allSections[item.id];

        return $(`
            <div class="d-flex justify-content-between align-items-center gap-2 py-1">
                <span class="fw-bold">${escapeHtml(item.text)}</span>
                <span class="d-flex flex-wrap justify-content-end gap-1">${categoryBadges(section, '3px 6px')}</span>
            </div>
        `);
    }

    function formatSectionChoice(item) {
        if (!item.id) {
            return item.text;
        }
        const section = allSections[item.id];
        const category = (section && section.category) ? section.category : 'General';
        
        return $(`
            <span>
                <span class="badge me-1" style="font-size: 9px; background-color: rgba(255,255,255,0.25); color: #fff; padding: 2px 4px; border-radius: 3px;">
                    ${escapeHtml(category)}
                </span>
                <span class="section-choice-title">${escapeHtml(item.text)}</span>
            </span>
        `);
    }

    $(document).ready(function() {
        $('.select2').select2({
            width: '100%',
            placeholder: 'Select sections...',
            templateResult: formatSectionDropdown,
            templateSelection: formatSectionChoice
        });

        // Rebuild sections whenever the user manually adds/removes one from the dropdown.
        let skipNextChange = false;
        $(customSectionSelector).on('change', function() {
            if (skipNextChange) {
                skipNextChange = false;
                return;
            }
            syncSectionBlocks($(this).val() || []);
            syncSelectionTags();
        });

        // Pre-select existing sections in the select2 box (for the visual tags)
        skipNextChange = true;
        $(customSectionSelector).val(existingSectionIds).trigger('change');
        rebuildSections(existingSectionIds);

        // Make the section blocks sortable by dragging the handle
        $('#sectionsContainer').sortable({
            handle: '.drag-handle',
            axis: 'y',
            update: function() {
                // 1. Re-index all inputs so Laravel gets them in the right order on submit
                $('#sectionsContainer .section-block').each(function(newIndex) {
                    $(this).attr('data-index', newIndex);
                    $(this).find('[name^="sections["]').each(function() {
                        const oldName = $(this).attr('name');
                        if (oldName) {
                            const newName = oldName.replace(/sections\[\d+\]/, 'sections[' + newIndex + ']');
                            $(this).attr('name', newName);
                        }
                    });
                    
                    $(this).find('.repeater-container').attr('data-section-index', newIndex);
                    
                    const headingId = 'heading-' + newIndex;
                    const collapseId = 'collapse-' + newIndex;
                    $(this).find('.card-header').attr('id', headingId);
                    const $btn = $(this).find('button[data-bs-toggle="collapse"]');
                    $btn.attr('data-bs-target', '#' + collapseId);
                    $btn.attr('aria-controls', collapseId);
                    $(this).find('.collapse').attr('id', collapseId).attr('aria-labelledby', headingId);
                });

                // 2. Sync the visual tags in Select2
                syncSelectionTags();
            }
        });

        // Direct remove button from inside section card
        $(document).on('click', '.remove-section-block', function(e) {
            e.preventDefault();
            e.stopPropagation();
            if (!confirm('Are you sure you want to remove this section?')) return;
            const templateId = String($(this).data('template-id'));
            const currentVals = $(customSectionSelector).val() || [];
            const newVals = currentVals.filter(id => String(id) !== templateId);
            $(customSectionSelector).val(newVals).trigger('change');
        });
    });

    function escapeHtml(unsafe) {
        if (unsafe == null) return '';
        return (unsafe + '')
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }

    function addSection(template, existingData = null) {
        const index = sectionCount++;
        const data  = existingData || {};

        let html = `
            <div class="card mb-3 border bg-light section-block shadow-sm" data-index="${index}">
                <div class="card-header d-flex justify-content-between align-items-center p-2 bg-white border-bottom" id="heading-${index}">
                    <span class="drag-handle px-2" style="cursor: grab; color: #888; font-size: 18px;" title="Drag to reorder">
                        &#9776;
                    </span>
                    <button class="btn btn-link text-dark fw-bold text-decoration-none w-100 collapsed text-start p-2 d-flex align-items-center"
                            type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapse-${index}"
                            aria-expanded="false" aria-controls="collapse-${index}">
                        <span class="d-inline-flex flex-wrap gap-1 me-2">${categoryBadges(template, '3px 8px')}</span>
                        <span class="section-title-text">${escapeHtml(template.name)}</span>
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-success js-section-preview ms-2 px-2 py-1 text-nowrap"
                            data-url="${escapeHtml(window.sectionPreviewUrl ? window.sectionPreviewUrl(template.id) + (existingPageSectionIdMap[template.id] ? '?page_section=' + existingPageSectionIdMap[template.id] : '') : '')}" data-name="${escapeHtml(template.name)}" title="See how this section looks on the website (with this page's saved content)">
                        Preview
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-danger remove-section-block ms-2 px-2 py-1 text-nowrap" data-template-id="${template.id}" title="Remove section from page">
                        &times; Remove
                    </button>
                    <input type="hidden" name="sections[${index}][template_id]" value="${template.id}">
                </div>
                <div id="collapse-${index}" class="collapse" aria-labelledby="heading-${index}">
                    <div class="card-body row bg-light pt-3">
        `;

        if (template.section_fields && template.section_fields.length > 0) {
            template.section_fields.forEach(field => {
                const requiredAttr = field.is_required ? 'required' : '';
                const requiredStar = field.is_required ? '<span class="text-danger">*</span>' : '';
                const fieldName    = `sections[${index}][data][${field.field_name}]`;
                let   fieldValue   = data[field.field_name] || '';

                html += `<div class="col-md-12 mb-3"><label>${field.field_label} ${requiredStar}</label>`;

                if (field.field_type === 'repeater') {
                    const subFieldsJson = JSON.stringify(field.sub_fields || []);
                    html += `<div class="border p-3 mb-2 bg-white repeater-container rounded"
                                  data-section-index="${index}"
                                  data-field-name="${field.field_name}"
                                  data-subfields='${subFieldsJson.replace(/'/g, "&#39;")}'>
                                <div class="repeater-items"></div>
                                <button type="button" class="btn btn-sm btn-outline-primary add-repeater-item mt-2">+ Add Item</button>
                             </div>`;

                    // Queue existing repeater items to load after HTML is inserted
                    let itemsArray = [];
                    if (fieldValue) {
                        if (Array.isArray(fieldValue))         itemsArray = fieldValue;
                        else if (typeof fieldValue === 'object') itemsArray = Object.values(fieldValue);
                    }
                    if (itemsArray.length > 0) {
                        if (!window.repeaterQueue) window.repeaterQueue = [];
                        window.repeaterQueue.push({
                            sectionIndex: index,
                            fieldName: field.field_name,
                            items: itemsArray
                        });
                    }
                } else if (field.field_type === 'textarea' || field.field_type === 'editor') {
                    html += `<textarea name="${fieldName}" class="form-control" rows="3" ${requiredAttr}>${escapeHtml(fieldValue)}</textarea>`;
                } else if (field.field_type === 'number') {
                    html += `<input type="number" name="${fieldName}" class="form-control" value="${escapeHtml(fieldValue)}" ${requiredAttr}>`;
                } else if (field.field_type === 'file') {
                    if (fieldValue) {
                        // NOTE: the "_old" fallback must be its own bracketed key
                        // (sections[N][data][field_old]), not a suffix tacked onto
                        // the closing "]" of the real field's name — PHP's array
                        // parser silently merges "foo[bar]_old" and "foo[bar]" into
                        // the SAME key (dropping the trailing text), which made this
                        // hidden field overwrite the actual uploaded file's value.
                        html += `<div class="mb-2">
                                    <img src="/storage/${escapeHtml(fieldValue)}" onerror="this.style.display='none'" alt="Image" style="max-height:50px;">
                                    <small class="text-muted d-block">${escapeHtml(fieldValue)}</small>
                                 </div>
                                 <input type="hidden" name="sections[${index}][data][${field.field_name}_old]" value="${escapeHtml(fieldValue)}">`;
                    }
                    html += `<input type="file" name="${fieldName}" class="form-control" ${!fieldValue ? requiredAttr : ''}>`;
                } else if (field.field_type === 'icon') {
                    html += `<div class="at-filter-field"><select name="${fieldName}" class="form-select" data-icon-picker data-value="${escapeHtml(fieldValue)}" ${requiredAttr}></select></div>`;
                } else {
                    html += `<input type="text" name="${fieldName}" class="form-control" value="${escapeHtml(fieldValue)}" ${requiredAttr}>`;
                }

                html += `</div>`;
            });
        } else {
            html += `<div class="col-12"><p class="text-muted mb-0">No fields defined for this section.</p></div>`;
        }

        html += `</div></div></div>`;
        sectionsContainer.insertAdjacentHTML('beforeend', html);
        if (window.initLucideIconPickers) window.initLucideIconPickers(sectionsContainer);

        // Populate repeater items after HTML is in DOM
        if (window.repeaterQueue && window.repeaterQueue.length > 0) {
            window.repeaterQueue.forEach(job => {
                const container = document.querySelector(
                    `.repeater-container[data-section-index="${job.sectionIndex}"][data-field-name="${job.fieldName}"]`
                );
                if (container) {
                    job.items.forEach(itemData => addRepeaterItem(container, itemData));
                }
            });
            window.repeaterQueue = [];
        }
    }

    // Event delegation
    sectionsContainer.addEventListener('click', function(e) {
        if (e.target.classList.contains('add-repeater-item')) {
            addRepeaterItem(e.target.closest('.repeater-container'));
        } else if (e.target.classList.contains('remove-repeater-item')) {
            if (confirm('Remove this item?')) e.target.closest('.repeater-item').remove();
        }
    });

    function addRepeaterItem(container, existingData = null) {
        const sectionIndex   = container.getAttribute('data-section-index');
        const fieldName      = container.getAttribute('data-field-name');
        const subFields      = JSON.parse(container.getAttribute('data-subfields'));
        const itemsContainer = container.querySelector('.repeater-items');
        const itemIndex      = Date.now() + Math.floor(Math.random() * 1000);

        let html = `<div class="repeater-item border p-2 mb-2 bg-light position-relative rounded">
                        <button type="button" class="btn btn-sm btn-danger remove-repeater-item position-absolute" style="top:5px;right:5px;z-index:10;">X</button>
                        <div class="row pe-4">`;

        if (subFields && subFields.length > 0) {
            subFields.forEach(sub => {
                const subName  = sub.field_name || sub.name;
                const subLabel = sub.field_label || sub.label || subName;
                const subType  = sub.field_type  || sub.type  || 'text';
                const inputName = `sections[${sectionIndex}][data][${fieldName}][${itemIndex}][${subName}]`;
                let val = (existingData && existingData[subName] !== undefined) ? existingData[subName] : '';

                html += `<div class="col-md-12 mb-2"><label class="small">${sub.field_label}</label>`;

                if (subType === 'textarea' || subType === 'editor') {
                    html += `<textarea name="${inputName}" class="form-control form-control-sm" rows="2">${escapeHtml(val)}</textarea>`;
                } else if (subType === 'number') {
                    html += `<input type="number" name="${inputName}" class="form-control form-control-sm" value="${escapeHtml(val)}">`;
                } else if (subType === 'file') {
                    if (val) {
                        // See the top-level file field above: "_old" must be its own
                        // bracketed key, not appended after the closing "]".
                        html += `<div class="mb-1">
                                    <img src="/storage/${escapeHtml(val)}" onerror="this.style.display='none'" alt="Image" style="max-height:40px;">
                                    <small class="text-muted d-block">${escapeHtml(val)}</small>
                                 </div>
                                 <input type="hidden" name="sections[${sectionIndex}][data][${fieldName}][${itemIndex}][${subName}_old]" value="${escapeHtml(val)}">`;
                    }
                    html += `<input type="file" name="${inputName}" class="form-control form-control-sm">`;
                } else if (subType === 'icon') {
                    html += `<div class="at-filter-field"><select name="${inputName}" class="form-select form-select-sm" data-icon-picker data-value="${escapeHtml(val)}"></select></div>`;
                } else {
                    html += `<input type="text" name="${inputName}" class="form-control form-control-sm" value="${escapeHtml(val)}">`;
                }

                html += `</div>`;
            });
        } else {
            html += `<div class="col-12"><small class="text-danger">No sub-fields defined.</small></div>`;
        }

        html += `</div></div>`;
        itemsContainer.insertAdjacentHTML('beforeend', html);
        if (window.initLucideIconPickers) window.initLucideIconPickers(itemsContainer);
    }
</script>
@endpush
