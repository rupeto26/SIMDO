# 16_DEVELOPMENT_RULES

# Purpose

Dokumen ini menetapkan aturan pengembangan proyek SIMDO agar seluruh proses implementasi berjalan konsisten, terdokumentasi, dan mudah dipelihara.

---

# Development Workflow

1. Analisis kebutuhan
2. Perbarui dokumentasi
3. Implementasi
4. Unit Test
5. Code Review
6. Integration Test
7. Deployment

Dokumentasi harus diperbarui sebelum implementasi fitur besar.

---

# Git Branch Strategy

main
- Branch produksi.

develop
- Branch integrasi.

feature/<nama-fitur>
- Pengembangan fitur baru.

hotfix/<nama-fix>
- Perbaikan bug produksi.

release/<versi>
- Persiapan rilis.

---

# Commit Convention

Format:

type: deskripsi singkat

Contoh:
- feat: tambah template studio
- fix: perbaiki placeholder repeat
- refactor: pisahkan document engine
- docs: update ERD
- test: tambah unit test formula

---

# Pull Request Rules

Setiap Pull Request harus:
- Memiliki deskripsi perubahan.
- Menyebutkan modul yang terdampak.
- Lulus code review.
- Lulus testing.

---

# Migration Policy

- Satu migration untuk satu tabel.
- Jangan mengubah migration lama yang sudah dipakai.
- Perubahan struktur menggunakan migration baru.
- Seeder dipisahkan dari migration.

---

# Versioning

Gunakan Semantic Versioning.

Format:
MAJOR.MINOR.PATCH

Contoh:
1.0.0

---

# Deployment Flow

develop
↓
release
↓
testing
↓
main
↓
production

---

# Bug Fix Policy

Bug diperbaiki pada branch hotfix kemudian di-merge kembali ke develop dan main.

---

# Documentation Rules

Setiap perubahan yang memengaruhi:
- Database
- Arsitektur
- Template
- Placeholder
- Workflow

wajib memperbarui dokumentasi terkait.

---

# Acceptance Criteria

- Riwayat Git mudah ditelusuri.
- Deployment dapat diulang.
- Dokumentasi selalu selaras dengan implementasi.

# Claude Implementation Notes

Claude harus:
- Mengikuti struktur branch.
- Menghasilkan commit yang logis.
- Menyesuaikan dokumentasi saat ada perubahan desain.
