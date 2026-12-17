<?php

namespace App\Http\Requests;

use App\Enums\ItemCondition;
use App\Enums\ShippingMethod;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreDonationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'event_id' => ['nullable', 'uuid', 'exists:events,id'],
            'category_id' => ['required', 'uuid', 'exists:item_categories,id'],
            'item_name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:2000'],
            'brand_model' => ['nullable', 'string', 'max:255'],
            'quantity_declared' => ['required', 'integer', 'min:1', 'max:100000'],
            'unit' => ['required', 'string', 'max:40'],
            'condition' => ['required', Rule::enum(ItemCondition::class)],
            'weight' => ['nullable', 'numeric', 'min:0', 'max:10000'],
            'dimensions' => ['nullable', 'string', 'max:100'],
            'shipping_method' => ['required', Rule::enum(ShippingMethod::class)],
            'warehouse_id' => ['nullable', 'uuid', 'exists:warehouses,id'],
            'donor_city' => ['required', 'string', 'max:120'],
            'donor_province' => ['required', 'string', 'max:120'],
            'shipping_notes' => ['nullable', 'string', 'max:1000'],
            'photos' => ['nullable', 'array', 'max:5'],
            'photos.*' => ['file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ];
    }
}

