@extends('admin.layout')
@section('title', 'Edit Guru')
@section('content')

@php
$kelasList = [
    '── Kelas XI ──' => ['XI RPL 1','XI RPL 2','XI DKV 1','XI DKV 2','XI TKJ','XI AK 1','XI AK 2','XI AK 3','XI AK 4','XI MP 1','XI MP 2','XI MP 3','XI MLOG','XI BR 1','XI BR 2'],
    '── Kelas XII ──' => ['XII RPL 1','XII RPL 2','XII DKV 1','XII DKV 2','XII TKJ','XII AK 1','XII AK 2','XII AK 3','XII AK 4','XII MP 1','XII MP 2','XII MP 3','XII MLOG','XII BR 1','XII BR 2'],
    '── Kelas X ──' => ['X PPLG 1','X PPLG 2','X DKV 1','X DKV 2','X TJKT','X AKL 1','X AKL 2','X AKL 3','X AKL 4','X MPLB 1','X MPLB 2','X MPLB 4','X PM 1','X PM 2','X PM 3'],
];
$currentRole  = old('role', $guru->role);
$currentKelas = old('kelas', $guru->kelas);
@endphp

<div style="max-width:520px;">
    <a href="/admin/guru" class="back-link">
        <svg viewBox="0 0 24 24"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
        Kembali ke Daftar Guru
    </a>

    <div class="page-card">
        <div class="card-heading">Edit Data Guru</div>
        <div class="card-sub">Perbarui informasi guru di bawah ini.</div>

        @if($errors->any())
            <div class="alert alert-error">
                @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
            </div>
        @endif

        <div class="entity-card">
            <div class="entity-avatar">{{ strtoupper(substr($guru->nama, 0, 1)) }}</div>
            <div>
                <div class="entity-name">{{ $guru->nama }}</div>
                <div class="entity-meta">NIP: {{ $guru->nip }} · {{ $guru->role == 'wali_kelas' ? 'Wali Kelas' : 'Kesiswaan' }}@if($guru->kelas) · {{ $guru->kelas }}@endif</div>
            </div>
        </div>

        <form method="POST" action="/admin/guru/update/{{ $guru->id }}">
            @csrf
            <div class="form-group">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="nama" class="form-input" value="{{ old('nama', $guru->nama) }}">
            </div>
            <div class="form-group">
                <label class="form-label">NIP</label>
                <input type="text" name="nip" class="form-input" value="{{ old('nip', $guru->nip) }}">
            </div>
            <div class="form-group">
                <label class="form-label">Role</label>
                <select name="role" id="role-edit" class="form-select" onchange="toggleKelasEdit(this.value)">
                    <option value="wali_kelas" @selected($currentRole == 'wali_kelas')>Wali Kelas</option>
                    <option value="kesiswaan"  @selected($currentRole == 'kesiswaan')>Kesiswaan</option>
                </select>
            </div>
            <div class="form-group" id="kelasFieldEdit" @if($currentRole != 'wali_kelas') style="display:none;" @endif>
                <label class="form-label">Kelas yang Diampu</label>
                <select name="kelas" class="form-select">
                    <option value="">-- Pilih Kelas --</option>
                    @foreach($kelasList as $group => $list)
                        <optgroup label="{{ $group }}">
                            @foreach($list as $k)
                                <option value="{{ $k }}" @selected($currentKelas == $k)>{{ $k }}</option>
                            @endforeach
                        </optgroup>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Password Baru <span style="font-weight:400;text-transform:none;letter-spacing:0;font-size:11px;color:var(--text-m);">(kosongkan jika tidak diubah)</span></label>
                <input type="password" name="password" class="form-input" placeholder="Password baru (opsional)" autocomplete="new-password">
            </div>
            <div style="display:flex;gap:10px;margin-top:6px;">
                <a href="/admin/guru" class="btn btn-ghost" style="text-decoration:none;">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script>
function toggleKelasEdit(val) {
    document.getElementById('kelasFieldEdit').style.display = val === 'wali_kelas' ? '' : 'none';
}
</script>

@endsection
