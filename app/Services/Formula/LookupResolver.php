<?php

namespace App\Services\Formula;

use App\Models\MasterKantah;
use App\Models\MasterKanwil;
use App\Models\MasterKabupaten;
use App\Models\MasterKecamatan;
use App\Models\MasterKelurahan;
use App\Models\MasterPegawai;
use App\Models\MasterProvinsi;
use RuntimeException;

class LookupResolver
{
    private const DATASOURCE_MODELS = [
        'master_pegawai' => MasterPegawai::class,
        'master_kanwil' => MasterKanwil::class,
        'master_kantah' => MasterKantah::class,
        'master_provinsi' => MasterProvinsi::class,
        'master_kabupaten' => MasterKabupaten::class,
        'master_kecamatan' => MasterKecamatan::class,
        'master_kelurahan' => MasterKelurahan::class,
    ];

    /** @var array<string, mixed> Cache of lookups within a single evaluation run. */
    private array $cache = [];

    public function resolve(string $datasource, string $keyColumn, mixed $keyValue, string $targetColumn): mixed
    {
        $cacheKey = "{$datasource}:{$keyColumn}:{$keyValue}:{$targetColumn}";

        if (array_key_exists($cacheKey, $this->cache)) {
            return $this->cache[$cacheKey];
        }

        if (! isset(self::DATASOURCE_MODELS[$datasource])) {
            throw new RuntimeException("LOOKUP: datasource tidak dikenal '{$datasource}'.");
        }

        $modelClass = self::DATASOURCE_MODELS[$datasource];

        $value = $modelClass::query()->where($keyColumn, $keyValue)->value($targetColumn);

        return $this->cache[$cacheKey] = $value;
    }
}
