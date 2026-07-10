# 17_SECURITY

# Purpose

Menetapkan standar keamanan aplikasi SIMDO agar seluruh modul memiliki mekanisme keamanan yang konsisten.

---

# Authentication

Versi 1.0 menggunakan autentikasi berbasis Laravel Authentication.

Fitur:
- Login
- Logout
- Session Timeout
- Remember Login (opsional)

Password wajib disimpan menggunakan hashing bawaan Laravel.

---

# Authorization

Hak akses menggunakan Role Based Access Control (RBAC).

Role awal:

## Administrator
Hak akses penuh terhadap seluruh modul.

## Operator
- Membuat dokumen
- Melihat riwayat dokumen
- Tidak dapat mengubah master data
- Tidak dapat mengubah template

---

# Permission Matrix

Administrator:
- CRUD Master Data
- CRUD Template
- Publish Template
- Generate Dokumen
- Kelola User

Operator:
- Generate Dokumen
- Lihat Riwayat
- Download DOCX/PDF

---

# Session Security

- Session otomatis berakhir jika tidak aktif.
- Logout menghapus session aktif.
- CSRF wajib aktif pada seluruh form.

---

# File Security

Template DOCX disimpan di storage/app/templates.

Hasil generate disimpan di storage/app/generated.

File tidak boleh diakses langsung melalui URL publik.

Download harus melalui controller yang melakukan pengecekan hak akses.

---

# Validation

- Semua request menggunakan FormRequest.
- Validasi server-side wajib.
- Jangan percaya data dari browser.

---

# Audit Log

Catat aktivitas berikut:

- Login
- Logout
- Upload Template
- Publish Template
- Generate Dokumen
- Hapus Master Data
- Restore Master Data

Data audit minimal:
- User
- Waktu
- Modul
- Aksi
- IP Address

---

# Security Rules

- Tidak ada query mentah tanpa parameter binding.
- Gunakan Eloquent atau Query Builder.
- Hindari hardcoded credential.
- File .env tidak boleh diakses publik.

---

# Acceptance Criteria

- Pengguna tanpa hak akses tidak dapat membuka modul.
- Seluruh aksi penting tercatat.
- Seluruh upload tervalidasi.
- Seluruh download memerlukan autentikasi.
