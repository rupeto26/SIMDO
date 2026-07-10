# 08_DOCUMENT_ENGINE (Part 2)

# Purpose

Menjelaskan alur internal Document Engine setelah menerima data dari Dynamic Form hingga menghasilkan payload siap diproses Word Engine.

---

# Metadata Processing

Document Engine memuat metadata dari database berdasarkan Template Version.

Metadata meliputi:
- Placeholder
- Datasource
- Formula
- Repeat Block
- Validation Rule
- Rendering Order

Metadata tidak dibaca ulang dari file DOCX.

---

# Rendering Pipeline

1. Load Template Version
2. Load Metadata
3. Validasi Input
4. Resolve Datasource
5. Jalankan Formula
6. Bangun Rendering Model
7. Kirim ke Word Engine
8. Simpan History
9. Teruskan ke PDF Engine

---

# Rendering Model

Rendering Model adalah representasi data yang akan menggantikan placeholder.

Contoh:

nomor_surat -> string
pegawai -> array
tanggal_mulai -> date
kanwil -> object

Word Engine hanya membaca Rendering Model.

---

# Transaction Flow

Seluruh proses generate menggunakan database transaction.

BEGIN
↓
Validasi
↓
Generate DOCX
↓
Simpan History
↓
Generate PDF
↓
COMMIT

Jika salah satu gagal:
ROLLBACK

---

# Queue Readiness

Versi 1.0 berjalan secara sinkron.

Arsitektur harus siap dipindahkan ke Queue Laravel tanpa mengubah business logic.

Service tidak boleh bergantung pada Request HTTP.

---

# Document Lifecycle

Requested
↓
Validated
↓
Rendering
↓
DOCX Generated
↓
PDF Generated
↓
Stored
↓
Completed

Status gagal:
Failed

---

# Logging

Catat:
- Template Version
- User
- Durasi Generate
- Error
- Waktu

---

# Retry Policy

Generate dapat diulang apabila:
- DOCX gagal dibuat
- PDF gagal dibuat

Tidak mengulang validasi jika input tidak berubah.

---

# Performance Rules

- Metadata dibaca sekali.
- Hindari query berulang.
- Gunakan eager loading.
- Pisahkan proses berat ke service.

---

# Acceptance Criteria

- Pipeline deterministik.
- Rollback berjalan saat gagal.
- History konsisten.
- Siap diubah menjadi Queue Process.

# Claude Implementation Notes

Service tambahan:
- RenderingPipelineService
- RenderingModelFactory
- TransactionService
- GenerateDocumentAction
- DocumentLoggerService
