<?php

namespace App\Services;

use App\Enums\EventStatus;
use App\Models\Event;
use App\Models\EventLocation;
use App\Models\EventRequirement;
use App\Models\Foundation;
use App\Models\User;
use App\Models\VolunteerOpportunity;
use DomainException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class EventService
{
    public function __construct(
        private AuditLogService $auditLog,
        private NotificationService $notifications
    ) {}

    public function create(Foundation $foundation, User $actor, array $data, ?UploadedFile $coverImage = null): Event
    {
        if (! $foundation->isApproved()) {
            throw new DomainException('Yayasan harus terverifikasi sebelum membuat event.');
        }

        return DB::transaction(function () use ($foundation, $actor, $data, $coverImage): Event {
            $coverPath = $coverImage ? $coverImage->store('events/covers', 'public') : null;

            $event = Event::create([
                'foundation_id' => $foundation->id,
                'created_by' => $actor->id,
                'title' => $data['title'],
                'slug' => $this->uniqueSlug($data['title']),
                'description' => $data['description'],
                'objectives' => $data['objectives'],
                'expected_impact' => $data['expected_impact'] ?? null,
                'beneficiary_summary' => $data['beneficiary_summary'] ?? null,
                'cover_image' => $coverPath,
                'category_id' => $data['category_id'],
                'beneficiary_count' => (int) ($data['beneficiary_count'] ?? 0),
                'registration_start' => $data['registration_start'],
                'registration_end' => $data['registration_end'],
                'collection_deadline' => $data['collection_deadline'] ?? null,
                'distribution_date' => $data['distribution_date'] ?? null,
                'completion_date' => $data['completion_date'] ?? null,
                'status' => EventStatus::DRAFT,
            ]);

            EventLocation::create([
                'event_id' => $event->id,
                'province' => $data['province'],
                'regency' => $data['regency'],
                'district' => $data['district'],
                'village' => $data['village'],
                'address' => $data['address'] ?? null,
                'access_notes' => $data['access_notes'] ?? null,
            ]);

            foreach ($data['requirements'] ?? [] as $req) {
                if (empty($req['item_name'])) {
                    continue;
                }
                EventRequirement::create([
                    'event_id' => $event->id,
                    'item_category_id' => $req['item_category_id'] ?? $data['category_id'],
                    'item_name' => $req['item_name'],
                    'description' => $req['description'] ?? null,
                    'quantity_target' => (int) $req['quantity_target'],
                    'minimum_condition' => $req['minimum_condition'] ?? 'good',
                    'priority' => $req['priority'] ?? 'medium',
                    'unit' => $req['unit'] ?? 'pcs',
                    'status' => 'open',
                ]);
            }

            foreach ($data['volunteers'] ?? [] as $vol) {
                if (empty($vol['title'])) {
                    continue;
                }
                VolunteerOpportunity::create([
                    'event_id' => $event->id,
                    'title' => $vol['title'],
                    'category' => $vol['category'] ?? 'general',
                    'description' => $vol['description'] ?? $data['objectives'],
                    'responsibilities' => $vol['responsibilities'] ?? null,
                    'required_skills' => ! empty($vol['required_skills'])
                        ? array_values(array_filter(array_map('trim', explode(',', (string) $vol['required_skills']))))
                        : [],
                    'slots' => (int) ($vol['slots'] ?? 5),
                    'location' => $vol['location'] ?? ($data['regency'].', '.$data['province']),
                    'start_date' => $vol['start_date'] ?? $data['registration_start'],
                    'end_date' => $vol['end_date'] ?? $data['registration_end'],
                    'registration_deadline' => $vol['registration_deadline'] ?? $data['registration_end'],
                    'status' => 'open',
                ]);
            }

            $this->auditLog->record('event.created', $event, null, ['title' => $event->title], $actor);

            return $event->fresh(['location', 'requirements', 'volunteerOpportunities']);
        });
    }

    public function submitForReview(Event $event, User $actor): Event
    {
        if (! $event->foundation->isApproved()) {
            throw new DomainException('Yayasan belum terverifikasi sehingga event tidak dapat diajukan.');
        }

        if ($event->requirements()->count() === 0 && $event->volunteerOpportunities()->count() === 0) {
            throw new DomainException('Event wajib memiliki minimal satu kebutuhan barang atau lowongan volunteer.');
        }

        $old = $event->status->value;
        $event->update(['status' => EventStatus::SUBMITTED]);

        $this->auditLog->record('event.submitted', $event, ['status' => $old], ['status' => EventStatus::SUBMITTED->value], $actor);

        return $event->fresh();
    }

    public function verify(Event $event, EventStatus $newStatus, ?string $notes, User $admin): Event
    {
        if (in_array($newStatus, [EventStatus::APPROVED, EventStatus::PUBLISHED], true) && ! $event->foundation->isApproved()) {
            throw new DomainException('Tidak dapat menyetujui event dari yayasan yang belum terverifikasi.');
        }

        $old = $event->status->value;

        $event->update([
            'status' => $newStatus,
            'review_notes' => $notes,
            'published_at' => $newStatus === EventStatus::PUBLISHED ? ($event->published_at ?? now()) : $event->published_at,
        ]);

        $this->auditLog->record('event.verified', $event, ['status' => $old], ['status' => $newStatus->value, 'notes' => $notes], $admin);

        $this->notifications->send(
            $event->creator,
            'event_verification',
            'Status Verifikasi Event Diperbarui',
            "Event \"{$event->title}\" kini berstatus: {$newStatus->label()}.".($notes ? " Catatan: {$notes}" : ''),
            ['event_id' => $event->id, 'status' => $newStatus->value]
        );

        return $event->fresh();
    }

    private function uniqueSlug(string $title): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $counter = 1;

        while (Event::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$counter++;
        }

        return $slug;
    }
}

