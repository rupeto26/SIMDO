@php $item = $kantah ?? null; @endphp

<div class="mb-3">
    <label for="kanwil_id" class="form-label">Kanwil <span class="text-danger">*</span></label>
    <select class="form-select @error('kanwil_id') is-invalid @enderror" id="kanwil_id" name="kanwil_id" required>
        <option value="">- Pilih Kanwil -</option>
        @foreach ($kanwilList as $kanwil)
            <option value="{{ $kanwil->id }}" {{ (int) old('kanwil_id', $item?->kanwil_id) === $kanwil->id ? 'selected' : '' }}>
                {{ $kanwil->nama }}
            </option>
        @endforeach
    </select>
    @error('kanwil_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="kode" class="form-label">Kode <span class="text-danger">*</span></label>
    <input type="text" class="form-control @error('kode') is-invalid @enderror" id="kode" name="kode" value="{{ old('kode', $item?->kode) }}" required>
    @error('kode')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="nama" class="form-label">Nama Kantah <span class="text-danger">*</span></label>
    <input type="text" class="form-control @error('nama') is-invalid @enderror" id="nama" name="nama" value="{{ old('nama', $item?->nama) }}" required>
    @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
