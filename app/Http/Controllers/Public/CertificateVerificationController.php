<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\VolunteerCertificate;
use Illuminate\View\View;

class CertificateVerificationController extends Controller
{
    public function show(string $certificateNumber): View
    {
        $certificate = VolunteerCertificate::query()
            ->with(['application.user', 'application.opportunity.event.foundation', 'issuer'])
            ->where('certificate_number', $certificateNumber)
            ->firstOrFail();

        return view('pages.public.certificates.verify', compact('certificate'));
    }
}

