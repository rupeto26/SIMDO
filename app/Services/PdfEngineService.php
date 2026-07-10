<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\Settings;

class PdfEngineService
{
    /**
     * Convert a Generated DOCX into a PDF without altering its content or
     * layout. The DOCX (on the 'generated' disk) is the source of truth;
     * the PDF is produced from it, never the other way around.
     *
     * @return string Relative path (on the 'generated' disk) of the produced PDF.
     */
    public function convert(string $docxRelativePath): string
    {
        Settings::setPdfRenderer(Settings::PDF_RENDERER_DOMPDF, base_path('vendor/dompdf/dompdf'));

        $disk = Storage::disk('generated');
        $absoluteDocxPath = $disk->path($docxRelativePath);

        $phpWord = IOFactory::load($absoluteDocxPath, 'Word2007');
        $pdfWriter = IOFactory::createWriter($phpWord, 'PDF');

        $relativePdfPath = 'pdf/'.Str::uuid().'.pdf';
        $disk->makeDirectory('pdf');

        $pdfWriter->save($disk->path($relativePdfPath));

        return $relativePdfPath;
    }
}
