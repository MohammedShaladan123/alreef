<?php

namespace App\Http\Controllers;

use App\Models\ContentItem;
use App\Models\Media;
use App\Support\ContentSections;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminContentItemController extends Controller
{
    public function index(string $section): View
    {
        $meta = ContentSections::get($section);
        return view('admin.items.index', [
            'section' => $section,
            'meta' => $meta,
            'items' => ContentItem::where('section', $section)->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function create(string $section): View
    {
        return view('admin.items.form', ['section' => $section, 'meta' => ContentSections::get($section), 'item' => new ContentItem, 'mediaItems' => Media::latest()->get()]);
    }

    public function store(Request $request, string $section): RedirectResponse
    {
        ContentSections::get($section);
        ContentItem::create(['section' => $section] + $this->validated($request));
        return redirect()->route('admin.items.index', $section)->with('success', 'تمت إضافة العنصر بنجاح.');
    }

    public function edit(string $section, ContentItem $item): View
    {
        abort_unless($item->section === $section, 404);
        return view('admin.items.form', ['section' => $section, 'meta' => ContentSections::get($section), 'item' => $item, 'mediaItems' => Media::latest()->get()]);
    }

    public function update(Request $request, string $section, ContentItem $item): RedirectResponse
    {
        abort_unless($item->section === $section, 404);
        $item->update($this->validated($request));
        return redirect()->route('admin.items.index', $section)->with('success', 'تم حفظ التعديلات.');
    }

    public function destroy(string $section, ContentItem $item): RedirectResponse
    {
        abort_unless($item->section === $section, 404);
        $item->delete();
        return back()->with('success', 'تم حذف العنصر.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:3000'],
            'icon' => ['nullable', 'string', 'max:50'],
            'image' => ['nullable', 'string', 'max:2000'],
            'url' => ['nullable', 'string', 'max:2000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;
        return $data;
    }
}
