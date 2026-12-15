<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BoardSection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SectionController extends Controller
{
    public function index(): View
    {
        $sections = BoardSection::orderBy('sort_order')->withCount(['items', 'activeItems'])->get();

        return view('admin.sections.index', compact('sections'));
    }

    public function toggle(BoardSection $section): RedirectResponse
    {
        $section->update(['is_visible' => ! $section->is_visible]);

        return back()->with('success', $section->label.' is now '.($section->is_visible ? 'visible' : 'hidden').' on the TV.');
    }

    public function update(Request $request, BoardSection $section): RedirectResponse
    {
        $data = $request->validate([
            'label' => ['required', 'string', 'max:120'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $section->update([
            'label' => $data['label'],
            'sort_order' => $data['sort_order'] ?? 0,
        ]);

        return back()->with('success', 'Section updated.');
    }
}
