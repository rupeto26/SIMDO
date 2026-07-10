# 07_PLACEHOLDER_ENGINE

# Purpose

Placeholder Engine adalah modul yang menerjemahkan placeholder di dalam template DOCX menjadi metadata yang dapat digunakan oleh Dynamic Form Engine dan Document Engine.

---

# Design Principles

- Placeholder adalah metadata, bukan teks biasa.
- Setiap placeholder harus memiliki konfigurasi.
- Placeholder bersifat reusable.
- Placeholder tidak bergantung pada jenis dokumen.

---

# Naming Convention

Gunakan format:

{{nama_placeholder}}

Contoh:
{{nomor_surat}}
{{nama_kasus}}
{{tanggal_mulai}}
{{tanggal_selesai}}
{{pegawai}}
{{kanwil}}
{{kantah}}

Gunakan snake_case.

---

# Placeholder Types

- Text
- Textarea
- Number
- Date
- Time
- Dropdown
- Checkbox
- Radio
- Formula
- Repeatable
- Image
- QRCode

---

# Metadata

Setiap placeholder minimal memiliki:

- Nama
- Label
- Deskripsi
- Tipe
- Required
- Repeatable
- Default Value
- Datasource
- Validation Rule
- Sort Order

---

# Datasource

Datasource dapat berasal dari:

- master_pegawai
- master_kanwil
- master_kantah
- master_provinsi
- master_kabupaten
- master_kecamatan
- master_kelurahan

Atau input manual apabila tidak memiliki master.

---

# Validation

Contoh:

nomor_surat
- Required

pegawai
- Required
- Repeatable

tanggal_mulai
- Required
- Date

tanggal_selesai
- Required
- Date
- Harus >= tanggal_mulai

---

# Placeholder Registry

Setiap placeholder hanya boleh didefinisikan satu kali pada satu versi template.

Nama placeholder harus unik.

---

# Business Rules

- Placeholder tanpa tipe tidak dapat digunakan.
- Placeholder wajib memiliki label.
- Placeholder repeatable hanya digunakan untuk data jamak.
- Perubahan placeholder pada template Published harus melalui versi baru.

---

# Acceptance Criteria

- Semua placeholder berhasil dipetakan menjadi metadata.
- Tidak ada placeholder duplikat.
- Dynamic Form dapat dibangun dari metadata placeholder.

# Claude Implementation Notes

Gunakan service:
- PlaceholderService
- PlaceholderValidationService
- PlaceholderDatasourceService
