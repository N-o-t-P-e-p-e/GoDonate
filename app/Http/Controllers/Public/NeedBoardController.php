<?php

namespace App\Http\Controllers\Public;

use App\Enums\EventStatus;
use App\Http\Controllers\Controller;
use App\Models\EventLocation;
use App\Models\EventRequirement;
use App\Models\ItemCategory;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NeedBoardController extends Controller
{
    public function index(Request $request): View
    {
        $query = EventRequirement::query()
            ->with(['event.foundation', 'event.location', 'category'])
            ->whereHas('event', fn ($q) => $q->where('status', EventStatus::PUBLISHED->value))
            ->whereColumn('quantity_allocated', '<', 'quantity_target');

        if ($search = $request->string('q')->trim()->value()) {
            $query->where(function ($q) use ($search): void {
                $q->where('item_name', 'like', "%{$search}%")
                    ->orWhereHas('event', fn ($eq) => $eq->where('title', 'like', "%{$search}%"));
            });
        }

        if ($categoryId = $request->string('category')->trim()->value()) {
            $query->where('item_category_id', $categoryId);
        }

        if ($priority = $request->string('priority')->trim()->value()) {
            $query->where('priority', $priority);
        }

        if ($province = $request->string('province')->trim()->value()) {
            $query->whereHas('event.location', fn ($q) => $q->where('province', $province));
        }

        $needs = $query->orderByRaw("CASE priority WHEN 'urgent' THEN 1 WHEN 'high' THEN 2 WHEN 'medium' THEN 3 ELSE 4 END")
            ->paginate(12)
            ->withQueryString();

        $categories = ItemCategory::where('is_active', true)->orderBy('name')->get();
        $provinces = EventLocation::query()->distinct()->orderBy('province')->pluck('province');

        return view('pages.public.needs.index', compact('needs', 'categories', 'provinces'));
    }
}
