<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ComplaintController extends Controller
{
    public function create(Request $request): View
    {
        $myComplaints = Complaint::where('reporter_id', $request->user()->id)
            ->latest()
            ->get();

        return view('pages.complaints.create', compact('myComplaints'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'entity_type' => ['required', 'in:Foundation,Event,Donation,Volunteer,Platform'],
            'category' => ['required', 'string', 'max:80'],
            'subject' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:3000'],
        ]);

        Complaint::create([
            'reporter_id' => $request->user()->id,
            'entity_type' => $validated['entity_type'],
            'category' => $validated['category'],
            'subject' => $validated['subject'],
            'description' => $validated['description'],
            'status' => 'open',
        ]);

        return back()->with('success', 'Laporan pengaduan berhasil dikirim dan akan ditinjau oleh tim tata kelola.');
    }
}

