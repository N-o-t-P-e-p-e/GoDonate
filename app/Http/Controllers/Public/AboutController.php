<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Warehouse;
use Illuminate\View\View;

class AboutController extends Controller
{
    public function __invoke(): View
    {
        $warehouses = Warehouse::where('status', 'active')->orderBy('type')->get();

        return view('pages.public.about', compact('warehouses'));
    }
}

