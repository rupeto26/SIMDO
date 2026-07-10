# 06_TEMPLATE_STUDIO (Part 3)

# Template Analyzer

## Purpose

Template Analyzer adalah modul yang bertugas membaca file DOCX secara otomatis setelah administrator mengunggah template.

Administrator tidak perlu lagi membuat seluruh placeholder secara manual.

Analyzer akan mengekstrak struktur dokumen kemudian menghasilkan metadata awal yang dapat diperbaiki oleh administrator.

---

# Design Principles

- Analyzer hanya membaca.
- Analyzer tidak pernah mengubah isi file DOCX.
- Analyzer tidak menghasilkan dokumen.
- Analyzer hanya menghasilkan metadata.

---

# Workflow

Upload DOCX

↓

Analyzer membaca file

↓

Ekstrak Placeholder

↓

Ekstrak Font

↓

Ekstrak Style

↓

Ekstrak Header

↓

Ekstrak Footer

↓

Ekstrak Table

↓

Ekstrak Image Placeholder

↓

Ekstrak Repeat Area

↓

Menyusun Metadata

↓

Administrator Review

↓

Publish

---

# Analyzer Components

- Document Parser
- Style Parser
- Placeholder Parser
- Table Parser
- Header Footer Parser
- Image Parser
- Repeat Block Parser
- Metadata Builder
- Validation Engine

---

# Font Detection

Analyzer harus mengenali:

- Nama Font
- Ukuran Font
- Bold
- Italic
- Underline
- Color
- Highlight
- Character Style
- Paragraph Style

---

# Layout Detection

Analyzer membaca:

- Margin
- Orientation
- Paper Size
- Header
- Footer
- Page Break
- Section
- Table
- Merge Cell
- Indentation
- Spacing

---

# Placeholder Detection

Analyzer mencari pola:

{{placeholder}}

Contoh:

{{nomor_surat}}

Menjadi metadata:

- nama: nomor_surat
- tipe: Text
- label: Nomor Surat
- required: true

---

# Repeat Block Detection

Administrator dapat memberi tanda:

- START_REPEAT
- END_REPEAT

atau menggunakan Bookmark Microsoft Word.

Analyzer mengenali area tersebut sebagai Dynamic Table.

---

# Metadata Builder

Metadata yang dihasilkan:

- Placeholder
- Datasource
- Validation Rule
- Sort Order
- Default Value
- Repeatable
- Condition
- Formula

---

# Validation Report

Analyzer menampilkan:

- Jumlah Placeholder
- Placeholder Ganda
- Placeholder Kosong
- Placeholder Belum Dimapping
- Style Conflict
- Broken Bookmark
- Broken Table

---

# Preview Result

Administrator dapat melihat:

Template Asli

↓

Metadata

↓

Dynamic Form

tanpa harus melakukan Publish.

---

# Business Rules

- Analyzer hanya berjalan saat Upload Template.
- Analyzer tidak berjalan ketika Generate Dokumen.
- Metadata hasil Analyzer masih dapat diedit Administrator.

---

# Acceptance Criteria

- Minimal 90% placeholder dikenali otomatis.
- Administrator hanya melakukan koreksi kecil.
- Template baru dapat dipublikasikan tanpa konfigurasi ulang dari awal.
