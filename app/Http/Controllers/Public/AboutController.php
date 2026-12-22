<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Warehouse;
use App\Services\ImpactReportService;
use Illuminate\View\View;

class AboutController extends Controller
{
    public function __invoke(ImpactReportService $impactService): View
    {
        $warehouses = Warehouse::where('status', 'active')->orderBy('type')->get();
        $stats = $impactService->getPublicImpactStats();

        return view('pages.public.about', compact('warehouses', 'stats'));
    }
}
