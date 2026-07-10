<?php

namespace App\Services;

use App\Services\Formula\FormulaEvaluator;
use App\Services\Formula\FormulaParser;
use RuntimeException;
use Throwable;

class FormulaEngineService
{
    public function __construct(
        private readonly FormulaParser $parser,
        private readonly FormulaEvaluator $evaluator,
    ) {
    }

    /**
     * Evaluate a formula string against a context of placeholder values.
     *
     * @param  array<string, mixed>  $context
     *
     * @throws RuntimeException when the formula is invalid or references an unsupported function.
     */
    public function evaluate(string $formula, array $context): mixed
    {
        try {
            $ast = $this->parser->parse($formula);

            return $this->evaluator->evaluate($ast, $context);
        } catch (RuntimeException $e) {
            throw $e;
        } catch (Throwable $e) {
            throw new RuntimeException("Gagal mengevaluasi formula '{$formula}': {$e->getMessage()}");
        }
    }
}
