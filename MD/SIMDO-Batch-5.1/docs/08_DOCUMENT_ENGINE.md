# 08_DOCUMENT_ENGINE

# Purpose

Document Engine merupakan inti (core) dari SIMDO yang bertanggung jawab menghasilkan dokumen berdasarkan template yang telah dipublikasikan.

Document Engine tidak mengetahui jenis dokumen.
Document Engine hanya mengetahui Template, Placeholder, Metadata, dan Data Input.

---

# Design Principles

- Template Driven
- Metadata Driven
- Stateless
- Reusable
- Tidak membuat layout dokumen

---

# Responsibility

Document Engine bertugas:

- Membaca Template Version Published
- Membaca Metadata Placeholder
- Mengambil nilai dari Dynamic Form
- Menjalankan Formula
- Mengirim data ke Word Engine
- Menyimpan histori generate

---

# Input

Document Engine menerima:

- Template Version ID
- Placeholder Metadata
- Nilai Placeholder
- User Login

Document Engine tidak menerima request HTTP secara langsung.

---

# Output

- Generated DOCX
- Metadata Generate
- History Record

PDF dibuat oleh PDF Engine setelah DOCX selesai.

---

# Workflow

Operator memilih Template
↓

Dynamic Form selesai diisi
↓

Document Engine menerima payload
↓

Validasi Metadata
↓

Validasi Placeholder
↓

Jalankan Formula
↓

Bangun Data Rendering
↓

Kirim ke Word Engine
↓

Simpan Riwayat

---

# Parser DOCX

Parser bertugas:

- Membuka template DOCX
- Membaca placeholder
- Memastikan struktur template valid

Parser tidak melakukan generate.

---

# Metadata Extraction

Metadata yang diambil:

- Template ID
- Version ID
- Daftar Placeholder
- Repeat Block
- Formula
- Datasource

Metadata disimpan pada database saat template dipublish.

Document Engine membaca metadata dari database, bukan dari file DOCX setiap kali generate.

---

# Validation

Sebelum generate:

- Template harus Published
- Placeholder lengkap
- Formula valid
- Datasource tersedia
- Input memenuhi validation rule

Jika salah satu gagal maka proses dihentikan.

---

# Error Handling

Kemungkinan error:

- Template tidak ditemukan
- Template belum Published
- Placeholder hilang
- Formula gagal
- Datasource kosong

Seluruh error harus menghasilkan pesan yang jelas kepada pengguna.

---

# Business Rules

- Satu proses generate hanya menggunakan satu Template Version.
- Template Published tidak boleh berubah saat proses berjalan.
- Generate harus menggunakan database transaction.
- History hanya disimpan apabila generate berhasil.

---

# Acceptance Criteria

- Document Engine dapat digunakan oleh semua jenis dokumen.
- Tidak ada hardcode nama surat.
- Semua proses melalui metadata.
- Output siap diteruskan ke Word Engine.

# Claude Implementation Notes

Gunakan service terpisah:

- DocumentEngineService
- DocumentParserService
- MetadataService
- DocumentValidationService
- DocumentHistoryService
