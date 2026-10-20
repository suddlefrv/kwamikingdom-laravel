<?php

namespace App\Http\Controllers;

use App\Models\Short;
use Illuminate\View\View;

class ShortController extends Controller
{
    public function index(): View
    {
        $shorts = Short::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderByDesc('created_at')
            ->paginate(12);

        return view('shorts.index', compact('shorts'));
    }

    public function show(Short $short): View
    {
        abort_unless($short->is_active || (auth()->check() && auth()->user()->permission > 0), 404);

        $short->increment('views');

        return view('shorts.show', compact('short'));
    }
}
