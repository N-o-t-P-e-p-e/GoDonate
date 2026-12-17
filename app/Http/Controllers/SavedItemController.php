<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\SavedItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SavedItemController extends Controller
{
    public function index(Request $request): View
    {
        $savedEventIds = $request->user()->savedItems()
            ->where('saveable_type', 'event')
            ->pluck('saveable_id');

        $savedEvents = Event::query()
            ->with(['foundation', 'location', 'category', 'requirements'])
            ->whereIn('id', $savedEventIds)
            ->get();

        return view('pages.saved.index', compact('savedEvents'));
    }

    public function toggle(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'type' => ['required', 'in:event,foundation,opportunity'],
            'id' => ['required', 'uuid'],
        ]);

        $existing = SavedItem::where('user_id', $request->user()->id)
            ->where('saveable_type', $validated['type'])
            ->where('saveable_id', $validated['id'])
            ->first();

        if ($existing) {
            $existing->delete();

            return back()->with('success', 'Dihapus dari daftar simpan.');
        }

        SavedItem::create([
            'user_id' => $request->user()->id,
            'saveable_type' => $validated['type'],
            'saveable_id' => $validated['id'],
            'created_at' => now(),
        ]);

        return back()->with('success', 'Berhasil disimpan ke daftar favorit Anda.');
    }
}

