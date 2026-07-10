# 03_ARCHITECTURE

# Purpose

Menjelaskan arsitektur logis SIMDO agar implementasi konsisten.

---

# High Level Architecture

Master Data
    ↓
Template Studio
    ↓
Placeholder Engine
    ↓
Dynamic Form Engine
    ↓
Document Engine
    ↓
Word Engine
    ↓
PDF Engine
    ↓
History

---

# Layer Architecture

Presentation Layer
- Blade
- Bootstrap
- Form
- Dashboard

↓

Application Layer
- Controller
- Form Request
- Service

↓

Domain Layer
- Template Studio
- Placeholder Engine
- Formula Engine
- Dynamic Form Engine
- Document Engine
- Word Engine
- Pdf Engine

↓

Infrastructure Layer
- Repository
- MySQL
- Storage
- PHPWord
- DomPDF

---

# Modul

## Authentication
Mengelola login administrator.

## Dashboard
Statistik dan aktivitas.

## Master Data
Sumber seluruh data referensi.

## Template Studio
Mengelola lifecycle template.

## Placeholder Engine
Menyimpan metadata placeholder.

## Dynamic Form Engine
Merender form berdasarkan metadata.

## Document Engine
Menghasilkan dokumen.

## History
Menyimpan riwayat generate.

---

# Dependency Rules

Document Engine bergantung pada:
- Template Studio
- Placeholder Engine
- Formula Engine

Word Engine bergantung pada:
- Document Engine
- PHPWord

PDF Engine bergantung pada:
- Word Engine

---

# Business Rules

- Tidak ada modul yang langsung membaca template selain Template Studio.
- Controller tidak boleh mengakses Repository secara langsung.
- Dynamic Form tidak boleh dibuat manual.
- Seluruh output harus melalui Document Engine.

---

# Acceptance Criteria

- Arsitektur modular.
- Low coupling.
- High cohesion.
- Mudah menambah modul baru tanpa mengubah modul lama.
