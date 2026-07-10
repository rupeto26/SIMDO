<?php

namespace App\Services\Formula;

use RuntimeException;

/**
 * Parses a formula string (e.g. "IF(status == 'aktif', 'Ya', 'Tidak')") into an
 * AST of plain arrays. This is a whitelist-only recursive-descent parser: it
 * never uses eval()/create_function(), and any function name outside
 * FormulaEvaluator::SUPPORTED_FUNCTIONS is rejected at parse time.
 */
class FormulaParser
{
    /** @var list<array{type: string, value: string}> */
    private array $tokens;

    private int $position = 0;

    public function __construct(private readonly FormulaTokenizer $tokenizer)
    {
    }

    public function parse(string $formula): array
    {
        $this->tokens = $this->tokenizer->tokenize($formula);
        $this->position = 0;

        $expression = $this->parseExpression();

        $this->expect('EOF');

        return $expression;
    }

    private function parseExpression(): array
    {
        $left = $this->parseOperand();

        if ($this->check('OP')) {
            $op = $this->advance()['value'];
            $right = $this->parseOperand();

            return ['type' => 'comparison', 'op' => $op, 'left' => $left, 'right' => $right];
        }

        return $left;
    }

    private function parseOperand(): array
    {
        $token = $this->peek();

        return match ($token['type']) {
            'STRING' => $this->parseStringLiteral(),
            'NUMBER' => $this->parseNumberLiteral(),
            'IDENT' => $this->parseIdentifierOrCall(),
            default => throw new RuntimeException("Formula tidak valid: token tidak terduga '{$token['value']}'."),
        };
    }

    private function parseStringLiteral(): array
    {
        $token = $this->advance();

        return ['type' => 'literal', 'value' => $token['value']];
    }

    private function parseNumberLiteral(): array
    {
        $token = $this->advance();
        $value = str_contains($token['value'], '.') ? (float) $token['value'] : (int) $token['value'];

        return ['type' => 'literal', 'value' => $value];
    }

    private function parseIdentifierOrCall(): array
    {
        $token = $this->advance();
        $name = $token['value'];

        if ($this->check('LPAREN')) {
            if (! in_array(strtoupper($name), FormulaEvaluator::SUPPORTED_FUNCTIONS, true)) {
                throw new RuntimeException("Fungsi formula tidak dikenal: {$name}. Fungsi yang didukung: ".implode(', ', FormulaEvaluator::SUPPORTED_FUNCTIONS).'.');
            }

            $this->advance(); // consume LPAREN
            $args = [];

            if (! $this->check('RPAREN')) {
                $args[] = $this->parseExpression();

                while ($this->check('COMMA')) {
                    $this->advance();
                    $args[] = $this->parseExpression();
                }
            }

            $this->expect('RPAREN');

            return ['type' => 'call', 'name' => strtoupper($name), 'args' => $args];
        }

        return ['type' => 'identifier', 'name' => $name];
    }

    private function peek(): array
    {
        return $this->tokens[$this->position];
    }

    private function check(string $type): bool
    {
        return $this->peek()['type'] === $type;
    }

    private function advance(): array
    {
        $token = $this->tokens[$this->position];
        $this->position++;

        return $token;
    }

    private function expect(string $type): array
    {
        if (! $this->check($type)) {
            $token = $this->peek();

            throw new RuntimeException("Formula tidak valid: mengharapkan {$type}, ditemukan '{$token['value']}'.");
        }

        return $this->advance();
    }
}
