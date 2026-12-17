<?php

namespace App\Http\Controllers\Foundation;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreFoundationRequest;
use App\Services\FoundationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FoundationRegistrationController extends Controller
{
    public function __construct(private FoundationService $foundationService) {}

    public function create(Request $request): View|RedirectResponse
    {
        if ($request->user()->activeFoundation()) {
            return redirect()->route('foundation.dashboard');
        }

        return view('pages.foundation.register');
    }

    public function store(StoreFoundationRequest $request): RedirectResponse
    {
        if ($request->user()->activeFoundation()) {
            return redirect()->route('foundation.dashboard');
        }

        $documents = array_filter([
            'akta_pendirian' => $request->file('doc_akta'),
            'sk_pengesahan' => $request->file('doc_sk'),
            'identitas_pic' => $request->file('doc_pic_id'),
        ]);

        $this->foundationService->register(
            $request->user(),
            $request->validated(),
            $request->file('logo'),
            $documents
        );

        return redirect()
            ->route('foundation.dashboard')
            ->with('success', 'Pendaftaran yayasan berhasil dikirim dan menunggu verifikasi admin.');
    }
}

