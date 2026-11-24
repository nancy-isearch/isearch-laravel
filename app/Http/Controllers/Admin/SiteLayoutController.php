<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\SiteLayout;
use Illuminate\Http\Request;

class SiteLayoutController extends Controller
{
    public function __construct(private SiteLayout $layout)
    {
    }

    public function edit(string $group = 'header')
    {
        $config = $this->layout->group($group);

        return view('admin.modules.SiteLayout.edit', [
            'group' => $group,
            'groups' => collect($this->layout->groups())->map(fn ($g) => $g['label']),
            'schema' => $config['schema'],
            'values' => $this->layout->get($group),
        ]);
    }

    public function update(Request $request, string $group)
    {
        $data = json_decode((string) $request->input('data'), true);
        if (!is_array($data)) {
            return back()->with('error', 'Could not read the submitted content. Please try again.');
        }

        $this->layout->save($group, $data, $request->file('uploads', []));

        return redirect()->route('site-layout.edit', $group)->with('success', 'Content saved. The site now shows the new content.');
    }

    public function reset(string $group)
    {
        $this->layout->reset($group);
        return redirect()->route('site-layout.edit', $group)->with('success', 'Content reset to the original defaults.');
    }
}
