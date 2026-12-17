<?php

namespace App\Http\Controllers\Foundation;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEventRequest;
use App\Models\Event;
use App\Models\ItemCategory;
use App\Services\EventService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class FoundationEventController extends Controller
{
    public function __construct(private EventService $eventService) {}

    public function index(Request $request): View
    {
        $foundation = $request->user()->activeFoundation();
        $events = $foundation->events()
            ->with(['location', 'category', 'requirements', 'volunteerOpportunities', 'impactReport'])
            ->latest()
            ->paginate(10);

        return view('pages.foundation.events.index', compact('foundation', 'events'));
    }

    public function create(Request $request): View
    {
        $foundation = $request->user()->activeFoundation();
        $categories = ItemCategory::where('is_active', true)->orderBy('name')->get();

        return view('pages.foundation.events.create', compact('foundation', 'categories'));
    }

    public function store(StoreEventRequest $request): RedirectResponse
    {
        $foundation = $request->user()->activeFoundation();

        try {
            $event = $this->eventService->create(
                $foundation,
                $request->user(),
                $request->validated(),
                $request->file('cover_image')
            );

            if ($request->boolean('submit_now')) {
                $this->eventService->submitForReview($event, $request->user());
            }
        } catch (DomainException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('foundation.events.index')
            ->with('success', 'Event donasi berhasil dibuat.');
    }

    public function edit(Event $event): View
    {
        Gate::authorize('manage', $event);
        $event->load(['location', 'requirements', 'volunteerOpportunities']);
        $categories = ItemCategory::where('is_active', true)->orderBy('name')->get();

        return view('pages.foundation.events.edit', compact('event', 'categories'));
    }

    public function update(Request $request, Event $event): RedirectResponse
    {
        Gate::authorize('manage', $event);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'objectives' => ['required', 'string', 'max:3000'],
            'beneficiary_count' => ['required', 'integer', 'min:1'],
        ]);

        $event->update($validated);

        return redirect()
            ->route('foundation.events.index')
            ->with('success', 'Informasi event diperbarui.');
    }

    public function submit(Request $request, Event $event): RedirectResponse
    {
        Gate::authorize('manage', $event);

        try {
            $this->eventService->submitForReview($event, $request->user());
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Event diajukan untuk verifikasi admin.');
    }
}

