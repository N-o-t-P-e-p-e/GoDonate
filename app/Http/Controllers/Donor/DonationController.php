<?php

namespace App\Http\Controllers\Donor;

use App\Enums\EventStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDonationRequest;
use App\Http\Requests\SubmitShippingTrackingRequest;
use App\Models\Donation;
use App\Models\Event;
use App\Models\ItemCategory;
use App\Models\Warehouse;
use App\Services\DonationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class DonationController extends Controller
{
    public function __construct(private DonationService $donationService) {}

    public function index(Request $request): View
    {
        $query = $request->user()->donations()
            ->with(['items.category', 'items.images', 'event', 'warehouse'])
            ->latest('created_at');

        if ($status = $request->string('status')->trim()->value()) {
            $query->where('submission_status', $status);
        }

        if ($q = $request->string('q')->trim()->value()) {
            $query->where(function ($sub) use ($q): void {
                $sub->where('reference_code', 'like', "%{$q}%")
                    ->orWhereHas('items', fn ($iq) => $iq->where('name', 'like', "%{$q}%"));
            });
        }

        $donations = $query->paginate(10)->withQueryString();

        return view('pages.donor.donations.index', compact('donations'));
    }

    public function create(Request $request): View
    {
        $categories = ItemCategory::where('is_active', true)->orderBy('name')->get();
        $events = Event::with(['foundation', 'location'])
            ->where('status', EventStatus::PUBLISHED->value)
            ->orderBy('title')
            ->get();
        $warehouses = Warehouse::where('status', 'active')->orderBy('type')->get();

        $selectedEvent = $request->filled('event')
            ? Event::with('requirements')->find($request->string('event')->value())
            : null;

        return view('pages.donor.donations.create', compact(
            'categories',
            'events',
            'warehouses',
            'selectedEvent'
        ));
    }

    public function store(StoreDonationRequest $request): RedirectResponse
    {
        $donation = $this->donationService->createDonation(
            $request->user(),
            $request->validated(),
            $request->file('photos', [])
        );

        return redirect()
            ->route('donor.donations.show', $donation)
            ->with('success', "Donasi berhasil didaftarkan dengan kode {$donation->reference_code}.");
    }

    public function show(Donation $donation): View
    {
        Gate::authorize('view', $donation);

        $donation->load([
            'items.category',
            'items.images',
            'items.inventoryItems.warehouse',
            'items.inventoryItems.allocationItems.allocation.event.foundation',
            'items.inventoryItems.allocationItems.allocation.shipments.events',
            'items.inventoryItems.allocationItems.allocation.event.impactReport',
            'event.foundation',
            'warehouse',
        ]);

        $stages = $this->donationService->resolveTrackingStages($donation);

        return view('pages.donor.donations.show', compact('donation', 'stages'));
    }

    public function submitTracking(SubmitShippingTrackingRequest $request, Donation $donation): RedirectResponse
    {
        Gate::authorize('submitTracking', $donation);

        $this->donationService->submitShippingTracking(
            $donation,
            $request->validated(),
            $request->user()
        );

        return back()->with('success', 'Nomor resi pengiriman berhasil disimpan. Petugas Donation Hub akan memantau kedatangan paket Anda.');
    }
}

