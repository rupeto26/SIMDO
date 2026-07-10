# 04_DATABASE (Part 2)

## Purpose
Melengkapi rancangan database dengan standar implementasi.

## Constraint
- Seluruh foreign key wajib menggunakan constraint database.
- Tidak boleh orphan record.
- Gunakan transaction saat generate dokumen.
- Soft delete untuk master data dan template.

## Audit
Simpan:
- created_by
- updated_by
- created_at
- updated_at

## Index Recommendation
master_pegawai:
- nip (unique)
- nama

templates:
- nama
- kategori

generated_documents:
- nomor_dokumen
- generated_at

## Migration Rules
- Satu migration satu tabel.
- Ikuti konvensi Laravel.
- Seeder dipisahkan dari migration.

## Seeder
- Provinsi
- Kabupaten
- Kecamatan
- Kelurahan
- Kanwil
- Kantah

Seeder harus idempotent.

## Acceptance Criteria
- migrate:fresh --seed berhasil.
- Seluruh FK tervalidasi.
