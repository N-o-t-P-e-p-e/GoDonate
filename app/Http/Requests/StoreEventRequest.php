<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'uuid', 'exists:item_categories,id'],
            'description' => ['required', 'string', 'max:5000'],
            'objectives' => ['required', 'string', 'max:3000'],
            'expected_impact' => ['nullable', 'string', 'max:2000'],
            'beneficiary_summary' => ['required', 'string', 'max:2000'],
            'beneficiary_count' => ['required', 'integer', 'min:1', 'max:1000000'],
            'registration_start' => ['required', 'date'],
            'registration_end' => ['required', 'date', 'after_or_equal:registration_start'],
            'collection_deadline' => ['nullable', 'date'],
            'distribution_date' => ['nullable', 'date'],
            'province' => ['required', 'string', 'max:120'],
            'regency' => ['required', 'string', 'max:120'],
            'district' => ['required', 'string', 'max:120'],
            'village' => ['required', 'string', 'max:120'],
            'address' => ['nullable', 'string', 'max:1000'],
            'access_notes' => ['nullable', 'string', 'max:1000'],
            'cover_image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'requirements' => ['nullable', 'array'],
            'requirements.*.item_name' => ['nullable', 'string', 'max:255'],
            'requirements.*.item_category_id' => ['nullable', 'uuid', 'exists:item_categories,id'],
            'requirements.*.quantity_target' => ['nullable', 'integer', 'min:1'],
            'requirements.*.unit' => ['nullable', 'string', 'max:40'],
            'requirements.*.minimum_condition' => ['nullable', 'in:new,like_new,good,fair'],
            'requirements.*.priority' => ['nullable', 'in:urgent,high,medium,low'],
            'volunteers' => ['nullable', 'array'],
            'volunteers.*.title' => ['nullable', 'string', 'max:255'],
            'volunteers.*.category' => ['nullable', 'string', 'max:80'],
            'volunteers.*.slots' => ['nullable', 'integer', 'min:1'],
            'volunteers.*.required_skills' => ['nullable', 'string', 'max:500'],
            'volunteers.*.description' => ['nullable', 'string', 'max:2000'],
        ];
    }
}

