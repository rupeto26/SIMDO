# 15_FOLDER_STRUCTURE

## Purpose
Menetapkan struktur proyek Laravel.

## Struktur

app/
- Http/
- Models/
- Services/
- Repositories/
- Helpers/
- Actions/
- Enums/
- Traits/

resources/
- views/
- css/
- js/

storage/app/
- templates/
- generated/

## Rules
- Controller hanya orchestration.
- Service untuk business logic.
- Repository untuk query.
- Model hanya Eloquent.
- Upload template disimpan di storage/app/templates.

## Namespace
- App\Services
- App\Repositories
- App\Helpers
- App\Actions

## Acceptance Criteria
- Struktur konsisten.
- Mudah dikembangkan.
