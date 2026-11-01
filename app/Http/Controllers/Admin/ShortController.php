<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Short;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ShortController extends Controller
{
    public function index(): View
    {
        $shorts = Short::query()->orderBy('sort_order')->orderByDesc('created_at')->paginate(20);

        return view('admin.shorts.index', compact('shorts'));
    }

    public function create(): View
    {
        return view('admin.shorts.form', ['short' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        Short::create($this->validated($request));
        forgetPublicContentCaches();

        return redirect()->route('admin.shorts.index')->with('success', 'Shorts içeriği eklendi.');
    }

    public function edit(Short $short): View
    {
        return view('admin.shorts.form', compact('short'));
    }

    public function update(Request $request, Short $short): RedirectResponse
    {
        $data = $this->validated($request, $short);
        $short->update($data);
        forgetPublicContentCaches();

        return redirect()->route('admin.shorts.index')->with('success', 'Shorts içeriği güncellendi.');
    }

    public function destroy(Short $short): RedirectResponse
    {
        $this->deleteStoredFile($short->video_url);
        $this->deleteStoredFile($short->thumbnail_url);
        $short->delete();
        forgetPublicContentCaches();

        return redirect()->route('admin.shorts.index')->with('success', 'Shorts içeriği silindi.');
    }

    private function validated(Request $request, ?Short $short = null): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'description' => ['nullable', 'string', 'max:2000'],
            'video_url' => [$request->hasFile('video_file') ? 'nullable' : 'required', 'nullable', 'url', 'max:500'],
            'video_file' => ['nullable', 'file', 'mimetypes:video/mp4,video/webm,video/ogg', 'max:102400'],
            'thumbnail_url' => ['nullable', 'url', 'max:500'],
            'thumbnail_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
        ]);

        if ($request->hasFile('video_file')) {
            if ($short) {
                $this->deleteStoredFile($short->video_url);
            }
            $path = $request->file('video_file')->store('shorts/videos', 'public');
            $data['video_url'] = '/storage/'.$path;
        } elseif ($short && !$request->filled('video_url')) {
            $data['video_url'] = $short->video_url;
        }

        if ($request->hasFile('thumbnail_file')) {
            if ($short) {
                $this->deleteStoredFile($short->thumbnail_url);
            }
            $path = $request->file('thumbnail_file')->store('shorts/thumbnails', 'public');
            $data['thumbnail_url'] = '/storage/'.$path;
        } elseif ($short && !$request->filled('thumbnail_url')) {
            $data['thumbnail_url'] = $short->thumbnail_url;
        }

        $data['is_active'] = $request->boolean('is_active');
        unset($data['video_file'], $data['thumbnail_file']);

        return $data;
    }

    private function deleteStoredFile(?string $url): void
    {
        if (!$url || !str_contains($url, '/storage/')) {
            return;
        }

        $path = ltrim((string) parse_url($url, PHP_URL_PATH), '/');
        $path = preg_replace('#^storage/#', '', $path);
        if ($path) {
            Storage::disk('public')->delete($path);
        }
    }
}
