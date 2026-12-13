<?php
$barangays = [
    'Guinoyoran', 'Bagontaas', 'Banlag', 'Barobo', 'Batangan', 
    'Catumbalon', 'Colonia', 'Concepcion', 'Dagat-Kidavao', 'Kahaponan', 
    'Laligan', 'Lilingayon', 'Lourdes', 'Lumbayao', 'Lumbo', 
    'Lurogan', 'Maapag', 'Mabuhay', 'Mailag', 'Mt. Nebo', 
    'Nabag-o', 'Pinatilan', 'Poblacion', 'San Carlos', 'San Isidro', 
    'Sinabuagan', 'Sinayawan', 'Sugod', 'Tongantongan', 'Tugaya', 'Vintar'
];

$opts = [
    'http' => [
        'header' => "User-Agent: ValenciaCleanTrack/1.0\r\n"
    ]
];
$context = stream_context_create($opts);

$output = [];
foreach ($barangays as $b) {
    $searchName = ($b === 'Mt. Nebo') ? 'Mount Nebo' : $b;
    $q = urlencode($searchName . ', Valencia, Bukidnon');
    $url = 'https://nominatim.openstreetmap.org/search?q=' . $q . '&format=json&limit=1';
    $resp = @file_get_contents($url, false, $context);
    if ($resp) {
        $data = json_decode($resp, true);
        if (!empty($data)) {
            $output[$b] = [
                'lat' => round((float)$data[0]['lat'], 5),
                'lng' => round((float)$data[0]['lon'], 5),
                'name' => $data[0]['display_name']
            ];
            echo "{$b}: lat={$output[$b]['lat']}, lng={$output[$b]['lng']}\n";
        } else {
            echo "{$b}: NOT_FOUND\n";
        }
    } else {
        echo "{$b}: REQUEST_FAILED\n";
    }
    usleep(1100000);
}

file_put_contents(__DIR__ . '/coords.json', json_encode($output, JSON_PRETTY_PRINT));
echo "Done!\n";
