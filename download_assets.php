<?php
$files = [
    'jquery-3.6.0.min.js' => 'https://code.jquery.com/jquery-3.6.0.min.js',
    'jquery.dataTables.min.js' => 'https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js',
    'dataTables.bootstrap4.min.js' => 'https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap4.min.js',
    'dataTables.responsive.min.js' => 'https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js',
    'responsive.bootstrap4.min.js' => 'https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap4.min.js',
    'dataTables.indonesian.json' => 'https://cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json'
];

$dir = 'assets/js';
if (!is_dir($dir)) {
    mkdir($dir, 0777, true);
}

foreach ($files as $filename => $url) {
    $content = file_get_contents($url);
    if ($content !== false) {
        file_put_contents("$dir/$filename", $content);
        echo "Downloaded: $filename\n";
    } else {
        echo "Failed to download: $filename\n";
    }
}

echo "Done!\n"; 