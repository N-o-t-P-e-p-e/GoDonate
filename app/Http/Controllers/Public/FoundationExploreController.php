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
            ->withCount([
                'events' => fn ($q) => $q->whereIn('status', [EventStatus::PUBLISHED->value, EventStatus::COMPLETED->value]),
                'impactReports' => fn ($q) => $q->where('status', 'approved'),
            ]);

        if ($search = $request->string('q')->trim()->value()) {
            $query->where(function ($q) use ($search): void {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%");
            });
        }

        if ($category = $request->string('category')->trim()->value()) {
            $query->where('category', $category);
        }

        if ($province = $request->string('province')->trim()->value()) {
            $query->where('province', $province);
        }

        $foundations = $query->orderBy('name')->paginate(9)->withQueryString();
        $categories = Foundation::query()
            ->where('verification_status', FoundationStatus::APPROVED->value)
            ->whereNotNull('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');
        $provinces = Foundation::query()
            ->where('verification_status', FoundationStatus::APPROVED->value)
            ->distinct()
            ->orderBy('province')
            ->pluck('province');

        return view('pages.public.foundations.index', compact('foundations', 'categories', 'provinces'));
    }

    public function show(Foundation $foundation): View
    {
        abort_unless($foundation->isApproved(), 404);

        $foundation->load([
            'media',
            'events' => fn ($q) => $q->with(['location', 'category', 'requirements', 'volunteerOpportunities'])
                ->whereIn('status', [EventStatus::PUBLISHED->value, EventStatus::COMPLETED->value])
                ->latest('published_at'),
            'impactReports' => fn ($q) => $q->where('status', 'approved')->with(['event', 'media'])->latest('reviewed_at'),
            'stories' => fn ($q) => $q->where('status', 'published')->latest('published_at')->limit(3),
            'members' => fn ($q) => $q->where('status', 'active'),
        ]);

        $verifiedBeneficiaries = (int) $foundation->impactReports->sum('beneficiaries_reached');
        $verifiedItems = (int) $foundation->impactReports->sum('items_distributed');
        $openVolunteerOpportunities = $foundation->events
            ->flatMap->volunteerOpportunities
            ->filter(fn ($opp) => $opp->isRegistrationOpen())
            ->values();

        $metrics = [
            'beneficiaries' => $verifiedBeneficiaries > 0 ? $verifiedBeneficiaries : (int) $foundation->events->sum('beneficiary_count'),
            'beneficiaries_verified' => $verifiedBeneficiaries > 0,
            'items_distributed' => $verifiedItems,
            'events_count' => $foundation->events->count(),
            'reports_count' => $foundation->impactReports->count(),
            'members_count' => $foundation->members->count(),
            'open_volunteer_count' => $openVolunteerOpportunities->count(),
        ];

        return view('pages.public.foundations.show', compact('foundation', 'metrics', 'openVolunteerOpportunities'));
    }
}
