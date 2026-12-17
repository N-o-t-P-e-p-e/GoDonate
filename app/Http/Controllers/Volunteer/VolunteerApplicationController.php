<?php

namespace App\Http\Controllers\Volunteer;

use App\Enums\VolunteerApplicationStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreVolunteerApplicationRequest;
use App\Models\VolunteerApplication;
use App\Models\VolunteerCertificate;
use App\Models\VolunteerOpportunity;
use App\Services\VolunteerService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class VolunteerApplicationController extends Controller
{
    public function __construct(private VolunteerService $volunteerService) {}

    public function index(Request $request): View
    {
        $applications = $request->user()
            ->volunteerApplications()
            ->with(['opportunity.event.foundation', 'attendance', 'certificate'])
            ->latest('applied_at')
            ->paginate(10);

        return view('pages.volunteer.applications.index', compact('applications'));
    }

    public function store(StoreVolunteerApplicationRequest $request, VolunteerOpportunity $opportunity): RedirectResponse
    {
        try {
            $this->volunteerService->apply($opportunity, $request->user(), $request->validated());
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('volunteer.applications.index')
            ->with('success', 'Pendaftaran volunteer Anda berhasil dikirim! Yayasan akan meninjau lamaran Anda.');
    }

    public function withdraw(VolunteerApplication $application): RedirectResponse
    {
        Gate::authorize('withdraw', $application);

        $application->update(['status' => VolunteerApplicationStatus::WITHDRAWN]);

        return back()->with('success', 'Pendaftaran volunteer dibatalkan.');
    }

    public function showCertificate(Request $request, VolunteerCertificate $certificate): View
    {
        abort_unless(
            $certificate->application->user_id === $request->user()->id
            || $request->user()->hasRole('platform_admin'),
            403
        );

        $certificate->load(['application.user', 'application.opportunity.event.foundation', 'issuer']);

        return view('pages.volunteer.certificates.show', compact('certificate'));
    }
}

