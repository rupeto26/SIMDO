# 04_DATABASE

# Purpose

Dokumen ini mendefinisikan rancangan database SIMDO sebagai implementasi fisik dari Entity yang telah didefinisikan pada Architecture.

---

# Design Principles

- Database mengikuti Third Normal Form (3NF).
- Gunakan foreign key pada seluruh relasi.
- Hindari duplikasi data.
- Gunakan soft delete untuk master data yang memungkinkan diarsipkan.
- Semua tabel menggunakan kolom created_at dan updated_at.

---

# Naming Convention

## Table
snake_case

Contoh:
master_pegawai
master_kanwil
template_versions

## Primary Key

id (BIGINT UNSIGNED)

## Foreign Key

<nama_tabel>_id

Contoh:
template_id
pegawai_id
kanwil_id

---

# Core Tables

## master_pegawai

Purpose:
Menyimpan data pegawai.

Kolom:
- id
- nip (unique)
- nama
- jabatan
- status
- created_at
- updated_at
- deleted_at

Index:
- nip
- nama

---

## master_kanwil

Kolom:
- id
- kode
- nama

Index:
- kode

---

## master_kantah

Kolom:
- id
- kanwil_id
- kode
- nama

FK:
kanwil_id -> master_kanwil.id

---

## master_provinsi
- id
- kode
- nama

## master_kabupaten
- id
- provinsi_id
- kode
- nama

## master_kecamatan
- id
- kabupaten_id
- kode
- nama

## master_kelurahan
- id
- kecamatan_id
- kode
- nama

---

## templates

Kolom:
- id
- nama
- kategori
- deskripsi
- status

Status:
Draft
Published
Archived

---

## template_versions

Kolom:
- id
- template_id
- versi
- file_docx
- status_publish

Rule:
Hanya satu versi Published untuk setiap template.

---

## template_placeholders

Kolom:
- id
- template_version_id
- nama
- tipe
- datasource
- required
- repeatable

---

## template_formulas

Kolom:
- id
- placeholder_id
- formula
- parameter

---

## generated_documents

Kolom:
- id
- template_version_id
- nomor_dokumen
- file_docx
- file_pdf
- generated_by
- generated_at

---

## generated_document_details

Kolom:
- id
- generated_document_id
- placeholder
- value

Purpose:
Menyimpan seluruh nilai placeholder sehingga dokumen dapat diregenerasi.

---

# Relationship

master_kanwil
  └── master_kantah

master_provinsi
  └── master_kabupaten
        └── master_kecamatan
              └── master_kelurahan

templates
  └── template_versions
        └── template_placeholders
              └── template_formulas

template_versions
  └── generated_documents
        └── generated_document_details

---

# Database Rules

- Tidak boleh menyimpan data yang dapat dihitung ulang.
- Gunakan transaksi untuk proses generate dokumen.
- Seluruh foreign key wajib tervalidasi.
- Jangan melakukan hard delete terhadap master data.

---

# Acceptance Criteria

- Struktur mendukung penambahan jenis dokumen tanpa perubahan tabel.
- Seluruh master data dapat digunakan ulang.
- Template memiliki versioning.
- Riwayat generate dapat ditelusuri.
