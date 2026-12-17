@extends('layouts.dashboard')

@section('title', 'Program Tersimpan — GoDonate')
@section('page_title', 'Program Tersimpan')

@section('content')
    @if($savedEvents->isEmpty())
        <x-empty-state
            title="Belum ada program disimpan"
            description="Simpan program donasi yang Anda minati agar mudah ditemukan kembali."
            :actionUrl="route('events.index')"
            actionLabel="Jelajahi Program"
        />
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($savedEvents as $event)
                <x-event-card :event="$event" />
            @endforeach
        </div>
    @endif
@endsection
