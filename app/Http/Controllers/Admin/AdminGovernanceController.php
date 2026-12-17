<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Complaint;
use App\Models\Story;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminGovernanceController extends Controller
{
    public function index(): View
    {
        $complaints = Complaint::with(['reporter', 'handler'])->latest()->limit(25)->get();
        $auditLogs = AuditLog::with('user')->latest('created_at')->limit(40)->get();
        $stories = Story::with('author')->latest()->get();

        return view('pages.admin.governance.index', compact('complaints', 'auditLogs', 'stories'));
    }

    public function resolveComplaint(Request $request, Complaint $complaint): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:in_progress,resolved,dismissed'],
            'resolution_notes' => ['required', 'string', 'max:2000'],
        ]);

        $complaint->update([
            'status' => $validated['status'],
            'resolution_notes' => $validated['resolution_notes'],
            'handled_by' => $request->user()->id,
        ]);

        return back()->with('success', 'Kasus pengaduan berhasil ditindaklanjuti.');
    }

    public function storeStory(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:80'],
            'excerpt' => ['required', 'string', 'max:500'],
            'body' => ['required', 'string', 'max:8000'],
        ]);

        Story::create([
            'author_id' => $request->user()->id,
            'title' => $validated['title'],
            'slug' => Str::slug($validated['title']).'-'.Str::lower(Str::random(4)),
            'category' => $validated['category'],
            'excerpt' => $validated['excerpt'],
            'body' => $validated['body'],
            'cover_image' => 'https://images.unsplash.com/photo-1469571486292-0ba58a3f068b?auto=format&fit=crop&w=1200&q=80',
            'status' => 'published',
            'published_at' => now(),
        ]);

        return back()->with('success', 'Cerita komunitas berhasil dipublikasikan.');
    }
}
