@extends('layouts.app')

@section('title', 'Edit Mata Kuliah')
@section('page-title', 'Edit Mata Kuliah')

@section('content')
<div class="card p-4 border-0 shadow-sm" style="max-width: 650px;">
    <form method="POST" action="{{ route('mata-kuliah.update', $mataKuliah->kode_mk) }}">
        @csrf
        @method('PUT')
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Kode Mata Kuliah</label>
                <input type="text" class="form-control bg-light" value="{{ $mataKuliah->kode_mk }}" readonly>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label fw-semibold">Semester</label>
                <select name="semester" class="form-select" required>
                    @for ($s = 1; $s <= 8; $s++)
                        <option value="{{ $s }}" @selected(old('semester', $mataKuliah->semester ?? 1) == $s)>Semester {{ $s }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label fw-semibold">Jumlah SKS</label>
                <input type="number" name="sks" class="form-control" min="1" max="6" value="{{ old('sks', $mataKuliah->sks) }}" required>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Nama Mata Kuliah</label>
            <input type="text" name="nama_mk" class="form-control" value="{{ old('nama_mk', $mataKuliah->nama_mk) }}" required>
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Program Studi</label>
            <select name="program_studi" class="form-select" required>
                @foreach ($prodiList as $prodi)
                    <option value="{{ $prodi }}" @selected(old('program_studi', $mataKuliah->program_studi) === $prodi)>{{ $prodi }}</option>
                @endforeach
            </select>
        </div>

        
        <div class="mb-3" style="margin-top: 1rem;">
            <label for="nidn" class="form-label" style="font-weight: 600; display: block; margin-bottom: 0.4rem;">Dosen Pengampu</label>
            @php $dosens = (isset($dosens) && count($dosens)) ? $dosens : \App\Models\Dosen::with('user')->get(); @endphp
        <select name="nidn" id="nidn" class="form-select">
                <option value="">-- Belum Dijadwalkan ke Dosen --</option>
                @foreach ($dosens ?? [] as $dosen)
                    <option value="{{ $dosen->nidn }}"
                        {{ old('nidn', $jadwal->nidn ?? '') == $dosen->nidn ? 'selected' : '' }}>
                        {{ $dosen->user->name ?? $dosen->user->nama ?? 'Tanpa Nama' }} ({{ $dosen->nidn }} - {{ $dosen->program_studi }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="row g-3 mb-4" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 0.75rem; margin-top: 0.75rem; margin-bottom: 1.25rem;">
            <div>
                <label for="hari" class="form-label" style="font-weight: 600; display: block; margin-bottom: 0.35rem;">Hari</label>
                <select name="hari" id="hari" class="form-select">
                    @foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'] as $h)
                        <option value="{{ $h }}" {{ old('hari', $jadwal->hari ?? 'Senin') == $h ? 'selected' : '' }}>
                            {{ $h }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="jam_mulai" class="form-label" style="font-weight: 600; display: block; margin-bottom: 0.35rem;">Jam Mulai</label>
                <input type="time" name="jam_mulai" id="jam_mulai" class="form-control"
                    value="{{ old('jam_mulai', isset($jadwal->jam_mulai) ? substr($jadwal->jam_mulai, 0, 5) : '08:00') }}">
            </div>
            <div>
                <label for="jam_selesai" class="form-label" style="font-weight: 600; display: block; margin-bottom: 0.35rem;">Jam Selesai</label>
                <input type="time" name="jam_selesai" id="jam_selesai" class="form-control"
                    value="{{ old('jam_selesai', isset($jadwal->jam_selesai) ? substr($jadwal->jam_selesai, 0, 5) : '10:00') }}">
            </div>
            <div>
                <label for="ruangan" class="form-label" style="font-weight: 600; display: block; margin-bottom: 0.35rem;">Ruangan</label>
                <input type="text" name="ruangan" id="ruangan" class="form-control" placeholder="Contoh: R.TIF-101"
                    value="{{ old('ruangan', $jadwal->ruangan ?? '') }}">
            </div>
        </div>
<div class="d-flex gap-2">
            <button type="submit" class="btn btn-purple">Simpan Perubahan</button>
            <a href="{{ route('mata-kuliah.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection