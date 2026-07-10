<?php

namespace App\Http\Controllers;

use App\Enums\TemplateStatus;
use App\Models\Template;
use App\Models\TemplateVersion;
use App\Services\DocumentEngineService;
use App\Services\DynamicFormService;
use App\Services\PayloadBuilder;
use App\Services\ValidationResolver;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use RuntimeException;

class GenerateController extends Controller
{
    public function __construct(
        private readonly DynamicFormService $dynamicFormService,
        private readonly ValidationResolver $validationResolver,
        private readonly PayloadBuilder $payloadBuilder,
        private readonly DocumentEngineService $documentEngine,
    ) {
    }

    public function index(Request $request): View
    {
        $templates = Template::where('status', TemplateStatus::Published)
            ->when($request->string('search')->toString(), fn ($q, $search) => $q->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")->orWhere('kategori', 'like', "%{$search}%");
            }))
            ->orderBy('kategori')
            ->orderBy('nama')
            ->get();

        return view('generate.index', [
            'templates' => $templates,
            'search' => $request->string('search')->toString(),
        ]);
    }

    public function create(Template $template): View
    {
        $version = $this->publishedVersionOrFail($template);

        return view('generate.create', [
            'template' => $template,
            'version' => $version,
            'items' => $this->dynamicFormService->formItems($version),
            'dynamicFormService' => $this->dynamicFormService,
        ]);
    }

    public function store(Request $request, Template $template): RedirectResponse
    {
        $version = $this->publishedVersionOrFail($template);
        $fields = $this->dynamicFormService->formFields($version);

        $validated = $request->validate($this->validationResolver->buildRules($fields));
        $payload = $this->payloadBuilder->build($fields, $validated);

        try {
            $document = $this->documentEngine->generate($version, $payload, $request);
        } catch (RuntimeException $e) {
            return back()->withInput()->with('error', 'Gagal membuat dokumen: '.$e->getMessage());
        }

        return redirect()->route('history.index')->with('success', "Dokumen berhasil dibuat (Nomor: {$document->nomor_dokumen}).");
    }

    public function lookup(string $datasource, string $id): JsonResponse
    {
        return response()->json($this->dynamicFormService->lookup($datasource, $id) ?? []);
    }

    public function cascadeOptions(string $datasource, string $parentId): JsonResponse
    {
        return response()->json($this->dynamicFormService->cascadeOptions($datasource, $parentId));
    }

    private function publishedVersionOrFail(Template $template): TemplateVersion
    {
        $version = $template->versions()->where('status_publish', TemplateStatus::Published)->first();

        abort_if($version === null, 404, 'Template ini belum memiliki versi Published.');

        return $version;
    }
}
