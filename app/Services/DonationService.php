<?php

namespace App\Services;

use App\Enums\DonationSubmissionStatus;
use App\Enums\EventStatus;
use App\Enums\InspectionStatus;
use App\Enums\ShippingStatus;
use App\Enums\ShipmentStatus;
use App\Models\Donation;
use App\Models\DonationItem;
use App\Models\DonationItemImage;
use App\Models\Event;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DonationService
{
    public function __construct(
        private AuditLogService $auditLog,
        private NotificationService $notifications
    ) {}

    public function createDonation(User $donor, array $data, array $photos = []): Donation
    {
        return DB::transaction(function () use ($donor, $data, $photos): Donation {
            $hub = Warehouse::where('status', 'active')->first();

            $donation = Donation::create([
                'reference_code' => $this->generateReferenceCode(),
                'donor_id' => $donor->id,
                'event_id' => ($data['event_id'] ?? null) ?: null,
                'shipping_method' => $data['shipping_method'],
                'shipping_status' => ShippingStatus::NOT_SHIPPED,
                'submission_status' => DonationSubmissionStatus::PENDING_REVIEW,
                'warehouse_id' => $data['warehouse_id'] ?? $hub?->id,
                'donor_city' => $data['donor_city'] ?? null,
                'donor_province' => $data['donor_province'] ?? null,
                'shipping_notes' => $data['shipping_notes'] ?? null,
                'submitted_at' => now(),
            ]);

            $item = DonationItem::create([
                'donation_id' => $donation->id,
                'category_id' => $data['category_id'],
                'name' => $data['item_name'],
                'description' => $data['description'],
                'brand_model' => $data['brand_model'] ?? null,
                'quantity_declared' => (int) $data['quantity_declared'],
                'condition' => $data['condition'],
                'unit' => $data['unit'] ?? 'pcs',
                'weight' => $data['weight'] ?? null,
                'dimensions' => $data['dimensions'] ?? null,
                'inspection_status' => InspectionStatus::PENDING,
            ]);

            foreach ($photos as $index => $photo) {
                if ($photo instanceof UploadedFile) {
                    $path = $photo->store('donations/items', 'public');
                    DonationItemImage::create([
                        'donation_item_id' => $item->id,
                        'image_path' => $path,
                        'is_inspection_photo' => false,
                        'sort_order' => $index,
                    ]);
                }
            }

            $this->auditLog->record('donation.created', $donation, null, [
                'reference_code' => $donation->reference_code,
                'item_name' => $item->name,
                'quantity_declared' => $item->quantity_declared,
            ], $donor);

            $this->notifications->send(
                $donor,
                'donation_submitted',
                'Donasi Barang Terdaftar',
                "Donasi dengan kode {$donation->reference_code} telah diterima dan menunggu verifikasi admin.",
                ['donation_id' => $donation->id, 'reference_code' => $donation->reference_code]
            );

            return $donation->fresh(['items.images', 'warehouse', 'event']);
        });
    }

    public function verifyDonation(Donation $donation, DonationSubmissionStatus $newStatus, ?string $notes, User $admin): Donation
    {
        $oldStatus = $donation->submission_status->value;
        $shippingStatus = $donation->shipping_status;

        if ($newStatus === DonationSubmissionStatus::APPROVED && $shippingStatus === ShippingStatus::NOT_SHIPPED) {
            $shippingStatus = ShippingStatus::WAITING_SHIPMENT;
        }

        $donation->update([
            'submission_status' => $newStatus,
            'shipping_status' => $shippingStatus,
            'review_notes' => $notes,
            'approved_at' => $newStatus === DonationSubmissionStatus::APPROVED ? now() : $donation->approved_at,
        ]);

        $this->auditLog->record('donation.verified', $donation, [
            'submission_status' => $oldStatus,
        ], [
            'submission_status' => $newStatus->value,
            'notes' => $notes,
        ], $admin);

        $this->notifications->send(
            $donation->donor,
            'donation_verification',
            'Update Verifikasi Donasi '.$donation->reference_code,
            "Pengajuan donasi {$donation->reference_code} berstatus: {$newStatus->label()}.".($notes ? " Catatan: {$notes}" : ''),
            ['donation_id' => $donation->id]
        );

        return $donation->fresh();
    }

    public function submitShippingTracking(Donation $donation, array $data, User $donor): Donation
    {
        $donation->update([
            'courier_name' => $data['courier_name'],
            'tracking_number' => $data['tracking_number'],
            'shipping_notes' => $data['shipping_notes'] ?? $donation->shipping_notes,
            'shipping_status' => ShippingStatus::IN_TRANSIT,
        ]);

        $this->auditLog->record('donation.tracking_submitted', $donation, null, [
            'courier_name' => $data['courier_name'],
            'tracking_number' => $data['tracking_number'],
        ], $donor);

        return $donation->fresh();
    }

    public function getMatchingEventsForCategory(?string $categoryId): Collection
    {
        if (! $categoryId) {
            return collect();
        }

        return Event::query()
            ->with(['foundation', 'location', 'requirements'])
            ->where('status', EventStatus::PUBLISHED->value)
            ->whereHas('requirements', function ($query) use ($categoryId): void {
                $query->where('item_category_id', $categoryId)
                    ->whereColumn('quantity_allocated', '<', 'quantity_target');
            })
            ->limit(4)
            ->get();
    }

    public function resolveTrackingStages(Donation $donation): array
    {
        $donation->loadMissing([
            'items.inventoryItems.allocationItems.allocation.event',
            'items.inventoryItems.allocationItems.allocation.shipments',
            'items.inventoryItems.allocationItems.allocation.event.impactReport',
        ]);

        $inventoryItems = $donation->items->flatMap->inventoryItems;
        $allocationItems = $inventoryItems->flatMap->allocationItems;
        $allocations = $allocationItems->pluck('allocation')->filter()->unique('id');
        $shipments = $allocations->flatMap->shipments->unique('id');

        $isApproved = $donation->submission_status === DonationSubmissionStatus::APPROVED;
        $isInTransit = in_array($donation->shipping_status, [ShippingStatus::IN_TRANSIT, ShippingStatus::RECEIVED_AT_HUB, ShippingStatus::INSPECTED], true);
        $isReceivedAtHub = in_array($donation->shipping_status, [ShippingStatus::RECEIVED_AT_HUB, ShippingStatus::INSPECTED], true);
        $isInspected = $donation->shipping_status === ShippingStatus::INSPECTED;
        $hasInventory = $inventoryItems->isNotEmpty();
        $hasAllocation = $allocations->isNotEmpty();
        $hasShipped = $shipments->contains(fn ($s) => in_array($s->status, [
            ShipmentStatus::SHIPPED, ShipmentStatus::IN_TRANSIT, ShipmentStatus::DELIVERED,
            ShipmentStatus::CONFIRMED_RECEIVED, ShipmentStatus::COMPLETED,
        ], true));
        $hasDelivered = $shipments->contains(fn ($s) => in_array($s->status, [
            ShipmentStatus::DELIVERED, ShipmentStatus::CONFIRMED_RECEIVED, ShipmentStatus::COMPLETED,
        ], true));
        $hasCompleted = $shipments->contains(fn ($s) => in_array($s->status, [
            ShipmentStatus::CONFIRMED_RECEIVED, ShipmentStatus::COMPLETED,
        ], true));

        $allocatedEventNames = $allocations->map(fn ($a) => $a->event?->title)->filter()->implode(', ');

        return [
            ['key' => 'submitted', 'label' => 'Donasi Didaftarkan', 'done' => $donation->submitted_at !== null, 'detail' => $donation->submitted_at?->format('d M Y H:i')],
            ['key' => 'awaiting', 'label' => 'Menunggu Verifikasi', 'done' => $donation->submission_status !== DonationSubmissionStatus::DRAFT, 'detail' => $donation->submission_status->label()],
            ['key' => 'approved', 'label' => 'Disetujui Admin', 'done' => $isApproved, 'detail' => $donation->approved_at?->format('d M Y H:i')],
            ['key' => 'waiting_ship', 'label' => 'Menunggu Pengiriman', 'done' => $isApproved, 'detail' => $donation->warehouse?->name],
            ['key' => 'in_transit', 'label' => 'Dikirim ke Donation Hub', 'done' => $isInTransit, 'detail' => $donation->tracking_number ? "{$donation->courier_name} · {$donation->tracking_number}" : null],
            ['key' => 'received', 'label' => 'Diterima di Donation Hub', 'done' => $isReceivedAtHub, 'detail' => $donation->received_at?->format('d M Y H:i')],
            ['key' => 'inspected', 'label' => 'Pemeriksaan Kualitas Fisik', 'done' => $isInspected, 'detail' => $isInspected ? 'Pemeriksaan fisik selesai' : null],
            ['key' => 'inventory', 'label' => 'Tersedia di Inventaris Hub', 'done' => $hasInventory, 'detail' => $hasInventory && ! $hasAllocation ? 'Barang tersimpan aman di Donation Hub dan siap dialokasikan.' : null],
            ['key' => 'allocated', 'label' => 'Dialokasikan ke Event', 'done' => $hasAllocation, 'detail' => $hasAllocation ? "Program: {$allocatedEventNames}" : 'Belum dialokasikan ke program tertentu'],
            ['key' => 'shipped_foundation', 'label' => 'Dikirim ke Yayasan Penerima', 'done' => $hasShipped, 'detail' => $hasShipped ? $shipments->pluck('shipment_code')->implode(', ') : null],
            ['key' => 'delivered', 'label' => 'Tiba di Lokasi Yayasan', 'done' => $hasDelivered, 'detail' => null],
            ['key' => 'completed', 'label' => 'Distribusi Selesai & Terkonfirmasi', 'done' => $hasCompleted, 'detail' => null],
        ];
    }

    private function generateReferenceCode(): string
    {
        do {
            $code = 'GD-'.now()->format('Ymd').'-'.strtoupper(Str::random(4));
        } while (Donation::where('reference_code', $code)->exists());

        return $code;
    }
}
