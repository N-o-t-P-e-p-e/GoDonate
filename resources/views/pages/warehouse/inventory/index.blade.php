@extends('layouts.dashboard')

@section('title', 'Inventaris Stok — GoDonate')
@section('page_title', 'Inventaris & Mutasi Stok')

@section('content')
    <div class="gd-card space-y-5">
        <form method="GET" action="{{ route('warehouse.inventory.index') }}" class="flex flex-wrap gap-2.5">
            <select name="category" class="gd-input max-w-[200px]">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" @selected(request('category') === $cat->id)>{{ $cat->name }}</option>
                @endforeach
            </select>
            <select name="warehouse" class="gd-input max-w-[220px]">
                <option value="">Semua Lokasi</option>
                @foreach($warehouses as $wh)
                    <option value="{{ $wh->id }}" @selected(request('warehouse') === $wh->id)>{{ $wh->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="gd-btn-primary">Filter</button>
        </form>

        <div class="overflow-x-auto">
            <table class="gd-table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Barang</th>
                        <th>Hub</th>
                        <th>Diterima</th>
                        <th>Tersedia</th>
                        <th>Reservasi</th>
                        <th>Dikirim</th>
                        <th>Status</th>
                        <th>Adjustment</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($items as $inv)
                        <tr>
                            <td class="font-mono text-xs font-medium text-slate-900">{{ $inv->inventory_code }}</td>
                            <td>
                                <p class="font-medium text-slate-900">{{ $inv->item_name }}</p>
                                <p class="text-xs text-slate-500">{{ $inv->category?->name }} · {{ $inv->condition->label() }}</p>
                            </td>
                            <td class="text-xs text-slate-600">{{ $inv->warehouse?->name }} {{ $inv->location ? '('.$inv->location->code.')' : '' }}</td>
                            <td>{{ $inv->quantity_received }}</td>
                            <td class="font-semibold text-emerald-700">{{ $inv->quantity_available }}</td>
                            <td>{{ $inv->quantity_reserved }}</td>
                            <td>{{ $inv->quantity_dispatched }}</td>
                            <td><x-status-badge :status="$inv->status" /></td>
                            <td>
                                <form method="POST" action="{{ route('warehouse.inventory.adjust', $inv) }}" class="flex items-center gap-1.5">
                                    @csrf
                                    <select name="transaction_type" class="gd-input text-xs py-1 px-1.5 w-24">
                                        <option value="ADJUSTMENT">Adjust</option>
                                        <option value="DAMAGE">Damage</option>
                                        <option value="RETURN">Return</option>
                                    </select>
                                    <input type="number" name="delta" class="gd-input text-xs py-1 px-1.5 w-16" placeholder="-1" required>
                                    <input type="text" name="notes" class="gd-input text-xs py-1 px-1.5 w-24" placeholder="Alasan" required>
                                    <button type="submit" class="gd-btn-outline text-xs py-1 px-2">Catat</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $items->links() }}
    </div>

    <div class="gd-card space-y-4">
        <h2 class="text-base font-medium text-slate-900">Log Mutasi Inventaris</h2>
        <div class="space-y-2 text-xs">
            @foreach($transactions as $tx)
                <div class="gd-panel py-2.5 px-3.5 flex flex-wrap justify-between gap-2">
                    <span class="text-slate-700">
                        <span class="font-mono font-semibold text-blue-700">{{ $tx->transaction_type->value }}</span> ·
                        {{ $tx->inventoryItem?->inventory_code }} ({{ $tx->inventoryItem?->item_name }}) ·
                        Qty: <span class="font-medium text-slate-900">{{ $tx->quantity }}</span> — {{ $tx->notes }}
                    </span>
                    <span class="text-slate-500">{{ $tx->performer?->name }} · {{ $tx->created_at->format('d M Y H:i') }}</span>
                </div>
            @endforeach
        </div>
    </div>
@endsection
