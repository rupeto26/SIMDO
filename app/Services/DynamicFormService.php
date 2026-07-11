<?php

namespace App\Services;

use App\Enums\PlaceholderType;
use App\Models\TemplateVersion;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class DynamicFormService
{
    private const DATASOURCE_TABLES = [
        'master_pegawai' => ['table' => 'master_pegawai', 'key' => 'nip', 'label' => 'nama', 'active_column' => 'status_aktif'],
        'master_kanwil' => ['table' => 'master_kanwil', 'key' => 'id', 'label' => 'nama'],
        'master_kantah' => ['table' => 'master_kantah', 'key' => 'id', 'label' => 'nama'],
        'master_provinsi' => ['table' => 'master_provinsi', 'key' => 'id', 'label' => 'nama'],
        'master_kabupaten' => ['table' => 'master_kabupaten', 'key' => 'id', 'label' => 'nama'],
        'master_kecamatan' => ['table' => 'master_kecamatan', 'key' => 'id', 'label' => 'nama'],
        'master_kelurahan' => ['table' => 'master_kelurahan', 'key' => 'id', 'label' => 'nama'],
    ];

    private const CASCADE_FK_COLUMN = [
        'master_kabupaten' => 'provinsi_id',
        'master_kecamatan' => 'kabupaten_id',
        'master_kelurahan' => 'kecamatan_id',
        'master_kanwil' => 'provinsi_id',
        'master_kantah' => 'kabupaten_id',
    ];

    /**
     * Fields that belong on the Dynamic Form. Formula-typed placeholders are
     * computed by the Formula Engine at generate time and never shown as input.
     */
    public function formFields(TemplateVersion $version): Collection
    {
        return $version->placeholders->reject(fn ($placeholder) => $placeholder->tipe === PlaceholderType::Formula);
    }

    /**
     * Standalone fields rendered one input per placeholder (excludes fields
     * that belong to a repeat group — those render as one row-group instead).
     */
    public function standaloneFields(TemplateVersion $version): Collection
    {
        return $this->formFields($version)->reject(fn ($placeholder) => $placeholder->repeat_group !== null);
    }

    /**
     * Repeat groups keyed by group name, each holding its member placeholders
     * (e.g. "pegawai" => [nama, nip, jabatan]) in sort order.
     *
     * @return Collection<string, Collection>
     */
    public function repeatGroups(TemplateVersion $version): Collection
    {
        return $this->formFields($version)
            ->filter(fn ($placeholder) => $placeholder->repeat_group !== null)
            ->groupBy('repeat_group');
    }

    /**
     * Standalone fields and repeat groups merged into a single list, ordered
     * by sort_order (a group is positioned where its first member appears).
     * Lets the form respect field ordering across both kinds of items
     * instead of always rendering all repeat groups after all standalone
     * fields.
     *
     * @return list<array{type: 'field', placeholder: mixed}|array{type: 'group', group: string, members: Collection}>
     */
    public function formItems(TemplateVersion $version): array
    {
        $groups = $this->repeatGroups($version);
        $emittedGroups = [];
        $items = [];

        foreach ($this->formFields($version) as $placeholder) {
            if ($placeholder->repeat_group !== null) {
                if (in_array($placeholder->repeat_group, $emittedGroups, true)) {
                    continue;
                }

                $emittedGroups[] = $placeholder->repeat_group;
                $items[] = ['type' => 'group', 'group' => $placeholder->repeat_group, 'members' => $groups[$placeholder->repeat_group]];

                continue;
            }

            $items[] = ['type' => 'field', 'placeholder' => $placeholder];
        }

        return $items;
    }

    /**
     * @return list<array{value: int|string, label: string}>
     */
    public function datasourceOptions(?string $datasource): array
    {
        if ($datasource === null || ! isset(self::DATASOURCE_TABLES[$datasource])) {
            return [];
        }

        $config = self::DATASOURCE_TABLES[$datasource];
        $key = $config['key'] ?? 'id';

        $query = DB::table($config['table'])->whereNull('deleted_at')->orderBy($config['label']);

        if (isset($config['active_column'])) {
            $query->where($config['active_column'], true);
        }

        return $query->get([$key.' as key_value', $config['label'].' as label'])
            ->map(fn ($row) => ['value' => $row->key_value, 'label' => $row->label])
            ->all();
    }

    /**
     * Options for a cascading dropdown, filtered by its parent's selected id
     * (e.g. Kabupaten filtered by provinsi_id, Kelurahan by kecamatan_id).
     *
     * @return list<array{value: int|string, label: string}>
     */
    public function cascadeOptions(string $datasource, int|string $parentId): array
    {
        if (! isset(self::DATASOURCE_TABLES[$datasource], self::CASCADE_FK_COLUMN[$datasource])) {
            return [];
        }

        $config = self::DATASOURCE_TABLES[$datasource];
        $key = $config['key'] ?? 'id';
        $fkColumn = self::CASCADE_FK_COLUMN[$datasource];

        return DB::table($config['table'])
            ->where($fkColumn, $parentId)
            ->whereNull('deleted_at')
            ->orderBy($config['label'])
            ->get([$key.' as key_value', $config['label'].' as label'])
            ->map(fn ($row) => ['value' => $row->key_value, 'label' => $row->label])
            ->all();
    }

    public function resolveLabel(string $datasource, int|string|null $id): ?string
    {
        if ($id === null || ! isset(self::DATASOURCE_TABLES[$datasource])) {
            return null;
        }

        $config = self::DATASOURCE_TABLES[$datasource];
        $key = $config['key'] ?? 'id';

        return DB::table($config['table'])->where($key, $id)->value($config['label']);
    }

    /**
     * Lookup: given a datasource id, return the sibling column values that
     * can auto-fill other fields on the form (e.g. picking a Nama Pegawai
     * auto-fills NIP and Jabatan from the same master_pegawai row).
     *
     * @return array<string, mixed>|null
     */
    public function lookup(string $datasource, int|string $id): ?array
    {
        $lookupColumns = match ($datasource) {
            'master_pegawai' => ['nip', 'nama', 'jabatan', 'unit_kerja'],
            'master_kanwil' => ['kode', 'nama'],
            'master_kantah' => ['kode', 'nama'],
            'master_provinsi' => ['kode', 'nama'],
            'master_kabupaten' => ['kode', 'nama'],
            'master_kecamatan' => ['kode', 'nama'],
            'master_kelurahan' => ['kode', 'nama'],
            default => null,
        };

        if ($lookupColumns === null || ! isset(self::DATASOURCE_TABLES[$datasource])) {
            return null;
        }

        $config = self::DATASOURCE_TABLES[$datasource];
        $key = $config['key'] ?? 'id';

        $row = DB::table($config['table'])->where($key, $id)->first($lookupColumns);

        return $row === null ? null : (array) $row;
    }
}
