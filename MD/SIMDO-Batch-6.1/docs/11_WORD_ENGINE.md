# 11_WORD_ENGINE

# Purpose

Word Engine bertanggung jawab menghasilkan file DOCX akhir berdasarkan Template Version yang telah diproses oleh Document Engine.

Word Engine tidak melakukan validasi bisnis dan tidak mengambil data dari database.

---

# Design Principles

- Template First
- Preserve Formatting
- Deterministic Output
- Stateless
- Reusable

---

# Input

- Template DOCX
- Rendering Model
- Metadata Placeholder

---

# Output

- Generated DOCX

---

# Workflow

1. Buka Template DOCX
2. Muat Rendering Model
3. Ganti seluruh placeholder
4. Render Repeat Block
5. Render Image (jika ada)
6. Simpan DOCX
7. Kirim ke PDF Engine

---

# Rendering Rules

Word Engine hanya mengganti placeholder.

Tidak boleh:
- Mengubah margin
- Mengubah font
- Mengubah ukuran huruf
- Mengubah spacing
- Mengubah page break
- Mengubah header/footer

---

# Placeholder Rendering

Placeholder tunggal:
{{nomor_surat}}

Placeholder repeat:
{{pegawai}}

Placeholder image:
{{ttd_kepala}}

---

# Repeat Block

Digunakan untuk:
- Daftar Pegawai
- Lampiran
- Daftar Objek

Engine harus menambah atau mengurangi baris sesuai jumlah data.

---

# Table Handling

- Pertahankan merge cell
- Pertahankan border
- Pertahankan alignment
- Pertahankan style tabel

---

# Header & Footer

Placeholder di Header dan Footer harus ikut dirender.

---

# Image Rendering

Mendukung:
- Logo
- Tanda Tangan
- QR Code

Ukuran mengikuti template.

---

# Error Handling

- Template rusak
- Placeholder tidak ditemukan
- Gagal menyimpan DOCX

Seluruh error harus dicatat ke log.

---

# Acceptance Criteria

- Hasil DOCX identik dengan template.
- Seluruh placeholder terganti.
- Repeat Block berjalan.
- Header/Footer ikut dirender.

# Claude Implementation Notes

Service:
- WordEngineService
- PlaceholderRenderer
- RepeatBlockRenderer
- ImageRenderer
- DocxWriter
