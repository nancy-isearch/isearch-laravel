<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SectionCategory;
use App\Models\SectionField;
use App\Models\SectionTemplate;
use App\Support\AdminFilter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class SectionTemplateController extends Controller
{
    public function index(Request $request)
    {
        $templates = SectionTemplate::with('categories')->withCount([
            'sectionFields',
            'pageSections as pages_count' => fn ($query) => $query->select(DB::raw('count(distinct page_id)')),
        ])
            ->when($request->filled('search'), function ($query) use ($request) {
                $term = '%' . $request->search . '%';
                $query->where(fn ($q) => $q->where('name', 'like', $term)->orWhere('slug', 'like', $term));
            })
            // A section shows under every category it is linked to
            ->when($request->filled('category'), fn ($query) => $query->where(fn ($q) => $q
                ->whereHas('categories', fn ($c) => $c->where('name', $request->category))
                ->orWhere('category', $request->category)));

        AdminFilter::applyDateRange($templates, $request);

        $templates = $templates->latest()
            ->paginate(AdminFilter::perPage($request, 10))
            ->withQueryString();

        $categories = SectionCategory::options();
        return view('admin.modules.SectionTemplate.list', compact('templates', 'categories'));
    }

    public function create()
    {
        return view('admin.modules.SectionTemplate.add', $this->formData(new SectionTemplate()));
    }

    public function store(Request $request)
    {
        $data = $this->validateSection($request);

        DB::transaction(function () use ($data) {
            $template = SectionTemplate::create($data['template']);
            $template->syncCategories($data['categories'], $data['primary_category']);
            $this->syncFields($template, $data['fields']);
        });

        return redirect()->route('section-templates.index')->with('success', 'Section created successfully.');
    }

    public function show(SectionTemplate $sectionTemplate)
    {
        $sectionTemplate->load(['sectionFields', 'categories', 'pageSections.page']);
        $pages = $sectionTemplate->pageSections->pluck('page')->filter()->unique('id');

        return view('admin.modules.SectionTemplate.view', compact('sectionTemplate', 'pages'));
    }

    /**
     * The section rendered on its own with the frontend CSS - shown in an
     * iframe on the Sections list / View page. Default (empty) content shows
     * the section's built-in copy; ?page_section=ID shows a page's real content.
     */
    public function preview(Request $request, SectionTemplate $sectionTemplate)
    {
        $content = [];
        if ($request->filled('page_section')) {
            $content = $sectionTemplate->pageSections()
                ->whereKey($request->integer('page_section'))
                ->value('section_data') ?? [];
            $content = is_array($content) ? $content : (json_decode((string) $content, true) ?: []);
        }

        return view('admin.modules.SectionTemplate.preview', [
            'sectionTemplate' => $sectionTemplate,
            'content' => $content,
            'bareLayout' => true,
        ]);
    }

    public function edit(SectionTemplate $sectionTemplate)
    {
        $sectionTemplate->load(['sectionFields', 'categories']);
        return view('admin.modules.SectionTemplate.edit', $this->formData($sectionTemplate));
    }

    public function update(Request $request, SectionTemplate $sectionTemplate)
    {
        $data = $this->validateSection($request, $sectionTemplate);

        DB::transaction(function () use ($data, $sectionTemplate) {
            $sectionTemplate->update($data['template']);
            $sectionTemplate->syncCategories($data['categories'], $data['primary_category']);
            $this->syncFields($sectionTemplate, $data['fields']);
        });

        return redirect()->route('section-templates.index')->with('success', 'Section updated successfully.');
    }

    public function destroy(SectionTemplate $sectionTemplate)
    {
        // page_sections cascades on delete, so removing a section that is in
        // use would silently wipe that content from every page using it.
        $usedOn = $sectionTemplate->pageSections()->distinct('page_id')->count('page_id');
        if ($usedOn > 0) {
            return back()->with('error', "\"{$sectionTemplate->name}\" is used on {$usedOn} page(s). Remove it from those pages before deleting.");
        }

        DB::transaction(function () use ($sectionTemplate) {
            $sectionTemplate->sectionFields()->delete();
            $sectionTemplate->delete();
        });

        return redirect()->route('section-templates.index')->with('success', 'Section deleted successfully.');
    }

    private function formData(SectionTemplate $sectionTemplate): array
    {
        $fields = $sectionTemplate->sectionFields->map(fn ($field) => [
            'id' => $field->id,
            'field_name' => $field->field_name,
            'field_label' => $field->field_label,
            'field_type' => $field->field_type,
            'is_required' => (bool) $field->is_required,
            'sub_fields' => $this->normaliseSubFields($field->sub_fields ?? []),
        ])->values();

        return [
            'sectionTemplate' => $sectionTemplate,
            'fields' => $fields,
            'categories' => SectionCategory::options(),
            'fieldTypes' => SectionTemplate::FIELD_TYPES,
            'subFieldTypes' => SectionTemplate::SUB_FIELD_TYPES,
        ];
    }

    /**
     * Older sub_fields were saved as {name, label, type}; the page builder
     * reads either shape, the form always works with field_* keys.
     */
    private function normaliseSubFields(array $subFields): array
    {
        return collect($subFields)->map(fn ($sub) => [
            'field_name' => $sub['field_name'] ?? $sub['name'] ?? '',
            'field_label' => $sub['field_label'] ?? $sub['label'] ?? '',
            'field_type' => $sub['field_type'] ?? $sub['type'] ?? 'text',
        ])->values()->all();
    }

    private function validateSection(Request $request, ?SectionTemplate $sectionTemplate = null): array
    {
        $request->merge([
            'slug' => Str::slug($request->input('slug') ?: $request->input('name', '')),
            'fields' => array_values($request->input('fields', [])),
        ]);

        $keyRule = ['required', 'string', 'max:64', 'regex:/^[a-z][a-z0-9_]*$/'];

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => [
                'required', 'string', 'max:255',
                Rule::unique('section_templates', 'slug')->ignore($sectionTemplate?->id),
            ],
            'category' => ['nullable', Rule::exists('section_categories', 'name')],
            'categories' => 'nullable|array',
            'categories.*' => ['string', 'distinct', Rule::exists('section_categories', 'name')],
            'primary_category' => ['nullable', 'string', Rule::exists('section_categories', 'name')],
            'fields' => 'array',
            'fields.*.id' => 'nullable|integer',
            'fields.*.field_name' => array_merge($keyRule, ['distinct']),
            'fields.*.field_label' => 'required|string|max:255',
            'fields.*.field_type' => ['required', Rule::in(array_keys(SectionTemplate::FIELD_TYPES))],
            'fields.*.is_required' => 'nullable|boolean',
            'fields.*.sub_fields' => 'nullable|array',
            'fields.*.sub_fields.*.field_name' => $keyRule,
            'fields.*.sub_fields.*.field_label' => 'required|string|max:255',
            'fields.*.sub_fields.*.field_type' => ['required', Rule::in(array_keys(SectionTemplate::SUB_FIELD_TYPES))],
        ], [
            'fields.*.field_name.regex' => 'Field keys must start with a letter and use only lowercase letters, numbers and underscores.',
            'fields.*.field_name.distinct' => 'Each field key must be unique within the section.',
            'fields.*.sub_fields.*.field_name.regex' => 'Sub-field keys must start with a letter and use only lowercase letters, numbers and underscores.',
        ], [
            'fields.*.field_name' => 'field key',
            'fields.*.field_label' => 'field label',
            'fields.*.sub_fields.*.field_name' => 'sub-field key',
            'fields.*.sub_fields.*.field_label' => 'sub-field label',
        ]);

        // Form posts categories[]; a single `category` is still accepted. None = guess from the name.
        $categories = array_values(array_filter($validated['categories'] ?? [($validated['category'] ?? null)]));

        return [
            'template' => [
                'name' => $validated['name'],
                'slug' => $validated['slug'],
            ],
            'categories' => $categories,
            'primary_category' => $validated['primary_category'] ?? null,
            'fields' => $validated['fields'] ?? [],
        ];
    }

    /**
     * Make the section's fields match the submitted list: update rows that
     * came back with an id, create new ones, delete the ones removed.
     * Sort order follows the order the fields were submitted in.
     */
    private function syncFields(SectionTemplate $template, array $fields): void
    {
        $existing = $template->sectionFields()->get()->keyBy('id');
        $existingIds = $existing->keys()->all();
        $keptIds = [];

        foreach ($fields as $position => $field) {
            $isRepeater = $field['field_type'] === 'repeater';
            $attributes = [
                'field_name' => $field['field_name'],
                'field_label' => $field['field_label'],
                'field_type' => $field['field_type'],
                'is_required' => !empty($field['is_required']),
                'sort_order' => $position,
                'sub_fields' => $isRepeater ? array_values($field['sub_fields'] ?? []) : null,
            ];

            $id = isset($field['id']) ? (int) $field['id'] : null;
            if ($id && $existing->has($id)) {
                $existing[$id]->update($attributes);
                $keptIds[] = $id;
            } else {
                $template->sectionFields()->create($attributes);
            }
        }

        $template->sectionFields()->whereNotIn('id', $keptIds)
            ->whereIn('id', $existingIds)
            ->delete();
    }
}
