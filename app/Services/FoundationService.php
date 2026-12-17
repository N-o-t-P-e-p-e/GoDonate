<?php

namespace App\Services;

use App\Enums\FoundationStatus;
use App\Enums\RoleName;
use App\Models\Foundation;
use App\Models\FoundationDocument;
use App\Models\FoundationMember;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class FoundationService
{
    public function __construct(
        private AuditLogService $auditLog,
        private NotificationService $notifications
    ) {}

    public function register(User $user, array $data, ?UploadedFile $logo = null, array $documents = []): Foundation
    {
        return DB::transaction(function () use ($user, $data, $logo, $documents): Foundation {
            $slug = $this->uniqueSlug($data['name']);
            $logoPath = $logo ? $logo->store('foundations/logos', 'public') : null;

            $foundation = Foundation::create([
                'owner_user_id' => $user->id,
                'name' => $data['name'],
                'slug' => $slug,
                'description' => $data['description'],
                'logo' => $logoPath,
                'established_year' => $data['established_year'] ?? null,
                'category' => $data['category'] ?? null,
                'email' => $data['email'],
                'phone' => $data['phone'],
                'website' => $data['website'] ?? null,
                'address' => $data['address'],
                'city' => $data['city'],
                'province' => $data['province'],
                'operational_area' => $data['operational_area'] ?? null,
                'pic_name' => $data['pic_name'] ?? $user->name,
                'legal_number' => $data['legal_number'] ?? null,
                'verification_status' => FoundationStatus::PENDING,
            ]);

            FoundationMember::create([
                'foundation_id' => $foundation->id,
                'user_id' => $user->id,
                'role' => 'owner',
                'status' => 'active',
                'joined_at' => now(),
            ]);

            foreach ($documents as $docType => $file) {
                if ($file instanceof UploadedFile) {
                    $this->uploadDocument($foundation, (string) $docType, $file);
                }
            }

            $this->auditLog->record('foundation.registered', $foundation, null, [
                'name' => $foundation->name,
                'status' => FoundationStatus::PENDING->value,
            ], $user);

            return $foundation;
        });
    }

    public function uploadDocument(Foundation $foundation, string $documentType, UploadedFile $file): FoundationDocument
    {
        $path = $file->store('private/foundation-documents/'.$foundation->id, 'local');

        return FoundationDocument::create([
            'foundation_id' => $foundation->id,
            'document_type' => $documentType,
            'original_name' => $file->getClientOriginalName(),
            'file_path' => $path,
            'verification_status' => 'pending',
            'uploaded_at' => now(),
        ]);
    }

    public function verify(Foundation $foundation, FoundationStatus $newStatus, ?string $notes, User $admin): Foundation
    {
        return DB::transaction(function () use ($foundation, $newStatus, $notes, $admin): Foundation {
            $oldStatus = $foundation->verification_status->value;

            $foundation->update([
                'verification_status' => $newStatus,
                'verification_notes' => $notes,
                'verified_at' => $newStatus === FoundationStatus::APPROVED ? now() : $foundation->verified_at,
            ]);

            if ($newStatus === FoundationStatus::APPROVED) {
                $foundation->documents()->update([
                    'verification_status' => 'approved',
                    'reviewed_by' => $admin->id,
                ]);

                $foundation->owner->assignRole(RoleName::FOUNDATION_ADMIN);
                foreach ($foundation->users as $member) {
                    $member->assignRole(RoleName::FOUNDATION_ADMIN);
                }
            }

            $this->auditLog->record('foundation.verified', $foundation, [
                'verification_status' => $oldStatus,
            ], [
                'verification_status' => $newStatus->value,
                'notes' => $notes,
            ], $admin);

            $this->notifications->send(
                $foundation->owner,
                'foundation_verification',
                'Status Verifikasi Yayasan Diperbarui',
                "Yayasan {$foundation->name} kini berstatus: {$newStatus->label()}.".($notes ? " Catatan: {$notes}" : ''),
                ['foundation_id' => $foundation->id, 'status' => $newStatus->value]
            );

            return $foundation->fresh();
        });
    }

    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $counter = 1;

        while (Foundation::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$counter++;
        }

        return $slug;
    }
}

