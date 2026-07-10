# 02_PROJECT_SCOPE

# Purpose

Menjelaskan ruang lingkup implementasi SIMDO versi 1.0 sehingga seluruh pengembangan memiliki batas yang jelas.

---

# Functional Scope

## Authentication

- Login
- Logout
- Session Management

## Dashboard

- Statistik dokumen
- Statistik template
- Statistik pengguna
- Aktivitas terbaru

## Master Data

- Pegawai
- Kanwil
- Kantah
- Provinsi
- Kabupaten/Kota
- Kecamatan
- Kelurahan

Semua master harus mendukung:
- CRUD
- Pencarian
- Pagination
- Soft Delete
- Restore

---

## Template Studio

Harus mendukung:

- Upload DOCX
- Edit metadata template
- Publish
- Archive
- Versioning
- Placeholder Mapping
- Preview template

---

## Placeholder Engine

Jenis placeholder minimal:

- Text
- Textarea
- Number
- Date
- Dropdown
- Repeatable
- Formula

Placeholder dapat mengambil datasource dari master data.

---

## Dynamic Form Engine

Form dibangun otomatis berdasarkan metadata template.

Tidak boleh ada form yang dibuat manual untuk setiap jenis dokumen.

---

## Document Engine

Harus mampu:

- Membaca template DOCX
- Mengganti placeholder
- Menghasilkan DOCX
- Menyimpan histori

---

## PDF Engine

Mengubah hasil DOCX menjadi PDF tanpa mengubah isi dokumen.

---

## History

Simpan:

- Template
- User
- Tanggal
- Nomor Dokumen
- File DOCX
- File PDF

---

# Non Functional Scope

## Performance

- Respon CRUD < 2 detik
- Generate dokumen normal < 5 detik

## Security

- Authentication
- Authorization
- CSRF Protection
- Validation seluruh input

## Maintainability

- Clean Architecture
- Modular
- Reusable

## Compatibility

- Chrome
- Edge

---

# User Roles

## Administrator

Mengelola seluruh sistem.

## Operator

Menghasilkan dokumen menggunakan template.

Role lain belum termasuk versi 1.0.

---

# Project Limitation

Versi pertama belum mencakup:

- AI Document Analysis
- OCR
- Digital Signature
- Workflow Approval
- Integrasi e-Office
- REST API Publik

---

# Future Scope

- Multi Instansi
- Multi Tenant
- QR Code
- Barcode
- Approval Workflow
- Audit Trail Lengkap
- API Integration
- AI Assisted Placeholder Detection

---

# Acceptance Criteria

1. Penambahan template tidak memerlukan perubahan source code.
2. Semua jenis dokumen menggunakan engine yang sama.
3. Seluruh input berasal dari metadata template.
4. Master data dapat digunakan ulang.
5. Output DOCX identik dengan template.
