<?php

namespace App\Http\Controllers;

use App\Models\GeneratedDocument;
use App\Services\DocumentHistoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class HistoryController extends Controller
{
    public function __construct(private readonly DocumentHistoryService $service)
    {
    }

    public function index(Request $request): View
    {
        $withTrashed = $request->boolean('trashed');

        return view('history.index', [
            'documents' => $this->service->list(
                $request->user(),
                $request->string('search')->toString() ?: null,
                $request->string('status')->toString() ?: null,
                $withTrashed,
                $request->perPage(),
            ),
            'search' => $request->string('search')->toString(),
            'status' => $request->string('status')->toString(),
            'trashed' => $withTrashed,
            'perPage' => $request->perPage(),
        ]);
    }

    public function downloadDocx(Request $request, GeneratedDocument $document): StreamedResponse
    {
        abort_unless($this->service->canAccess($request->user(), $document), 403);

        $this->service->recordDownload($document, 'DOCX', $request->user(), $request);

        return Storage::disk('generated')->download($document->file_docx, "{$this->downloadFilenameBase($document)}.docx");
    }

    public function downloadPdf(Request $request, GeneratedDocument $document): StreamedResponse
    {
        abort_unless($this->service->canAccess($request->user(), $document), 403);

        $this->service->recordDownload($document, 'PDF', $request->user(), $request);

        return Storage::disk('generated')->download($document->file_pdf, "{$this->downloadFilenameBase($document)}.pdf");
    }

    public function destroy(Request $request, GeneratedDocument $document): RedirectResponse
    {
        $this->service->delete($document, $request->user(), $request);

        return redirect()->route('history.index')->with('success', 'Riwayat dokumen berhasil dihapus.');
    }

    public function restore(Request $request, int $document): RedirectResponse
    {
        $this->service->restore($document, $request->user(), $request);

        return redirect()->route('history.index')->with('success', 'Riwayat dokumen berhasil dipulihkan.');
    }

    public function bulkDestroy(Request $request): RedirectResponse
    {
        $ids = $request->validate(['ids' => ['required', 'array', 'min:1'], 'ids.*' => ['integer']])['ids'];
        $count = $this->service->bulkDelete($ids, $request->user(), $request);

        return redirect()->route('history.index')->with('success', "{$count} riwayat dokumen berhasil dihapus.");
    }

    public function forceDestroy(Request $request, int $document): RedirectResponse
    {
        $this->service->forceDelete($document, $request->user(), $request);

        return redirect()->route('history.index', ['trashed' => 1])->with('success', 'Riwayat dokumen berhasil dihapus permanen.');
    }

    public function bulkForceDestroy(Request $request): RedirectResponse
    {
        $ids = $request->validate(['ids' => ['required', 'array', 'min:1'], 'ids.*' => ['integer']])['ids'];
        $count = $this->service->bulkForceDelete($ids, $request->user(), $request);

        return redirect()->route('history.index', ['trashed' => 1])->with('success', "{$count} riwayat dokumen berhasil dihapus permanen.");
    }

    /**
     * nomor_dokumen commonly contains "/" (e.g. "200/ST-800.36.SK.03/VII/2026"),
     * which is not a valid character in an HTTP download filename.
     */
    private function downloadFilenameBase(GeneratedDocument $document): string
    {
        return str_replace(['/', '\\'], '-', $document->nomor_dokumen ?? (string) $document->id);
    }
}
