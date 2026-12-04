@extends('admin.layout')
@section('title', 'Edit Siswa')
@section('content')

@php
$kelasList = [
    '── Kelas XI ──' => ['XI RPL 1','XI RPL 2','XI DKV 1','XI DKV 2','XI TKJ','XI AK 1','XI AK 2','XI AK 3','XI AK 4','XI MP 1','XI MP 2','XI MP 3','XI MLOG','XI BR 1','XI BR 2'],
    '── Kelas XII ──' => ['XII RPL 1','XII RPL 2','XII DKV 1','XII DKV 2','XII TKJ','XII AK 1','XII AK 2','XII AK 3','XII AK 4','XII MP 1','XII MP 2','XII MP 3','XII MLOG','XII BR 1','XII BR 2'],
    '── Kelas X ──' => ['X PPLG 1','X PPLG 2','X DKV 1','X DKV 2','X TJKT','X AKL 1','X AKL 2','X AKL 3','X AKL 4','X MPLB 1','X MPLB 2','X MPLB 4','X PM 1','X PM 2','X PM 3'],
];
@endphp

<div style="max-width:520px;">
    <a href="/admin/siswa" class="back-link">
        <svg viewBox="0 0 24 24"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
        Kembali ke Daftar Siswa
    </a>

    <div class="page-card">
        <div class="card-heading">Edit Data Siswa</div>
        <div class="card-sub">Perbarui informasi siswa di bawah ini.</div>

        @if($errors->any())
            <div class="alert alert-error">
                @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
            </div>
        @endif

        <div class="entity-card">
            <div class="entity-avatar">{{ strtoupper(substr($siswa->nama, 0, 1)) }}</div>
            <div>
                <div class="entity-name">{{ $siswa->nama }}</div>
                <div class="entity-meta">NIS: {{ $siswa->nis }} · {{ $siswa->kelas }}</div>
            </div>
        </div>

        <form method="POST" action="/admin/siswa/update/{{ $siswa->id }}">
            @csrf
            <div class="form-group">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="nama" class="form-input" value="{{ old('nama', $siswa->nama) }}">
            </div>
            <div class="form-group">
                <label class="form-label">NIS</label>
                <input type="text" name="nis" class="form-input" value="{{ old('nis', $siswa->nis) }}">
            </div>
            <div class="form-group">
                <label class="form-label">Kelas</label>
                <select name="kelas" class="form-select">
                    <option value="">-- Pilih Kelas --</option>
                    @foreach($kelasList as $group => $list)
                        <optgroup label="{{ $group }}">
                            @foreach($list as $k)
                                <option value="{{ $k }}" {{ old('kelas', $siswa->kelas) == $k ? 'selected' : '' }}>{{ $k }}</option>
                            @endforeach
                        </optgroup>
                    @endforeach
                </select>
            </div>
            <div style="display:flex;gap:10px;margin-top:6px;">
                <a href="/admin/siswa" class="btn btn-ghost" style="text-decoration:none;">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

@endsection
