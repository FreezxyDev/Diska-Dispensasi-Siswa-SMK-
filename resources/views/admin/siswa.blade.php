@extends('admin.layout')
@section('title', 'Kelola Siswa')
@section('content')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@php
$kelasList = [
    '── Kelas XI ──' => ['XI RPL 1','XI RPL 2','XI DKV 1','XI DKV 2','XI TKJ','XI AK 1','XI AK 2','XI AK 3','XI AK 4','XI MP 1','XI MP 2','XI MP 3','XI MLOG','XI BR 1','XI BR 2'],
    '── Kelas XII ──' => ['XII RPL 1','XII RPL 2','XII DKV 1','XII DKV 2','XII TKJ','XII AK 1','XII AK 2','XII AK 3','XII AK 4','XII MP 1','XII MP 2','XII MP 3','XII MLOG','XII BR 1','XII BR 2'],
    '── Kelas X ──' => ['X PPLG 1','X PPLG 2','X DKV 1','X DKV 2','X TJKT','X AKL 1','X AKL 2','X AKL 3','X AKL 4','X MPLB 1','X MPLB 2','X MPLB 4','X PM 1','X PM 2','X PM 3'],
];
@endphp

<div style="display:grid; grid-template-columns: 340px 1fr; gap:20px; align-items:start;">

    <!-- Form Tambah Siswa -->
    <div class="page-card" style="position:sticky; top:78px;">
        <div class="card-heading">Tambah Siswa Baru</div>
        <div class="card-sub">Isi data siswa yang akan didaftarkan ke sistem.</div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-error">
                @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
            </div>
        @endif

        <form method="POST" action="/admin/siswa">
            @csrf
            <div class="form-group">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="nama" class="form-input" placeholder="Masukkan nama lengkap" value="{{ old('nama') }}" autocomplete="off">
            </div>
            <div class="form-group">
                <label class="form-label">NIS</label>
                <input type="text" name="nis" class="form-input" placeholder="Nomor Induk Siswa" value="{{ old('nis') }}" autocomplete="off">
            </div>
            <div class="form-group">
                <label class="form-label">Kelas</label>
                <select name="kelas" class="form-select">
                    <option value="">-- Pilih Kelas --</option>
                    @foreach($kelasList as $group => $list)
                        <optgroup label="{{ $group }}">
                            @foreach($list as $k)
                                <option value="{{ $k }}" {{ old('kelas') == $k ? 'selected' : '' }}>{{ $k }}</option>
                            @endforeach
                        </optgroup>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-input" placeholder="Password awal siswa" autocomplete="new-password">
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%; margin-top:4px;">Tambah Siswa</button>
        </form>
    </div>

    <!-- Tabel -->
    <div class="page-card" style="padding:0; overflow:hidden;">

        <!-- Import / Export bar -->
        <div class="io-bar">
            {{-- Import --}}
            <form action="{{ route('import.siswa') }}" method="POST" enctype="multipart/form-data" id="importSiswaForm" style="display:inline-flex;align-items:center;gap:6px;">
                @csrf
                <label class="file-label" for="fileSiswa">
                    <svg style="width:13px;height:13px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round;" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                    <span id="siswaFileName">Pilih file Excel…</span>
                    <input type="file" id="fileSiswa" name="file" accept=".xlsx,.xls" required
                           onchange="document.getElementById('siswaFileName').textContent = this.files[0]?.name || 'Pilih file Excel…'">
                </label>
                <button type="submit" class="io-btn io-btn-import">
                    <svg viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                    Import
                </button>
            </form>

            <div class="io-sep"></div>

            {{-- Export --}}
            <a href="{{ route('export.siswa') }}" class="io-btn io-btn-export">
                <svg viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                Export Excel
            </a>

            <div class="io-sep"></div>

            <span class="io-hint">
                Kolom Excel: <strong>nama | nis | kelas | password</strong>
                &nbsp;· NIS duplikat otomatis dilewati
            </span>
        </div>

        <div class="table-header">
            <div>
                <div class="card-heading">Daftar Siswa</div>
                <div class="card-sub">{{ count($siswas ?? []) }} siswa terdaftar</div>
            </div>
            <div class="search-wrap">
                <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="text" placeholder="Cari siswa..." id="searchInput" onkeyup="filterTable()">
            </div>
        </div>

        <div style="overflow-x:auto;">
            <table class="data-table" id="siswaTable">
                <thead>
                    <tr><th>Nama</th><th>NIS</th><th>Kelas</th><th style="text-align:center;">Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse($siswas as $siswa)
                    <tr>
                        <td><div style="font-weight:600;color:var(--teks);">{{ $siswa->nama }}</div></td>
                        <td style="font-size:12.5px;color:var(--teks-mid);">{{ $siswa->nis }}</td>
                        <td><span class="badge badge-sky">{{ $siswa->kelas }}</span></td>
                        <td style="text-align:center;">
                            <div style="display:flex;gap:6px;justify-content:center;">
                                <a href="/admin/siswa/edit/{{ $siswa->id }}" class="action-btn action-edit">
                                    <svg viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>Edit
                                </a>
                                <a href="/admin/siswa/delete/{{ $siswa->id }}" class="action-btn action-del"
                                   onclick="return confirm('Hapus siswa {{ $siswa->nama }}?')">
                                    <svg viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/><path d="M10 11v6M14 11v6"/></svg>Hapus
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" style="text-align:center;padding:32px;color:var(--teks-mute);">Belum ada data siswa.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function filterTable() {
    const q = document.getElementById('searchInput').value.toLowerCase();
    document.querySelectorAll('#siswaTable tbody tr').forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
    });
}
</script>

@endsection