@extends('admin.layouts.app')

@push('styles')
<style>
    /* Select2 multi-select box height fix */
    .select2,
    .select2-container,
    .select2-container--default {
        width: 100% !important;
        max-width: 100% !important;
        display: block !important;
    }
    .select2-container--default .select2-selection--multiple {
        min-height: 120px !important;
        padding: 6px 8px !important;
        border: 1px solid #ced4da !important;
        border-radius: 6px !important;
    }
    .select2-container--default .select2-selection--multiple .select2-selection__rendered {
        display: flex;
        flex-wrap: wrap;
        gap: 4px;
        padding: 0 !important;
    }
    .select2-container--default .select2-selection--multiple .select2-selection__choice {
        background-color: #074fae;
        color: #fff;
        border: none;
        border-radius: 4px;
        padding: 3px 10px;
        font-size: 13px;
        margin: 0 !important;
    }
    .select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
        color: #fff;
        margin-right: 5px;
    }
    .select2-results__group {
        font-size: 11px !important;
        font-weight: 700 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.5px !important;
        color: #074fae !important;
        background-color: #f1f5f9 !important;
        padding: 6px 12px !important;
        margin-top: 6px !important;
        border-radius: 4px !important;
    }
</style>
@endpush

@section('content')
<section class="section">
    <div class="container-fluid">
        <div class="title-wrapper pt-30">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <div class="title">
                        <h2>Create Page</h2>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="breadcrumb-wrapper">
                        <a href="{{ route('pages.index') }}" class="btn btn-primary">Back</a>
                    </div>
                </div>
            </div>
        </div>

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <form action="{{ route('pages.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <!-- Page Details -->
                <div class="col-lg-12">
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
                        <h4 class="mb-25">Basic Information</h4>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>Page Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control" required value="{{ old('name') }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Slug (Optional)</label>
                                <input type="text" name="slug" class="form-control" value="{{ old('slug') }}">
                                <small class="text-muted">End with <code>/</code> (e.g. <code>industries/</code>) to open the page as a folder URL: <code>/industries/</code></small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Meta Title</label>
                                <input type="text" name="meta_title" class="form-control" value="{{ old('meta_title') }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Meta Description</label>
                                <textarea name="meta_description" class="form-control" rows="2">{{ old('meta_description') }}</textarea>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label>Schema (JSON)</label>
                                <textarea name="schema" class="form-control" rows="3">{{ old('schema') }}</textarea>
                            </div>
                            <div class="col-md-12 mb-3">
                                @include('admin.pages.partials.section-selector')
                            </div>
                            <div class="col-md-12 mb-3">
                                <div class="form-check mt-2">
                                    <input type="checkbox" name="is_active" class="form-check-input" id="isActive" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="isActive">Is Active?</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Page Sections Builder -->
                <div class="col-lg-12">
                    <div class="card-style mb-30">
                        <div class="d-flex justify-content-between align-items-center mb-25">
                            <h4 class="mb-0">Page Sections</h4>
                        </div>
                        <div id="sectionsContainer">
                            <!-- Dynamic sections will be appended here based on Page Template -->
                        </div>
                    </div>
                </div>

                <div class="col-lg-12 mb-30">
                    <button type="submit" class="btn btn-primary btn-lg w-100">Save Page</button>
                </div>
            </div>
        </form>
    </div>
</section>
@endsection

@push('scripts')
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
<script>
    const allSections = @json($allSections->keyBy('id'));
    const sectionsContainer = document.getElementById('sectionsContainer');
    const customSectionSelector = document.getElementById('customSectionSelector');
    let sectionCount = 0;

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

    function escapeHtml(unsafe) {
        if (unsafe == null) return '';
        return (unsafe + '')
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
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

        // Jab sections select/deselect ho. Select2's val() follows the <option> order,
        // not the page order, so only drop deselected blocks and append new ones -
        // the dragged order and anything typed in the other blocks stay as they are
        $(customSectionSelector).on('change', function() {
            const selected = ($(this).val() || []).map(String);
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
                if (!present.includes(id) && allSections[id]) addSection(allSections[id]);
            });
            syncSelectionTags();
        });
        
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

    function addSection(template) {
        const index = sectionCount++;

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
                            data-url="${escapeHtml(window.sectionPreviewUrl ? window.sectionPreviewUrl(template.id) : '')}" data-name="${escapeHtml(template.name)}" title="See how this section looks on the website">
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
                const fieldName = `sections[${index}][data][${field.field_name}]`;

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
                } else if (field.field_type === 'textarea' || field.field_type === 'editor') {
                    html += `<textarea name="${fieldName}" class="form-control" rows="3" ${requiredAttr}></textarea>`;
                } else if (field.field_type === 'number') {
                    html += `<input type="number" name="${fieldName}" class="form-control" ${requiredAttr}>`;
                } else if (field.field_type === 'file') {
                    html += `<input type="file" name="${fieldName}" class="form-control" ${requiredAttr}>`;
                } else {
                    html += `<input type="text" name="${fieldName}" class="form-control" ${requiredAttr}>`;
                }

                html += `</div>`;
            });
        } else {
            html += `<div class="col-12"><p class="text-muted mb-0">No fields defined for this section.</p></div>`;
        }

        html += `</div></div></div>`;
        sectionsContainer.insertAdjacentHTML('beforeend', html);
    }

    // Event delegation for repeater
    sectionsContainer.addEventListener('click', function(e) {
        if (e.target.classList.contains('add-repeater-item')) {
            addRepeaterItem(e.target.closest('.repeater-container'));
        } else if (e.target.classList.contains('remove-repeater-item')) {
            if (confirm('Remove this item?')) e.target.closest('.repeater-item').remove();
        }
    });

    function addRepeaterItem(container) {
        const sectionIndex = container.getAttribute('data-section-index');
        const fieldName    = container.getAttribute('data-field-name');
        const subFields    = JSON.parse(container.getAttribute('data-subfields'));
        const itemsContainer = container.querySelector('.repeater-items');
        const itemIndex    = Date.now() + Math.floor(Math.random() * 1000);

        let html = `<div class="repeater-item border p-2 mb-2 bg-light position-relative rounded">
                        <button type="button" class="btn btn-sm btn-danger remove-repeater-item position-absolute" style="top:5px;right:5px;z-index:10;">X</button>
                        <div class="row pe-4">`;

        if (subFields && subFields.length > 0) {
            subFields.forEach(sub => {
                const subName  = sub.field_name || sub.name;
                const subLabel = sub.field_label || sub.label || subName;
                const subType  = sub.field_type  || sub.type  || 'text';
                const baseName = `sections[${sectionIndex}][data][${fieldName}][${itemIndex}][${subName}]`;

                html += `<div class="col-md-12 mb-2"><label class="form-label mb-1" style="font-size:0.85rem;">${subLabel}</label>`;
                if (subType === 'textarea') {
                    html += `<textarea name="${baseName}" class="form-control form-control-sm" rows="2"></textarea>`;
                } else if (subType === 'file') {
                    html += `<input type="file" name="${baseName}" class="form-control form-control-sm">`;
                } else {
                    html += `<input type="${subType}" name="${baseName}" class="form-control form-control-sm">`;
                }
                html += `</div>`;
            });
        } else {
            html += `<div class="col-12"><small class="text-danger">No sub-fields defined.</small></div>`;
        }

        html += `</div></div>`;
        itemsContainer.insertAdjacentHTML('beforeend', html);
    }
</script>
@endpush
