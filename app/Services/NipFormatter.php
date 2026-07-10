<?php

namespace App\Services;

class NipFormatter
{
    /**
     * Formats an 18-digit Indonesian civil servant NIP into its standard
     * spaced form (8-6-1-3): "198404092009032004" -> "19840409 200903 2 004".
     * Anything that isn't exactly 18 digits is returned unchanged.
     */
    public static function format(?string $nip): string
    {
        $nip = (string) $nip;
        $digitsOnly = preg_replace('/\D/', '', $nip);

        if (strlen($digitsOnly) !== 18) {
            return $nip;
        }

        return substr($digitsOnly, 0, 8).' '.substr($digitsOnly, 8, 6).' '.substr($digitsOnly, 14, 1).' '.substr($digitsOnly, 15, 3);
    }
}
