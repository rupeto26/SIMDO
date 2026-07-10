# 12_PDF_ENGINE

# Purpose

PDF Engine bertanggung jawab mengubah DOCX hasil Word Engine menjadi PDF tanpa mengubah isi maupun tata letak dokumen.

---

# Design Principles

- DOCX adalah sumber utama.
- PDF dibuat setelah DOCX berhasil.
- Tidak mengubah isi dokumen.
- Hasil deterministik.

---

# Workflow

1. Terima DOCX dari Word Engine
2. Validasi file
3. Konversi DOCX menjadi PDF
4. Simpan PDF
5. Perbarui History
6. Kembalikan lokasi file

---

# Input

- Generated DOCX
- Metadata Dokumen

# Output

- Generated PDF

---

# Conversion Rules

- Margin mengikuti DOCX
- Font mengikuti DOCX
- Header/Footer dipertahankan
- Nomor halaman dipertahankan
- Tabel tidak berubah

---

# File Naming

Format:

<nomor_dokumen>.docx
<nomor_dokumen>.pdf

Jika nomor belum tersedia gunakan UUID.

---

# Storage

storage/app/generated/
├── docx/
└── pdf/

---

# History Integration

History menyimpan:
- Path DOCX
- Path PDF
- Waktu Generate
- User
- Template Version

---

# Error Handling

- DOCX tidak ditemukan
- Konversi gagal
- Penyimpanan gagal

Seluruh error dicatat ke log.

---

# Performance

- Jangan konversi ulang jika PDF sudah ada dan DOCX tidak berubah.
- Siapkan implementasi queue untuk versi berikutnya.

---

# Acceptance Criteria

- PDF identik secara visual dengan DOCX.
- File tersimpan dengan aman.
- Riwayat terbarui setelah konversi berhasil.

# Claude Implementation Notes

Gunakan service:
- PdfEngineService
- PdfConverterService
- PdfStorageService
- DocumentHistoryService
