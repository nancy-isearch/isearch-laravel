<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\Http\Request;

class DynamicPageController extends Controller
{
    public function show($slug)
    {
        $page = Page::where('slug', $slug)
            ->where('is_active', 1)
            ->firstOrFail();

        return $this->render($page);
    }

    public function render(Page $page)
    {
        $page->loadMissing(['pageSections.sectionTemplate', 'template']);

        // Map section data into an easy-to-use associative array keyed by section slug
        $sections = [];
        if ($page->pageSections) {
            foreach ($page->pageSections as $section) {
                if ($section->sectionTemplate) {
                    $sections[$section->sectionTemplate->slug] = $section->section_data ?? [];
                }
            }
        }

        // The page's own template view if it has one, else the generic dynamic page
        $viewName = 'frontend.dynamic-page';
        if ($page->template && $page->template->slug && view()->exists('frontend.pages.' . $page->template->slug)) {
            $viewName = 'frontend.pages.' . $page->template->slug;
        }

        // Without the blank lines and indentation Blade leaves behind (cleaner view-source)
        return response(clean_html(view($viewName, compact('page', 'sections'))->render()));
    }
}
