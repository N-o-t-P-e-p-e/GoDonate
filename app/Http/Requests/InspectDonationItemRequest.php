<?php

namespace App\Http\Requests;

use App\Enums\InspectionStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class InspectDonationItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'inspection_status' => ['required', Rule::enum(InspectionStatus::class)],
            'quantity_actual' => ['required', 'integer', 'min:0', 'max:100000'],
            'warehouse_id' => ['nullable', 'uuid', 'exists:warehouses,id'],
            'warehouse_location_id' => ['nullable', 'uuid', 'exists:warehouse_locations,id'],
            'condition' => ['nullable', 'in:new,like_new,good,fair'],
            'inspection_notes' => ['nullable', 'string', 'max:1000'],
            'inspection_photo' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ];
    }
}

