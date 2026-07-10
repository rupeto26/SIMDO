# 05_MASTER_DATA (Part 2)

# Purpose

Master wilayah menjadi referensi geografis yang digunakan oleh seluruh template dokumen.

---

# Hierarki Wilayah

Provinsi
↓
Kabupaten/Kota
↓
Kecamatan
↓
Kelurahan/Desa

Seluruh relasi wajib menggunakan foreign key.

---

# MASTER PROVINSI

## Tujuan
Menyimpan daftar provinsi.

## Atribut
- Kode
- Nama

## Business Rules
- Kode unik.
- Tidak boleh dihapus apabila masih memiliki Kabupaten/Kota.

---

# MASTER KABUPATEN/KOTA

## Tujuan
Menyimpan daftar Kabupaten/Kota.

## Relasi
1 Provinsi memiliki banyak Kabupaten/Kota.

## Atribut
- Provinsi
- Kode
- Nama

## Business Rules
- Filter berdasarkan Provinsi.
- Kode unik dalam satu provinsi.

---

# MASTER KECAMATAN

## Relasi
1 Kabupaten/Kota memiliki banyak Kecamatan.

## Business Rules
- Filter berdasarkan Kabupaten/Kota.
- Mendukung pencarian nama.

---

# MASTER KELURAHAN/DESA

## Relasi
1 Kecamatan memiliki banyak Kelurahan/Desa.

## Business Rules
- Filter berdasarkan Kecamatan.
- Digunakan sebagai datasource placeholder lokasi.

---

# Dynamic Lookup

Dropdown bertingkat:

Provinsi
→ Kabupaten/Kota
→ Kecamatan
→ Kelurahan

Perubahan pilihan parent harus me-refresh child.

---

# Validation

- Nama wajib diisi.
- Kode wajib unik.
- Foreign key wajib valid.

---

# Acceptance Criteria

- Seluruh wilayah dapat digunakan ulang oleh semua template.
- Cascade dropdown berjalan dengan benar.
- Tidak ada input wilayah manual jika data tersedia di master.
