# 06_TEMPLATE_STUDIO (Part 5)

# Workflow Engine

## Purpose

Workflow Engine mengatur seluruh alur bisnis SIMDO sehingga setiap proses
berjalan konsisten, terdokumentasi, dan dapat diaudit.

Workflow Engine tidak menghasilkan dokumen, tetapi mengendalikan status,
transisi, dan validasi antar proses.

---

# Workflow Utama

Administrator

↓

Upload Template

↓

Template Analyzer

↓

Style Engine

↓

Placeholder Mapping

↓

Validation

↓

Preview

↓

Publish

↓

Operator memilih Template

↓

Dynamic Form terbentuk

↓

Operator mengisi data

↓

Validation

↓

Formula Engine

↓

Document Engine

↓

Word Engine

↓

PDF Engine

↓

History

↓

Download

---

# Workflow Template

Status:

Draft
↓

Validated
↓

Ready to Publish
↓

Published
↓

Archived

Rules:

- Tidak dapat Publish sebelum Validation selesai.
- Published tidak dapat diedit.
- Perubahan menghasilkan Version baru.

---

# Workflow Generate

Requested
↓

Building Form
↓

Input Completed
↓

Validated
↓

Rendering
↓

DOCX Generated
↓

PDF Generated
↓

Stored
↓

Completed

Status gagal:

Failed

---

# Approval Workflow

Opsional untuk versi berikutnya:

Draft
↓

Reviewer

↓

Approved

↓

Published

Reviewer tidak boleh mengubah isi template.

---

# History Workflow

Setiap generate menyimpan:

- Template Version
- User
- Input Snapshot
- Formula Snapshot
- DOCX Path
- PDF Path
- Waktu
- Status

History bersifat immutable.

---

# Recovery Workflow

Jika generate gagal:

- Rollback transaksi
- Simpan log
- Tandai status Failed
- Izinkan Generate ulang

---

# Notification

Trigger:

- Publish berhasil
- Generate berhasil
- Generate gagal
- Template diarsipkan

Notifikasi dapat berupa toast, email, atau sistem notifikasi internal.

---

# Audit Trail

Seluruh perubahan status dicatat:

- Status Lama
- Status Baru
- User
- Timestamp
- IP Address

---

# Business Rules

- Seluruh workflow menggunakan finite state.
- Tidak boleh melompati status.
- Semua transisi harus tervalidasi.
- Workflow tidak bergantung pada jenis dokumen.

---

# Acceptance Criteria

- Setiap proses memiliki status yang jelas.
- Riwayat dapat ditelusuri.
- Workflow konsisten untuk semua template.
- Error tidak menyebabkan data parsial.

# Claude Implementation Notes

Implementasikan:

- WorkflowEngineService
- StateMachine
- WorkflowTransitionService
- AuditTrailService
- NotificationService
