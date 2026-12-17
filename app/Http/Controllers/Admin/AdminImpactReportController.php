<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ImpactReportStatus;
use App\Http\Controllers\Controller;
use App\Models\ImpactReport;
use App\Services\ImpactReportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminImpactReportController extends Controller
{
    public function __construct(private ImpactReportService $impactReportService) {}

    public function index(): View
    {
        $reports = ImpactReport::with(['event', 'foundation', 'media', 'reviewer'])
            ->latest()
            ->paginate(15);

        return view('pages.admin.reports.index', compact('reports'));
    }

    public function review(Request $request, ImpactReport $report): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::enum(ImpactReportStatus::class)],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $this->impactReportService->review(
            $report,
            ImpactReportStatus::from($validated['status']),
            $validated['notes'] ?? null,
            $request->user()
        );

        return back()->with('success', 'Laporan dampak telah ditinjau.');
    }
}

