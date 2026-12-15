<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BoardItem;
use App\Models\BoardSection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ItemController extends Controller
{
    public function index(Request $request): View
    {
        $sectionKey = $request->string('section')->toString();
        $sections = BoardSection::orderBy('sort_order')->get();
        $section = $sectionKey
            ? $sections->firstWhere('key', $sectionKey)
            : $sections->first();

        $items = BoardItem::query()
            ->when($section, fn ($q) => $q->where('section_key', $section->key))
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.items.index', compact('sections', 'section', 'items'));
    }

    public function create(Request $request): View
    {
        $sections = BoardSection::orderBy('sort_order')->get();
        $sectionKey = $request->string('section')->toString() ?: $sections->first()?->key;

        return view('admin.items.form', [
            'item' => new BoardItem([
                'section_key' => $sectionKey,
                'is_active' => true,
                'sort_order' => 0,
            ]),
            'sections' => $sections,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->itemAttributes($request);

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('board', 'public');
        }

        $item = BoardItem::create($data);

        return redirect()
            ->route('admin.items.index', ['section' => $item->section_key])
            ->with('success', 'Card item created.');
    }

    public function edit(BoardItem $item): View
    {
        return view('admin.items.form', [
            'item' => $item,
            'sections' => BoardSection::orderBy('sort_order')->get(),
        ]);
    }

    public function update(Request $request, BoardItem $item): RedirectResponse
    {
        $data = $this->itemAttributes($request);

        if ($request->boolean('remove_image') && $item->image_path) {
            Storage::disk('public')->delete($item->image_path);
            $data['image_path'] = null;
        }

        if ($request->hasFile('image')) {
            if ($item->image_path) {
                Storage::disk('public')->delete($item->image_path);
            }
            $data['image_path'] = $request->file('image')->store('board', 'public');
        }

        $item->update($data);

        return redirect()
            ->route('admin.items.index', ['section' => $item->section_key])
            ->with('success', 'Card item updated.');
    }

    public function destroy(BoardItem $item): RedirectResponse
    {
        $section = $item->section_key;

        if ($item->image_path) {
            Storage::disk('public')->delete($item->image_path);
        }

        $item->delete();

        return redirect()
            ->route('admin.items.index', ['section' => $section])
            ->with('success', 'Card item deleted.');
    }

    private function itemAttributes(Request $request): array
    {
        $request->validate([
            'section_key' => ['required', 'exists:board_sections,key'],
            'title' => ['required', 'string', 'max:180'],
            'subtitle' => ['nullable', 'string', 'max:180'],
            'body' => ['nullable', 'string', 'max:5000'],
            'item_date' => ['nullable', 'date'],
            'rating' => ['nullable', 'integer', 'min:1', 'max:5'],
            'percent' => ['nullable', 'integer', 'min:0', 'max:100'],
            'status' => ['nullable', 'string', 'max:40'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'max:4096'],
            'event_type' => ['nullable', 'in:event,holiday'],
            'measures' => ['nullable', 'string', 'max:500'],
        ]);

        return [
            'section_key' => $request->string('section_key')->toString(),
            'title' => $request->string('title')->toString(),
            'subtitle' => $request->input('subtitle'),
            'body' => $request->input('body'),
            'item_date' => $request->input('item_date'),
            'rating' => $request->input('rating'),
            'percent' => $request->input('percent'),
            'status' => $request->input('status'),
            'sort_order' => $request->integer('sort_order'),
            'is_active' => $request->boolean('is_active'),
            'meta' => $this->metaFromRequest($request),
        ];
    }

    private function metaFromRequest(Request $request): array
    {
        $meta = [];

        if ($request->filled('event_type')) {
            $meta['type'] = $request->string('event_type')->toString();
        }

        if ($request->filled('measures')) {
            $meta['measures'] = collect(preg_split('/\r\n|\r|\n/', $request->string('measures')->toString()))
                ->map(fn ($line) => trim($line))
                ->filter()
                ->values()
                ->all();
        }

        return $meta;
    }
}
