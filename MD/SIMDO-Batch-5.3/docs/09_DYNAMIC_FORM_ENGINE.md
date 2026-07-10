# 09_DYNAMIC_FORM_ENGINE

# Purpose

Dynamic Form Engine bertugas membangun antarmuka input secara otomatis berdasarkan metadata Placeholder yang berasal dari Template Studio.

Tidak ada form yang dibuat secara hardcode untuk setiap jenis dokumen.

---

# Design Principles

- Metadata Driven
- Component Based
- Reusable
- Stateless
- Tidak mengetahui jenis dokumen

---

# Workflow

1. Operator memilih Template.
2. Sistem mengambil Template Version Published.
3. Metadata Placeholder dimuat.
4. Dynamic Form membangun komponen Bootstrap.
5. Operator mengisi data.
6. Validasi dilakukan.
7. Payload dikirim ke Document Engine.

---

# Component Mapping

| Placeholder Type | Bootstrap Component |
|------------------|---------------------|
| Text | Input Text |
| Textarea | Textarea |
| Number | Number Input |
| Date | Date Picker |
| Time | Time Picker |
| Dropdown | Select |
| Checkbox | Checkbox |
| Radio | Radio Button |
| Repeatable | Dynamic Table |
| Image | File Upload |

---

# Repeatable Component

Digunakan untuk data jamak seperti:

- Pegawai
- Lampiran
- Objek Tanah

Fitur:
- Tambah Baris
- Hapus Baris
- Validasi per baris
- Urutan dapat diubah

---

# Lookup

Contoh:

Input NIP
↓

Cari Master Pegawai
↓

Isi otomatis:
- Nama
- Jabatan
- Unit Kerja

Lookup dijalankan melalui AJAX.

---

# Dynamic Validation

Validation dibaca dari metadata.

Contoh:
- Required
- Date
- Numeric
- Max Length
- Min Length
- Regex

Tidak boleh ada validation hardcode.

---

# UI Rules

- Bootstrap 5
- Responsive
- Label konsisten
- Error Message di bawah field
- Required diberi tanda (*)

---

# Submission

Setelah valid:

Dynamic Form menghasilkan Payload JSON yang berisi seluruh placeholder beserta nilainya.

Document Engine hanya menerima payload ini.

---

# Acceptance Criteria

- Form otomatis berubah sesuai Template.
- Repeatable berjalan.
- Lookup otomatis.
- Validation berasal dari metadata.
- Tidak ada perubahan source code ketika Template baru ditambahkan.

# Claude Implementation Notes

Gunakan service:

- DynamicFormService
- ComponentFactory
- ValidationResolver
- LookupService
- PayloadBuilder
