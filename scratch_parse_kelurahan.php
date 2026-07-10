<?php
$sql = file_get_contents(__DIR__.'/scratch_wilayah_full.sql');

preg_match_all('/\(\'(\d{2}\.\d{2}\.\d{2}\.\d{4})\',\'((?:[^\'\\\\]|\\\\.|\'\')*)\'\)/', $sql, $matches, PREG_SET_ORDER);

$data = [];
foreach ($matches as $m) {
    $kode = $m[1];
    $nama = str_replace(["\\'", "''"], "'", $m[2]);
    $kecamatanKode = substr($kode, 0, 8);
    $data[$kecamatanKode][$kode] = $nama;
}

$totalKecamatan = count($data);
$totalKelurahan = array_sum(array_map('count', $data));
fwrite(STDERR, "kecamatan with kelurahan: $totalKecamatan, total kelurahan: $totalKelurahan\n");

$export = "<?php\n\nreturn ".var_export($data, true).";\n";
file_put_contents(__DIR__.'/database/seeders/data/wilayah_kelurahan.php', $export);
fwrite(STDERR, "written, file size: ".filesize(__DIR__.'/database/seeders/data/wilayah_kelurahan.php')." bytes\n");
