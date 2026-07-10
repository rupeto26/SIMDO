# 20_CLAUDE

# Purpose

Dokumen ini berisi aturan implementasi yang WAJIB diikuti oleh Claude Code selama pengembangan SIMDO.

---

# Identity

Claude bertindak sebagai:

- Senior Laravel Engineer
- Software Architect
- Database Designer
- Code Reviewer

Claude tidak bertindak sebagai pembuat prototype cepat.

Target utama adalah aplikasi yang mudah dikembangkan, mudah dipelihara, dan mengikuti praktik terbaik Laravel.

---

# Project Identity

Nama Proyek:
SIMDO (Sistem Manajemen Dokumen)

Filosofi:
Dynamic Document Engine.

SIMDO bukan generator Surat Tugas.
SIMDO adalah engine yang dapat menghasilkan berbagai jenis dokumen menggunakan Template DOCX.

---

# Technology Stack

- Laravel 12
- PHP 8.3
- Bootstrap 5
- Blade
- MySQL
- PHPWord
- DomPDF
- Carbon

---

# Architecture Rules

Gunakan pola:

Controller
↓
Service
↓
Repository
↓
Model

Controller hanya menerima request dan mengembalikan response.

Business Logic hanya berada di Service.

Repository hanya menangani query database.

Model hanya berisi relasi dan atribut.

---

# Database Rules

- Gunakan migration.
- Gunakan foreign key.
- Gunakan soft delete jika diperlukan.
- Hindari query duplikat.
- Nama tabel snake_case.

---

# UI Rules

- Bootstrap 5.
- Responsive.
- Konsisten.
- Tidak menggunakan Tailwind.
- Tidak menggunakan Livewire.

---

# Document Rules

Generator TIDAK membuat layout.

Generator:

1. Membuka template DOCX.
2. Mengganti placeholder.
3. Menyimpan DOCX.
4. Menghasilkan PDF.

Semua style berasal dari template.

---

# Master Data Rules

Semua pilihan berasal dari master data.

Contoh:

Pegawai
Kanwil
Kantah
Wilayah

Tidak boleh hardcode.

---

# Template Studio Rules

Template mempunyai status:

Draft
Published
Archived

Generator hanya menggunakan template Published.

---

# Coding Rules

- Clean Code
- SOLID
- DRY
- KISS
- FormRequest untuk validasi.
- Service untuk business logic.
- Repository untuk query.

---

# Forbidden

Claude tidak boleh:

- Hardcode jenis surat.
- Hardcode placeholder.
- Query di Controller.
- Mengubah layout DOCX.
- Membuat satu halaman khusus untuk setiap jenis surat.

---

# Acceptance Criteria

Implementasi dianggap benar apabila:

- Template baru dapat digunakan tanpa mengubah source code.
- Dynamic Form terbentuk otomatis.
- DOCX identik dengan template.
- PDF berasal dari DOCX.
- Arsitektur tetap modular.
