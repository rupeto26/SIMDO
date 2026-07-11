<?php

namespace App\Services;

use App\Models\GeneratedDocumentDetail;
use App\Models\TemplatePlaceholder;
use Illuminate\Support\Collection;

/**
 * Counts how many generated documents reference a given wilayah, without
 * hardcoding to any specific template or placeholder name -- any template
 * (now or added later) whose placeholder is configured with one of the
 * wilayah datasources (master_provinsi/kabupaten/kecamatan/kelurahan)
 * automatically feeds into these counts.
 *
 * There's no foreign key from a generated document to a wilayah row -- the
 * Dynamic Form Engine only ever stores the dropdown's label text at
 * generate-time (generated_document_details.value), so counting is done by
 * matching that stored text against the wilayah's name.
 */
class WilayahDocumentStatService
{
    private const LEVEL_DATASOURCE = [
        'provinsi' => 'master_provinsi',
        'kabupaten' => 'master_kabupaten',
        'kecamatan' => 'master_kecamatan',
        'kelurahan' => 'master_kelurahan',
    ];

    public function documentCountForWilayah(string $level, string $nama): int
    {
        $placeholderNames = $this->placeholderNamesForLevel($level);

        if ($placeholderNames->isEmpty()) {
            return 0;
        }

        return GeneratedDocumentDetail::whereIn('placeholder', $placeholderNames)
            ->where('value', $nama)
            ->whereHas('generatedDocument')
            ->count();
    }

    /**
     * @return Collection<int, object{nama: string, total: int}>
     */
    public function topProvinsiByDocumentCount(int $limit = 10): Collection
    {
        $placeholderNames = $this->placeholderNamesForLevel('provinsi');

        if ($placeholderNames->isEmpty()) {
            return collect();
        }

        return GeneratedDocumentDetail::whereIn('placeholder', $placeholderNames)
            ->whereHas('generatedDocument')
            ->selectRaw('value as nama, count(*) as total')
            ->groupBy('value')
            ->orderByDesc('total')
            ->limit($limit)
            ->get();
    }

    /**
     * @return Collection<int, string>
     */
    private function placeholderNamesForLevel(string $level): Collection
    {
        $datasource = self::LEVEL_DATASOURCE[$level] ?? null;

        if (! $datasource) {
            return collect();
        }

        return TemplatePlaceholder::where('datasource', $datasource)->distinct()->pluck('nama');
    }
}
