<?php

namespace App\Enums;

enum DocumentToolType: string
{
    case Merge = 'merge';
    case Split = 'split';
    case Rotate = 'rotate';
    case Compress = 'compress';
    case WordToPdf = 'word-to-pdf';
    case PdfToWord = 'pdf-to-word';
    case PdfToExcel = 'pdf-to-excel';

    public function label(): string
    {
        return match ($this) {
            self::Merge => 'Gabungkan PDF',
            self::Split => 'Pisahkan PDF',
            self::Rotate => 'Putar PDF',
            self::Compress => 'Kompres PDF',
            self::WordToPdf => 'Word ke PDF',
            self::PdfToWord => 'PDF ke Word',
            self::PdfToExcel => 'PDF ke Excel',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::Merge => 'Gabungkan beberapa file PDF menjadi satu file.',
            self::Split => 'Pisahkan setiap halaman PDF menjadi file tersendiri (diunduh sebagai ZIP).',
            self::Rotate => 'Putar seluruh halaman PDF 90, 180, atau 270 derajat.',
            self::Compress => 'Perkecil ukuran file PDF dengan mengompres gambar di dalamnya (via Ghostscript).',
            self::WordToPdf => 'Konversi dokumen Word (.docx) menjadi PDF.',
            self::PdfToWord => 'Ekstrak teks dari PDF menjadi dokumen Word (format asli tidak dipertahankan).',
            self::PdfToExcel => 'Ekstrak teks dari PDF menjadi lembar kerja Excel (format asli tidak dipertahankan).',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Merge => 'bi-union',
            self::Split => 'bi-scissors',
            self::Rotate => 'bi-arrow-clockwise',
            self::Compress => 'bi-file-earmark-zip',
            self::WordToPdf => 'bi-filetype-docx',
            self::PdfToWord => 'bi-filetype-pdf',
            self::PdfToExcel => 'bi-filetype-xlsx',
        };
    }

    /** @return list<string> allowed upload extensions */
    public function acceptedExtensions(): array
    {
        return match ($this) {
            self::Merge, self::Split, self::Rotate, self::Compress, self::PdfToWord, self::PdfToExcel => ['pdf'],
            self::WordToPdf => ['docx'],
        };
    }

    public function allowsMultipleFiles(): bool
    {
        return $this === self::Merge;
    }

    public function isBestEffort(): bool
    {
        return in_array($this, [self::PdfToWord, self::PdfToExcel], true);
    }

    public function outputExtension(): string
    {
        return match ($this) {
            self::Merge, self::Rotate, self::Compress, self::WordToPdf => 'pdf',
            self::Split => 'zip',
            self::PdfToWord => 'docx',
            self::PdfToExcel => 'xlsx',
        };
    }
}
