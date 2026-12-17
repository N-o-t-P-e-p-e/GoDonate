<?php

namespace App\Http\Controllers\Foundation;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreImpactReportRequest;
use App\Models\Event;
use App\Services\ImpactReportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class FoundationReportController extends Controller
{
    public function __construct(private ImpactReportService $impactReportService) {}

    public function create(Event $event): View
    {
        Gate::authorize('create', [\App\Models\ImpactReport::class, $event]);
        $event->load(['impactReport.media', 'allocations.items']);

        return view('pages.foundation.reports.create', compact('event'));
    }

    public function store(StoreImpactReportRequest $request, Event $event): RedirectResponse
    {
        Gate::authorize('create', [\App\Models\ImpactReport::class, $event]);

        $this->impactReportService->submit(
            $event,
            $request->validated(),
            $request->user(),
            $request->file('media_files', [])
        );

        return redirect()
            ->route('foundation.events.index')
            ->with('success', 'Laporan dampak kegiatan berhasil dikirim untuk verifikasi admin.');
    }
}

