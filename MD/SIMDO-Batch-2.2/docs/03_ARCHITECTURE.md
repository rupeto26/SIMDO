# 03_ARCHITECTURE (Part 2)

# Purpose

Mendefinisikan seluruh entity utama yang akan digunakan oleh SIMDO sebelum merancang database fisik.

---

# Design Principle

Entity mewakili konsep bisnis, bukan tabel database.

Database hanyalah implementasi dari entity.

---

# Core Entities

## Pegawai

Purpose:
Merepresentasikan ASN yang dapat ditugaskan dalam dokumen.

Attribute:
- NIP
- Nama
- Jabatan
- Status

Relationship:
Digunakan oleh Generated Document melalui Document Member.

---

## Template

Purpose:
Blueprint sebuah dokumen.

Memiliki:
- Nama
- Jenis
- Status
- Versi aktif

Relationship:
Template memiliki banyak Placeholder.

---

## Template Version

Purpose:
Menyimpan riwayat perubahan template.

Status:
- Draft
- Published
- Archived

Hanya satu versi Published.

---

## Placeholder

Purpose:
Representasi metadata pada template.

Jenis:

- Text
- Textarea
- Number
- Date
- Dropdown
- Repeatable
- Formula

Relationship:
Placeholder dapat memiliki Formula dan Datasource.

---

## Formula

Purpose:
Menghasilkan nilai otomatis.

Contoh:
- DATEDIFF
- TERBILANG
- CONCAT

---

## Generated Document

Purpose:
Representasi dokumen yang telah dibuat.

Menyimpan:
- Template
- Nomor Dokumen
- DOCX
- PDF
- Status

---

## Generated Document Detail

Purpose:
Menyimpan seluruh nilai placeholder yang digunakan ketika dokumen dibuat.

Keuntungan:
Dokumen dapat diregenerasi tanpa mengisi ulang form.

---

## Wilayah

Hierarchy:

Provinsi
↓
Kabupaten/Kota
↓
Kecamatan
↓
Kelurahan

---

## Kanwil

Mewakili Kantor Wilayah.

---

## Kantah

Berelasi dengan Kanwil.

---

# Dependency

Template
↓
Template Version
↓
Placeholder
↓
Formula
↓
Dynamic Form
↓
Generated Document
↓
Word Engine
↓
PDF Engine

---

# Entity Lifecycle

Template

Create
↓
Draft
↓
Mapping
↓
Validation
↓
Published
↓
Archived

Generated Document

Created
↓
Generated DOCX
↓
Generated PDF
↓
Stored History

---

# Business Rules

- Entity tidak mengetahui UI.
- Entity tidak mengetahui Controller.
- Entity tidak mengetahui Database Engine.
- Entity hanya merepresentasikan domain bisnis.

---

# Acceptance Criteria

- Seluruh entity memiliki tanggung jawab tunggal.
- Tidak ada entity yang saling tumpang tindih.
- Relasi entity mendukung penambahan jenis dokumen baru tanpa perubahan arsitektur.
