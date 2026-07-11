<?php

namespace App\Services;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\Settings;
use Smalot\PdfParser\Parser as PdfParser;

class DocumentConversionService
{
    public function __construct()
    {
        Settings::setPdfRendererName(Settings::PDF_RENDERER_DOMPDF);
        Settings::setPdfRendererPath(base_path('vendor/dompdf/dompdf'));
    }

    public function wordToPdf(string $sourcePath, string $outputPath): void
    {
        $phpWord = IOFactory::load($sourcePath);
        $writer = IOFactory::createWriter($phpWord, 'PDF');
        $writer->save($outputPath);
    }

    /**
     * Best-effort, text-only conversion: PDF layout, tables and images are
     * not preserved. Each line of extracted text becomes one paragraph.
     */
    public function pdfToWord(string $sourcePath, string $outputPath): void
    {
        $text = (new PdfParser())->parseFile($sourcePath)->getText();

        $phpWord = new PhpWord();
        $section = $phpWord->addSection();

        foreach (preg_split('/\r\n|\r|\n/', $text) ?: [] as $line) {
            $line = trim($line);
            if ($line === '') {
                $section->addTextBreak();
                continue;
            }
            $section->addText($line);
        }

        $writer = IOFactory::createWriter($phpWord, 'Word2007');
        $writer->save($outputPath);
    }

    /**
     * Best-effort, text-only conversion: each extracted line is written to
     * column A of its own row, one sheet per PDF page. Tables/formatting
     * from the original PDF are not reconstructed.
     */
    public function pdfToExcel(string $sourcePath, string $outputPath): void
    {
        $document = (new PdfParser())->parseFile($sourcePath);
        $pages = $document->getPages();

        $spreadsheet = new Spreadsheet();
        $spreadsheet->removeSheetByIndex(0);

        foreach ($pages as $index => $page) {
            $sheet = $spreadsheet->createSheet();
            $sheet->setTitle('Halaman '.($index + 1));

            $row = 1;
            foreach (preg_split('/\r\n|\r|\n/', $page->getText()) ?: [] as $line) {
                $line = trim($line);
                if ($line === '') {
                    continue;
                }
                $sheet->setCellValue('A'.$row, $line);
                $row++;
            }
        }

        if ($spreadsheet->getSheetCount() === 0) {
            $spreadsheet->createSheet()->setTitle('Halaman 1');
        }

        $spreadsheet->setActiveSheetIndex(0);

        $writer = new Xlsx($spreadsheet);
        $writer->save($outputPath);
    }
}
