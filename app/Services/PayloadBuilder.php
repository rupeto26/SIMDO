<?php

namespace App\Services;

use App\Enums\PlaceholderType;
use Illuminate\Database\Eloquent\Collection;

class PayloadBuilder
{
    public function __construct(private readonly DynamicFormService $dynamicFormService)
    {
    }

    /**
     * Build a clean payload (placeholder name => resolved value) from the
     * validated "values" array submitted by the Dynamic Form. Dropdown
     * values backed by a master-data datasource are resolved from their
     * raw ID to a human-readable label so the Word Engine can render them
     * directly.
     *
     * Repeat-group placeholders (nama/nip/jabatan sharing repeat_group =
     * "pegawai") are collapsed into one payload entry keyed by the group
     * name: an array of associative rows, e.g.
     * `['pegawai' => [['nama' => ..., 'nip' => ..., 'jabatan' => ...], ...]]`.
     * The Word Engine clones the matching DOCX table-row block from this.
     *
     * @return array<string, mixed>
     */
    public function build(Collection $placeholders, array $validatedValues): array
    {
        $payload = [];
        $submitted = $validatedValues['values'] ?? [];

        $standalone = $placeholders->reject(fn ($p) => $p->repeat_group !== null);

        foreach ($standalone as $placeholder) {
            $raw = $submitted[$placeholder->nama] ?? $placeholder->default_value;

            if ($placeholder->repeatable) {
                $payload[$placeholder->nama] = collect($raw ?? [])
                    ->map(fn ($value) => $this->resolveValue($placeholder, $value))
                    ->all();

                continue;
            }

            $payload[$placeholder->nama] = $this->resolveValue($placeholder, $raw);
        }

        foreach ($placeholders->filter(fn ($p) => $p->repeat_group !== null)->groupBy('repeat_group') as $group => $members) {
            $rows = collect($submitted[$group] ?? [])
                ->map(function ($row) use ($members) {
                    $resolved = [];

                    foreach ($members as $member) {
                        $resolved[$member->nama] = $this->resolveValue($member, $row[$member->nama] ?? null);
                    }

                    return $resolved;
                })
                ->reject(fn ($row) => collect($row)->every(fn ($value) => $value === null || $value === ''))
                ->values()
                ->all();

            $payload[$group] = $rows;
        }

        return $payload;
    }

    private function resolveValue($placeholder, mixed $value): mixed
    {
        if ($value === null || $value === '') {
            return $value;
        }

        if ($placeholder->tipe === PlaceholderType::Dropdown && $placeholder->datasource) {
            return $this->dynamicFormService->resolveLabel($placeholder->datasource, $value) ?? $value;
        }

        return $value;
    }
}
