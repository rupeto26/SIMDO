<?php

namespace App\Services;

use App\Models\TemplateVersion;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use PhpOffice\PhpWord\Settings;
use PhpOffice\PhpWord\TemplateProcessor;
use ZipArchive;

class WordEngineService
{
    /**
     * Render a Generated DOCX from a Published Template Version and a
     * rendering context (placeholder name => value). Word Engine only
     * replaces placeholders; it never touches margins, fonts, or layout —
     * those are preserved as-is from the source template.
     *
     * A context value that is a list of associative rows (repeat-group
     * payload, e.g. "pegawai" => [['nama'=>..,'nip'=>..,'jabatan'=>..], ...])
     * clones the matching `{{group}}` ... `{{/group}}` table-row block in
     * the DOCX once per row instead of a plain text substitution.
     *
     * @param  array<string, mixed>  $context
     * @return string Relative path (on the 'generated' disk) of the produced DOCX.
     */
    public function render(TemplateVersion $version, array $context): string
    {
        Settings::setOutputEscapingEnabled(true);

        $sourcePath = Storage::disk('templates')->path($version->file_docx);
        $processor = new TemplateProcessor($sourcePath);
        $processor->setMacroChars('{{', '}}');

        foreach ($context as $placeholder => $value) {
            if ($this->isRepeatGroup($value)) {
                if ($placeholder === 'pegawai') {
                    $value = $this->preparePegawaiRows($value);
                }

                $processor->cloneBlock($placeholder, count($value), true, false, $value);

                continue;
            }

            $processor->setValue($placeholder, $this->stringifyValue($value));
        }

        $relativePath = 'docx/'.Str::uuid().'.docx';
        $outputDisk = Storage::disk('generated');
        $outputDisk->makeDirectory('docx');
        $outputPath = $outputDisk->path($relativePath);

        $processor->saveAs($outputPath);
        $this->deduplicateParagraphIds($outputPath);

        return $relativePath;
    }

    /**
     * cloneBlock() duplicates a repeat-group's row XML verbatim per row,
     * including its w14:paraId/w14:textId attributes -- so with N pegawai
     * rows, the same paragraph IDs end up repeated N times across the
     * document. Word treats these as document-unique identifiers for
     * coauthoring/tracked-changes purposes; enough duplication (e.g. 3+
     * rows) makes Word flag the file as having "unreadable content" on
     * open, even though the XML itself is well-formed and passes schema
     * validation. Give every id after the first occurrence a fresh,
     * unused value.
     */
    private function deduplicateParagraphIds(string $docxPath): void
    {
        $zip = new ZipArchive();
        $zip->open($docxPath);
        $xml = $zip->getFromName('word/document.xml');

        foreach (['w14:paraId', 'w14:textId'] as $attribute) {
            $xml = $this->makeAttributeValuesUnique($xml, $attribute);
        }

        $zip->deleteName('word/document.xml');
        $zip->addFromString('word/document.xml', $xml);
        $zip->close();
    }

    private function makeAttributeValuesUnique(string $xml, string $attribute): string
    {
        $seen = [];
        $used = [];
        preg_match_all('/'.preg_quote($attribute, '/').'="([0-9A-Fa-f]+)"/', $xml, $matches);
        foreach ($matches[1] as $id) {
            $used[$id] = true;
        }

        return preg_replace_callback(
            '/'.preg_quote($attribute, '/').'="([0-9A-Fa-f]+)"/',
            function (array $m) use ($attribute, &$seen, &$used) {
                $id = $m[1];

                if (! isset($seen[$id])) {
                    $seen[$id] = true;

                    return $m[0];
                }

                do {
                    // paraId/textId must stay below 0x80000000 (top bit reserved) --
                    // OOXML rejects values at or above it as invalid IDs.
                    $newId = strtoupper(dechex(random_int(1, 0x7FFFFFFF)));
                } while (isset($used[$newId]));

                $used[$newId] = true;

                return $attribute.'="'.$newId.'"';
            },
            $xml
        );
    }

    /**
     * A repeat-group value is a list of associative rows: [['nama'=>...], ...].
     * An empty array also counts (cloneBlock with 0 clones removes the block
     * entirely, which is correct when the operator submitted no rows).
     */
    private function isRepeatGroup(mixed $value): bool
    {
        if (! is_array($value)) {
            return false;
        }

        if ($value === []) {
            return true;
        }

        return array_is_list($value) && is_array(reset($value));
    }

    /**
     * The "Kepada :" label and the running number ("1.", "2.", ...) live
     * inside each cloned "pegawai" row (not a separate table row/column) so
     * they always sit on the same line as that employee's "Nama :" --
     * vertical cell merging (vMerge) does not render consistently once the
     * DOCX round-trips through other tools. Only the first row gets the
     * "Kepada :" label; every row gets its own sequence number. The NIP is
     * also reformatted into the standard spaced civil-servant form here,
     * since repeat-group rows never pass through the Formula Engine.
     *
     * @param  list<array<string, mixed>>  $rows
     * @return list<array<string, mixed>>
     */
    private function preparePegawaiRows(array $rows): array
    {
        return array_map(
            fn (array $row, int $index) => array_merge($row, [
                'kepada_label' => $index === 0 ? 'Kepada' : '',
                'kepada_colon' => $index === 0 ? ':' : '',
                'nomor_urut' => ($index + 1).'.',
                'nip' => NipFormatter::format($row['nip'] ?? null),
            ]),
            $rows,
            array_keys($rows),
        );
    }

    private function stringifyValue(mixed $value): string
    {
        if (is_array($value)) {
            return implode(', ', array_map(fn ($item) => (string) $item, $value));
        }

        return (string) ($value ?? '');
    }
}
