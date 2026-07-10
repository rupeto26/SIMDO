# 01_PROJECT_VISION (Part 2)

# Purpose

Menjelaskan tujuan bisnis, ruang lingkup, stakeholder, indikator keberhasilan, dan alur bisnis SIMDO.

---

# Business Goals

SIMDO dibangun untuk mengubah proses pembuatan dokumen dari **code-driven** menjadi **template-driven**.

Target utama:

- Penambahan jenis dokumen tidak memerlukan perubahan source code.
- Administrator dapat menambahkan template baru secara mandiri.
- Dokumen Word dan PDF memiliki format identik dengan template resmi.
- Seluruh data menggunakan master data sehingga tidak terjadi duplikasi.

---

# Stakeholder

## Administrator
Mengelola seluruh master data, template, placeholder, dan konfigurasi.

## Operator
Membuat dokumen berdasarkan template yang tersedia.

## Pimpinan
Menerima dokumen hasil generate.

## Tim Pengembang
Mengembangkan engine aplikasi tanpa membuat halaman baru untuk setiap jenis dokumen.

---

# In Scope

Versi 1.0 meliputi:

- Login Admin
- Dashboard
- Master Pegawai
- Master Kanwil
- Master Kantah
- Master Wilayah
- Template Studio
- Placeholder Engine
- Dynamic Form Engine
- Formula Engine
- Generator DOCX
- Generator PDF
- Riwayat Dokumen

---

# Out of Scope

Belum termasuk:

- Digital Signature
- OCR
- AI Document Classification
- Integrasi e-Office
- Integrasi SSO
- Workflow Persetujuan

---

# Success Criteria

Aplikasi dianggap berhasil apabila:

1. Jenis dokumen baru dapat dibuat hanya dengan menambah template.
2. Tidak ada perubahan kode ketika menambah template baru.
3. Seluruh placeholder dapat dirender otomatis.
4. Output DOCX identik dengan template.
5. PDF berasal dari DOCX yang telah selesai digenerate.

---

# Business Flow

1. Administrator mengunggah template DOCX.
2. Administrator melakukan mapping placeholder.
3. Template dipublikasikan.
4. Operator memilih template.
5. Dynamic Form dibangun otomatis.
6. Operator mengisi data.
7. Document Engine menghasilkan DOCX.
8. Sistem mengubah DOCX menjadi PDF.
9. Riwayat dokumen disimpan.

---

# Design Principles

- Template First
- Metadata Driven
- Reusable Components
- Modular
- Maintainable
- Extensible

---

# Acceptance Criteria

- Tidak ada hardcode jenis surat.
- Semua template dapat menggunakan engine yang sama.
- Master data dapat digunakan ulang oleh semua template.
- Placeholder menjadi sumber pembentukan form.
