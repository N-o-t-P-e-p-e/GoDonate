@extends('layouts.dashboard')

@section('title', 'Pengguna & Peran — GoDonate')
@section('page_title', 'Manajemen Pengguna & Peran')

@section('content')
    @php
        $roleMeta = [
            'donor' => ['label' => 'Donatur', 'pill' => 'bg-slate-100 text-slate-700 border-slate-200'],
            'volunteer' => ['label' => 'Volunteer', 'pill' => 'bg-emerald-50 text-emerald-700 border-emerald-200'],
            'foundation_admin' => ['label' => 'Admin Yayasan', 'pill' => 'bg-blue-50 text-blue-700 border-blue-200'],
            'warehouse_operator' => ['label' => 'Petugas Hub', 'pill' => 'bg-amber-50 text-amber-800 border-amber-200'],
            'platform_admin' => ['label' => 'Admin Platform', 'pill' => 'bg-slate-900 text-white border-slate-900'],
        ];

        $roleOptions = $roles->map(fn ($r) => [
            'value' => $r->name,
            'label' => $roleMeta[$r->name]['label'] ?? $r->name,
        ])->values();
    @endphp

    <div class="gd-card p-0">
        <div class="px-5 py-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-2">
            <div>
                <h2 class="text-base font-medium text-slate-900">Daftar Pengguna &amp; Hak Akses</h2>
                <p class="text-xs text-slate-500 mt-0.5">Pilih satu atau lebih peran melalui dropdown, atur status akun, lalu klik Simpan.</p>
            </div>
            <span class="text-xs text-slate-500">Total: <span class="font-medium text-slate-900">{{ $users->total() }}</span> pengguna</span>
        </div>

        <div class="overflow-x-auto lg:overflow-visible">
            <table class="gd-table">
                <thead>
                    <tr>
                        <th>Pengguna</th>
                        <th>Peran Aktif</th>
                        <th>Status</th>
                        <th class="w-[380px]">Atur Hak Akses</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $u)
                        @php
                            $initialRoles = $u->roles->pluck('name')->values()->all();
                            $openUpward = $loop->count > 3 && $loop->remaining < 2;
                        @endphp
                        <tr>
                            <td>
                                <div class="flex items-center gap-3">
                                    <span class="w-8 h-8 rounded-full bg-blue-50 text-blue-700 border border-blue-100 inline-flex items-center justify-center text-xs font-semibold shrink-0" aria-hidden="true">
                                        {{ strtoupper(mb_substr($u->name, 0, 1)) }}
                                    </span>
                                    <div class="min-w-0">
                                        <p class="font-medium text-slate-900 truncate">{{ $u->name }}</p>
                                        <p class="text-xs text-slate-500 truncate">{{ $u->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="flex flex-wrap gap-1.5">
                                    @foreach($u->roles as $r)
                                        @php $rm = $roleMeta[$r->name] ?? ['label' => $r->name, 'pill' => 'bg-slate-100 text-slate-700 border-slate-200']; @endphp
                                        <span class="gd-pill {{ $rm['pill'] }}">{{ $rm['label'] }}</span>
                                    @endforeach
                                </div>
                            </td>
                            <td>
                                <span class="gd-pill {{ $u->status === 'active' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-rose-50 text-rose-700 border-rose-200' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $u->status === 'active' ? 'bg-emerald-500' : 'bg-rose-500' }}" aria-hidden="true"></span>
                                    {{ $u->status === 'active' ? 'Aktif' : 'Ditangguhkan' }}
                                </span>
                            </td>
                            <td>
                                <form
                                    method="POST"
                                    action="{{ route('admin.users.roles', $u) }}"
                                    class="flex flex-wrap sm:flex-nowrap items-center gap-2"
                                    x-data="{
                                        open: false,
                                        selected: @js($initialRoles),
                                        initial: @js($initialRoles),
                                        status: @js($u->status),
                                        initialStatus: @js($u->status),
                                        options: @js($roleOptions),
                                        toggle(val) {
                                            if (this.selected.includes(val)) {
                                                this.selected = this.selected.filter(item => item !== val);
                                            } else {
                                                this.selected = [...this.selected, val];
                                            }
                                        },
                                        get summary() {
                                            if (this.selected.length === 0) return 'Pilih minimal 1 peran';
                                            const labels = this.options
                                                .filter(o => this.selected.includes(o.value))
                                                .map(o => o.label);
                                            if (labels.length <= 2) return labels.join(', ');
                                            return labels[0] + ' +' + (labels.length - 1) + ' lainnya';
                                        },
                                        get dirty() {
                                            if (this.status !== this.initialStatus) return true;
                                            if (this.selected.length !== this.initial.length) return true;
                                            const a = [...this.selected].sort().join(',');
                                            const b = [...this.initial].sort().join(',');
                                            return a !== b;
                                        }
                                    }"
                                    @click.outside="open = false"
                                    @keydown.escape.window="open = false"
                                >
                                    @csrf

                                    {{-- Hidden inputs synced with selected roles --}}
                                    <template x-for="val in selected" :key="val">
                                        <input type="hidden" name="roles[]" :value="val">
                                    </template>

                                    {{-- Multi-select Dropdown --}}
                                    <div class="relative flex-1 min-w-[185px]">
                                        <button
                                            type="button"
                                            @click="open = !open"
                                            class="gd-input py-1.5 px-3 text-xs flex items-center justify-between gap-2 text-left cursor-pointer"
                                            :class="selected.length === 0 ? 'border-rose-300 text-rose-600' : 'text-slate-800'"
                                            :aria-expanded="open.toString()"
                                        >
                                            <span class="truncate" x-text="summary"></span>
                                            <svg class="w-4 h-4 text-slate-400 shrink-0 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                            </svg>
                                        </button>

                                        <div
                                            x-cloak
                                            x-show="open"
                                            x-transition.opacity.duration.120ms
                                            class="absolute left-0 {{ $openUpward ? 'bottom-full mb-1.5' : 'top-full mt-1.5' }} w-56 rounded-xl border border-slate-200 bg-white shadow-lg p-1.5 z-30 space-y-0.5"
                                        >
                                            <p class="px-2.5 py-1 text-[11px] font-medium text-slate-400">Pilih peran (bisa lebih dari 1)</p>
                                            <template x-for="opt in options" :key="opt.value">
                                                <button
                                                    type="button"
                                                    @click="toggle(opt.value)"
                                                    class="w-full flex items-center justify-between gap-2 px-2.5 py-2 rounded-lg text-xs transition-colors cursor-pointer text-left"
                                                    :class="selected.includes(opt.value) ? 'bg-blue-50/80 text-blue-900 font-medium' : 'text-slate-700 hover:bg-slate-50'"
                                                >
                                                    <span x-text="opt.label"></span>
                                                    <span
                                                        class="w-4 h-4 rounded border inline-flex items-center justify-center shrink-0 transition-colors"
                                                        :class="selected.includes(opt.value) ? 'bg-blue-600 border-blue-600 text-white' : 'border-slate-300 bg-white'"
                                                        aria-hidden="true"
                                                    >
                                                        <svg x-show="selected.includes(opt.value)" class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                                                        </svg>
                                                    </span>
                                                </button>
                                            </template>
                                            <p x-show="selected.length === 0" class="px-2.5 pt-1 text-[11px] text-rose-600">Minimal 1 peran harus dipilih.</p>
                                        </div>
                                    </div>

                                    {{-- Status Select --}}
                                    <select name="status" x-model="status" class="gd-input text-xs py-1.5 px-2.5 w-[112px] shrink-0" aria-label="Status akun {{ $u->name }}">
                                        <option value="active">Aktif</option>
                                        <option value="suspended">Ditangguhkan</option>
                                    </select>

                                    {{-- Save Button --}}
                                    <button
                                        type="submit"
                                        :disabled="selected.length === 0"
                                        class="text-xs py-1.5 px-3 shrink-0 transition-colors"
                                        :class="dirty ? 'gd-btn-primary' : 'gd-btn-outline'"
                                    >
                                        Simpan
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($users->hasPages())
            <div class="px-5 py-4 border-t border-slate-100">
                {{ $users->links() }}
            </div>
        @endif
    </div>
@endsection
