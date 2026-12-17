<?php

namespace App\Services;

use App\Enums\AttendanceStatus;
use App\Enums\RoleName;
use App\Enums\VolunteerApplicationStatus;
use App\Models\User;
use App\Models\VolunteerApplication;
use App\Models\VolunteerAttendance;
use App\Models\VolunteerCertificate;
use App\Models\VolunteerOpportunity;
use DomainException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class VolunteerService
{
    public function __construct(
        private AuditLogService $auditLog,
        private NotificationService $notifications
    ) {}

    public function apply(VolunteerOpportunity $opportunity, User $user, array $data): VolunteerApplication
    {
        if (! $opportunity->isRegistrationOpen()) {
            throw new DomainException('Pendaftaran untuk posisi volunteer ini sudah ditutup atau kuota penuh.');
        }

        $exists = VolunteerApplication::where('opportunity_id', $opportunity->id)
            ->where('user_id', $user->id)
            ->exists();

        if ($exists) {
            throw new DomainException('Anda sudah terdaftar pada posisi volunteer ini.');
        }

        return DB::transaction(function () use ($opportunity, $user, $data): VolunteerApplication {
            $user->assignRole(RoleName::VOLUNTEER);

            $application = VolunteerApplication::create([
                'opportunity_id' => $opportunity->id,
                'user_id' => $user->id,
                'phone' => $data['phone'] ?? $user->phone,
                'motivation' => $data['motivation'],
                'experience' => $data['experience'] ?? null,
                'availability' => $data['availability'] ?? null,
                'emergency_contact' => $data['emergency_contact'] ?? null,
                'status' => VolunteerApplicationStatus::APPLIED,
                'applied_at' => now(),
            ]);

            $this->auditLog->record('volunteer.applied', $application, null, [
                'opportunity_id' => $opportunity->id,
            ], $user);

            $this->notifications->send(
                $opportunity->event->foundation->owner,
                'volunteer_applied',
                'Pendaftar Volunteer Baru',
                "{$user->name} mendaftar sebagai {$opportunity->title} untuk event \"{$opportunity->event->title}\".",
                ['application_id' => $application->id]
            );

            return $application;
        });
    }

    public function reviewApplication(VolunteerApplication $application, VolunteerApplicationStatus $newStatus, ?string $notes, User $reviewer): VolunteerApplication
    {
        if ($newStatus === VolunteerApplicationStatus::ACCEPTED && $application->opportunity->remainingSlots() <= 0) {
            throw new DomainException('Kuota volunteer untuk posisi ini sudah penuh.');
        }

        $old = $application->status->value;
        $application->update([
            'status' => $newStatus,
            'review_notes' => $notes,
            'reviewed_at' => now(),
        ]);

        $this->auditLog->record('volunteer.reviewed', $application, ['status' => $old], ['status' => $newStatus->value], $reviewer);

        $this->notifications->send(
            $application->user,
            'volunteer_application_status',
            'Status Pendaftaran Volunteer Diperbarui',
            "Lamaran Anda untuk \"{$application->opportunity->title}\" berstatus: {$newStatus->label()}.",
            ['application_id' => $application->id]
        );

        return $application->fresh();
    }

    public function recordAttendance(VolunteerApplication $application, array $data, User $verifier): VolunteerAttendance
    {
        return DB::transaction(function () use ($application, $data, $verifier): VolunteerAttendance {
            $status = $data['attendance_status'] instanceof AttendanceStatus
                ? $data['attendance_status']
                : AttendanceStatus::from($data['attendance_status']);

            $attendance = VolunteerAttendance::updateOrCreate(
                ['application_id' => $application->id],
                [
                    'check_in_at' => $data['check_in_at'] ?? now(),
                    'check_out_at' => $data['check_out_at'] ?? now(),
                    'hours_logged' => (float) $data['hours_logged'],
                    'attendance_status' => $status,
                    'verified_by' => $verifier->id,
                    'notes' => $data['notes'] ?? null,
                ]
            );

            if ($status === AttendanceStatus::VERIFIED) {
                $application->update(['status' => VolunteerApplicationStatus::COMPLETED]);
            } elseif ($status === AttendanceStatus::ABSENT) {
                $application->update(['status' => VolunteerApplicationStatus::NO_SHOW]);
            }

            $this->auditLog->record('volunteer.attendance_recorded', $attendance, null, [
                'status' => $status->value,
                'hours' => $attendance->hours_logged,
            ], $verifier);

            return $attendance;
        });
    }

    public function issueCertificate(VolunteerApplication $application, User $issuer): VolunteerCertificate
    {
        $attendance = $application->attendance;

        if (! $attendance || $attendance->attendance_status !== AttendanceStatus::VERIFIED) {
            throw new DomainException('Sertifikat hanya dapat diterbitkan setelah kehadiran volunteer divalidasi.');
        }

        if ($application->certificate) {
            return $application->certificate;
        }

        $cert = VolunteerCertificate::create([
            'application_id' => $application->id,
            'certificate_number' => $this->generateCertificateNumber(),
            'volunteer_hours' => $attendance->hours_logged,
            'issued_by' => $issuer->id,
            'issued_at' => now(),
        ]);

        $this->auditLog->record('volunteer.certificate_issued', $cert, null, [
            'certificate_number' => $cert->certificate_number,
        ], $issuer);

        $this->notifications->send(
            $application->user,
            'certificate_issued',
            'Sertifikat Volunteer Diterbitkan',
            "Selamat! Sertifikat {$cert->certificate_number} untuk kegiatan \"{$application->opportunity->event->title}\" telah terbit.",
            ['certificate_number' => $cert->certificate_number]
        );

        return $cert;
    }

    private function generateCertificateNumber(): string
    {
        do {
            $num = 'CERT-'.now()->format('Y').'-'.strtoupper(Str::random(5));
        } while (VolunteerCertificate::where('certificate_number', $num)->exists());

        return $num;
    }
}

