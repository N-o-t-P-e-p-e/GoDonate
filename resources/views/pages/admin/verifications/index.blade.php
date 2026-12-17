@extends('layouts.dashboard')

@section('title', 'Pusat Verifikasi — GoDonate')
@section('page_title', 'Pusat Verifikasi Yayasan, Program & Donasi')

@section('content')
    <div x-data="{ tab: 'foundations' }" class="space-y-6">
        <div class="flex flex-wrap gap-2">
            <button type="button" @click="tab='foundations'" class="px-4 py-2 rounded-xl text-xs font-medium transition-colors cursor-pointer" :class="tab==='foundations' ? 'bg-slate-900 text-white' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50'">
                Yayasan ({{ $foundations->count() }})
            </button>
            <button type="button" @click="tab='events'" class="px-4 py-2 rounded-xl text-xs font-medium transition-colors cursor-pointer" :class="tab==='events' ? 'bg-slate-900 text-white' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50'">
                Program Donasi ({{ $events->count() }})
            </button>
            <button type="button" @click="tab='donations'" class="px-4 py-2 rounded-xl text-xs font-medium transition-colors cursor-pointer" :class="tab==='donations' ? 'bg-slate-900 text-white' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50'">
                Donasi Barang ({{ $donations->count() }})
            </button>
        </div>

        {{-- TAB 1: Foundations --}}
        <div x-show="tab === 'foundations'" class="space-y-4">
            @foreach($foundations as $foundation)
                <div class="gd-card space-y-4">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div class="space-y-1">
                            <div class="flex items-center gap-2">
                                <x-status-badge :status="$foundation->verification_status" />
                                <span class="text-xs text-slate-500">PIC: {{ $foundation->pic_name }} · Legalitas: {{ $foundation->legal_number }}</span>
                            </div>
                            <h3 class="text-lg font-medium text-slate-900">{{ $foundation->name }}</h3>
                            <p class="text-xs text-slate-600">{{ $foundation->city }}, {{ $foundation->province }} · {{ $foundation->email }}</p>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            @foreach($foundation->documents as $doc)
                                <a href="{{ route('private.foundation-document', $doc) }}" target="_blank" class="gd-btn-outline text-xs">
                                    Dokumen {{ strtoupper($doc->document_type) }}
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <form method="POST" action="{{ route('admin.verifications.foundation', $foundation) }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-center pt-4 border-t border-slate-100">
                        @csrf
                        <select name="status" class="gd-input text-xs">
                            <option value="approved" @selected($foundation->verification_status->value === 'approved')>Setujui (Approved)</option>
                            <option value="under_review" @selected($foundation->verification_status->value === 'under_review')>Sedang Ditinjau</option>
                            <option value="revision_required" @selected($foundation->verification_status->value === 'revision_required')>Minta Revisi</option>
                            <option value="rejected" @selected($foundation->verification_status->value === 'rejected')>Tolak</option>
                            <option value="suspended" @selected($foundation->verification_status->value === 'suspended')>Tangguhkan</option>
                        </select>
                        <input type="text" name="notes" value="{{ $foundation->verification_notes }}" placeholder="Catatan keputusan admin..." class="gd-input text-xs sm:col-span-2">
                        <button type="submit" class="gd-btn-primary text-xs">Simpan</button>
                    </form>
                </div>
            @endforeach
        </div>

        {{-- TAB 2: Events --}}
        <div x-show="tab === 'events'" class="space-y-4">
            @foreach($events as $event)
                <div class="gd-card space-y-4">
                    <div class="space-y-1">
                        <div class="flex items-center gap-2">
                            <x-status-badge :status="$event->status" />
                            <span class="text-xs font-medium text-blue-600">{{ $event->foundation->name }}</span>
                        </div>
                        <h3 class="text-lg font-medium text-slate-900">{{ $event->title }}</h3>
                        <p class="text-xs text-slate-600">
                            {{ $event->location?->regency }}, {{ $event->location?->province }} · Target: {{ $event->beneficiary_count }} penerima · {{ $event->requirements->count() }} kebutuhan
                        </p>
                    </div>

                    <form method="POST" action="{{ route('admin.verifications.event', $event) }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-center pt-4 border-t border-slate-100">
                        @csrf
                        <select name="status" class="gd-input text-xs">
                            <option value="published" @selected($event->status->value === 'published')>Setujui &amp; Publikasikan</option>
                            <option value="under_review" @selected($event->status->value === 'under_review')>Sedang Ditinjau</option>
                            <option value="revision_required" @selected($event->status->value === 'revision_required')>Minta Revisi</option>
                            <option value="rejected" @selected($event->status->value === 'rejected')>Tolak</option>
                        </select>
                        <input type="text" name="notes" value="{{ $event->review_notes }}" placeholder="Catatan verifikasi..." class="gd-input text-xs sm:col-span-2">
                        <button type="submit" class="gd-btn-primary text-xs">Simpan</button>
                    </form>
                </div>
            @endforeach
        </div>

        {{-- TAB 3: Item Donations --}}
        <div x-show="tab === 'donations'" class="space-y-4">
            @foreach($donations as $donation)
                <div class="gd-card space-y-4">
                    <div class="space-y-1">
                        <div class="flex items-center gap-2">
                            <span class="font-mono text-xs font-medium text-slate-900">{{ $donation->reference_code }}</span>
                            <x-status-badge :status="$donation->submission_status" />
                            <x-status-badge :status="$donation->shipping_status" />
                        </div>
                        <p class="text-base font-medium text-slate-900">{{ $donation->items->pluck('name')->implode(', ') }}</p>
                        <p class="text-xs text-slate-600">Donatur: {{ $donation->donor->name }} ({{ $donation->donor_city }}) · {{ $donation->event?->title ?? 'Pool Umum Hub' }}</p>
                    </div>

                    <form method="POST" action="{{ route('admin.verifications.donation', $donation) }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-center pt-4 border-t border-slate-100">
                        @csrf
                        <select name="status" class="gd-input text-xs">
                            <option value="approved" @selected($donation->submission_status->value === 'approved')>Setujui Pengiriman</option>
                            <option value="under_review" @selected($donation->submission_status->value === 'under_review')>Sedang Ditinjau</option>
                            <option value="revision_required" @selected($donation->submission_status->value === 'revision_required')>Minta Revisi</option>
                            <option value="rejected" @selected($donation->submission_status->value === 'rejected')>Tolak</option>
                        </select>
                        <input type="text" name="notes" value="{{ $donation->review_notes }}" placeholder="Catatan verifikasi..." class="gd-input text-xs sm:col-span-2">
                        <button type="submit" class="gd-btn-primary text-xs">Simpan</button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>
@endsection
