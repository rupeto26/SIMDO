@php $item = $pegawai ?? null; @endphp

<div class="mb-3">
    <label for="nip" class="form-label">NIP <span class="text-danger">*</span></label>
    <input type="text" class="form-control @error('nip') is-invalid @enderror" id="nip" name="nip" value="{{ old('nip', $item?->nip) }}" required>
    @error('nip')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="nama" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
    <input type="text" class="form-control @error('nama') is-invalid @enderror" id="nama" name="nama" value="{{ old('nama', $item?->nama) }}" required>
    @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="jabatan" class="form-label">Jabatan</label>
    <input type="text" class="form-control @error('jabatan') is-invalid @enderror" id="jabatan" name="jabatan" value="{{ old('jabatan', $item?->jabatan) }}">
    @error('jabatan')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="unit_kerja" class="form-label">Unit Kerja</label>
    <input type="text" class="form-control @error('unit_kerja') is-invalid @enderror" id="unit_kerja" name="unit_kerja" value="{{ old('unit_kerja', $item?->unit_kerja) }}">
    @error('unit_kerja')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="form-check mb-3">
    <input type="hidden" name="status_aktif" value="0">
    <input type="checkbox" class="form-check-input" id="status_aktif" name="status_aktif" value="1" {{ old('status_aktif', $item?->status_aktif ?? true) ? 'checked' : '' }}>
    <label class="form-check-label" for="status_aktif">Aktif</label>
</div>
