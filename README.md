# SIMDO — Sistem Manajemen Dokumen

SIMDO adalah **Dynamic Document Engine** berbasis Laravel untuk menghasilkan dokumen dinas (Surat Tugas, Nota Dinas, dll.) secara otomatis dari template DOCX, tanpa perlu menulis kode baru setiap kali ada jenis surat baru. Administrator cukup mengunggah template Word, memetakan bagian mana yang bisa diisi operator, lalu operator tinggal mengisi form dan dokumen (DOCX + PDF) langsung jadi.

## Konsep Utama

Alih-alih membuat halaman/form khusus untuk setiap jenis surat, SIMDO membaca **placeholder** (`{{nama_field}}`) di dalam file DOCX dan secara otomatis membangun form pengisian, aturan validasi, dan proses generate dokumen — semuanya dari metadata yang disimpan di database, bukan kode yang di-hardcode per jenis surat.

## Fitur Utama

### 1. Master Data
Data referensi yang dipakai berulang di berbagai template:
- **Pegawai** — nama, NIP, jabatan, unit kerja
- **Kanwil & Kantah** — struktur kantor wilayah dan kantor pertanahan
- **Wilayah** — Provinsi, Kabupaten/Kota, Kecamatan, Kelurahan/Desa (data resmi seluruh Indonesia, dengan dropdown berjenjang/cascade)

Semua modul mendukung pencarian, hapus (soft delete), dan pulihkan.

### 2. Template Studio
Tempat Administrator mengelola template dokumen:
- Unggah file `.docx` sebagai Draft, lalu **Publish** ketika siap dipakai
- **Versioning** — setiap template bisa punya banyak versi (Draft → Published → Archived), tapi hanya satu versi yang aktif dipakai untuk generate
- **Pemetaan placeholder** — setiap `{{placeholder}}` di DOCX dipetakan ke tipe field (Text, Textarea, Number, Date, Dropdown, Repeatable, Formula), sumber data (misalnya dropdown Pegawai atau Provinsi), status wajib/opsional, dan validasinya
- **Dropdown berjenjang (cascade)** — misalnya Kabupaten mengikuti Provinsi, Kecamatan mengikuti Kabupaten, dst., termasuk auto-select kalau relasinya 1-ke-1 (pilih Provinsi, Kanwil langsung terisi otomatis)
- **Grup berulang (repeatable)** — untuk data yang jumlahnya tidak tetap, misalnya daftar pegawai penerima tugas
- Dua jalur terpisah: **Dynamis Template** (template bebas) dan **Static Template** (format baku/terkunci, hanya bagian tertentu yang bisa diisi operator)

### 3. Formula Engine
Beberapa isian dihitung otomatis, bukan diketik manual, lewat fungsi bawaan:
`DATEDIFF`, `TERBILANG`, `CONCAT`, `TODAY`, `LOOKUP`, `IF`, `INDOTANGGAL`, `LAMAHARI`, `FORMATNIP`.
Contoh: tanggal surat otomatis diformat ke format tanggal Indonesia, atau NIP otomatis diberi spasi sesuai format baku 18 digit.

### 4. Generate Dokumen
Operator memilih template yang sudah Published, mengisi form yang terbentuk otomatis dari placeholder, lalu sistem:
1. Menghitung semua field formula
2. Menyisipkan nilai ke DOCX (termasuk mengklon baris untuk grup berulang) sambil mempertahankan format asli template
3. Mengonversi hasilnya ke PDF
4. Menyimpan dokumen ke Riwayat

### 5. Riwayat
Daftar seluruh dokumen yang pernah digenerate — bisa dicari, diunduh (DOCX/PDF), dihapus (soft delete, bisa dipulihkan), atau hapus permanen khusus dari menu Lihat Terhapus (dengan proteksi: dokumen yang masih aktif tidak bisa dihapus permanen).

### 6. Hak Akses
- **Administrator** — akses penuh: Master Data, Template Studio, Riwayat semua orang
- **Operator** — hanya bisa Generate Dokumen dan melihat riwayat dokumen miliknya sendiri

Setiap aksi penting (upload, publish, generate, hapus data) tercatat di **audit log**.

## Teknologi

| Bagian | Teknologi |
|---|---|
| Backend | Laravel 12 (PHP 8.2+) |
| Database | MySQL |
| Frontend | Blade + Bootstrap 5 (Vanilla JavaScript, tanpa framework JS tambahan) |
| Generate DOCX | PHPWord |
| Generate PDF | DomPDF |

## Arsitektur

Mengikuti pola **Controller → Service → Repository → Model**:
- **Controller** menangani request/response saja, tidak ada query langsung
- **Service** menyimpan logika bisnis (validasi template, evaluasi formula, proses generate, dll.)
- **Repository** menangani akses data ke database
- **FormRequest** untuk validasi input di setiap aksi create/update

## Menjalankan Proyek

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Login default (dari seeder) tersedia untuk role Administrator dan Operator — lihat `database/seeders/UserSeeder.php` untuk kredensialnya.
