<?php

namespace App\Services;

use App\Enums\UserRole;
use App\Models\GeneratedDocument;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentHistoryService
{
    public function __construct(private readonly AuditLogService $auditLogService)
    {
    }

    public function list(User $user, ?string $search, ?string $status, bool $withTrashed = false, int $perPage = 10): LengthAwarePaginator
    {
        $query = $withTrashed ? GeneratedDocument::onlyTrashed() : GeneratedDocument::query();

        $query->with(['templateVersion' => fn ($q) => $q->withTrashed(), 'templateVersion.template' => fn ($q) => $q->withTrashed(), 'generator'])
            ->latest('generated_at');

        if ($user->role === UserRole::Operator) {
            $query->where('generated_by', $user->id);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nomor_dokumen', 'like', "%{$search}%")
                    ->orWhereHas('templateVersion.template', fn ($q) => $q->where('nama', 'like', "%{$search}%"));
            });
        }

        if ($status) {
            $query->where('status', $status);
        }

        return $query->paginate($perPage)->withQueryString();
    }

    public function canAccess(User $user, GeneratedDocument $document): bool
    {
        return $user->role === UserRole::Administrator || $document->generated_by === $user->id;
    }

    public function recordDownload(GeneratedDocument $document, string $type, User $user, $request): void
    {
        $this->auditLogService->log(
            'history',
            'download',
            "Mengunduh {$type} dokumen {$document->nomor_dokumen}",
            $user,
            $request,
        );
    }

    /**
     * Deleting is a two-step, recoverable-then-final process: this
     * soft-deletes the record (archives it into the trashed view), where an
     * Administrator can either restore it or permanently erase it via
     * forceDelete()/bulkForceDelete() below.
     */
    public function delete(GeneratedDocument $document, User $user, Request $request): void
    {
        $document->delete();

        $this->auditLogService->log(
            'history',
            'delete',
            "Menghapus riwayat dokumen {$document->nomor_dokumen}",
            $user,
            $request,
        );
    }

    /**
     * @param  list<int>  $ids
     */
    public function bulkDelete(array $ids, User $user, Request $request): int
    {
        $documents = GeneratedDocument::whereIn('id', $ids)->get();

        foreach ($documents as $document) {
            $document->delete();
        }

        $this->auditLogService->log(
            'history',
            'delete',
            "Menghapus {$documents->count()} riwayat dokumen sekaligus",
            $user,
            $request,
        );

        return $documents->count();
    }

    public function restore(int $id, User $user, Request $request): GeneratedDocument
    {
        $document = GeneratedDocument::onlyTrashed()->findOrFail($id);
        $document->restore();

        $this->auditLogService->log(
            'history',
            'restore',
            "Memulihkan riwayat dokumen {$document->nomor_dokumen}",
            $user,
            $request,
        );

        return $document;
    }

    /**
     * Only reachable from the trashed view (the record must already be
     * soft-deleted) -- erases the DB row and its generated DOCX/PDF files.
     * Irreversible.
     */
    public function forceDelete(int $id, User $user, Request $request): void
    {
        $document = GeneratedDocument::onlyTrashed()->findOrFail($id);
        $nomorDokumen = $document->nomor_dokumen;

        Storage::disk('generated')->delete(array_filter([$document->file_docx, $document->file_pdf]));
        $document->forceDelete();

        $this->auditLogService->log(
            'history',
            'force-delete',
            "Menghapus permanen riwayat dokumen {$nomorDokumen}",
            $user,
            $request,
        );
    }

    /**
     * @param  list<int>  $ids
     */
    public function bulkForceDelete(array $ids, User $user, Request $request): int
    {
        $documents = GeneratedDocument::onlyTrashed()->whereIn('id', $ids)->get();

        foreach ($documents as $document) {
            Storage::disk('generated')->delete(array_filter([$document->file_docx, $document->file_pdf]));
            $document->forceDelete();
        }

        $this->auditLogService->log(
            'history',
            'force-delete',
            "Menghapus permanen {$documents->count()} riwayat dokumen sekaligus",
            $user,
            $request,
        );

        return $documents->count();
    }
}
