<?php

namespace App\Http\Controllers\Public;

use App\Enums\EventStatus;
use App\Enums\FoundationStatus;
use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventRequirement;
use App\Models\Foundation;
use App\Models\Story;
use App\Models\VolunteerOpportunity;
use App\Services\ImpactReportService;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(ImpactReportService $impactService): View
    {
        $stats = $impactService->getPublicImpactStats();

        $featuredEvents = Event::query()
            ->with(['foundation', 'location', 'category', 'requirements'])
            ->whereIn('status', [EventStatus::PUBLISHED->value, EventStatus::COMPLETED->value])
            ->latest('published_at')
            ->limit(3)
            ->get();

        $urgentNeeds = EventRequirement::query()
            ->with(['event.foundation', 'event.location', 'category'])
            ->whereHas('event', fn ($q) => $q->where('status', EventStatus::PUBLISHED->value))
            ->whereColumn('quantity_allocated', '<', 'quantity_target')
            ->orderByRaw("CASE priority WHEN 'urgent' THEN 1 WHEN 'high' THEN 2 WHEN 'medium' THEN 3 ELSE 4 END")
            ->limit(4)
            ->get();

        $volunteerOpportunities = VolunteerOpportunity::query()
            ->with(['event.foundation', 'event.location'])
            ->where('status', 'open')
            ->whereHas('event', fn ($q) => $q->where('status', EventStatus::PUBLISHED->value))
            ->latest('created_at')
            ->limit(2)
            ->get();

        $featuredFoundations = Foundation::query()
            ->where('verification_status', FoundationStatus::APPROVED->value)
            ->withCount('events')
            ->limit(4)
            ->get();

        $stories = Story::query()
            ->with(['foundation', 'event'])
            ->where('status', 'published')
            ->latest('published_at')
            ->limit(3)
            ->get();

        return view('pages.public.home', compact(
            'stats',
            'featuredEvents',
            'urgentNeeds',
            'volunteerOpportunities',
            'featuredFoundations',
            'stories'
        ));
    }
}

