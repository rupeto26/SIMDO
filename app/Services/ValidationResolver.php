<?php

namespace App\Services;

use App\Enums\PlaceholderType;
use Illuminate\Database\Eloquent\Collection;

class ValidationResolver
{
    /**
     * Build Laravel validation rules from placeholder metadata. Field names
     * follow the "values.{nama}" convention (see PayloadBuilder), with
     * "values.{nama}.*" for repeatable placeholders and
     * "values.{group}.*.{field}" for repeat-group members.
     *
     * @return array<string, array<int, string>>
     */
    public function buildRules(Collection $placeholders): array
    {
        $rules = [];

        $standalone = $placeholders->reject(fn ($p) => $p->repeat_group !== null);

        foreach ($standalone as $placeholder) {
            $field = "values.{$placeholder->nama}";
            $typeRule = $this->typeRule($placeholder->tipe);

            if ($placeholder->repeatable) {
                $rules[$field] = array_filter(['array', $placeholder->required ? 'min:1' : null]);
                $rules["{$field}.*"] = array_filter([$placeholder->required ? 'required' : 'nullable', $typeRule]);

                continue;
            }

            $rules[$field] = array_filter([$placeholder->required ? 'required' : 'nullable', $typeRule]);
        }

        foreach ($placeholders->filter(fn ($p) => $p->repeat_group !== null)->groupBy('repeat_group') as $group => $members) {
            $rules["values.{$group}"] = ['array'];

            foreach ($members as $member) {
                $typeRule = $this->typeRule($member->tipe);
                $rules["values.{$group}.*.{$member->nama}"] = array_filter([$member->required ? 'required' : 'nullable', $typeRule]);
            }
        }

        return $rules;
    }

    private function typeRule(PlaceholderType $type): ?string
    {
        return match ($type) {
            PlaceholderType::Number => 'numeric',
            PlaceholderType::Date => 'date',
            PlaceholderType::Text, PlaceholderType::Textarea, PlaceholderType::Dropdown => 'string',
            default => null,
        };
    }
}
