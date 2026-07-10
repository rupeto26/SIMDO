<?php

namespace App\Http\Controllers;

use App\Http\Requests\Template\StorePlaceholderRequest;
use App\Http\Requests\Template\UpdatePlaceholderRequest;
use App\Models\Template;
use App\Models\TemplatePlaceholder;
use App\Models\TemplateVersion;
use App\Services\PlaceholderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use RuntimeException;

class TemplatePlaceholderController extends Controller
{
    public function __construct(private readonly PlaceholderService $service)
    {
    }

    public function store(StorePlaceholderRequest $request, Template $template, TemplateVersion $version): RedirectResponse
    {
        try {
            $this->service->create($version, $request->validated(), $request);
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('templates.show', $template)->with('success', 'Placeholder berhasil ditambahkan.');
    }

    public function update(UpdatePlaceholderRequest $request, Template $template, TemplateVersion $version, TemplatePlaceholder $placeholder): RedirectResponse
    {
        try {
            $this->service->update($placeholder, $request->validated(), $request);
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('templates.show', $template)->with('success', 'Placeholder berhasil diperbarui.');
    }

    public function destroy(Request $request, Template $template, TemplateVersion $version, TemplatePlaceholder $placeholder): RedirectResponse
    {
        try {
            $this->service->delete($placeholder, $request);
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('templates.show', $template)->with('success', 'Placeholder berhasil dihapus.');
    }

    public function detect(Request $request, Template $template, TemplateVersion $version): RedirectResponse
    {
        try {
            $detected = $this->service->detectAndCreate($version, $request);
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        $message = $detected === []
            ? 'Tidak ditemukan placeholder baru pada file DOCX.'
            : 'Placeholder terdeteksi otomatis: '.implode(', ', $detected);

        return redirect()->route('templates.show', $template)->with('success', $message);
    }
}
