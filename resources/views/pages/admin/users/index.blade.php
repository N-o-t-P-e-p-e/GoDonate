@extends('layouts.dashboard')

@section('title', 'Pengguna & Peran — GoDonate')
@section('page_title', 'Manajemen Pengguna & Peran')

@section('content')
    <div class="gd-card space-y-4">
        <div class="overflow-x-auto">
            <table class="gd-table">
                <thead>
                    <tr>
                        <th>Pengguna</th>
                        <th>Peran</th>
                        <th>Status</th>
                        <th>Atur Hak Akses</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $u)
                        <tr>
                            <td>
                                <p class="font-medium text-slate-900">{{ $u->name }}</p>
                                <p class="text-xs text-slate-500">{{ $u->email }}</p>
                            </td>
                            <td>
                                <div class="flex flex-wrap gap-1">
                                    @foreach($u->roles as $r)
                                        <span class="gd-pill">{{ $r->name }}</span>
                                    @endforeach
                                </div>
                            </td>
                            <td>
                                <span class="gd-pill {{ $u->status === 'active' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-rose-50 text-rose-700 border-rose-200' }}">
                                    {{ strtoupper($u->status) }}
                                </span>
                            </td>
                            <td>
                                <form method="POST" action="{{ route('admin.users.roles', $u) }}" class="flex flex-wrap items-center gap-2">
                                    @csrf
                                    <div class="flex flex-wrap gap-2 text-xs text-slate-700">
                                        @foreach($roles as $role)
                                            <label class="inline-flex items-center gap-1">
                                                <input type="checkbox" name="roles[]" value="{{ $role->name }}" @checked($u->roles->contains('name', $role->name))>
                                                <span>{{ $role->name }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                    <select name="status" class="gd-input text-xs py-1 px-2 w-24">
                                        <option value="active" @selected($u->status === 'active')>active</option>
                                        <option value="suspended" @selected($u->status === 'suspended')>suspended</option>
                                    </select>
                                    <button type="submit" class="gd-btn-outline text-xs py-1 px-2.5">Simpan</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $users->links() }}
    </div>
@endsection
