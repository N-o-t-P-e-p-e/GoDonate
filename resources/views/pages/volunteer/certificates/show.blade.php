@extends('layouts.dashboard')

@section('title', 'Sertifikat '.$certificate->certificate_number)
@section('page_title', 'Sertifikat Volunteer')

@section('content')
    <div class="max-w-2xl mx-auto space-y-5">
        <div class="flex justify-between items-center print:hidden">
            <a href="{{ route('volunteer.applications.index') }}" class="gd-btn-outline text-xs">← Kembali</a>
            <button type="button" onclick="window.print()" class="gd-btn-primary text-xs">Cetak / Simpan PDF</button>
        </div>

        <div class="gd-card p-8 sm:p-12 text-center space-y-6 border-2 border-slate-900">
            <p class="text-xs font-semibold uppercase tracking-widest text-blue-600">GoDonate · Sertifikat Apresiasi Volunteer</p>

            <div class="space-y-2">
                <p class="text-xs text-slate-500">Diberikan kepada</p>
                <h2 class="text-3xl sm:text-4xl font-semibold text-slate-900 tracking-tight">{{ $certificate->application->user->name }}</h2>
            </div>

            <p class="text-[15px] text-slate-600 leading-relaxed max-w-lg mx-auto">
                Atas kontribusi sebagai <span class="font-medium text-slate-900">{{ $certificate->application->opportunity->title }}</span>
                dalam program <span class="font-medium text-slate-900">{{ $certificate->application->opportunity->event->title }}</span>
                bersama <span class="font-medium text-slate-900">{{ $certificate->application->opportunity->event->foundation->name }}</span>
                ({{ number_format($certificate->volunteer_hours, 1) }} jam tervalidasi).
            </p>

            <div class="pt-6 border-t border-slate-200 flex flex-col sm:flex-row justify-between items-center gap-4 text-xs text-slate-500">
                <div class="text-left">
                    <p>No. Sertifikat: <span class="font-mono font-semibold text-slate-900">{{ $certificate->certificate_number }}</span></p>
                    <p>Terbit: {{ $certificate->issued_at->format('d M Y') }}</p>
                </div>
                <div class="text-right">
                    <p>Verifikasi Publik:</p>
                    <a href="{{ route('certificates.verify', $certificate->certificate_number) }}" class="font-mono text-blue-600 hover:underline">
                        {{ route('certificates.verify', $certificate->certificate_number) }}
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
