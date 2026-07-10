# 10_FORMULA_ENGINE

# Purpose

Formula Engine menghitung nilai placeholder secara otomatis berdasarkan metadata template sebelum proses render ke Word Engine.

---

# Design Principles

- Metadata Driven
- Deterministic
- Reusable
- Tidak bergantung pada jenis dokumen
- Formula tidak mengubah template

---

# Workflow

1. Dynamic Form selesai.
2. Document Engine memuat metadata.
3. Formula Engine mengevaluasi seluruh formula.
4. Nilai hasil formula dimasukkan ke Rendering Model.
5. Word Engine melakukan render.

---

# Built-in Function

## DATEDIFF
Menghitung selisih hari.

Contoh:
DATEDIFF(tanggal_mulai, tanggal_selesai)

---

## TERBILANG

Mengubah angka menjadi huruf Bahasa Indonesia.

Contoh:
5
↓

"Lima"

---

## CONCAT

Menggabungkan beberapa nilai.

CONCAT(nama, " - ", nip)

---

## TODAY

Menghasilkan tanggal saat generate.

---

## LOOKUP

Mengambil nilai dari datasource berdasarkan key.

Contoh:
LOOKUP(master_pegawai, nip, jabatan)

---

## IF

IF(kondisi, nilai_true, nilai_false)

---

# Evaluation Order

1. Default Value
2. Lookup
3. Formula
4. Conditional
5. Final Validation

---

# Dependency

Formula dapat membaca:
- Placeholder lain
- Datasource
- Nilai tetap

Formula tidak boleh mengubah datasource.

---

# Error Handling

Jika formula gagal:
- Catat log
- Hentikan generate
- Tampilkan pesan yang jelas

---

# Performance Rules

- Evaluasi sekali per placeholder.
- Cache hasil lookup pada proses yang sama.
- Hindari evaluasi berulang.

---

# Business Rules

- Formula hanya berjalan saat generate.
- Placeholder manual tidak ditimpa kecuali dikonfigurasi.
- Formula harus dapat diuji secara terpisah (unit test).

---

# Acceptance Criteria

- Semua formula menghasilkan output konsisten.
- Formula dapat digunakan lintas template.
- Tidak ada hardcode pada implementasi.

# Claude Implementation Notes

Service:
- FormulaEngineService
- FormulaParser
- FormulaEvaluator
- LookupResolver
- TerbilangService
