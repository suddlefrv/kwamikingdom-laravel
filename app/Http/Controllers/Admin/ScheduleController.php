<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomepageScheduleItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    public function index(): View
    {
        $items = HomepageScheduleItem::query()
            ->orderByDesc('release_at')
            ->orderBy('sort_order')
            ->paginate(20);

        return view('admin.schedule.index', compact('items'));
    }

    public function create(): View
    {
        return view('admin.schedule.form', ['item' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        HomepageScheduleItem::create($this->validated($request));
        forgetPublicContentCaches();

        return redirect()->route('admin.schedule.index')->with('success', 'Yayın planı oluşturuldu.');
    }

    public function edit(int $schedule): View
    {
        return view('admin.schedule.form', [
            'item' => HomepageScheduleItem::findOrFail($schedule),
        ]);
    }

    public function update(Request $request, int $schedule): RedirectResponse
    {
        HomepageScheduleItem::findOrFail($schedule)->update($this->validated($request));
        forgetPublicContentCaches();

        return redirect()->route('admin.schedule.index')->with('success', 'Yayın planı güncellendi.');
    }

    public function destroy(int $schedule): RedirectResponse
    {
        HomepageScheduleItem::findOrFail($schedule)->delete();
        forgetPublicContentCaches();

        return redirect()->route('admin.schedule.index')->with('success', 'Yayın planı silindi.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'description' => ['nullable', 'string', 'max:1000'],
            'release_at' => ['required', 'date'],
            'type' => ['required', 'in:episode,special,live,announcement'],
            'link_url' => ['nullable', 'string', 'max:500'],
            'image_url' => ['nullable', 'string', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
            'is_featured' => ['nullable', 'boolean'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['is_featured'] = $request->boolean('is_featured');

        return $data;
    }
}
