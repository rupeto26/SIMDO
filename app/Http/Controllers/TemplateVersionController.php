<?php

namespace App\Http\Controllers;

use App\Http\Requests\Template\StoreTemplateVersionRequest;
use App\Models\Template;
use App\Models\TemplateVersion;
use App\Services\TemplatePublishService;
use App\Services\TemplateVersionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use RuntimeException;

class TemplateVersionController extends Controller
{
    public function __construct(
        private readonly TemplateVersionService $versionService,
        private readonly TemplatePublishService $publishService,
    ) {
    }

    public function store(StoreTemplateVersionRequest $request, Template $template): RedirectResponse
    {
        try {
            $this->versionService->createNewVersion($template, $request->file('file'), $request);
        } catch (RuntimeException $e) {
            return back()->withErrors(['file' => $e->getMessage()]);
        }

        return redirect()->route('templates.show', $template)->with('success', 'Versi baru template berhasil diunggah.');
    }

    public function publish(Request $request, Template $template, TemplateVersion $version): RedirectResponse
    {
        try {
            $this->publishService->publish($version, $request);
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('templates.show', $template)->with('success', 'Template berhasil dipublikasikan.');
    }

    public function archive(Request $request, Template $template, TemplateVersion $version): RedirectResponse
    {
        $this->publishService->archive($version, $request);

        return redirect()->route('templates.show', $template)->with('success', 'Template berhasil diarsipkan.');
    }
}
