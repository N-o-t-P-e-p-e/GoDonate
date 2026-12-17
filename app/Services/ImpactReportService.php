<?php

namespace App\Services;

use App\Enums\AttendanceStatus;
use App\Enums\EventStatus;
use App\Enums\FoundationStatus;
use App\Enums\ImpactReportStatus;
use App\Enums\VolunteerApplicationStatus;
use App\Models\Event;
use App\Models\Foundation;
use App\Models\ImpactReport;
use App\Models\ImpactReportMedia;
use App\Models\InventoryItem;
use App\Models\User;
use App\Models\VolunteerApplication;
use App\Models\VolunteerAttendance;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

class ImpactReportService
{
    public function __construct(
        private AuditLogService $auditLog,
        private NotificationService $notifications
    ) {}

    public function submit(Event $event, array $data, User $actor, array $mediaFiles = []): ImpactReport
    {
        return DB::transaction(function () use ($event, $data, $actor, $mediaFiles): ImpactReport {
            $report = ImpactReport::updateOrCreate(
                ['event_id' => $event->id],
                [
                    'foundation_id' => $event->foundation_id,
                    'execution_date' => $data['execution_date'] ?? now()->toDateString(),
                    'beneficiaries_reached' => (int) $data['beneficiaries_reached'],
                    'items_distributed' => (int) $data['items_distributed'],
                    'report_summary' => $data['report_summary'],
                    'challenges' => $data['challenges'] ?? null,
                    'outcome' => $data['outcome'],
                    'testimonial' => $data['testimonial'] ?? null,
                    'status' => ImpactReportStatus::SUBMITTED,
                    'submitted_at' => now(),
                ]
            );

            foreach ($mediaFiles as $file) {
                if ($file instanceof UploadedFile) {
                    $path = $file->store('impact-reports/'.$report->id, 'public');
                    ImpactReportMedia::create([
                        'impact_report_id' => $report->id,
                        'media_path' => $path,
                        'media_type' => 'image',
                        'caption' => $data['media_caption'] ?? $event->title,
                    ]);
                }
            }

            $this->auditLog->record('impact_report.submitted', $report, null, [
                'event_id' => $event->id,
                'beneficiaries_reached' => $report->beneficiaries_reached,
            ], $actor);

            return $report->fresh('media');
        });
    }

    public function review(ImpactReport $report, ImpactReportStatus $newStatus, ?string $notes, User $admin): ImpactReport
    {
        return DB::transaction(function () use ($report, $newStatus, $notes, $admin): ImpactReport {
            $oldStatus = $report->status->value;

            $report->update([
                'status' => $newStatus,
                'review_notes' => $notes,
                'reviewed_by' => $admin->id,
                'reviewed_at' => now(),
            ]);

            if ($newStatus === ImpactReportStatus::APPROVED) {
                $report->event->update([
                    'status' => EventStatus::COMPLETED,
                    'completion_date' => $report->event->completion_date ?? now()->toDateString(),
                ]);

                $donors = $report->event->allocations()
                    ->with('items.inventoryItem.donationItem.donation.donor')
                    ->get()
                    ->flatMap(fn ($a) => $a->items->map(fn ($ai) => $ai->inventoryItem?->donationItem?->donation?->donor))
                    ->filter()
                    ->unique('id');

                foreach ($donors as $donor) {
                    $this->notifications->send(
                        $donor,
                        'impact_report_approved',
                        'Laporan Dampak Telah Terbit',
                        "Laporan dampak untuk program \"{$report->event->title}\" telah terverifikasi. Terima kasih atas kontribusi Anda!",
                        ['event_id' => $report->event_id, 'impact_report_id' => $report->id]
                    );
                }
            }

            $this->notifications->send(
                $report->foundation->owner,
                'impact_report_reviewed',
                'Status Laporan Dampak Diperbarui',
                "Laporan dampak \"{$report->event->title}\" berstatus: {$newStatus->label()}.",
                ['impact_report_id' => $report->id]
            );

            $this->auditLog->record('impact_report.reviewed', $report, [
                'status' => $oldStatus,
            ], [
                'status' => $newStatus->value,
                'notes' => $notes,
            ], $admin);

            return $report->fresh();
        });
    }

    public function getPublicImpactStats(): array
    {
        return [
            'verified' => [
                'foundations' => Foundation::where('verification_status', FoundationStatus::APPROVED->value)->count(),
                'events' => Event::whereIn('status', [EventStatus::PUBLISHED->value, EventStatus::COMPLETED->value])->count(),
                'items_received' => (int) InventoryItem::sum('quantity_received'),
                'items_distributed' => (int) InventoryItem::sum('quantity_dispatched'),
                'active_volunteers' => VolunteerApplication::whereIn('status', [
                    VolunteerApplicationStatus::ACCEPTED->value,
                    VolunteerApplicationStatus::COMPLETED->value,
                ])->distinct('user_id')->count('user_id'),
                'volunteer_hours' => (float) VolunteerAttendance::where('attendance_status', AttendanceStatus::VERIFIED->value)->sum('hours_logged'),
                'beneficiaries' => (int) ImpactReport::where('status', ImpactReportStatus::APPROVED->value)->sum('beneficiaries_reached'),
            ],
            'reported_pending' => [
                'beneficiaries' => (int) ImpactReport::whereIn('status', [
                    ImpactReportStatus::SUBMITTED->value,
                    ImpactReportStatus::UNDER_REVIEW->value,
                ])->sum('beneficiaries_reached'),
                'items_distributed' => (int) ImpactReport::whereIn('status', [
                    ImpactReportStatus::SUBMITTED->value,
                    ImpactReportStatus::UNDER_REVIEW->value,
                ])->sum('items_distributed'),
                'pending_reports' => ImpactReport::whereIn('status', [
                    ImpactReportStatus::SUBMITTED->value,
                    ImpactReportStatus::UNDER_REVIEW->value,
                ])->count(),
            ],
        ];
    }
}

