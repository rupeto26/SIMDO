<?php

namespace App\Services;

use RuntimeException;
use setasign\Fpdi\Fpdi;
use Symfony\Component\Process\Process;

class PdfManipulationService
{
    /** Maps a user-facing compression level to Ghostscript's -dPDFSETTINGS preset. */
    private const PDFSETTINGS_BY_LEVEL = [
        'maksimal' => '/screen',
        'seimbang' => '/ebook',
        'kualitas' => '/printer',
    ];

    public function merge(array $sourcePaths, string $outputPath): void
    {
        $pdf = new Fpdi();

        foreach ($sourcePaths as $sourcePath) {
            $pageCount = $pdf->setSourceFile($sourcePath);
            for ($i = 1; $i <= $pageCount; $i++) {
                $templateId = $pdf->importPage($i);
                $size = $pdf->getTemplateSize($templateId);
                $pdf->AddPage($size['orientation'], [$size['width'], $size['height']]);
                $pdf->useTemplate($templateId);
            }
        }

        $pdf->Output('F', $outputPath);
    }

    /**
     * Splits every page of the source PDF into its own single-page file.
     *
     * @return list<string> absolute paths of the generated files, in page order
     */
    public function split(string $sourcePath, string $outputDir): array
    {
        $probe = new Fpdi();
        $pageCount = $probe->setSourceFile($sourcePath);

        $outputPaths = [];
        for ($i = 1; $i <= $pageCount; $i++) {
            $pdf = new Fpdi();
            $pdf->setSourceFile($sourcePath);
            $templateId = $pdf->importPage($i);
            $size = $pdf->getTemplateSize($templateId);
            $pdf->AddPage($size['orientation'], [$size['width'], $size['height']]);
            $pdf->useTemplate($templateId);

            $path = $outputDir.DIRECTORY_SEPARATOR.'halaman-'.$i.'.pdf';
            $pdf->Output('F', $path);
            $outputPaths[] = $path;
        }

        return $outputPaths;
    }

    /**
     * Rotates every page of the source PDF by the given angle (must be a
     * multiple of 90). This sets the page's native /Rotate flag, the same
     * mechanism every PDF viewer already respects for page orientation.
     */
    public function rotate(string $sourcePath, string $outputPath, int $degrees): void
    {
        $degrees = (int) (round($degrees / 90) * 90);
        $degrees = (($degrees % 360) + 360) % 360;

        $pdf = new Fpdi();
        $pageCount = $pdf->setSourceFile($sourcePath);

        for ($i = 1; $i <= $pageCount; $i++) {
            $templateId = $pdf->importPage($i);
            $size = $pdf->getTemplateSize($templateId);
            $pdf->AddPage($size['orientation'], [$size['width'], $size['height']], $degrees);
            $pdf->useTemplate($templateId);
        }

        $pdf->Output('F', $outputPath);
    }

    /**
     * Recompresses a PDF via Ghostscript: downsamples embedded images and
     * re-encodes them at a lossy quality, which is where the vast majority
     * of size in an image-heavy/scanned PDF lives (FPDI alone cannot touch
     * embedded image streams, so it can't meaningfully shrink a file).
     *
     * 'maksimal' targets screen-viewing quality (~72dpi images) for the
     * largest size reduction; 'seimbang' and 'kualitas' trade size for
     * fidelity. Text-only/vector PDFs won't shrink much regardless of
     * level, since there's little to recompress in the first place.
     */
    public function compress(string $sourcePath, string $outputPath, string $level = 'maksimal'): void
    {
        $pdfSettings = self::PDFSETTINGS_BY_LEVEL[$level] ?? self::PDFSETTINGS_BY_LEVEL['maksimal'];

        $process = new Process([
            $this->resolveGhostscriptBinary(),
            '-sDEVICE=pdfwrite',
            '-dCompatibilityLevel=1.4',
            "-dPDFSETTINGS={$pdfSettings}",
            '-dNOPAUSE',
            '-dBATCH',
            '-dQUIET',
            '-dSAFER',
            "-sOutputFile={$outputPath}",
            $sourcePath,
        ]);

        $process->setTimeout(120);
        $process->run();

        if (! $process->isSuccessful() || ! is_file($outputPath)) {
            throw new RuntimeException('Ghostscript gagal mengompres PDF: '.$process->getErrorOutput());
        }
    }

    private function resolveGhostscriptBinary(): string
    {
        $configured = config('simdo.ghostscript_path');
        if ($configured && is_file($configured)) {
            return $configured;
        }

        foreach ($this->candidateGhostscriptPaths() as $candidate) {
            if (is_file($candidate)) {
                return $candidate;
            }
        }

        // Fall back to whatever "gs"/"gswin64c" resolves to on PATH (e.g. Linux deployments).
        return PHP_OS_FAMILY === 'Windows' ? 'gswin64c' : 'gs';
    }

    /** @return list<string> */
    private function candidateGhostscriptPaths(): array
    {
        if (PHP_OS_FAMILY !== 'Windows') {
            return [];
        }

        $installs = array_merge(
            glob('C:\\Program Files\\gs\\gs*\\bin\\gswin64c.exe') ?: [],
            glob('C:\\Program Files (x86)\\gs\\gs*\\bin\\gswin32c.exe') ?: [],
        );

        // Prefer the highest installed version if more than one is present.
        rsort($installs);

        return $installs;
    }
}
