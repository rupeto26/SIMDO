<?php

namespace App\Services\Formula;

use RuntimeException;

class FormulaTokenizer
{
    /**
     * @return list<array{type: string, value: string}>
     */
    public function tokenize(string $formula): array
    {
        $tokens = [];
        $length = strlen($formula);
        $i = 0;

        while ($i < $length) {
            $char = $formula[$i];

            if (ctype_space($char)) {
                $i++;

                continue;
            }

            if ($char === '(') {
                $tokens[] = ['type' => 'LPAREN', 'value' => '('];
                $i++;

                continue;
            }

            if ($char === ')') {
                $tokens[] = ['type' => 'RPAREN', 'value' => ')'];
                $i++;

                continue;
            }

            if ($char === ',') {
                $tokens[] = ['type' => 'COMMA', 'value' => ','];
                $i++;

                continue;
            }

            if ($char === "'" || $char === '"') {
                $quote = $char;
                $j = $i + 1;
                $value = '';

                while ($j < $length && $formula[$j] !== $quote) {
                    $value .= $formula[$j];
                    $j++;
                }

                if ($j >= $length) {
                    throw new RuntimeException('Formula tidak valid: string literal tidak ditutup.');
                }

                $tokens[] = ['type' => 'STRING', 'value' => $value];
                $i = $j + 1;

                continue;
            }

            if (in_array($char, ['=', '!', '>', '<'], true)) {
                $op = $char;
                if (($formula[$i + 1] ?? '') === '=') {
                    $op .= '=';
                }
                $tokens[] = ['type' => 'OP', 'value' => $op];
                $i += strlen($op);

                continue;
            }

            if (ctype_digit($char) || ($char === '-' && ctype_digit($formula[$i + 1] ?? ''))) {
                $j = $i + 1;
                $value = $char;

                while ($j < $length && (ctype_digit($formula[$j]) || $formula[$j] === '.')) {
                    $value .= $formula[$j];
                    $j++;
                }

                $tokens[] = ['type' => 'NUMBER', 'value' => $value];
                $i = $j;

                continue;
            }

            if (ctype_alpha($char) || $char === '_') {
                $j = $i + 1;
                $value = $char;

                while ($j < $length && (ctype_alnum($formula[$j]) || $formula[$j] === '_')) {
                    $value .= $formula[$j];
                    $j++;
                }

                $tokens[] = ['type' => 'IDENT', 'value' => $value];
                $i = $j;

                continue;
            }

            throw new RuntimeException("Formula tidak valid: karakter tidak dikenal '{$char}'.");
        }

        $tokens[] = ['type' => 'EOF', 'value' => ''];

        return $tokens;
    }
}
