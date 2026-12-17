<?php

namespace App\Http\Controllers\Public;

use App\Enums\EventStatus;
use App\Http\Controllers\Controller;
use App\Models\VolunteerOpportunity;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VolunteerExploreController extends Controller
{
    public function index(Request $request): View
    {
        $query = VolunteerOpportunity::query()
            ->with(['event.foundation', 'event.location'])
            ->where('status', 'open')
            ->whereHas('event', fn ($q) => $q->where('status', EventStatus::PUBLISHED->value));

        if ($category = $request->string('category')->trim()->value()) {
            $query->where('category', $category);
        }

        if ($search = $request->string('q')->trim()->value()) {
            $query->where(function ($q) use ($search): void {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%");
            });
        }

        $opportunities = $query->latest('created_at')->paginate(9)->withQueryString();

        return view('pages.public.volunteers.index', compact('opportunities'));
    }

    public function show(VolunteerOpportunity $opportunity): View
    {
        $opportunity->load(['event.foundation', 'event.location']);

        $existingApplication = auth()->check()
            ? $opportunity->applications()->where('user_id', auth()->id())->first()
            : null;

        return view('pages.public.volunteers.show', compact('opportunity', 'existingApplication'));
    }
}

