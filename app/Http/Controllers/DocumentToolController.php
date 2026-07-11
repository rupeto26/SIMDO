<?php

namespace App\Http\Controllers;

use App\Enums\DocumentToolType;
use App\Http\Requests\DocumentTool\ProcessDocumentToolRequest;
use App\Services\DocumentToolService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class DocumentToolController extends Controller
{
    public function __construct(private readonly DocumentToolService $service)
    {
    }

    public function index(): View
    {
        return view('document-tools.index', [
            'tools' => DocumentToolType::cases(),
        ]);
    }

    public function show(string $tool): View
    {
        $type = DocumentToolType::tryFrom($tool);
        abort_if($type === null, 404);

        return view('document-tools.show', ['tool' => $type]);
    }

    public function process(ProcessDocumentToolRequest $request, string $tool): BinaryFileResponse|RedirectResponse
    {
        $type = DocumentToolType::tryFrom($tool);
        abort_if($type === null, 404);

        try {
            $result = $this->service->process($type, $request, $request->user());
        } catch (\Throwable $e) {
            report($e);

            return back()->withErrors(['file' => 'Gagal memproses file: '.$e->getMessage()]);
        }

        return response()
            ->download($result['path'], $result['name'])
            ->deleteFileAfterSend(true);
    }
}
