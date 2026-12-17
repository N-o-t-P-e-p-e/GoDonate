<?php

namespace App\Http\Controllers;

use App\Enums\RoleName;
use App\Models\DonationItemImage;
use App\Models\FoundationDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PrivateDocumentController extends Controller
{
    public function foundationDocument(FoundationDocument $document): StreamedResponse
    {
        Gate::authorize('viewDocument', $document->foundation);

        abort_unless(Storage::disk('local')->exists($document->file_path), 404);

        return Storage::disk('local')->response($document->file_path, $document->original_name ?? basename($document->file_path));
    }

    public function inspectionPhoto(Request $request, DonationItemImage $image): StreamedResponse
    {
        abort_unless($image->is_inspection_photo, 404);

        $user = $request->user();
        $donation = $image->donationItem?->donation;

        $allowed = $user->hasAnyRole([RoleName::PLATFORM_ADMIN, RoleName::WAREHOUSE_OPERATOR])
            || ($donation && $donation->donor_id === $user->id);

        abort_unless($allowed, 403);
        abort_unless(Storage::disk('local')->exists($image->image_path), 404);

        return Storage::disk('local')->response($image->image_path);
    }
}

