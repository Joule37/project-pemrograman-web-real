@extends('programs.layout')
@section('page-title', 'Program Kerja')
@section('content')
<div class="proker-summary">
    <div class="proker-stat"><span>Total Proker</span><strong>{{ $programs->count() }}</strong></div>
    <div class="proker-stat"><span>Coming Soon</span><strong>{{ $programs->where('status', 'Coming Soon')->count() }}</strong></div>
    <div class="proker-stat"><span>Sedang Berjalan</span><strong>{{ $programs->where('status', 'Berjalan')->count() }}</strong></div>
    <div class="proker-stat"><span>Selesai</span><strong>{{ $programs->where('status', 'Selesai')->count() }}</strong></div>
</div>
@if(session('success'))<div class="fdi-alert">{{ session('success') }}</div>@endif
@if($errors->any())<div class="fdi-alert fdi-error">Periksa kembali data yang dimasukkan.</div>@endif
<div class="proker-toolbar">
    <form method="GET" action="{{ route('programs.index') }}" class="toolbar-left">
        <select name="division" class="proker-select"><option value="">Semua Divisi</option>@foreach(['Pengurus Inti','PSDM','MENHAS','Organisasi','PKM','Prediksi'] as $division)<option value="{{ $division }}" @selected(request('division')===$division)>{{ $division }}</option>@endforeach</select>
        <select name="status" class="proker-select"><option value="">Semua Status</option>@foreach(['Coming Soon','Berjalan','Selesai'] as $status)<option value="{{ $status }}" @selected(request('status')===$status)>{{ $status }}</option>@endforeach</select>
        <button class="fdi-button fdi-secondary" type="submit">Filter</button>
    </form>
    <a class="primary-button" href="{{ route('programs.create') }}">ï¼‹ Tambah Program Kerja</a>
</div>
<div class="fdi-table-wrap"><table class="fdi-table"><thead><tr><th>Gambar</th><th>Program</th><th>Divisi</th><th>Tanggal</th><th>Status</th><th>Lokasi</th><th>Aksi</th></tr></thead><tbody>
@forelse($programs as $program)
<tr><td>@if($program->image)<img src="{{ asset('storage/'.$program->image) }}" alt="{{ $program->title }}" style="width:70px;height:70px;object-fit:cover;border-radius:8px">@elseâ€”@endif</td><td><strong>{{ $program->title }}</strong><small>{{ $program->description }}</small></td><td>{{ $program->division }}</td><td>{{ $program->date->format('d M Y') }}</td><td><span class="fdi-status">{{ $program->status }}</span></td><td>{{ $program->location }}</td><td class="fdi-actions"><a href="{{ route('programs.edit', $program) }}">Edit</a><form method="POST" action="{{ route('programs.destroy', $program) }}" onsubmit="return confirm('Hapus program kerja ini?')">@csrf @method('DELETE')<button type="submit">Hapus</button></form></td></tr>
@empty<tr><td colspan="7" class="fdi-empty">Belum ada program kerja. Klik â€œTambah Program Kerjaâ€ untuk membuat data pertama.</td></tr>@endforelse
</tbody></table></div>
{{-- WEEK 13: API integration workspace. Existing Week 10-12 Blade CRUD above is retained. --}}
<section class="week13-panel" id="week13ApiWorkspace">
    <div class="week13-heading">
        <div><span class="week13-eyebrow">PERTEMUAN 13 Â· API INTEGRATION</span><h2>Kelola Program melalui REST API</h2><p>Data di bawah dimuat dari GET /api/programs menggunakan Fetch API.</p></div>
        <button type="button" class="week13-button" id="w13Refresh">Muat Ulang Data</button>
    </div>
    <div class="week13-login" id="w13LoginPanel">
        <div><strong>Login API (JWT)</strong><small>Login diperlukan untuk Create, Update, dan Delete.</small></div>
        <label>Email<input id="w13Email" type="email" value="admin@ukmfdi.test" autocomplete="username"></label>
        <label>Password<input id="w13Password" type="password" value="password" autocomplete="current-password"></label>
        <button type="button" class="week13-button" id="w13Login">Login</button>
        <button type="button" class="week13-button secondary" id="w13Logout">Logout</button>
        <span id="w13AuthStatus" class="week13-auth-status">Belum login</span>
    </div>
    <div id="w13Message" class="week13-message" role="status" aria-live="polite">Menyiapkan koneksi APIâ€¦</div>
    <div class="week13-content">
        <form id="w13ProgramForm" class="week13-form" enctype="multipart/form-data">
            <h3 id="w13FormTitle">Tambah Program melalui API</h3>
            <input type="hidden" id="w13ProgramId">
            <label>Nama Program<input id="w13Title" name="title" maxlength="150" required></label>
            <label>Divisi<select id="w13Division" name="division" required><option value="">Pilih divisi</option><option>Pengurus Inti</option><option>PSDM</option><option>MENHAS</option><option>Organisasi</option><option>PKM</option><option>Prediksi</option></select></label>
            <label>Tanggal<input id="w13Date" name="date" type="date" required></label>
            <label>Status<select id="w13Status" name="status" required><option>Coming Soon</option><option>Berjalan</option><option>Selesai</option></select></label>
            <label>Lokasi<input id="w13Location" name="location" maxlength="150" required></label>
            <label>Gambar (opsional)<input id="w13Image" name="image" type="file" accept="image/jpeg,image/png,image/webp"></label>
            <label class="full">Deskripsi<textarea id="w13Description" name="description" rows="3" maxlength="2000" required></textarea></label>
            <div class="week13-form-actions"><button type="submit" class="week13-button" id="w13Submit">Simpan Program</button><button type="button" class="week13-button secondary" id="w13Cancel">Batal Edit</button></div>
            <small class="week13-hint">Upload gambar dikirim sebagai FormData. Browser mengatur Content-Type multipart secara otomatis.</small>
        </form>
        <div class="week13-list-wrap"><div class="week13-list-title"><h3>Daftar Program dari API</h3><span id="w13Count">0 program</span></div>
            <div class="week13-table-scroll"><table class="week13-table"><thead><tr><th>Program</th><th>Divisi</th><th>Tanggal</th><th>Status</th><th>Aksi</th></tr></thead><tbody id="w13ProgramRows"><tr><td colspan="5">Memuat dataâ€¦</td></tr></tbody></table></div>
        </div>
    </div>
</section>
<link rel="stylesheet" href="{{ asset('fdi/week13-api.css') }}">
<script src="{{ asset('fdi/week13-api.js') }}" defer></script>


@endsection




