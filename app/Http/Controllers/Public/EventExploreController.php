<?php

namespace App\Http\Controllers\Public;

use App\Enums\EventStatus;
use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventLocation;
use App\Models\ItemCategory;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EventExploreController extends Controller
{
    public function index(Request $request): View
    {
        $query = Event::query()
            ->with(['foundation', 'location', 'category', 'requirements'])
            ->whereIn('status', [EventStatus::PUBLISHED->value, EventStatus::COMPLETED->value]);

        if ($search = $request->string('q')->trim()->value()) {
            $query->where(function ($q) use ($search): void {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($categoryId = $request->string('category')->trim()->value()) {
            $query->where('category_id', $categoryId);
        }

        if ($province = $request->string('province')->trim()->value()) {
            $query->whereHas('location', fn ($q) => $q->where('province', $province));
        }

        if ($status = $request->string('status')->trim()->value()) {
            if (in_array($status, [EventStatus::PUBLISHED->value, EventStatus::COMPLETED->value], true)) {
                $query->where('status', $status);
            }
        }

        if ($request->string('sort')->value() === 'beneficiaries') {
            $query->orderByDesc('beneficiary_count');
        } else {
            $query->latest('published_at');
        }

        $events = $query->paginate(9)->withQueryString();
        $categories = ItemCategory::where('is_active', true)->orderBy('name')->get();
        $provinces = EventLocation::query()->distinct()->orderBy('province')->pluck('province');

        return view('pages.public.events.index', compact('events', 'categories', 'provinces'));
    }

    public function show(Event $event): View
    {
        if (! $event->isPubliclyVisible()) {
            $user = auth()->user();
            $canPreview = $user && (
                $user->hasRole('platform_admin')
                || ($event->foundation && $event->foundation->hasActiveMember($user))
            );
            abort_unless($canPreview, 404);
        }

        $event->load([
            'foundation.media',
            'location',
            'category',
            'requirements.category',
            'volunteerOpportunities',
            'impactReport.media',
            'allocations.shipments',
            'stories' => fn ($q) => $q->where('status', 'published')->latest('published_at'),
        ]);

        $relatedStories = $event->stories;
        if ($relatedStories->isEmpty() && $event->foundation_id) {
            $relatedStories = \App\Models\Story::query()
                ->where('status', 'published')
                ->where('foundation_id', $event->foundation_id)
                ->latest('published_at')
                ->limit(2)
                ->get();
        }

        $isSaved = auth()->check() && auth()->user()->savedItems()
            ->where('saveable_type', 'event')
            ->where('saveable_id', $event->id)
            ->exists();

        return view('pages.public.events.show', compact('event', 'isSaved', 'relatedStories'));
    }
}

