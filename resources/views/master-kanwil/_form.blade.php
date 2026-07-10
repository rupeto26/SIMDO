@php $item = $kanwil ?? null; @endphp

<div class="mb-3">
    <label for="kode" class="form-label">Kode <span class="text-danger">*</span></label>
    <input type="text" class="form-control @error('kode') is-invalid @enderror" id="kode" name="kode" value="{{ old('kode', $item?->kode) }}" required>
    @error('kode')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="nama" class="form-label">Nama Kanwil <span class="text-danger">*</span></label>
    <input type="text" class="form-control @error('nama') is-invalid @enderror" id="nama" name="nama" value="{{ old('nama', $item?->nama) }}" required>
    @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="provinsi_id" class="form-label">Provinsi</label>
    <select class="form-select @error('provinsi_id') is-invalid @enderror" id="provinsi_id" name="provinsi_id">
        <option value="">- Pilih Provinsi -</option>
        @foreach ($provinsiList as $provinsi)
            <option value="{{ $provinsi->id }}" {{ (int) old('provinsi_id', $item?->provinsi_id) === $provinsi->id ? 'selected' : '' }}>
                {{ $provinsi->nama }}
            </option>
        @endforeach
    </select>
    @error('provinsi_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
