<?php
$opts = ['http' => ['header' => "User-Agent: ValenciaCleanTrack/1.0\r\n"]];
$ctx = stream_context_create($opts);

$tests = ['Guinoyuran, Valencia, Bukidnon', 'Guinoyuran, Bukidnon', 'Guinoyuran'];
foreach ($tests as $t) {
    $url = 'https://nominatim.openstreetmap.org/search?q=' . urlencode($t) . '&format=json&limit=1';
    $r = @file_get_contents($url, false, $ctx);
    if ($r) {
        $d = json_decode($r, true);
        if (!empty($d)) {
            echo "$t: lat={$d[0]['lat']}, lon={$d[0]['lon']} ({$d[0]['display_name']})\n";
            exit;
        }
    }
}
echo "Not found\n";
