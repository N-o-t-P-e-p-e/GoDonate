<?php

namespace App\Http\Controllers\Volunteer;

use App\Enums\AttendanceStatus;
use App\Enums\EventStatus;
use App\Enums\VolunteerApplicationStatus;
use App\Http\Controllers\Controller;
use App\Models\VolunteerOpportunity;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VolunteerDashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user()->load('profile');

        $applications = $user->volunteerApplications()
            ->with(['opportunity.event.foundation', 'attendance', 'certificate'])
            ->latest('applied_at')
            ->get();

        $verifiedHours = $applications
            ->filter(fn ($a) => $a->attendance?->attendance_status === AttendanceStatus::VERIFIED)
            ->sum(fn ($a) => (float) $a->attendance->hours_logged);

        $certificates = $applications->pluck('certificate')->filter();

        $userSkills = collect($user->profile?->skills ?? [])->map(fn ($s) => mb_strtolower((string) $s));

        $recommended = VolunteerOpportunity::query()
            ->with(['event.foundation', 'event.location'])
            ->where('status', 'open')
            ->whereHas('event', fn ($q) => $q->where('status', EventStatus::PUBLISHED->value))
            ->whereNotIn('id', $applications->pluck('opportunity_id'))
            ->get()
            ->sortByDesc(function (VolunteerOpportunity $opp) use ($userSkills): int {
                $skills = collect($opp->required_skills ?? [])->map(fn ($s) => mb_strtolower((string) $s));

                return $skills->intersect($userSkills)->count();
            })
            ->take(3);

        $stats = [
            'total_applications' => $applications->count(),
            'accepted_or_completed' => $applications->whereIn('status', [
                VolunteerApplicationStatus::ACCEPTED,
                VolunteerApplicationStatus::COMPLETED,
            ])->count(),
            'verified_hours' => $verifiedHours,
            'certificates_count' => $certificates->count(),
        ];

        return view('pages.volunteer.dashboard', compact('applications', 'stats', 'certificates', 'recommended'));
    }
}

