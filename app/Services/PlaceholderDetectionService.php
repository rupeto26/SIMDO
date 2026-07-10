<?php

namespace App\Services;

use App\Models\TemplateVersion;
use Illuminate\Support\Facades\Storage;
use ZipArchive;

class PlaceholderDetectionService
{
    /**
     * Scan a template DOCX (document body, headers, footers) for {{placeholder_name}}
     * patterns and return the unique, ordered list of names found.
     *
     * This is a lightweight scan only — it does not extract font/style/layout
     * metadata. Full Template Analyzer capability is planned for a later phase.
     *
     * @return list<string>
     */
    public function detect(TemplateVersion $version): array
    {
        $fullPath = Storage::disk('templates')->path($version->file_docx);

        $zip = new ZipArchive();

        if ($zip->open($fullPath) !== true) {
            return [];
        }

        $names = [];

        for ($i = 0; $i < $zip->numFiles; $i++) {
            $entry = $zip->getNameIndex($i);

            if ($entry === false || ! preg_match('#^word/(document|header\d*|footer\d*)\.xml$#', $entry)) {
                continue;
            }

            $xml = $zip->getFromName($entry);

            if ($xml === false) {
                continue;
            }

            // Word frequently splits "{{name}}" across separate <w:t> runs when a
            // document has been edited; stripping tags first re-joins the text
            // nodes so the regex can still match across run boundaries.
            $text = strip_tags($xml);

            if (preg_match_all('/\{\{\s*([a-z0-9_]+)\s*\}\}/i', $text, $matches)) {
                foreach ($matches[1] as $name) {
                    $names[strtolower($name)] = true;
                }
            }
        }

        $zip->close();

        return array_keys($names);
    }
}
