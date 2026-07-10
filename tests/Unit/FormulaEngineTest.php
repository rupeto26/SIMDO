<?php

namespace Tests\Unit;

use App\Services\Formula\FormulaEvaluator;
use App\Services\Formula\FormulaParser;
use App\Services\Formula\FormulaTokenizer;
use App\Services\Formula\LookupResolver;
use App\Services\Formula\TerbilangService;
use App\Services\FormulaEngineService;
use PHPUnit\Framework\TestCase;
use RuntimeException;

class FormulaEngineTest extends TestCase
{
    private FormulaEngineService $engine;

    protected function setUp(): void
    {
        parent::setUp();

        $parser = new FormulaParser(new FormulaTokenizer());
        $evaluator = new FormulaEvaluator(new TerbilangService(), new LookupResolver());
        $this->engine = new FormulaEngineService($parser, $evaluator);
    }

    public function test_datediff_computes_day_difference(): void
    {
        $result = $this->engine->evaluate('DATEDIFF(tanggal_mulai, tanggal_selesai)', [
            'tanggal_mulai' => '2026-01-01',
            'tanggal_selesai' => '2026-01-11',
        ]);

        $this->assertSame(10, $result);
    }

    public function test_terbilang_converts_number_to_indonesian_words(): void
    {
        $this->assertSame('Lima', $this->engine->evaluate('TERBILANG(jumlah)', ['jumlah' => 5]));
        $this->assertSame('Dua Puluh Lima', $this->engine->evaluate('TERBILANG(jumlah)', ['jumlah' => 25]));
        $this->assertSame('Seratus', $this->engine->evaluate('TERBILANG(jumlah)', ['jumlah' => 100]));
        $this->assertSame('Seribu Dua Ratus Tiga Puluh Empat', $this->engine->evaluate('TERBILANG(jumlah)', ['jumlah' => 1234]));
    }

    public function test_concat_joins_values(): void
    {
        $result = $this->engine->evaluate("CONCAT(nama, ' - ', nip)", [
            'nama' => 'Budi',
            'nip' => '12345',
        ]);

        $this->assertSame('Budi - 12345', $result);
    }

    public function test_today_returns_current_date(): void
    {
        $result = $this->engine->evaluate('TODAY()', []);

        $this->assertSame(now()->toDateString(), $result);
    }

    public function test_if_returns_true_branch_when_condition_matches(): void
    {
        $result = $this->engine->evaluate("IF(status == 'aktif', 'Ya', 'Tidak')", ['status' => 'aktif']);

        $this->assertSame('Ya', $result);
    }

    public function test_if_returns_false_branch_when_condition_does_not_match(): void
    {
        $result = $this->engine->evaluate("IF(status == 'aktif', 'Ya', 'Tidak')", ['status' => 'nonaktif']);

        $this->assertSame('Tidak', $result);
    }

    public function test_nested_function_calls_are_supported(): void
    {
        $result = $this->engine->evaluate("CONCAT('Sejumlah ', TERBILANG(jumlah), ' orang')", ['jumlah' => 3]);

        $this->assertSame('Sejumlah Tiga orang', $result);
    }

    public function test_unrecognized_function_is_rejected_at_parse_time(): void
    {
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Fungsi formula tidak dikenal: EVAL');

        $this->engine->evaluate("EVAL('1+1')", []);
    }

    public function test_reference_to_missing_placeholder_fails_clearly(): void
    {
        $this->expectException(RuntimeException::class);

        $this->engine->evaluate('TERBILANG(tidak_ada)', []);
    }

    public function test_malformed_formula_fails_clearly(): void
    {
        $this->expectException(RuntimeException::class);

        $this->engine->evaluate('TERBILANG(', []);
    }
}
