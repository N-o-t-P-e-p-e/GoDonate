<?php

namespace App\Http\Controllers\Admin;

use App\Enums\DonationSubmissionStatus;
use App\Enums\EventStatus;
use App\Enums\FoundationStatus;
use App\Http\Controllers\Controller;
use App\Models\Donation;
use App\Models\Event;
use App\Models\Foundation;
use App\Services\DonationService;
use App\Services\EventService;
use App\Services\FoundationService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class VerificationCenterController extends Controller
{
    public function __construct(
        private FoundationService $foundationService,
        private EventService $eventService,
        private DonationService $donationService
    ) {}

    public function index(): View
    {
        $foundations = Foundation::with(['owner', 'documents'])
            ->latest()
            ->get();

        $events = Event::with(['foundation', 'location', 'requirements', 'volunteerOpportunities'])
            ->latest()
            ->get();

        $donations = Donation::with(['donor', 'items.category', 'items.images', 'event'])
            ->latest()
            ->get();

        return view('pages.admin.verifications.index', compact('foundations', 'events', 'donations'));
    }

    public function verifyFoundation(Request $request, Foundation $foundation): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::enum(FoundationStatus::class)],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $this->foundationService->verify(
            $foundation,
            FoundationStatus::from($validated['status']),
            $validated['notes'] ?? null,
            $request->user()
        );

        return back()->with('success', "Status verifikasi {$foundation->name} diperbarui.");
    }

    public function verifyEvent(Request $request, Event $event): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::enum(EventStatus::class)],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        try {
            $this->eventService->verify(
                $event,
                EventStatus::from($validated['status']),
                $validated['notes'] ?? null,
                $request->user()
            );
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', "Status event \"{$event->title}\" diperbarui.");
    }

    public function verifyDonation(Request $request, Donation $donation): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::enum(DonationSubmissionStatus::class)],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $this->donationService->verifyDonation(
            $donation,
            DonationSubmissionStatus::from($validated['status']),
            $validated['notes'] ?? null,
            $request->user()
        );

        return back()->with('success', "Status donasi {$donation->reference_code} diperbarui.");
    }
}

