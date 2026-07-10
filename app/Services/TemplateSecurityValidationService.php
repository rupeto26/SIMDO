<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use RuntimeException;
use ZipArchive;

class TemplateSecurityValidationService
{
    /**
     * Validate an uploaded DOCX template against the security rules from
     * 17_SECURITY: size limit, extension, macro rejection, ZIP structure,
     * and zip-slip path traversal.
     *
     * @throws RuntimeException when the file fails any check.
     */
    public function validate(UploadedFile $file): void
    {
        $this->validateExtension($file);
        $this->validateSize($file);
        $this->validateZipStructure($file);
        $this->rejectMacros($file);
    }

    private function validateExtension(UploadedFile $file): void
    {
        $extension = strtolower($file->getClientOriginalExtension());

        if ($extension !== 'docx') {
            throw new RuntimeException('File harus berformat .docx.');
        }
    }

    private function validateSize(UploadedFile $file): void
    {
        $maxSizeMb = (int) config('simdo.template_max_size_mb', 10);
        $maxBytes = $maxSizeMb * 1024 * 1024;

        if ($file->getSize() > $maxBytes) {
            throw new RuntimeException("Ukuran file melebihi batas maksimum {$maxSizeMb} MB.");
        }
    }

    private function validateZipStructure(UploadedFile $file): void
    {
        $zip = new ZipArchive();

        if ($zip->open($file->getRealPath()) !== true) {
            throw new RuntimeException('File DOCX rusak atau bukan arsip ZIP yang valid.');
        }

        if ($zip->locateName('[Content_Types].xml') === false) {
            $zip->close();

            throw new RuntimeException('Struktur DOCX tidak valid: [Content_Types].xml tidak ditemukan.');
        }

        for ($i = 0; $i < $zip->numFiles; $i++) {
            $entryName = $zip->getNameIndex($i);

            if ($entryName === false) {
                continue;
            }

            if (str_contains($entryName, '..') || str_starts_with($entryName, '/') || preg_match('/^[a-zA-Z]:/', $entryName)) {
                $zip->close();

                throw new RuntimeException('Struktur DOCX mengandung path yang tidak aman (path traversal).');
            }
        }

        $zip->close();
    }

    private function rejectMacros(UploadedFile $file): void
    {
        $zip = new ZipArchive();

        if ($zip->open($file->getRealPath()) !== true) {
            throw new RuntimeException('File DOCX rusak atau bukan arsip ZIP yang valid.');
        }

        $hasMacro = $zip->locateName('word/vbaProject.bin') !== false
            || $zip->locateName('vbaProject.bin') !== false;

        $zip->close();

        if ($hasMacro) {
            throw new RuntimeException('File DOCX mengandung macro/VBA project dan ditolak untuk alasan keamanan.');
        }
    }
}
