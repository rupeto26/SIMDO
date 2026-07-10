# 14_CODING_STANDARD

# Purpose

Dokumen ini menjadi standar penulisan kode seluruh proyek SIMDO agar implementasi konsisten, mudah dipelihara, dan mudah dikembangkan.

---

# General Principles

- PSR-12
- SOLID
- DRY
- KISS
- Clean Architecture
- Convention over Configuration

---

# Technology

- Laravel 12
- PHP 8.3
- Blade
- Bootstrap 5
- MySQL

---

# Folder Convention

Controller:
App\Http\Controllers

Service:
App\Services

Repository:
App\Repositories

Model:
App\Models

Action:
App\Actions

Enum:
App\Enums

Trait:
App\Traits

---

# Controller Rules

Controller hanya:

- menerima request
- memanggil Service
- mengembalikan response

Tidak boleh:

- query database
- business logic
- manipulasi file

---

# Service Rules

Seluruh business logic berada pada Service.

Contoh:
- TemplateService
- DocumentEngineService
- WordEngineService
- PdfEngineService

Service tidak boleh bergantung pada Request HTTP.

---

# Repository Rules

Repository hanya bertugas mengakses database.

Tidak boleh:

- validasi bisnis
- render view
- mengakses session

---

# Model Rules

Model hanya berisi:

- Fillable
- Cast
- Scope
- Relationship

Business logic kompleks dipindahkan ke Service.

---

# Naming Convention

Class:
PascalCase

Method:
camelCase

Variable:
camelCase

Table:
snake_case

Migration:
Laravel default naming.

---

# Validation

Gunakan FormRequest.

Tidak boleh validasi langsung di Controller.

---

# Error Handling

Gunakan Exception.

Jangan menggunakan die(), dd(), var_dump() pada production.

---

# Logging

Gunakan Log::info(), Log::warning(), Log::error().

Setiap proses generate dokumen wajib memiliki log.

---

# Testing

Minimal:

- Feature Test
- Unit Test untuk Formula Engine
- Unit Test untuk Document Engine

---

# Code Review Checklist

- Tidak ada duplicated code
- Tidak ada hardcode
- Query efisien
- Naming jelas
- Method pendek
- Dependency Injection digunakan

---

# Acceptance Criteria

- Seluruh modul mengikuti standar yang sama.
- Mudah dipahami developer lain.
- Siap dikembangkan jangka panjang.

# Claude Implementation Notes

Claude wajib mempertahankan standar ini ketika membuat atau memodifikasi kode.
