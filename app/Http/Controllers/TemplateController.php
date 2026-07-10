<?php

namespace App\Http\Controllers;

use App\Http\Requests\Template\StoreTemplateRequest;
use App\Models\Template;
use App\Services\TemplateService;
use App\Services\TemplateValidationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TemplateController extends Controller
{
    public function __construct(
        private readonly TemplateService $service,
        private readonly TemplateValidationService $validationService,
    ) {
    }

    public function index(Request $request): View
    {
        $withTrashed = $request->boolean('trashed');

        return view('templates.index', [
            'templates' => $this->service->list($request->string('search')->toString() ?: null, $withTrashed, lockedFormat: false),
            'search' => $request->string('search')->toString(),
            'trashed' => $withTrashed,
            'v2' => false,
        ]);
    }

    public function create(): View
    {
        return view('templates.create', ['v2' => false]);
    }

    public function store(StoreTemplateRequest $request): RedirectResponse
    {
        $template = $this->service->create($request->validated(), $request->file('file'), $request);

        return redirect()->route('templates.show', $template)->with('success', 'Template berhasil diunggah sebagai Draft.');
    }

    public function show(Template $template): View
    {
        $template->load(['versions.placeholders.formula', 'versions.uploader']);

        $latestVersion = $template->versions->sortByDesc('versi')->first();
        $publishErrors = $latestVersion ? $this->validationService->validateForPublish($latestVersion) : [];

        return view('templates.show', [
            'template' => $template,
            'latestVersion' => $latestVersion,
            'publishErrors' => $publishErrors,
            'v2' => $template->is_locked_format,
        ]);
    }

    public function destroy(Request $request, Template $template): RedirectResponse
    {
        $indexRoute = $template->is_locked_format ? 'templates-v2.index' : 'templates.index';
        $this->service->delete($template, $request);

        return redirect()->route($indexRoute)->with('success', 'Template berhasil dihapus.');
    }

    public function restore(Request $request, int $template): RedirectResponse
    {
        $indexRoute = $request->is('templates-v2*') ? 'templates-v2.index' : 'templates.index';
        $this->service->restore($template, $request);

        return redirect()->route($indexRoute)->with('success', 'Template berhasil dipulihkan.');
    }

    /**
     * Template v2: a dedicated Template Studio entry point for "locked format"
     * document types — the same underlying engine (placeholders, repeat
     * groups, lookups), just scoped to templates flagged is_locked_format.
     */
    public function indexV2(Request $request): View
    {
        $withTrashed = $request->boolean('trashed');

        return view('templates.index', [
            'templates' => $this->service->list($request->string('search')->toString() ?: null, $withTrashed, lockedFormat: true),
            'search' => $request->string('search')->toString(),
            'trashed' => $withTrashed,
            'v2' => true,
        ]);
    }

    public function createV2(): View
    {
        return view('templates.create', ['v2' => true]);
    }

    public function storeV2(StoreTemplateRequest $request): RedirectResponse
    {
        $template = $this->service->create(
            [...$request->validated(), 'is_locked_format' => true],
            $request->file('file'),
            $request,
        );

        return redirect()->route('templates-v2.show', $template)->with('success', 'Template v2 berhasil diunggah sebagai Draft.');
    }
}
