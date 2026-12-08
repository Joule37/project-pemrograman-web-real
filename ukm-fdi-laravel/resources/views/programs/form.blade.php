@extends('programs.layout')
@section('content')
<div class="fdi-form-card">
    <form method="POST" enctype="multipart/form-data" action="{{ $program->exists ? route('programs.update', $program) : route('programs.store') }}">
        @csrf @if($program->exists) @method('PUT') @endif
        <label>Nama Program Kerja<input name="title" value="{{ old('title', $program->title) }}" maxlength="150" required></label>@error('title')<small class="fdi-validation">{{ $message }}</small>@enderror
        <label>Divisi<select name="division" required><option value="">Pilih divisi</option>@foreach(['Pengurus Inti','PSDM','MENHAS','Organisasi','PKM','Prediksi'] as $division)<option value="{{ $division }}" @selected(old('division', $program->division)===$division)>{{ $division }}</option>@endforeach</select></label>@error('division')<small class="fdi-validation">{{ $message }}</small>@enderror
        <div class="fdi-form-grid"><label>Tanggal<input type="date" name="date" value="{{ old('date', $program->date?->format('Y-m-d')) }}" required></label><label>Status<select name="status" required>@foreach(['Coming Soon','Berjalan','Selesai'] as $status)<option value="{{ $status }}" @selected(old('status', $program->status ?: 'Coming Soon')===$status)>{{ $status }}</option>@endforeach</select></label></div>
        <label>Lokasi<input name="location" value="{{ old('location', $program->location) }}" maxlength="150" required></label>@error('location')<small class="fdi-validation">{{ $message }}</small>@enderror
        <label>Gambar Program (JPG, PNG, WEBP maksimal 2 MB)<input type="file" name="image" accept="image/jpeg,image/png,image/webp"> @if($program->image)<small>Gambar saat ini: {{ $program->image }}</small>@endif</label>@error('image')<small class="fdi-validation">{{ $message }}</small>@enderror
        <label>Deskripsi<textarea name="description" rows="4" required>{{ old('description', $program->description) }}</textarea></label>@error('description')<small class="fdi-validation">{{ $message }}</small>@enderror
        <div class="fdi-form-actions"><a href="{{ route('programs.index') }}" class="fdi-button fdi-secondary">Batal</a><button type="submit" class="primary-button">{{ $program->exists ? 'Simpan Perubahan' : 'Simpan Program' }}</button></div>
    </form>
</div>
@endsection
