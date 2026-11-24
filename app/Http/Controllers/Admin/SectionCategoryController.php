<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SectionCategory;
use App\Models\SectionTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class SectionCategoryController extends Controller
{
    public function index()
    {
        $categories = SectionCategory::ordered()->withCount('sectionTemplates')->get();

        return view('admin.modules.SectionCategory.list', compact('categories'));
    }

    public function create()
    {
        $category = new SectionCategory([
            'color' => 'secondary',
            'sort_order' => (int) SectionCategory::max('sort_order') + 10,
        ]);

        return view('admin.modules.SectionCategory.add', compact('category'));
    }

    public function store(Request $request)
    {
        SectionCategory::create($this->validateCategory($request));

        return redirect()->route('section-categories.index')->with('success', 'Category created successfully.');
    }

    public function edit(SectionCategory $sectionCategory)
    {
        return view('admin.modules.SectionCategory.edit', ['category' => $sectionCategory]);
    }

    public function update(Request $request, SectionCategory $sectionCategory)
    {
        $data = $this->validateCategory($request, $sectionCategory);

        if ($sectionCategory->isProtected() && $data['name'] !== $sectionCategory->name) {
            return back()->withInput()->with('error', "\"{$sectionCategory->name}\" is a built-in category and can't be renamed.");
        }

        DB::transaction(function () use ($sectionCategory, $data) {
            // The primary category is stored by name - move it along with a rename (the pivot uses ids)
            if ($data['name'] !== $sectionCategory->name) {
                SectionTemplate::where('category', $sectionCategory->name)->update(['category' => $data['name']]);
            }
            $sectionCategory->update($data);
        });

        return redirect()->route('section-categories.index')->with('success', 'Category updated successfully.');
    }

    public function destroy(SectionCategory $sectionCategory)
    {
        if ($sectionCategory->isProtected()) {
            return back()->with('error', "\"{$sectionCategory->name}\" is a built-in category and can't be deleted.");
        }

        $moved = DB::transaction(function () use ($sectionCategory) {
            $sections = $sectionCategory->sectionTemplates()->get()
                ->merge($sectionCategory->primarySectionTemplates()->get())
                ->unique('id');

            $sectionCategory->sectionTemplates()->detach();
            $sectionCategory->delete();

            // Sections keep their other categories; one left with none moves to General
            $moved = 0;
            foreach ($sections as $section) {
                $remaining = $section->categories()->pluck('name')->all();
                $moved += $remaining ? 0 : 1;
                $section->syncCategories($remaining ?: [SectionCategory::GENERAL]);
            }

            return $moved;
        });

        $message = 'Category deleted.' . ($moved ? " {$moved} section(s) moved to \"" . SectionCategory::GENERAL . '".' : '');

        return redirect()->route('section-categories.index')->with('success', $message);
    }

    private function validateCategory(Request $request, ?SectionCategory $category = null): array
    {
        $request->merge(['name' => trim((string) $request->input('name'))]);

        $data = $request->validate([
            'name' => [
                'required', 'string', 'max:100',
                Rule::unique('section_categories', 'name')->ignore($category?->id),
            ],
            'color' => ['required', Rule::in(array_keys(SectionCategory::COLORS))],
            'sort_order' => 'nullable|integer|min:0|max:100000',
        ]);
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        return $data;
    }
}
