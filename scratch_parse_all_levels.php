<?php
$sql = file_get_contents(__DIR__.'/scratch_wilayah_full.sql');

function unescapeSqlString(string $s): string
{
    return str_replace(["\\'", "''"], "'", $s);
}

$rowPattern = '/\(\'([\d.]+)\',\'((?:[^\'\\\\]|\\\\.|\'\')*)\'\)/';
preg_match_all($rowPattern, $sql, $matches, PREG_SET_ORDER);

$provinsi = [];
$kabupaten = [];
$kecamatan = [];
$kelurahan = [];

foreach ($matches as $m) {
    $kode = $m[1];
    $nama = unescapeSqlString($m[2]);
    $parts = explode('.', $kode);

    if (count($parts) === 1) {
        $provinsi[$kode] = $nama;
    } elseif (count($parts) === 2) {
        $kabupaten[$kode] = $nama;
    } elseif (count($parts) === 3) {
        $kecamatan[$kode] = $nama;
    } elseif (count($parts) === 4) {
        $kecamatanKode = "{$parts[0]}.{$parts[1]}.{$parts[2]}";
        $kelurahan[$kecamatanKode][$kode] = $nama;
    }
}

fwrite(STDERR, 'provinsi: '.count($provinsi)."\n");
fwrite(STDERR, 'kabupaten: '.count($kabupaten)."\n");
fwrite(STDERR, 'kecamatan: '.count($kecamatan)."\n");
fwrite(STDERR, 'kecamatan-with-kelurahan: '.count($kelurahan).', total kelurahan: '.array_sum(array_map('count', $kelurahan))."\n");

// Nest provinsi -> kabupaten to match wilayah_provinsi_kabupaten.php's existing shape.
$provinsiOut = [];
foreach ($provinsi as $pKode => $pNama) {
    $provinsiOut[$pKode] = ['nama' => $pNama, 'kabupaten' => []];
}
foreach ($kabupaten as $kKode => $kNama) {
    $pKode = explode('.', $kKode)[0];
    if (isset($provinsiOut[$pKode])) {
        $provinsiOut[$pKode]['kabupaten'][$kKode] = $kNama;
    }
}

file_put_contents(
    __DIR__.'/database/seeders/data/wilayah_provinsi_kabupaten.php',
    "<?php\n\nreturn ".var_export($provinsiOut, true).";\n"
);
file_put_contents(
    __DIR__.'/database/seeders/data/wilayah_kecamatan.php',
    "<?php\n\nreturn ".var_export(array_reduce(array_keys($kecamatan), function ($carry, $kKode) use ($kecamatan) {
        $kabKode = implode('.', array_slice(explode('.', $kKode), 0, 2));
        $carry[$kabKode][$kKode] = $kecamatan[$kKode];
        return $carry;
    }, []), true).";\n"
);
file_put_contents(
    __DIR__.'/database/seeders/data/wilayah_kelurahan.php',
    "<?php\n\nreturn ".var_export($kelurahan, true).";\n"
);

fwrite(STDERR, "all 3 data files written\n");
