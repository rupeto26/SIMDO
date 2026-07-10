# 05_MASTER_DATA

# Purpose

Master Data menjadi sumber referensi tunggal (Single Source of Truth) bagi seluruh Document Engine.

---

# Design Principles

- Tidak boleh ada input bebas apabila data berasal dari master.
- Semua master mendukung CRUD, pencarian, pagination, soft delete, dan restore.
- Seluruh dropdown pada Dynamic Form mengambil data dari master.

---

# MASTER PEGAWAI

## Tujuan
Menyimpan data pegawai yang dapat dipilih sebagai petugas pada dokumen.

## Atribut Minimum
- NIP (unik)
- Nama Lengkap
- Jabatan
- Unit Kerja
- Status Aktif

## Business Rules
- Pencarian berdasarkan NIP dan Nama.
- NIP tidak boleh duplikat.
- Pegawai nonaktif tidak tampil pada dropdown default.
- Dokumen lama tetap menyimpan referensi pegawai walaupun pegawai dinonaktifkan.

---

# MASTER KANWIL

## Tujuan
Menyimpan daftar Kantor Wilayah.

## Atribut
- Kode
- Nama Kanwil
- Provinsi

## Business Rules
- Kode unik.
- Digunakan sebagai datasource placeholder {{kanwil}}.

---

# MASTER KANTAH

## Tujuan
Menyimpan daftar Kantor Pertanahan.

## Relasi
Setiap Kantah wajib memiliki satu Kanwil.

## Business Rules
- Filter berdasarkan Kanwil.
- Digunakan sebagai datasource placeholder {{kantah}}.

---

# Validation

- Seluruh master menggunakan Form Request.
- Validasi unik untuk kode dan NIP.
- Soft delete digunakan agar histori dokumen tetap valid.

---

# Acceptance Criteria

- Seluruh master dapat digunakan ulang oleh semua template.
- Tidak ada hardcode daftar pegawai, kanwil, atau kantah.
- Dynamic Form dapat mengambil data melalui datasource master.
