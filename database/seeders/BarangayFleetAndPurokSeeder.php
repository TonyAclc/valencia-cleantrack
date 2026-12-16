<?php

namespace Database\Seeders;

use App\Models\Barangay;
use App\Models\DisposalTrip;
use App\Models\EcoAide;
use App\Models\PurokSchedule;
use App\Models\Truck;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class BarangayFleetAndPurokSeeder extends Seeder
{
    public function run(): void
    {
        // Updated Valencia City realistic Purok counts + 1 dedicated Garbage Truck, Driver & Contact per Barangay
        $fleetMap = [
            'poblacion'     => ['num' => '01', 'puroks' => 21, 'plate' => 'SAB-1001', 'driver' => 'Edgar Montemayor',    'phone' => '0917-882-4001', 'stream' => 'Biodegradable & Residual'],
            'bagontaas'     => ['num' => '02', 'puroks' => 15, 'plate' => 'SAB-1002', 'driver' => 'Danilo Ramos',        'phone' => '0917-882-4002', 'stream' => 'Biodegradable & Residual'],
            'lumbo'         => ['num' => '03', 'puroks' => 12, 'plate' => 'SAB-1003', 'driver' => 'Ramonito Salcedo',    'phone' => '0917-882-4003', 'stream' => 'Biodegradable & Residual'],
            'batangan'      => ['num' => '04', 'puroks' => 14, 'plate' => 'SAB-1004', 'driver' => 'Noel Cabanilla',      'phone' => '0917-882-4004', 'stream' => 'Biodegradable & Residual'],
            'pinatilan'     => ['num' => '05', 'puroks' => 9,  'plate' => 'SAB-1005', 'driver' => 'Jerry Villanueva',    'phone' => '0917-882-4005', 'stream' => 'Segregated Mixed'],
            'maapag'        => ['num' => '06', 'puroks' => 8,  'plate' => 'SAB-1006', 'driver' => 'Efren Baldoza',       'phone' => '0917-882-4006', 'stream' => 'Segregated Mixed'],
            'catumbalon'    => ['num' => '07', 'puroks' => 9,  'plate' => 'SAB-1007', 'driver' => 'Reynaldo Ocampo',     'phone' => '0917-882-4007', 'stream' => 'Segregated Mixed'],
            'sinayawan'     => ['num' => '08', 'puroks' => 10, 'plate' => 'SAB-1008', 'driver' => 'Alvin Magsaysay',     'phone' => '0917-882-4008', 'stream' => 'Biodegradable & Residual'],
            'mabuhay'       => ['num' => '09', 'puroks' => 7,  'plate' => 'SAB-1009', 'driver' => 'Nestor Baculio',      'phone' => '0917-882-4009', 'stream' => 'Segregated Mixed'],
            'dagat-kidavao' => ['num' => '10', 'puroks' => 7,  'plate' => 'SAB-1010', 'driver' => 'Celso Padillo',       'phone' => '0917-882-4010', 'stream' => 'Segregated Mixed'],
            'banlag'        => ['num' => '11', 'puroks' => 9,  'plate' => 'SAB-1011', 'driver' => 'Rodrigo Alcontin',    'phone' => '0917-882-4011', 'stream' => 'Biodegradable & Residual'],
            'tongantongan'  => ['num' => '12', 'puroks' => 10, 'plate' => 'SAB-1012', 'driver' => 'Rolando Quizon',      'phone' => '0917-882-4012', 'stream' => 'Biodegradable & Residual'],
            'laligan'       => ['num' => '13', 'puroks' => 8,  'plate' => 'SAB-1013', 'driver' => 'Dante Lumapay',       'phone' => '0917-882-4013', 'stream' => 'Segregated Mixed'],
            'concepcion'    => ['num' => '14', 'puroks' => 7,  'plate' => 'SAB-1014', 'driver' => 'Mario Gupit',         'phone' => '0917-882-4014', 'stream' => 'Segregated Mixed'],
            'kahaponan'     => ['num' => '15', 'puroks' => 10, 'plate' => 'SAB-1015', 'driver' => 'Erwin Saceda',        'phone' => '0917-882-4015', 'stream' => 'Biodegradable & Residual'],
            'vintar'        => ['num' => '16', 'puroks' => 7,  'plate' => 'SAB-1016', 'driver' => 'Gerry Pamaong',       'phone' => '0917-882-4016', 'stream' => 'Segregated Mixed'],
            'san-isidro'    => ['num' => '17', 'puroks' => 7,  'plate' => 'SAB-1017', 'driver' => 'Wilfredo Tandingan',  'phone' => '0917-882-4017', 'stream' => 'Segregated Mixed'],
            'sinabuagan'    => ['num' => '18', 'puroks' => 7,  'plate' => 'SAB-1018', 'driver' => 'Ruben Macabenta',     'phone' => '0917-882-4018', 'stream' => 'Segregated Mixed'],
            'lumbayao'      => ['num' => '19', 'puroks' => 7,  'plate' => 'SAB-1019', 'driver' => 'Lito Baguio',         'phone' => '0917-882-4019', 'stream' => 'Segregated Mixed'],
            'sugod'         => ['num' => '20', 'puroks' => 8,  'plate' => 'SAB-1020', 'driver' => 'Rogelio Neri',        'phone' => '0917-882-4020', 'stream' => 'Biodegradable & Residual'],
            'mailag'        => ['num' => '21', 'puroks' => 12, 'plate' => 'SAB-1021', 'driver' => 'Victoriano Dizon',    'phone' => '0917-882-4021', 'stream' => 'Biodegradable & Residual'],
            'colonia'       => ['num' => '22', 'puroks' => 9,  'plate' => 'SAB-1022', 'driver' => 'Bongbong Ledesma',    'phone' => '0917-882-4022', 'stream' => 'Segregated Mixed'],
            'nabag-o'       => ['num' => '23', 'puroks' => 8,  'plate' => 'SAB-1023', 'driver' => 'Arturo Gumapac',      'phone' => '0917-882-4023', 'stream' => 'Segregated Mixed'],
            'san-carlos'    => ['num' => '24', 'puroks' => 8,  'plate' => 'SAB-1024', 'driver' => 'Jovenal Pineda',      'phone' => '0917-882-4024', 'stream' => 'Biodegradable & Residual'],
            'lurugan'       => ['num' => '25', 'puroks' => 12, 'plate' => 'SAB-1025', 'driver' => 'Arnel Mendoza',       'phone' => '0917-882-4025', 'stream' => 'Biodegradable & Residual'],
            'barobo'        => ['num' => '26', 'puroks' => 8,  'plate' => 'SAB-1026', 'driver' => 'Crisanto Bual',       'phone' => '0917-882-4026', 'stream' => 'Segregated Mixed'],
            'tugaya'        => ['num' => '27', 'puroks' => 7,  'plate' => 'SAB-1027', 'driver' => 'Junrey Alforque',     'phone' => '0917-882-4027', 'stream' => 'Segregated Mixed'],
            'guinoyoran'    => ['num' => '28', 'puroks' => 12, 'plate' => 'SAB-1028', 'driver' => 'Ferdinand Tagupa',    'phone' => '0917-882-4028', 'stream' => 'Biodegradable & Residual'],
            'lourdes'       => ['num' => '29', 'puroks' => 7,  'plate' => 'SAB-1029', 'driver' => 'Armando Dalagan',     'phone' => '0917-882-4029', 'stream' => 'Segregated Mixed'],
            'mt-nebo'       => ['num' => '30', 'puroks' => 7,  'plate' => 'SAB-1030', 'driver' => 'Rico Sumalinog',      'phone' => '0917-882-4030', 'stream' => 'Segregated Mixed'],
            'lilingayon'    => ['num' => '31', 'puroks' => 9,  'plate' => 'SAB-1031', 'driver' => 'Marlon Cagampang',    'phone' => '0917-882-4031', 'stream' => 'Segregated Mixed'],
        ];

        // Notable local Valencia purok/sitio labels for authenticity
        $specialPurokLabels = [
            'poblacion' => [
                1 => 'Purok 1 (City Proper)',
                4 => 'Purok 4 (Public Market)',
                15 => 'Purok 15 (Hagkol Side)',
                20 => 'Purok 20-A (Subdivision)',
                21 => 'Purok 21 (Outer Proper)',
            ],
            'batangan' => [
                1 => 'Purok 1 / 1A (Highway)',
                4 => 'Purok 4 (Sitio Guan)',
                14 => 'Purok 14 (Sitio Malabuaya)',
            ],
            'lumbo' => [
                2 => 'Purok 2A (Bypass Rd.)',
                6 => 'Purok 6 (Sugarland Area)',
                10 => 'Purok 10 (Cabanuangan)',
            ],
            'bagontaas' => [
                2 => 'Purok 2 (Highway Proper)',
                7 => 'Purok 7 (Malingon)',
                15 => 'Purok 15 (Upper Bagontaas)',
            ],
        ];

        // Verified real street-grid coordinates for Brgy. Poblacion (West of Pulangi River — Sayre Hwy, M.L. Quezon, Catarata, Market)
        $poblacionCoords = [
            1  => [7.9070, 125.0912], // Purok 1 (City Proper / Sayre Hwy)
            2  => [7.9082, 125.0906], // Purok 2 (M.L. Quezon St.)
            3  => [7.9060, 125.0900], // Purok 3 (Central Commercial)
            4  => [7.9044, 125.0894], // Purok 4 (Public Market)
            5  => [7.9032, 125.0886], // Purok 5 (South Market / Sayre)
            6  => [7.9080, 125.0884], // Purok 6 (Mabini St.)
            7  => [7.9068, 125.0874], // Purok 7 (Kanlaon St.)
            8  => [7.9052, 125.0872], // Purok 8 (Catarata Central)
            9  => [7.9096, 125.0894], // Purok 9 (North Mabini)
            10 => [7.9104, 125.0876], // Purok 10 (Lapu-Lapu / Carnation)
            11 => [7.9094, 125.0916], // Purok 11 (North Sayre Hwy)
            12 => [7.9038, 125.0864], // Purok 12 (Jocel's Garden / West)
            13 => [7.9022, 125.0878], // Purok 13 (South Sayre Corridor)
            14 => [7.9092, 125.0856], // Purok 14 (Northwest Proper)
            15 => [7.9056, 125.0852], // Purok 15 (West Catarata)
            16 => [7.9076, 125.0858], // Purok 16 (West Laviña)
            17 => [7.9016, 125.0854], // Purok 17 (Sugarland Edge)
            18 => [7.9112, 125.0902], // Purok 18 (Upper North Proper)
            19 => [7.9048, 125.0910], // Purok 19 (Riverside Commercial)
            20 => [7.9086, 125.0840], // Purok 20 (Far West Residential)
            21 => [7.9073, 125.0832], // Purok 21 (Outer Laviña Ave.)
        ];

        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
        $dayWasteTypes = [
            'Monday'    => 'Biodegradable (Malata) & Residual',
            'Tuesday'   => 'Biodegradable (Malata) & Residual',
            'Wednesday' => 'Segregated (Biodegradable / Recyclable)',
            'Thursday'  => 'Biodegradable (Malata) & Residual',
            'Friday'    => 'Segregated (Biodegradable / Residual)',
            'Saturday'  => 'Residual & Recyclables (MRF Sweep)',
        ];

        // Remove legacy 6-compactor rows if switching to the 31-barangay dedicated fleet
        Truck::whereIn('code', ['compactor-01', 'compactor-02', 'compactor-03', 'compactor-04', 'compactor-05', 'compactor-06'])->delete();

        $barangays = Barangay::orderBy('id')->get();
        $todayName = now('Asia/Manila')->format('l');
        if (!in_array($todayName, $days, true)) {
            $todayName = 'Monday';
        }

        foreach ($barangays as $idx => $b) {
            $cfg = $fleetMap[$b->slug] ?? [
                'num' => str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT),
                'puroks' => max(7, (int) $b->purok_count),
                'plate' => 'SAB-' . (1001 + $idx),
                'driver' => $b->driver_name ?: 'CENRO Driver',
                'phone' => $b->driver_phone ?: '0917-882-4001',
                'stream' => 'Biodegradable & Residual',
            ];

            $truckCode = 'truck-' . $b->slug;
            $truckName = 'Brgy. ' . $b->name . ' Truck-' . $cfg['num'];

            // 1. Update Barangay record with its dedicated truck, driver, phone & updated purok count
            $b->update([
                'purok_count' => $cfg['puroks'],
                'truck_unit' => $truckName,
                'truck_plate' => $cfg['plate'],
                'driver_name' => $cfg['driver'],
                'driver_phone' => $cfg['phone'],
            ]);

            // 2. Seed Purok-by-Day split schedule (only if this barangay has no purok schedules yet)
            if (PurokSchedule::where('barangay_slug', $b->slug)->count() === 0) {
                $totalPuroks = $cfg['puroks'];
                $basePerDay = intdiv($totalPuroks, 6);
                $remainder = $totalPuroks % 6;

                $purokNum = 1;
                foreach ($days as $dayIdx => $dayName) {
                    $countForDay = $basePerDay + ($dayIdx < $remainder ? 1 : 0);
                    for ($j = 0; $j < $countForDay; $j++) {
                        $label = $specialPurokLabels[$b->slug][$purokNum] ?? ('Purok ' . $purokNum);
                        // Use verified real Poblacion street-grid coordinates (west of Pulangi River),
                        // or a clean non-overlapping golden-angle spiral for other barangays.
                        if ($b->slug === 'poblacion' && isset($poblacionCoords[$purokNum])) {
                            [$pLat, $pLng] = $poblacionCoords[$purokNum];
                        } else {
                            $angle = $purokNum * 2.399963; // golden angle (~137.5°) prevents radial stacking
                            $radius = 0.0022 + (sqrt($purokNum) * 0.0018);
                            $pLat = round((float) $b->lat + cos($angle) * $radius, 6);
                            $pLng = round((float) $b->lng + sin($angle) * $radius, 6);
                        }

                        $isFirstToday = ($dayName === $todayName && $j === 0);

                        PurokSchedule::create([
                            'barangay_slug' => $b->slug,
                            'barangay_name' => $b->name,
                            'purok_name' => $label,
                            'collection_day' => $dayName,
                            'time_window' => ($j % 2 === 0) ? '06:00 AM – 09:00 AM' : '09:00 AM – 11:30 AM',
                            'waste_type' => $dayWasteTypes[$dayName],
                            'lat' => $pLat,
                            'lng' => $pLng,
                            'collected' => $isFirstToday,
                            'collected_at' => $isFirstToday ? '07:15 AM' : null,
                            'sort_order' => $purokNum,
                        ]);

                        $purokNum++;
                    }
                }
            }

            // Pick a live purok inside this barangay for the truck's current GPS position
            $todayPuroks = PurokSchedule::where('barangay_slug', $b->slug)
                ->where('collection_day', $todayName)
                ->orderBy('sort_order')
                ->get();
            $activePurok = $todayPuroks->firstWhere('collected', false) ?? $todayPuroks->first();
            $truckLat = $activePurok ? (float) $activePurok->lat : (float) $b->lat;
            $truckLng = $activePurok ? (float) $activePurok->lng : (float) $b->lng;
            $locationLabel = $activePurok
                ? ($activePurok->purok_name . ', Brgy. ' . $b->name)
                : ('Brgy. ' . $b->name . ' Proper');

            // 3. Create / Update the Barangay's Dedicated Garbage Truck
            Truck::updateOrCreate(
                ['code' => $truckCode],
                [
                    'barangay_slug' => $b->slug,
                    'barangay_name' => $b->name,
                    'name' => $truckName,
                    'plate' => $cfg['plate'],
                    'driver_name' => $cfg['driver'],
                    'driver_phone' => $cfg['phone'],
                    'cluster' => $b->cluster,
                    'waste_stream' => $cfg['stream'],
                    'capacity_tons' => 5.0,
                    'current_tonnage' => round(1.4 + (($idx * 7) % 28) / 10, 1),
                    'fill_percent' => 35 + (($idx * 13) % 52),
                    'speed' => 16 + (($idx * 5) % 18),
                    'fuel' => 68 + (($idx * 7) % 28),
                    'status' => ($idx % 7 === 6) ? 'At Barobo SLF' : 'En Route',
                    'current_location' => $locationLabel,
                    'lat' => $truckLat,
                    'lng' => $truckLng,
                    'next_barangay' => $activePurok ? $activePurok->purok_name : $b->name,
                    'gps_updated_at' => now(),
                ]
            );

            // 4. Create / Update Dedicated Barangay LGU Portal Account ({slug}@valencia.gov.ph)
            User::firstOrCreate(
                ['email' => $b->slug . '@valencia.gov.ph'],
                [
                    'name' => $b->officer . ' — Brgy. ' . $b->name,
                    'password' => Hash::make('password123'),
                    'role' => 'barangay_lgu',
                    'barangay_slug' => $b->slug,
                    'truck_code' => null,
                    'phone' => $b->contact,
                    'is_active' => true,
                ]
            );

            // 5. Create / Update Dedicated Barangay Driver Account (driver.{slug}@valencia.gov.ph)
            User::firstOrCreate(
                ['email' => 'driver.' . $b->slug . '@valencia.gov.ph'],
                [
                    'name' => $cfg['driver'] . ' (' . $truckName . ')',
                    'password' => Hash::make('password123'),
                    'role' => 'driver',
                    'barangay_slug' => $b->slug,
                    'truck_code' => $truckCode,
                    'phone' => $cfg['phone'],
                    'is_active' => true,
                ]
            );

            // 6. Seed default Barangay Collection Crew (Eco-Aides / Palero) if none exist yet
            if (EcoAide::where('barangay_slug', $b->slug)->count() === 0) {
                EcoAide::create(['barangay_slug' => $b->slug, 'name' => 'Palero Crew 1 — Brgy. ' . $b->name, 'role' => 'Truck Helper (Palero)', 'area' => 'Assigned Route Puroks', 'contact' => $b->contact, 'on_duty' => true]);
                EcoAide::create(['barangay_slug' => $b->slug, 'name' => 'Palero Crew 2 — Brgy. ' . $b->name, 'role' => 'Truck Helper (Palero)', 'area' => 'Assigned Route Puroks', 'contact' => $b->contact, 'on_duty' => true]);
                EcoAide::create(['barangay_slug' => $b->slug, 'name' => $b->officer, 'role' => 'Barangay SWMO Coordinator', 'area' => 'Whole Barangay', 'contact' => $b->contact, 'on_duty' => true]);
            }
        }

        // Keep legacy demo shortcut accounts synced to Brgy. Poblacion & active
        User::where('email', 'admin@valencia.gov.ph')->update(['is_active' => true, 'phone' => '0917-882-2367']);
        User::where('email', 'barangay@valencia.gov.ph')->update(['barangay_slug' => 'poblacion', 'is_active' => true, 'phone' => '0917-882-1001']);
        User::where('email', 'driver@valencia.gov.ph')->update([
            'name' => 'Edgar Montemayor (Brgy. Poblacion Truck-01)',
            'barangay_slug' => 'poblacion',
            'truck_code' => 'truck-poblacion',
            'phone' => '0917-882-4001',
            'is_active' => true,
        ]);

        // 7. Seed initial Barobo Sanitary Landfill Disposal Trip Logs if empty
        if (DisposalTrip::count() === 0) {
            $seedTrips = [
                [
                    'code' => 'SLF-2026-101',
                    'barangay_slug' => 'poblacion',
                    'barangay_name' => 'Poblacion',
                    'truck_code' => 'truck-poblacion',
                    'truck_name' => 'Brgy. Poblacion Truck-01',
                    'plate' => 'SAB-1001',
                    'driver_name' => 'Edgar Montemayor',
                    'puroks_collected' => 'Purok 1 (City Proper), Purok 2, Purok 3, Purok 4 (Public Market)',
                    'puroks_count' => 4,
                    'est_tons' => 3.8,
                    'disposal_site' => 'Valencia City Sanitary Landfill (Purok 4, Brgy. Barobo)',
                    'logged_time' => '09:15 AM',
                ],
                [
                    'code' => 'SLF-2026-102',
                    'barangay_slug' => 'bagontaas',
                    'barangay_name' => 'Bagontaas',
                    'truck_code' => 'truck-bagontaas',
                    'truck_name' => 'Brgy. Bagontaas Truck-02',
                    'plate' => 'SAB-1002',
                    'driver_name' => 'Danilo Ramos',
                    'puroks_collected' => 'Purok 1, Purok 2 (Highway Proper), Purok 3',
                    'puroks_count' => 3,
                    'est_tons' => 3.1,
                    'disposal_site' => 'Valencia City Sanitary Landfill (Purok 4, Brgy. Barobo)',
                    'logged_time' => '09:42 AM',
                ],
                [
                    'code' => 'SLF-2026-103',
                    'barangay_slug' => 'batangan',
                    'barangay_name' => 'Batangan',
                    'truck_code' => 'truck-batangan',
                    'truck_name' => 'Brgy. Batangan Truck-04',
                    'plate' => 'SAB-1004',
                    'driver_name' => 'Noel Cabanilla',
                    'puroks_collected' => 'Purok 1 / 1A (Highway), Purok 2, Purok 3',
                    'puroks_count' => 3,
                    'est_tons' => 2.9,
                    'disposal_site' => 'Valencia City Sanitary Landfill (Purok 4, Brgy. Barobo)',
                    'logged_time' => '10:05 AM',
                ],
            ];
            foreach ($seedTrips as $trip) {
                DisposalTrip::updateOrCreate(['code' => $trip['code']], $trip);
            }
        }
    }
}
