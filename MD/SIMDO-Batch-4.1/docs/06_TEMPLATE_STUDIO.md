# 06_TEMPLATE_STUDIO

# Purpose

Template Studio adalah modul utama SIMDO yang mengelola seluruh template DOCX sebagai sumber pembuatan dokumen.

Aplikasi tidak mengenal jenis dokumen, hanya mengenal Template.

---

# Design Principles

- Template adalah sumber kebenaran (Source of Truth).
- Layout tidak dibuat ulang oleh aplikasi.
- Semua perubahan format dilakukan melalui template DOCX.
- Satu template dapat memiliki banyak versi.

---

# Lifecycle

Create
↓
Upload DOCX
↓
Draft
↓
Placeholder Mapping
↓
Validation
↓
Published
↓
Archived

Generator hanya menggunakan template dengan status Published.

---

# Metadata Template

Minimal menyimpan:

- Nama Template
- Kategori Dokumen
- Nomor Versi
- Deskripsi
- Status
- Tanggal Upload
- Uploaded By

---

# Upload Rules

File yang diterima:

- .docx

Tidak menerima:

- .doc
- .pdf
- .odt

Ukuran maksimum dapat dikonfigurasi.

---

# Versioning

Setiap perubahan menghasilkan Template Version baru.

Status versi:
- Draft
- Published
- Archived

Business Rules:
- Hanya satu versi Published.
- Draft dapat diedit.
- Archived tidak dapat digunakan untuk generate.

---

# Publish Rules

Sebelum Publish:

- Template valid.
- Seluruh placeholder telah dimapping.
- Tidak ada placeholder duplikat.
- Tidak ada placeholder kosong.

---

# Archive Rules

Template tidak boleh dihapus permanen.

Jika sudah tidak digunakan:

Published
↓
Archived

Riwayat generate tetap dapat mengakses versi lama.

---

# Business Rules

- Template tidak boleh diedit setelah Published.
- Perubahan harus membuat versi baru.
- Upload tidak otomatis Publish.
- Template wajib memiliki kategori.

---

# Acceptance Criteria

- Admin dapat mengelola template tanpa mengubah source code.
- Versioning berjalan konsisten.
- Riwayat versi tersimpan.
- Generator hanya menggunakan versi Published.
