<?php

namespace App\Services\Formula;

class TerbilangService
{
    private const ANGKA = [
        '', 'Satu', 'Dua', 'Tiga', 'Empat', 'Lima', 'Enam', 'Tujuh', 'Delapan', 'Sembilan',
        'Sepuluh', 'Sebelas',
    ];

    public function convert(int $number): string
    {
        if ($number < 0) {
            return 'Minus '.$this->convert(abs($number));
        }

        if ($number <= 11) {
            return self::ANGKA[$number];
        }

        if ($number < 20) {
            return $this->convert($number - 10).' Belas';
        }

        if ($number < 100) {
            $sisa = $number % 10;

            return trim($this->convert(intdiv($number, 10)).' Puluh '.($sisa > 0 ? $this->convert($sisa) : ''));
        }

        if ($number < 200) {
            $sisa = $number - 100;

            return trim('Seratus '.($sisa > 0 ? $this->convert($sisa) : ''));
        }

        if ($number < 1000) {
            $sisa = $number % 100;

            return trim($this->convert(intdiv($number, 100)).' Ratus '.($sisa > 0 ? $this->convert($sisa) : ''));
        }

        if ($number < 2000) {
            $sisa = $number - 1000;

            return trim('Seribu '.($sisa > 0 ? $this->convert($sisa) : ''));
        }

        if ($number < 1_000_000) {
            $sisa = $number % 1000;

            return trim($this->convert(intdiv($number, 1000)).' Ribu '.($sisa > 0 ? $this->convert($sisa) : ''));
        }

        if ($number < 1_000_000_000) {
            $sisa = $number % 1_000_000;

            return trim($this->convert(intdiv($number, 1_000_000)).' Juta '.($sisa > 0 ? $this->convert($sisa) : ''));
        }

        $sisa = $number % 1_000_000_000;

        return trim($this->convert(intdiv($number, 1_000_000_000)).' Miliar '.($sisa > 0 ? $this->convert($sisa) : ''));
    }
}
