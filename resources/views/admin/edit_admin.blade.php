@extends('admin.layout')
@section('title', 'Edit Admin')
@section('content')

<div style="max-width:480px;">
    <a href="/admin/admin-list" class="back-link">
        <svg viewBox="0 0 24 24"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
        Kembali ke Daftar Admin
    </a>

    <div class="page-card">
        <div class="card-heading">Edit Admin</div>
        <div class="card-sub">Perbarui data admin. Kosongkan password jika tidak ingin mengubahnya.</div>

        @if($errors->any())
            <div class="alert alert-error">
                @foreach($errors->all() as $e)<div>• {{ $e }}</div>@endforeach
            </div>
        @endif

        <div class="entity-card">
            <div class="entity-avatar">{{ strtoupper(substr($admin->nama, 0, 1)) }}</div>
            <div>
                <div class="entity-name">{{ $admin->nama }}</div>
                <div class="entity-meta">@{{ $admin->user->username }}</div>
            </div>
        </div>

        <form method="POST" action="/admin/admin-list/update/{{ $admin->id }}">
            @csrf
            <div class="form-group">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="nama" class="form-input" value="{{ old('nama', $admin->nama) }}">
            </div>
            <div class="form-group">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-input" value="{{ old('username', $admin->user->username) }}">
            </div>
            <div class="form-divider"></div>
            <div class="form-group">
                <label class="form-label">Password Baru <span style="font-weight:400;text-transform:none;letter-spacing:0;font-size:11px;color:var(--text-m);">(kosongkan jika tidak diubah)</span></label>
                <input type="password" name="password" class="form-input" placeholder="Min. 6 karakter" autocomplete="new-password">
            </div>
            <div class="form-group">
                <label class="form-label">Konfirmasi Password Baru</label>
                <input type="password" name="password_confirmation" class="form-input" placeholder="Ulangi password baru">
            </div>
            <div style="display:flex;gap:10px;margin-top:6px;">
                <a href="/admin/admin-list" class="btn btn-ghost" style="text-decoration:none;">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection
