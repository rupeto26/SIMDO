# 06_TEMPLATE_STUDIO (Part 4)

# Style Engine

## Purpose

Style Engine bertugas menjaga agar hasil dokumen yang dihasilkan SIMDO identik dengan template asli. Engine ini tidak membuat style baru, melainkan membaca, menyimpan, dan menerapkan style yang berasal dari template DOCX.

---

# Design Principles

- Preserve Existing Style
- No Style Mutation
- Template First
- Deterministic Rendering
- Reusable

---

# Workflow

Upload Template

↓

Template Analyzer

↓

Style Engine membaca seluruh style

↓

Style Metadata disimpan

↓

Word Engine menggunakan Style Metadata saat rendering

---

# Style Metadata

Setiap style minimal menyimpan:

- Font Family
- Font Size
- Font Color
- Bold
- Italic
- Underline
- Strike
- Highlight
- Character Style
- Paragraph Style

---

# Paragraph Style

Simpan:

- Alignment
- Indentation
- Line Spacing
- Space Before
- Space After
- Widow/Orphan
- Keep With Next
- Page Break Before

---

# Page Layout

Deteksi dan simpan:

- Paper Size
- Orientation
- Margin
- Header Distance
- Footer Distance
- Section Break
- Page Break

---

# Table Style

Pertahankan:

- Border
- Cell Margin
- Merge Cell
- Vertical Alignment
- Horizontal Alignment
- Background Color
- Auto Fit

---

# Header & Footer

Style Engine harus mempertahankan:

- Logo
- Nomor Halaman
- Watermark
- Tanggal
- Field Word
- Header/Footer Style

---

# Image Rules

- Posisi tidak berubah
- Ukuran mengikuti template
- Rasio dipertahankan
- Mendukung PNG, JPG, SVG

---

# Style Conflict

Jika style placeholder berbeda dengan style template:

1. Gunakan style template.
2. Catat conflict pada log.
3. Jangan mengubah template.

---

# Validation

Validasi:

- Missing Font
- Unsupported Font
- Corrupt Style
- Broken Table Style
- Missing Header/Footer

---

# Business Rules

- Style tidak boleh diedit saat generate.
- Style hanya berubah ketika versi template berubah.
- Semua output DOCX dan PDF wajib mengikuti style template.

---

# Acceptance Criteria

- Font identik dengan template.
- Margin identik.
- Header/Footer identik.
- Tabel identik.
- Hasil visual konsisten dengan template asli.

# Claude Implementation Notes

Implementasikan service:

- StyleEngineService
- FontResolver
- ParagraphStyleResolver
- TableStyleResolver
- LayoutResolver
- StyleValidationService
