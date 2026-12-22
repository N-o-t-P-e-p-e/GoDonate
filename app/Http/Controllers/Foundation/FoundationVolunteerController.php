<?php

namespace App\Http\Controllers\Foundation;

use App\Enums\AttendanceStatus;
use App\Enums\VolunteerApplicationStatus;
use App\Http\Controllers\Controller;
use App\Models\VolunteerApplication;
use App\Services\VolunteerService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class FoundationVolunteerController extends Controller
{
    public function __construct(private VolunteerService $volunteerService) {}

    public function index(Request $request): View
    {
        $foundation = $request->user()->activeFoundation();

        $applications = VolunteerApplication::query()
            ->whereHas('opportunity.event', fn ($q) => $q->where('foundation_id', $foundation->id))
            ->with(['user.profile', 'opportunity.event', 'attendance', 'certificate'])
            ->latest('applied_at')
            ->paginate(15);

        return view('pages.foundation.volunteers.index', compact('foundation', 'applications'));
    }

    public function review(Request $request, VolunteerApplication $application): RedirectResponse
    {
        Gate::authorize('review', $application);

        $validated = $request->validate([
            'status' => ['required', Rule::enum(VolunteerApplicationStatus::class)],
            'review_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        try {
            $this->volunteerService->reviewApplication(
                $application,
                VolunteerApplicationStatus::from($validated['status']),
                $validated['review_notes'] ?? null,
                $request->user()
            );
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Status pendaftar volunteer diperbarui.');
    }

    public function attendance(Request $request, VolunteerApplication $application): RedirectResponse
    {
        Gate::authorize('review', $application);

        $validated = $request->validate([
            'attendance_status' => ['required', Rule::enum(AttendanceStatus::class)],
            'hours_logged' => ['required', 'numeric', 'min:0', 'max:500'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'issue_certificate' => ['nullable', 'boolean'],
        ]);

        $this->volunteerService->recordAttendance($application, $validated, $request->user());

        if (
            $request->boolean('issue_certificate')
            && $validated['attendance_status'] === AttendanceStatus::VERIFIED->value
        ) {
            $cert = $this->volunteerService->issueCertificate($application->fresh(['attendance', 'certificate', 'opportunity.event', 'user']), $request->user());

            return back()->with('success', "Kehadiran divalidasi & sertifikat {$cert->certificate_number} berhasil diterbitkan untuk {$application->user->name}.");
        }

        return back()->with('success', 'Kehadiran dan jam kontribusi volunteer berhasil divalidasi.');
    }

    public function issueCertificate(Request $request, VolunteerApplication $application): RedirectResponse
    {
        Gate::authorize('review', $application);

        try {
            $cert = $this->volunteerService->issueCertificate($application, $request->user());
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', "Sertifikat {$cert->certificate_number} berhasil diterbitkan untuk {$application->user->name}.");
    }
}

