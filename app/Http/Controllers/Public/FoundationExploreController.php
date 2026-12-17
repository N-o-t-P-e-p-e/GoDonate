<?php

namespace App\Http\Controllers\Public;

use App\Enums\EventStatus;
use App\Enums\FoundationStatus;
use App\Http\Controllers\Controller;
use App\Models\Foundation;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FoundationExploreController extends Controller
{
    public function index(Request $request): View
    {
        $query = Foundation::query()
            ->where('verification_status', FoundationStatus::APPROVED->value)
            ->withCount(['events' => fn ($q) => $q->whereIn('status', [EventStatus::PUBLISHED->value, EventStatus::COMPLETED->value])]);

        if ($search = $request->string('q')->trim()->value()) {
            $query->where('name', 'like', "%{$search}%");
        }

        $foundations = $query->orderBy('name')->paginate(9)->withQueryString();

        return view('pages.public.foundations.index', compact('foundations'));
    }

    public function show(Foundation $foundation): View
    {
        abort_unless($foundation->isApproved(), 404);

        $foundation->load([
            'events' => fn ($q) => $q->with(['location', 'category', 'requirements'])
                ->whereIn('status', [EventStatus::PUBLISHED->value, EventStatus::COMPLETED->value])
                ->latest('published_at'),
            'impactReports' => fn ($q) => $q->where('status', 'approved')->with('event'),
        ]);

        return view('pages.public.foundations.show', compact('foundation'));
    }
}

