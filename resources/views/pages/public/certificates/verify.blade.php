@extends('layouts.app')

@section('title', 'Verifikasi Sertifikat Volunteer — GoDonate')

@section('content')
    <section class="py-14 px-4 sm:px-6 lg:px-8">
        <div class="gd-container max-w-xl">
            <div class="gd-card p-8 sm:p-10 text-center space-y-6 border-emerald-200">
                <span class="gd-pill bg-emerald-50 text-emerald-700 border-emerald-200">● Sertifikat Terverifikasi Resmi</span>

                <h1 class="text-3xl font-medium text-slate-900 tracking-tight">{{ $certificate->application->user->name }}</h1>

                <p class="text-[15px] text-slate-600 leading-relaxed">
                    Telah menyelesaikan pengabdian sebagai <span class="font-medium text-slate-900">{{ $certificate->application->opportunity->title }}</span>
                    pada program <span class="font-medium text-slate-900">{{ $certificate->application->opportunity->event->title }}</span>.
                </p>

                <div class="grid grid-cols-2 gap-3 text-left gd-panel text-xs">
                    <div>
                        <p class="text-slate-500">Nomor Sertifikat</p>
                        <p class="font-mono font-semibold text-slate-900 mt-1">{{ $certificate->certificate_number }}</p>
                    </div>
                    <div>
                        <p class="text-slate-500">Jam Tervalidasi</p>
                        <p class="font-semibold text-slate-900 mt-1">{{ number_format($certificate->volunteer_hours, 1) }} Jam</p>
                    </div>
                    <div>
                        <p class="text-slate-500">Yayasan</p>
                        <p class="text-slate-800 mt-1">{{ $certificate->application->opportunity->event->foundation->name }}</p>
                    </div>
                    <div>
                        <p class="text-slate-500">Tanggal Terbit</p>
                        <p class="text-slate-800 mt-1">{{ $certificate->issued_at->format('d M Y') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
