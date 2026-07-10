<?php

namespace App\Services\Formula;

use App\Services\NipFormatter;
use Carbon\Carbon;
use RuntimeException;

/**
 * Evaluates a parsed formula AST against a context of placeholder values.
 *
 * Security: this is a closed whitelist. SUPPORTED_FUNCTIONS is the exhaustive
 * list of callable functions; FormulaParser rejects anything else at parse
 * time, and evaluateCall() below rejects it again defensively. There is no
 * eval(), create_function(), or other dynamic PHP execution anywhere here.
 */
class FormulaEvaluator
{
    public const SUPPORTED_FUNCTIONS = ['DATEDIFF', 'TERBILANG', 'CONCAT', 'TODAY', 'LOOKUP', 'IF', 'INDOTANGGAL', 'LAMAHARI', 'FORMATNIP'];

    private const INDONESIAN_MONTHS = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];

    public function __construct(
        private readonly TerbilangService $terbilangService,
        private readonly LookupResolver $lookupResolver,
    ) {
    }

    public function evaluate(array $node, array $context): mixed
    {
        return match ($node['type']) {
            'literal' => $node['value'],
            'identifier' => $this->resolveIdentifier($node['name'], $context),
            'comparison' => $this->evaluateComparison($node, $context),
            'call' => $this->evaluateCall($node, $context),
            default => throw new RuntimeException("Formula tidak valid: node tipe '{$node['type']}' tidak dikenal."),
        };
    }

    private function resolveIdentifier(string $name, array $context): mixed
    {
        if (! array_key_exists($name, $context)) {
            throw new RuntimeException("Formula merujuk placeholder yang tidak ditemukan: {$name}.");
        }

        return $context[$name];
    }

    private function evaluateComparison(array $node, array $context): bool
    {
        $left = $this->evaluate($node['left'], $context);
        $right = $this->evaluate($node['right'], $context);

        return match ($node['op']) {
            '==' => $left == $right,
            '!=' => $left != $right,
            '>' => $left > $right,
            '<' => $left < $right,
            '>=' => $left >= $right,
            '<=' => $left <= $right,
            default => throw new RuntimeException("Formula tidak valid: operator '{$node['op']}' tidak dikenal."),
        };
    }

    private function evaluateCall(array $node, array $context): mixed
    {
        $name = $node['name'];

        if (! in_array($name, self::SUPPORTED_FUNCTIONS, true)) {
            throw new RuntimeException("Fungsi formula tidak dikenal: {$name}.");
        }

        return match ($name) {
            'DATEDIFF' => $this->callDatediff($node['args'], $context),
            'TERBILANG' => $this->callTerbilang($node['args'], $context),
            'CONCAT' => $this->callConcat($node['args'], $context),
            'TODAY' => $this->callToday($node['args']),
            'LOOKUP' => $this->callLookup($node['args'], $context),
            'IF' => $this->callIf($node['args'], $context),
            'INDOTANGGAL' => $this->callIndotanggal($node['args'], $context),
            'LAMAHARI' => $this->callLamahari($node['args'], $context),
            'FORMATNIP' => $this->callFormatnip($node['args'], $context),
        };
    }

    private function callDatediff(array $args, array $context): int
    {
        $this->assertArgCount('DATEDIFF', $args, 2);

        $start = Carbon::parse($this->evaluate($args[0], $context));
        $end = Carbon::parse($this->evaluate($args[1], $context));

        return $start->diffInDays($end);
    }

    private function callTerbilang(array $args, array $context): string
    {
        $this->assertArgCount('TERBILANG', $args, 1);

        $value = $this->evaluate($args[0], $context);

        return $this->terbilangService->convert((int) $value);
    }

    private function callConcat(array $args, array $context): string
    {
        if ($args === []) {
            throw new RuntimeException('CONCAT membutuhkan minimal 1 argumen.');
        }

        return implode('', array_map(fn ($arg) => (string) $this->evaluate($arg, $context), $args));
    }

    private function callToday(array $args): string
    {
        $this->assertArgCount('TODAY', $args, 0);

        return Carbon::now()->toDateString();
    }

    private function callLookup(array $args, array $context): mixed
    {
        $this->assertArgCount('LOOKUP', $args, 3);

        [$datasourceNode, $keyNode, $targetNode] = $args;

        $datasource = $this->identifierName($datasourceNode, 'LOOKUP', 1);
        $keyColumn = $this->identifierName($keyNode, 'LOOKUP', 2);
        $targetColumn = $this->identifierName($targetNode, 'LOOKUP', 3);

        $keyValue = $this->resolveIdentifier($keyColumn, $context);

        return $this->lookupResolver->resolve($datasource, $keyColumn, $keyValue, $targetColumn);
    }

    private function callIf(array $args, array $context): mixed
    {
        $this->assertArgCount('IF', $args, 3);

        $condition = $this->evaluate($args[0], $context);

        return $condition ? $this->evaluate($args[1], $context) : $this->evaluate($args[2], $context);
    }

    private function callIndotanggal(array $args, array $context): string
    {
        $this->assertArgCount('INDOTANGGAL', $args, 1);

        $value = $this->evaluate($args[0], $context);

        if ($value === null || $value === '') {
            return '';
        }

        $date = Carbon::parse($value);

        return $date->day.' '.self::INDONESIAN_MONTHS[$date->month].' '.$date->year;
    }

    private function callLamahari(array $args, array $context): int
    {
        $this->assertArgCount('LAMAHARI', $args, 2);

        $start = Carbon::parse($this->evaluate($args[0], $context));
        $end = Carbon::parse($this->evaluate($args[1], $context));

        return $start->diffInDays($end) + 1;
    }

    private function callFormatnip(array $args, array $context): string
    {
        $this->assertArgCount('FORMATNIP', $args, 1);

        return NipFormatter::format((string) $this->evaluate($args[0], $context));
    }

    private function assertArgCount(string $function, array $args, int $expected): void
    {
        if (count($args) !== $expected) {
            throw new RuntimeException("{$function} membutuhkan tepat {$expected} argumen, ditemukan ".count($args).'.');
        }
    }

    private function identifierName(array $node, string $function, int $position): string
    {
        if ($node['type'] !== 'identifier') {
            throw new RuntimeException("{$function}: argumen ke-{$position} harus berupa nama datasource/kolom.");
        }

        return $node['name'];
    }
}
