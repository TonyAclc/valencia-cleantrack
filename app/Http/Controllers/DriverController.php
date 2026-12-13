<?php

namespace App\Http\Controllers;

use App\Models\RouteStop;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DriverController extends Controller
{
    /**
     * Display the Driver Mobile Console (Android GPS & Route Waypoint Logger).
     */
    public function index(Request $request): View
    {
        // 6 Official Valencia City CENRO Compactor Units with verified PhilAtlas / OpenStreetMap route stops
        $units = [
            [
                'id' => 'compactor-01',
                'name' => 'Compactor-01',
                'plate' => 'SAB-1024',
                'capacity_tons' => 6.5,
                'driver' => 'Edgar Montemayor',
                'driver_id' => 'DRV-2026-01',
                'phone' => '0917-882-4001',
                'cluster' => 'Cluster A (Urban Core)',
                'waste_stream' => 'Biodegradable (Malata)',
                'shift' => '05:30 AM – 01:30 PM',
                'fuel' => 84,
                'stops' => [
                    ['id' => 's1', 'barangay' => 'Poblacion', 'checkpoint' => 'Valencia Public Market & MRF', 'lat' => 7.9073, 'lng' => 125.0920, 'est_tons' => 1.8, 'eta' => '06:15 AM', 'done' => true, 'done_at' => '06:12 AM'],
                    ['id' => 's2', 'barangay' => 'Poblacion', 'checkpoint' => 'Purok 4 Commercial Strip', 'lat' => 7.9042, 'lng' => 125.0928, 'est_tons' => 1.4, 'eta' => '07:00 AM', 'done' => true, 'done_at' => '06:55 AM'],
                    ['id' => 's3', 'barangay' => 'Lumbo', 'checkpoint' => 'Brgy. Lumbo Hall & MRF', 'lat' => 7.8971, 'lng' => 125.0818, 'est_tons' => 1.3, 'eta' => '08:15 AM', 'done' => false, 'done_at' => null],
                    ['id' => 's4', 'barangay' => 'Lurugan', 'checkpoint' => 'Lurugan Sanitary Landfill (Weighbridge)', 'lat' => 7.9670, 'lng' => 125.0460, 'est_tons' => 0.0, 'eta' => '09:30 AM', 'done' => false, 'done_at' => null, 'is_landfill' => true],
                ],
            ],
            [
                'id' => 'compactor-02',
                'name' => 'Compactor-02',
                'plate' => 'SAB-1025',
                'capacity_tons' => 6.5,
                'driver' => 'Danilo Ramos',
                'driver_id' => 'DRV-2026-02',
                'phone' => '0917-882-4002',
                'cluster' => 'Cluster A & North Highway',
                'waste_stream' => 'Biodegradable (Malata)',
                'shift' => '05:30 AM – 01:30 PM',
                'fuel' => 76,
                'stops' => [
                    ['id' => 's1', 'barangay' => 'Batangan', 'checkpoint' => 'Brgy. Batangan Market & MRF', 'lat' => 7.9058, 'lng' => 125.1172, 'est_tons' => 1.6, 'eta' => '06:20 AM', 'done' => true, 'done_at' => '06:18 AM'],
                    ['id' => 's2', 'barangay' => 'Bagontaas', 'checkpoint' => 'Bagontaas Highway MRF', 'lat' => 7.9477, 'lng' => 125.1009, 'est_tons' => 1.5, 'eta' => '07:30 AM', 'done' => true, 'done_at' => '07:24 AM'],
                    ['id' => 's3', 'barangay' => 'Sugod', 'checkpoint' => 'Brgy. Sugod Proper MRF', 'lat' => 7.9432, 'lng' => 125.1189, 'est_tons' => 0.9, 'eta' => '08:20 AM', 'done' => false, 'done_at' => null],
                    ['id' => 's4', 'barangay' => 'Mailag', 'checkpoint' => 'Mailag Junction MRF', 'lat' => 7.9722, 'lng' => 125.1358, 'est_tons' => 1.3, 'eta' => '09:10 AM', 'done' => false, 'done_at' => null],
                    ['id' => 's5', 'barangay' => 'Colonia', 'checkpoint' => 'Brgy. Colonia MRF', 'lat' => 7.9903, 'lng' => 125.1163, 'est_tons' => 0.8, 'eta' => '10:00 AM', 'done' => false, 'done_at' => null],
                    ['id' => 's6', 'barangay' => 'Lurugan', 'checkpoint' => 'Lurugan Sanitary Landfill (Weighbridge)', 'lat' => 7.9670, 'lng' => 125.0460, 'est_tons' => 0.0, 'eta' => '11:00 AM', 'done' => false, 'done_at' => null, 'is_landfill' => true],
                ],
            ],
            [
                'id' => 'compactor-03',
                'name' => 'Compactor-03',
                'plate' => 'SAB-1026',
                'capacity_tons' => 6.5,
                'driver' => 'Jerry Villanueva',
                'driver_id' => 'DRV-2026-03',
                'phone' => '0917-882-4003',
                'cluster' => 'Cluster B (South Agri)',
                'waste_stream' => 'Residuals (Di-Malata)',
                'shift' => '06:00 AM – 02:00 PM',
                'fuel' => 91,
                'stops' => [
                    ['id' => 's1', 'barangay' => 'Pinatilan', 'checkpoint' => 'Pinatilan Crossing MRF', 'lat' => 7.8881, 'lng' => 125.1038, 'est_tons' => 0.8, 'eta' => '06:30 AM', 'done' => true, 'done_at' => '06:28 AM'],
                    ['id' => 's2', 'barangay' => 'Maapag', 'checkpoint' => 'Brgy. Maapag MRF', 'lat' => 7.8625, 'lng' => 125.1090, 'est_tons' => 0.9, 'eta' => '07:15 AM', 'done' => false, 'done_at' => null],
                    ['id' => 's3', 'barangay' => 'Catumbalon', 'checkpoint' => 'Catumbalon Highway MRF', 'lat' => 7.8494, 'lng' => 125.1013, 'est_tons' => 0.8, 'eta' => '08:00 AM', 'done' => false, 'done_at' => null],
                    ['id' => 's4', 'barangay' => 'Sinayawan', 'checkpoint' => 'Sinayawan Proper MRF', 'lat' => 7.8717, 'lng' => 125.1419, 'est_tons' => 1.0, 'eta' => '08:45 AM', 'done' => false, 'done_at' => null],
                    ['id' => 's5', 'barangay' => 'Mabuhay', 'checkpoint' => 'Brgy. Mabuhay MRF', 'lat' => 7.8440, 'lng' => 125.1354, 'est_tons' => 0.7, 'eta' => '09:30 AM', 'done' => false, 'done_at' => null],
                    ['id' => 's6', 'barangay' => 'Dagat-Kidavao', 'checkpoint' => 'Dagat-Kidavao Proper MRF', 'lat' => 7.8265, 'lng' => 125.1305, 'est_tons' => 0.7, 'eta' => '10:15 AM', 'done' => false, 'done_at' => null],
                    ['id' => 's7', 'barangay' => 'Banlag', 'checkpoint' => 'Brgy. Banlag MRF', 'lat' => 7.8340, 'lng' => 125.1684, 'est_tons' => 0.8, 'eta' => '11:00 AM', 'done' => false, 'done_at' => null],
                    ['id' => 's8', 'barangay' => 'Lurugan', 'checkpoint' => 'Lurugan Sanitary Landfill (Weighbridge)', 'lat' => 7.9670, 'lng' => 125.0460, 'est_tons' => 0.0, 'eta' => '12:30 PM', 'done' => false, 'done_at' => null, 'is_landfill' => true],
                ],
            ],
            [
                'id' => 'compactor-04',
                'name' => 'Compactor-04',
                'plate' => 'SAB-1027',
                'capacity_tons' => 6.5,
                'driver' => 'Rolando Quizon',
                'driver_id' => 'DRV-2026-04',
                'phone' => '0917-882-4004',
                'cluster' => 'Cluster C (East Corridor)',
                'waste_stream' => 'Residuals (Di-Malata)',
                'shift' => '06:00 AM – 02:00 PM',
                'fuel' => 68,
                'stops' => [
                    ['id' => 's1', 'barangay' => 'Tongantongan', 'checkpoint' => 'Brgy. Tongantongan MRF', 'lat' => 7.9100, 'lng' => 125.1635, 'est_tons' => 0.8, 'eta' => '06:35 AM', 'done' => true, 'done_at' => '06:30 AM'],
                    ['id' => 's2', 'barangay' => 'Laligan', 'checkpoint' => 'Brgy. Laligan MRF', 'lat' => 7.8864, 'lng' => 125.1806, 'est_tons' => 0.9, 'eta' => '07:20 AM', 'done' => false, 'done_at' => null],
                    ['id' => 's3', 'barangay' => 'Concepcion', 'checkpoint' => 'Brgy. Concepcion MRF', 'lat' => 7.8832, 'lng' => 125.2193, 'est_tons' => 0.8, 'eta' => '08:15 AM', 'done' => false, 'done_at' => null],
                    ['id' => 's4', 'barangay' => 'Kahaponan', 'checkpoint' => 'Kahaponan Junction MRF', 'lat' => 7.9410, 'lng' => 125.1571, 'est_tons' => 0.9, 'eta' => '09:10 AM', 'done' => false, 'done_at' => null],
                    ['id' => 's5', 'barangay' => 'Vintar', 'checkpoint' => 'Brgy. Vintar MRF', 'lat' => 7.9463, 'lng' => 125.1747, 'est_tons' => 0.6, 'eta' => '09:50 AM', 'done' => false, 'done_at' => null],
                    ['id' => 's6', 'barangay' => 'San Isidro', 'checkpoint' => 'Brgy. San Isidro MRF', 'lat' => 7.9590, 'lng' => 125.1934, 'est_tons' => 0.7, 'eta' => '10:30 AM', 'done' => false, 'done_at' => null],
                    ['id' => 's7', 'barangay' => 'Sinabuagan', 'checkpoint' => 'Brgy. Sinabuagan MRF', 'lat' => 7.9444, 'lng' => 125.2151, 'est_tons' => 0.6, 'eta' => '11:10 AM', 'done' => false, 'done_at' => null],
                    ['id' => 's8', 'barangay' => 'Lumbayao', 'checkpoint' => 'Brgy. Lumbayao MRF', 'lat' => 7.9464, 'lng' => 125.2458, 'est_tons' => 0.6, 'eta' => '11:50 AM', 'done' => false, 'done_at' => null],
                    ['id' => 's9', 'barangay' => 'Nabag-o', 'checkpoint' => 'Brgy. Nabag-o MRF', 'lat' => 7.9649, 'lng' => 125.1559, 'est_tons' => 0.5, 'eta' => '12:30 PM', 'done' => false, 'done_at' => null],
                    ['id' => 's10', 'barangay' => 'Lurugan', 'checkpoint' => 'Lurugan Sanitary Landfill (Weighbridge)', 'lat' => 7.9670, 'lng' => 125.0460, 'est_tons' => 0.0, 'eta' => '01:30 PM', 'done' => false, 'done_at' => null, 'is_landfill' => true],
                ],
            ],
            [
                'id' => 'compactor-05',
                'name' => 'Compactor-05',
                'plate' => 'SAB-1028',
                'capacity_tons' => 6.0,
                'driver' => 'Crisanto Bual',
                'driver_id' => 'DRV-2026-05',
                'phone' => '0917-882-4005',
                'cluster' => 'Cluster D (West Highlands)',
                'waste_stream' => 'Recyclables & Residuals',
                'shift' => '06:00 AM – 02:00 PM',
                'fuel' => 82,
                'stops' => [
                    ['id' => 's1', 'barangay' => 'Barobo', 'checkpoint' => 'Brgy. Barobo Hall & MRF', 'lat' => 7.9061, 'lng' => 125.0325, 'est_tons' => 1.1, 'eta' => '06:40 AM', 'done' => true, 'done_at' => '06:38 AM'],
                    ['id' => 's2', 'barangay' => 'Tugaya', 'checkpoint' => 'Brgy. Tugaya Upland MRF', 'lat' => 7.9159, 'lng' => 125.0163, 'est_tons' => 0.9, 'eta' => '07:30 AM', 'done' => false, 'done_at' => null],
                    ['id' => 's3', 'barangay' => 'Guinoyoran', 'checkpoint' => 'Guinoyoran Proper MRF', 'lat' => 7.8952, 'lng' => 125.0018, 'est_tons' => 1.5, 'eta' => '08:30 AM', 'done' => false, 'done_at' => null],
                    ['id' => 's4', 'barangay' => 'Lourdes', 'checkpoint' => 'Brgy. Lourdes Ridge MRF', 'lat' => 7.8961, 'lng' => 124.9502, 'est_tons' => 0.9, 'eta' => '09:45 AM', 'done' => false, 'done_at' => null],
                    ['id' => 's5', 'barangay' => 'Lurugan', 'checkpoint' => 'Lurugan Sanitary Landfill (Weighbridge)', 'lat' => 7.9670, 'lng' => 125.0460, 'est_tons' => 0.0, 'eta' => '11:30 AM', 'done' => false, 'done_at' => null, 'is_landfill' => true],
                ],
            ],
            [
                'id' => 'compactor-06',
                'name' => 'Compactor-06',
                'plate' => 'SAB-1029',
                'capacity_tons' => 7.0,
                'driver' => 'Arnel Mendoza',
                'driver_id' => 'DRV-2026-06',
                'phone' => '0917-882-4006',
                'cluster' => 'Cluster D (North-West & SLF)',
                'waste_stream' => 'Biodegradable & Landfill Transfer',
                'shift' => '05:30 AM – 01:30 PM',
                'fuel' => 79,
                'stops' => [
                    ['id' => 's1', 'barangay' => 'San Carlos', 'checkpoint' => 'Brgy. San Carlos MRF', 'lat' => 7.9618, 'lng' => 125.0729, 'est_tons' => 1.2, 'eta' => '06:25 AM', 'done' => true, 'done_at' => '06:20 AM'],
                    ['id' => 's2', 'barangay' => 'Lurugan', 'checkpoint' => 'Brgy. Lurugan Proper MRF', 'lat' => 7.9670, 'lng' => 125.0460, 'est_tons' => 1.5, 'eta' => '07:15 AM', 'done' => true, 'done_at' => '07:10 AM'],
                    ['id' => 's3', 'barangay' => 'Mt. Nebo', 'checkpoint' => 'Mt. Nebo Highland MRF', 'lat' => 7.9728, 'lng' => 124.9866, 'est_tons' => 1.1, 'eta' => '08:30 AM', 'done' => false, 'done_at' => null],
                    ['id' => 's4', 'barangay' => 'Lilingayon', 'checkpoint' => 'Brgy. Lilingayon MRF', 'lat' => 7.9937, 'lng' => 124.9694, 'est_tons' => 1.3, 'eta' => '09:45 AM', 'done' => false, 'done_at' => null],
                    ['id' => 's5', 'barangay' => 'Lurugan', 'checkpoint' => 'Lurugan Sanitary Landfill (Cell 2 Scale)', 'lat' => 7.9670, 'lng' => 125.0460, 'est_tons' => 0.0, 'eta' => '11:00 AM', 'done' => false, 'done_at' => null, 'is_landfill' => true],
                ],
            ],
        ];

        // Seed default route stops into database once if table is empty, then hydrate live persisted progress
        if (RouteStop::count() === 0) {
            foreach ($units as $u) {
                foreach ($u['stops'] as $idx => $s) {
                    RouteStop::updateOrCreate(
                        ['truck_code' => $u['id'], 'stop_key' => $s['id']],
                        [
                            'sort_order' => $idx + 1,
                            'barangay' => $s['barangay'],
                            'checkpoint' => $s['checkpoint'],
                            'lat' => $s['lat'],
                            'lng' => $s['lng'],
                            'est_tons' => $s['est_tons'],
                            'eta' => $s['eta'] ?? null,
                            'done' => (bool) ($s['done'] ?? false),
                            'done_at' => $s['done_at'] ?? null,
                            'is_landfill' => (bool) ($s['is_landfill'] ?? false),
                        ]
                    );
                }
            }
        }

        $savedStopsByTruck = RouteStop::orderBy('sort_order')->get()->groupBy('truck_code');
        foreach ($units as &$u) {
            if (isset($savedStopsByTruck[$u['id']])) {
                $u['stops'] = $savedStopsByTruck[$u['id']]->map(fn (RouteStop $rs) => [
                    'id' => $rs->stop_key,
                    'barangay' => $rs->barangay,
                    'checkpoint' => $rs->checkpoint,
                    'lat' => (float) $rs->lat,
                    'lng' => (float) $rs->lng,
                    'est_tons' => (float) $rs->est_tons,
                    'eta' => $rs->eta,
                    'done' => (bool) $rs->done,
                    'done_at' => $rs->done_at,
                    'is_landfill' => (bool) $rs->is_landfill,
                ])->values()->all();
            }
        }
        unset($u);

        $defaultUnitId = $request->user()?->truck_code ?: 'compactor-01';

        return view('driver.console', compact('units', 'defaultUnitId'));
    }
}
