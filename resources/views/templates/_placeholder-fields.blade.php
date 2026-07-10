@php $item = $placeholder ?? null; @endphp

<div class="mb-3">
    <label class="form-label">Nama Placeholder <span class="text-danger">*</span></label>
    <input type="text" name="nama" class="form-control" value="{{ old('nama', $item?->nama) }}" placeholder="nomor_surat" required>
    <div class="form-text">snake_case, sesuai penulisan {{ '{'.'{'.'nama_placeholder'.'}'.'}' }} pada template.</div>
</div>

<div class="mb-3">
    <label class="form-label">Label Form <span class="text-danger">*</span></label>
    <input type="text" name="label" class="form-control" value="{{ old('label', $item?->label) }}" placeholder="Nomor Surat" required>
</div>

<div class="mb-3">
    <label class="form-label">Deskripsi</label>
    <input type="text" name="deskripsi" class="form-control" value="{{ old('deskripsi', $item?->deskripsi) }}">
</div>

<div class="mb-3">
    <label class="form-label">Tipe <span class="text-danger">*</span></label>
    <select name="tipe" class="form-select" required>
        @foreach (['text' => 'Text', 'textarea' => 'Textarea', 'number' => 'Number', 'date' => 'Date', 'dropdown' => 'Dropdown', 'repeatable' => 'Repeatable', 'formula' => 'Formula', 'image' => 'Image'] as $value => $label)
            <option value="{{ $value }}" {{ old('tipe', $item?->tipe?->value) === $value ? 'selected' : '' }}>{{ $label }}</option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label class="form-label">Datasource</label>
    <select name="datasource" class="form-select">
        <option value="">- Input Manual -</option>
        @foreach (['master_pegawai' => 'Master Pegawai', 'master_kanwil' => 'Master Kanwil', 'master_kantah' => 'Master Kantah', 'master_provinsi' => 'Master Provinsi', 'master_kabupaten' => 'Master Kabupaten', 'master_kecamatan' => 'Master Kecamatan', 'master_kelurahan' => 'Master Kelurahan'] as $value => $label)
            <option value="{{ $value }}" {{ old('datasource', $item?->datasource) === $value ? 'selected' : '' }}>{{ $label }}</option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label class="form-label">Nilai Default</label>
    <input type="text" name="default_value" class="form-control" value="{{ old('default_value', $item?->default_value) }}">
</div>

<div class="mb-3">
    <label class="form-label">Formula</label>
    <input type="text" name="formula" class="form-control" value="{{ old('formula', $item?->formula?->formula) }}" placeholder="mis. TERBILANG(jumlah)">
    <div class="form-text">Kosongkan jika tidak menggunakan formula. Fungsi tersedia: DATEDIFF, TERBILANG, CONCAT, TODAY, LOOKUP, IF, INDOTANGGAL, LAMAHARI, FORMATNIP.</div>
</div>

<div class="form-check mb-2">
    <input type="hidden" name="required" value="0">
    <input type="checkbox" class="form-check-input" name="required" value="1" id="required-{{ $item?->id ?? 'new' }}" {{ old('required', $item?->required) ? 'checked' : '' }}>
    <label class="form-check-label" for="required-{{ $item?->id ?? 'new' }}">Wajib diisi</label>
</div>

<div class="form-check mb-2">
    <input type="hidden" name="repeatable" value="0">
    <input type="checkbox" class="form-check-input" name="repeatable" value="1" id="repeatable-{{ $item?->id ?? 'new' }}" {{ old('repeatable', $item?->repeatable) ? 'checked' : '' }}>
    <label class="form-check-label" for="repeatable-{{ $item?->id ?? 'new' }}">Repeatable (data berulang)</label>
</div>

<div class="form-check mb-2">
    <input type="hidden" name="readonly" value="0">
    <input type="checkbox" class="form-check-input" name="readonly" value="1" id="readonly-{{ $item?->id ?? 'new' }}" {{ old('readonly', $item?->readonly) ? 'checked' : '' }}>
    <label class="form-check-label" for="readonly-{{ $item?->id ?? 'new' }}">Hanya tampilan (read-only)</label>
    <div class="form-text">Nilai tetap terisi &amp; ikut dikirim, tapi operator tidak bisa mengetik manual -- cocok untuk field yang diisi otomatis dari field lookup lain (mis. NIP/Jabatan yang mengikuti pilihan Nama Pegawai).</div>
</div>

<div class="mb-3">
    <label class="form-label">Grup Repeat (opsional)</label>
    <input type="text" name="repeat_group" class="form-control" value="{{ old('repeat_group', $item?->repeat_group) }}" placeholder="pegawai">
    <div class="form-text">Isi jika field ini adalah salah satu kolom dari tabel berulang (mis. semua field bernama grup "pegawai" akan ditampilkan sebagai satu baris yang bisa ditambah/dihapus, lalu di-render sebagai baris tabel Word yang diklon per entri). Nama placeholder harus dibungkus penanda <code>{{ '{'.'{'.'pegawai'.'}'.'}' }}</code> ... <code>{{ '{'.'{'.'/pegawai'.'}'.'}' }}</code> pada template DOCX.</div>
</div>

<div class="mb-3">
    <label class="form-label">Cascade dari Placeholder (opsional)</label>
    <input type="text" name="cascade_parent" class="form-control" value="{{ old('cascade_parent', $item?->cascade_parent) }}" placeholder="mis. uraian_tugas_provinsi">
    <div class="form-text">Khusus dropdown wilayah berjenjang (mis. Kabupaten mengikuti Provinsi, Kecamatan mengikuti Kabupaten, Kelurahan mengikuti Kecamatan). Isi dengan nama placeholder induk; dropdown ini akan kosong &amp; terkunci sampai induknya dipilih, lalu terisi otomatis via AJAX sesuai datasource.</div>
</div>
