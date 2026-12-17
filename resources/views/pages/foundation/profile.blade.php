@extends('layouts.dashboard')

@section('title', 'Profil Yayasan — GoDonate')
@section('page_title', 'Profil & Legalitas Yayasan')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-7 gd-card space-y-4">
            <div class="flex items-center justify-between gap-2">
                <h2 class="text-xl font-medium text-slate-900">{{ $foundation->name }}</h2>
                <x-status-badge :status="$foundation->verification_status" />
            </div>
            <p class="text-sm text-slate-600 leading-relaxed">{{ $foundation->description }}</p>
            <dl class="grid grid-cols-2 gap-4 text-sm pt-4 border-t border-slate-100">
                <div><dt class="text-xs text-slate-500">PIC</dt><dd class="text-slate-900 font-medium mt-0.5">{{ $foundation->pic_name }}</dd></div>
                <div><dt class="text-xs text-slate-500">Legalitas</dt><dd class="text-slate-900 font-medium mt-0.5">{{ $foundation->legal_number }}</dd></div>
                <div><dt class="text-xs text-slate-500">Email</dt><dd class="text-slate-900 font-medium mt-0.5">{{ $foundation->email }}</dd></div>
                <div><dt class="text-xs text-slate-500">Telepon</dt><dd class="text-slate-900 font-medium mt-0.5">{{ $foundation->phone }}</dd></div>
                <div class="col-span-2"><dt class="text-xs text-slate-500">Alamat</dt><dd class="text-slate-900 font-medium mt-0.5">{{ $foundation->address }}, {{ $foundation->city }}, {{ $foundation->province }}</dd></div>
            </dl>
        </div>

        <div class="lg:col-span-5 gd-card space-y-4">
            <h2 class="text-lg font-medium text-slate-900">Dokumen Privat</h2>
            <div class="space-y-2.5">
                @foreach($foundation->documents as $doc)
                    <div class="gd-panel flex items-center justify-between gap-2 text-xs">
                        <div>
                            <p class="font-medium text-slate-900 uppercase">{{ str_replace('_', ' ', $doc->document_type) }}</p>
                            <p class="text-slate-500 mt-0.5">Status: {{ $doc->verification_status }}</p>
                        </div>
                        <a href="{{ route('private.foundation-document', $doc) }}" target="_blank" class="gd-btn-outline text-xs">Buka</a>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
