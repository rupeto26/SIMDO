# 07_PLACEHOLDER_ENGINE (Part 2)

# Purpose

Melengkapi spesifikasi Placeholder Engine agar mampu menangani data tunggal maupun data berulang.

---

# Repeat Block

Repeat Block digunakan ketika satu placeholder mewakili banyak data.

Contoh:
- Daftar Pegawai
- Daftar Lampiran
- Daftar Objek Tanah

Business Rules:
- Minimal 1 baris.
- Admin dapat menentukan jumlah minimum dan maksimum.
- Dynamic Form menyediakan tombol Tambah/Hapus Baris.

---

# Datasource Binding

Placeholder dapat dihubungkan ke master data.

Contoh:
{{pegawai}} -> master_pegawai
{{kanwil}} -> master_kanwil
{{kantah}} -> master_kantah

Binding disimpan sebagai metadata, bukan hardcode.

---

# Lookup

Lookup memungkinkan satu nilai mengisi field lain.

Contoh:
Cari NIP
↓
Nama otomatis
Jabatan otomatis
Unit Kerja otomatis

Lookup dilakukan melalui datasource.

---

# Conditional Placeholder

Placeholder dapat tampil berdasarkan kondisi.

Contoh:
Jika jenis_surat = "Penelitian"
maka tampilkan:
- lokasi_penelitian
- tanggal_mulai
- tanggal_selesai

Jika kondisi tidak terpenuhi, field disembunyikan.

---

# Validation Rules

Mendukung:
- Required
- Min Length
- Max Length
- Numeric
- Date
- Email
- Regex
- Unique
- Custom Rule

Repeatable juga dapat divalidasi per baris.

---

# Default Value

Placeholder dapat memiliki:
- Nilai tetap
- Nilai dari formula
- Nilai dari master data
- Nilai kosong

---

# Rendering Rules

Urutan:
1. Ambil metadata.
2. Bangun form.
3. Validasi input.
4. Jalankan formula.
5. Render placeholder.

---

# Acceptance Criteria

- Repeat Block bekerja tanpa hardcode.
- Lookup mengisi field otomatis.
- Conditional Placeholder berjalan sesuai aturan.
- Seluruh validasi dilakukan sebelum generate.

# Claude Implementation Notes

Service:
- RepeatBlockService
- LookupService
- PlaceholderRenderService
- PlaceholderConditionService
- PlaceholderValidationService
