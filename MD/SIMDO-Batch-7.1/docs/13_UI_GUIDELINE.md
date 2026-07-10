# 13_UI_GUIDELINE

# Purpose

Menetapkan standar antarmuka pengguna agar seluruh modul SIMDO memiliki tampilan yang konsisten, mudah digunakan, dan mudah dipelihara.

---

# Design Goals

- Sederhana
- Konsisten
- Responsif
- Mudah dipelajari
- Berorientasi produktivitas

---

# Technology

- Bootstrap 5
- Blade
- Bootstrap Icons
- Vanilla JavaScript

---

# Layout

Halaman terdiri dari:

- Top Navbar
- Left Sidebar
- Breadcrumb
- Page Header
- Content Area
- Footer

---

# Sidebar

Kelompok menu:

- Dashboard
- Master Data
- Template Studio
- Generate Dokumen
- Riwayat
- Pengaturan

Menu aktif harus memiliki penanda visual.

---

# Form Guideline

- Label di atas field.
- Required menggunakan tanda (*).
- Bantuan (helper text) di bawah field jika diperlukan.
- Error validation muncul tepat di bawah field.

---

# Table Guideline

Gunakan tabel Bootstrap dengan:

- Search
- Pagination
- Sorting
- Empty State
- Loading State

Kolom aksi berada di sisi kanan.

---

# Button Standard

Primary:
- Simpan
- Generate

Secondary:
- Kembali
- Batal

Danger:
- Hapus

Warning:
- Arsipkan

---

# Modal

Digunakan untuk:

- Konfirmasi
- Detail singkat
- Preview ringan

Hindari form panjang di dalam modal.

---

# Notification

Gunakan toast untuk:
- Berhasil
- Gagal
- Informasi

---

# Responsive Rules

Desktop adalah prioritas.

Tablet tetap nyaman digunakan.

Mobile mendukung fungsi utama tanpa kehilangan informasi penting.

---

# Accessibility

- Kontras warna cukup.
- Semua input memiliki label.
- Navigasi keyboard tetap berfungsi.

---

# Acceptance Criteria

- Tampilan seluruh modul konsisten.
- Komponen dapat digunakan ulang.
- Tidak ada inline style yang tidak diperlukan.

# Claude Implementation Notes

Gunakan Blade Component untuk:
- Card
- Button
- Modal
- Table
- Form Field
- Alert
