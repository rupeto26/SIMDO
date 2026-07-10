# 06_TEMPLATE_STUDIO (Part 2)

# Purpose

Mendefinisikan alur operasional Template Studio mulai dari upload template hingga siap digunakan oleh Document Engine.

---

# Workflow

1. Administrator membuat Template baru.
2. Mengisi metadata template.
3. Mengunggah file DOCX.
4. Sistem menyimpan sebagai Draft.
5. Administrator melakukan Placeholder Mapping.
6. Sistem melakukan validasi.
7. Administrator melakukan Preview.
8. Template dipublish.
9. Template siap digunakan.

---

# Upload Process

Input:
- Nama Template
- Kategori
- Deskripsi
- File DOCX

Output:
- Template Draft
- Template Version 1

Validasi:
- Ekstensi .docx
- File tidak rusak
- Nama template unik pada kategori yang sama

---

# Placeholder Mapping

Administrator menentukan:

- Nama Placeholder
- Label Form
- Tipe Input
- Datasource
- Required
- Repeatable
- Default Value

Belum boleh publish apabila masih ada placeholder yang belum dimapping.

---

# Preview

Preview menampilkan:
- Metadata Template
- Daftar Placeholder
- Status Mapping
- Ringkasan Validation

Tidak mengubah isi template.

---

# Publish Process

Syarat:
- Template valid
- Mapping selesai
- Tidak ada placeholder duplikat
- Minimal satu versi tersedia

Saat publish:
- Status Draft menjadi Published
- Versi Published sebelumnya menjadi Archived

---

# Edit Process

Template Published tidak dapat diedit.

Administrator harus:

Published
↓
Create New Version
↓
Edit Draft
↓
Publish

---

# Archive Process

Template hanya dapat diarsipkan jika:
- Tidak menjadi versi aktif
- Tidak sedang digunakan proses generate

---

# Error Handling

Sistem harus menolak:
- File DOCX rusak
- Placeholder duplikat
- Placeholder tanpa tipe
- Publish tanpa mapping selesai

---

# Acceptance Criteria

- Workflow mengikuti lifecycle.
- Hanya satu versi Published.
- Riwayat versi tetap tersedia.
- Semua perubahan melalui versioning.
- Tidak ada perubahan langsung pada template Published.

# Claude Implementation Notes

Gunakan Service terpisah:
- TemplateService
- TemplateVersionService
- TemplatePublishService
- TemplateValidationService
- TemplatePreviewService
