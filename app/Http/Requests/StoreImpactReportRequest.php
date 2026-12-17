<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreImpactReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'execution_date' => ['required', 'date'],
            'beneficiaries_reached' => ['required', 'integer', 'min:1', 'max:1000000'],
            'items_distributed' => ['required', 'integer', 'min:0', 'max:1000000'],
            'report_summary' => ['required', 'string', 'max:5000'],
            'outcome' => ['required', 'string', 'max:3000'],
            'challenges' => ['nullable', 'string', 'max:2000'],
            'testimonial' => ['nullable', 'string', 'max:1500'],
            'media_files' => ['nullable', 'array', 'max:5'],
            'media_files.*' => ['file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ];
    }
}

