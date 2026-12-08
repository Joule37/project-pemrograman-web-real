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
    <a class="primary-button" href="{{ route('programs.create') }}">＋ Tambah Program Kerja</a>
</div>
<div class="fdi-table-wrap"><table class="fdi-table"><thead><tr><th>Gambar</th><th>Program</th><th>Divisi</th><th>Tanggal</th><th>Status</th><th>Lokasi</th><th>Aksi</th></tr></thead><tbody>
@forelse($programs as $program)
<tr><td>@if($program->image)<img src="{{ asset('storage/'.$program->image) }}" alt="{{ $program->title }}" style="width:70px;height:70px;object-fit:cover;border-radius:8px">@else—@endif</td><td><strong>{{ $program->title }}</strong><small>{{ $program->description }}</small></td><td>{{ $program->division }}</td><td>{{ $program->date->format('d M Y') }}</td><td><span class="fdi-status">{{ $program->status }}</span></td><td>{{ $program->location }}</td><td class="fdi-actions"><a href="{{ route('programs.edit', $program) }}">Edit</a><form method="POST" action="{{ route('programs.destroy', $program) }}" onsubmit="return confirm('Hapus program kerja ini?')">@csrf @method('DELETE')<button type="submit">Hapus</button></form></td></tr>
@empty<tr><td colspan="7" class="fdi-empty">Belum ada program kerja. Klik “Tambah Program Kerja” untuk membuat data pertama.</td></tr>@endforelse
</tbody></table></div>
@endsection
