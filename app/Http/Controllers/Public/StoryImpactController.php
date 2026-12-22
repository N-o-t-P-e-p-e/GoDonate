<?php

namespace App\Http\Controllers\Public;

use App\Enums\ImpactReportStatus;
use App\Http\Controllers\Controller;
use App\Models\ImpactReport;
use App\Models\Story;
use App\Services\ImpactReportService;
use Illuminate\View\View;

class StoryImpactController extends Controller
{
    public function index(ImpactReportService $impactService): View
    {
        $stats = $impactService->getPublicImpactStats();

        $reports = ImpactReport::query()
            ->with(['event.location', 'foundation', 'media'])
            ->where('status', ImpactReportStatus::APPROVED->value)
            ->latest('reviewed_at')
            ->get();

        $stories = Story::query()
            ->with(['foundation', 'event'])
            ->where('status', 'published')
            ->latest('published_at')
            ->paginate(9);

        return view('pages.public.stories.index', compact('stats', 'reports', 'stories'));
    }

    public function show(Story $story): View
    {
        abort_unless($story->status === 'published', 404);
        $story->load(['foundation', 'event.location', 'author']);

        $moreStories = Story::query()
            ->with(['author', 'foundation'])
            ->where('status', 'published')
            ->whereKeyNot($story->id)
            ->latest('published_at')
            ->limit(3)
            ->get();

        return view('pages.public.stories.show', compact('story', 'moreStories'));
    }
}

