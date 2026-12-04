@extends('admin.layout')
@section('title', 'Kelola Admin')
@section('content')

<div style="display:grid; grid-template-columns: 360px 1fr; gap:20px; align-items:start;">

    <!-- Form Tambah Admin -->
    <div class="page-card" style="position:sticky; top:78px;">
        <div class="card-heading">Tambah Admin Baru</div>
        <div class="card-sub">Admin baru dapat login dan mengelola seluruh data sistem.</div>

        @if(session('success'))
            <div class="alert alert-success"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:middle;margin-right:3px;"><polyline points="20 6 9 17 4 12"/></svg> {{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-error">
                @foreach($errors->all() as $e)<div>• {{ $e }}</div>@endforeach
            </div>
        @endif

        <form method="POST" action="/admin/admin-list">
            @csrf
            <div class="form-group">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="nama" class="form-input" placeholder="Nama admin" value="{{ old('nama') }}" autocomplete="off">
            </div>
            <div class="form-group">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-input" placeholder="Min. 4 karakter" value="{{ old('username') }}" autocomplete="off">
            </div>
            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-input" placeholder="Min. 6 karakter" autocomplete="new-password">
            </div>
            <div class="form-group">
                <label class="form-label">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" class="form-input" placeholder="Ulangi password">
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%;margin-top:4px;">Tambah Admin</button>
        </form>
    </div>

    <!-- Tabel -->
    <div class="page-card" style="padding:0;overflow:hidden;">
        <div class="table-header">
            <div>
                <div class="card-heading">Daftar Admin</div>
                <div class="card-sub">{{ $admins->count() }} admin terdaftar</div>
            </div>
        </div>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Username</th>
                    <th>Dibuat</th>
                    <th style="text-align:center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($admins as $admin)
                <tr>
                    <td>
                        <div style="display:flex;align-items:center;gap:9px;">
                            <div style="width:32px;height:32px;background:linear-gradient(135deg,var(--navy),var(--teal));border-radius:8px;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:13px;color:white;flex-shrink:0;">
                                {{ strtoupper(substr($admin->nama, 0, 1)) }}
                            </div>
                            <div>
                                <div style="font-weight:700;color:var(--text-h);">{{ $admin->nama }}</div>
                                @if($admin->user_id === Auth::id())
                                    <div style="font-size:10px;color:var(--teal2);font-weight:700;">● Akun Anda</div>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td>{{ $admin->user->username ?? '-' }}</td>
                    <td style="font-size:12px;color:var(--text-m);">{{ $admin->created_at->format('d M Y') }}</td>
                    <td style="text-align:center;">
                        @if($admin->user_id !== Auth::id())
                            <div style="display:flex;gap:6px;justify-content:center;">
                                <a href="/admin/admin-list/edit/{{ $admin->id }}" class="action-btn action-edit">
                                    <svg viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>Edit
                                </a>
                                <a href="/admin/admin-list/delete/{{ $admin->id }}"
                                   class="action-btn action-del"
                                   onclick="return confirm('Hapus admin {{ $admin->nama }}? Aksi ini tidak bisa dibatalkan.')">
                                    <svg viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/></svg>Hapus
                                </a>
                            </div>
                        @else
                            <span style="font-size:12px;color:var(--text-m);">—</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" style="text-align:center;padding:32px;color:var(--text-m);">Belum ada admin.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection
