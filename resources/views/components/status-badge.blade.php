@props(['status'])

@php
    $label = is_object($status) && method_exists($status, 'label') ? $status->label() : (string) $status;
    $val = is_object($status) && property_exists($status, 'value') ? $status->value : (string) $status;

    if (in_array($val, ['approved', 'published', 'completed', 'passed', 'confirmed_received', 'verified', 'accepted', 'available'], true)) {
        $dotColor = '#059669';
        $style = 'background-color: #ecfdf5; color: #047857; border: 1px solid #a7f3d0;';
    } elseif (in_array($val, ['rejected', 'suspended', 'cancelled', 'discrepancy_reported', 'damaged', 'no_show'], true)) {
        $dotColor = '#dc2626';
        $style = 'background-color: #fef2f2; color: #b91c1c; border: 1px solid #fecaca;';
    } elseif (in_array($val, ['in_transit', 'shipped', 'delivered', 'allocated', 'partially_allocated', 'received_at_hub', 'inspected', 'under_review'], true)) {
        $dotColor = '#2563eb';
        $style = 'background-color: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe;';
    } elseif (in_array($val, ['pending', 'pending_review', 'submitted', 'preparing', 'applied', 'waiting_shipment', 'revision_required', 'waitlisted'], true)) {
        $dotColor = '#d97706';
        $style = 'background-color: #fffbeb; color: #b45309; border: 1px solid #fde68a;';
    } else {
        $dotColor = '#64748b';
        $style = 'background-color: #f1f5f9; color: #475569; border: 1px solid #e2e8f0;';
    }
@endphp

<span class="gd-pill" style="{{ $style }}">
    <span class="w-1.5 h-1.5 rounded-full shrink-0" style="background-color: {{ $dotColor }};" aria-hidden="true"></span>
    <span>{{ $label }}</span>
</span>
