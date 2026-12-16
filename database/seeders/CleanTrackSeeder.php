<?php

namespace Database\Seeders;

use App\Models\Barangay;
use App\Models\Complaint;
use App\Models\Truck;
use App\Models\User;
use App\Models\WeighbridgeLog;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CleanTrackSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Role-Based Demo Accounts
        $users = [
            [
                'name' => 'Engr. Macasarte (CENRO Chief)',
                'email' => 'admin@valencia.gov.ph',
                'password' => Hash::make('password123'),
                'role' => 'cenro_admin',
                'barangay_slug' => null,
                'truck_code' => null,
            ],
            [
                'name' => 'Hon. Roberto Delos Reyes (Brgy. Poblacion)',
                'email' => 'barangay@valencia.gov.ph',
                'password' => Hash::make('password123'),
                'role' => 'barangay_lgu',
                'barangay_slug' => 'poblacion',
                'truck_code' => null,
            ],
            [
                'name' => 'Edgar Montemayor (Compactor-01)',
                'email' => 'driver@valencia.gov.ph',
                'password' => Hash::make('password123'),
                'role' => 'driver',
                'barangay_slug' => null,
                'truck_code' => 'compactor-01',
            ],
        ];

        foreach ($users as $u) {
            User::updateOrCreate(['email' => $u['email']], $u);
        }

        // 2. All 31 Official Valencia City Barangays (Verified PhilAtlas / OpenStreetMap Coordinates)
        $barangays = [
            ['slug' => 'poblacion', 'name' => 'Poblacion', 'cluster' => 'Cluster A (Urban)', 'captain' => 'Hon. Roberto L. Delos Reyes', 'officer' => 'Kag. Elena Ramos (SWMO)', 'contact' => '0917-882-1001', 'lat' => 7.9073, 'lng' => 125.0920, 'purok_count' => 12, 'mrf_capacity' => 68, 'truck_unit' => 'Compactor-01', 'truck_plate' => 'SAB-1024', 'driver_name' => 'Edgar Montemayor', 'driver_phone' => '0917-882-4001', 'approach_road' => 'Sayre Highway / M.L. Quezon St.'],
            ['slug' => 'bagontaas', 'name' => 'Bagontaas', 'cluster' => 'Cluster A (Urban)', 'captain' => 'Hon. Rolando M. Santos', 'officer' => 'Kag. Nestor Tan (SWMO)', 'contact' => '0917-882-1002', 'lat' => 7.9477, 'lng' => 125.1009, 'purok_count' => 9, 'mrf_capacity' => 54, 'truck_unit' => 'Compactor-02', 'truck_plate' => 'SAB-1025', 'driver_name' => 'Danilo Ramos', 'driver_phone' => '0917-882-4002', 'approach_road' => 'Sayre Highway Northbound'],
            ['slug' => 'lumbo', 'name' => 'Lumbo', 'cluster' => 'Cluster A (Urban)', 'captain' => 'Hon. Vicente A. Perez', 'officer' => 'Kag. Maria Cruz (SWMO)', 'contact' => '0917-882-1003', 'lat' => 7.8971, 'lng' => 125.0818, 'purok_count' => 8, 'mrf_capacity' => 82, 'truck_unit' => 'Compactor-01', 'truck_plate' => 'SAB-1024', 'driver_name' => 'Edgar Montemayor', 'driver_phone' => '0917-882-4001', 'approach_road' => 'Sayre Highway Southbound / Lumbo Bypass'],
            ['slug' => 'batangan', 'name' => 'Batangan', 'cluster' => 'Cluster A (Urban)', 'captain' => 'Hon. Carmelo T. Silva', 'officer' => 'Kag. Jose Datu (SWMO)', 'contact' => '0917-882-1004', 'lat' => 7.9058, 'lng' => 125.1172, 'purok_count' => 10, 'mrf_capacity' => 76, 'truck_unit' => 'Compactor-02', 'truck_plate' => 'SAB-1025', 'driver_name' => 'Danilo Ramos', 'driver_phone' => '0917-882-4002', 'approach_road' => 'Batangan–Valencia Bridge Road'],
            ['slug' => 'pinatilan', 'name' => 'Pinatilan', 'cluster' => 'Cluster B (South)', 'captain' => 'Hon. Teodoro S. Villanueva', 'officer' => 'Kag. Mercy Bautista (SWMO)', 'contact' => '0917-882-1005', 'lat' => 7.8881, 'lng' => 125.1038, 'purok_count' => 6, 'mrf_capacity' => 48, 'truck_unit' => 'Compactor-03', 'truck_plate' => 'SAB-1026', 'driver_name' => 'Jerry Villanueva', 'driver_phone' => '0917-882-4003', 'approach_road' => 'Sayre Highway / Pinatilan Crossing'],
            ['slug' => 'maapag', 'name' => 'Maapag', 'cluster' => 'Cluster B (South)', 'captain' => 'Hon. Jose B. Baluyot', 'officer' => 'Kag. Lucia Mercado (SWMO)', 'contact' => '0917-882-1006', 'lat' => 7.8625, 'lng' => 125.1090, 'purok_count' => 6, 'mrf_capacity' => 67, 'truck_unit' => 'Compactor-03', 'truck_plate' => 'SAB-1026', 'driver_name' => 'Jerry Villanueva', 'driver_phone' => '0917-882-4003', 'approach_road' => 'Maapag Plains Access Road'],
            ['slug' => 'catumbalon', 'name' => 'Catumbalon', 'cluster' => 'Cluster B (South)', 'captain' => 'Hon. Ariston P. Lim', 'officer' => 'Kag. Anita Solis (SWMO)', 'contact' => '0917-882-1007', 'lat' => 7.8494, 'lng' => 125.1013, 'purok_count' => 7, 'mrf_capacity' => 61, 'truck_unit' => 'Compactor-03', 'truck_plate' => 'SAB-1026', 'driver_name' => 'Jerry Villanueva', 'driver_phone' => '0917-882-4003', 'approach_road' => 'Sayre Highway South / Catumbalon Rd.'],
            ['slug' => 'sinayawan', 'name' => 'Sinayawan', 'cluster' => 'Cluster B (South)', 'captain' => 'Hon. Ernesto P. Galvez', 'officer' => 'Kag. Jaime Lim (SWMO)', 'contact' => '0917-882-1008', 'lat' => 7.8717, 'lng' => 125.1419, 'purok_count' => 7, 'mrf_capacity' => 62, 'truck_unit' => 'Compactor-03', 'truck_plate' => 'SAB-1026', 'driver_name' => 'Jerry Villanueva', 'driver_phone' => '0917-882-4003', 'approach_road' => 'Valencia–Sinayawan Provincial Rd.'],
            ['slug' => 'mabuhay', 'name' => 'Mabuhay', 'cluster' => 'Cluster B (South)', 'captain' => 'Hon. Cesar S. Flores', 'officer' => 'Kag. Liza Pineda (SWMO)', 'contact' => '0917-882-1009', 'lat' => 7.8440, 'lng' => 125.1354, 'purok_count' => 6, 'mrf_capacity' => 42, 'truck_unit' => 'Compactor-03', 'truck_plate' => 'SAB-1026', 'driver_name' => 'Jerry Villanueva', 'driver_phone' => '0917-882-4003', 'approach_road' => 'Mabuhay–Sinayawan Feeder Rd.'],
            ['slug' => 'dagat-kidavao', 'name' => 'Dagat-Kidavao', 'cluster' => 'Cluster B (South)', 'captain' => 'Hon. Gil M. Magbanua', 'officer' => 'Kag. Rodolfo Cruz (SWMO)', 'contact' => '0917-882-1010', 'lat' => 7.8265, 'lng' => 125.1305, 'purok_count' => 7, 'mrf_capacity' => 43, 'truck_unit' => 'Compactor-03', 'truck_plate' => 'SAB-1026', 'driver_name' => 'Jerry Villanueva', 'driver_phone' => '0917-882-4003', 'approach_road' => 'Dagat-Kidavao Southern Highway'],
            ['slug' => 'banlag', 'name' => 'Banlag', 'cluster' => 'Cluster B (South)', 'captain' => 'Hon. Andres K. Sy', 'officer' => 'Kag. Benigno Ramos (SWMO)', 'contact' => '0917-882-1011', 'lat' => 7.8340, 'lng' => 125.1684, 'purok_count' => 7, 'mrf_capacity' => 64, 'truck_unit' => 'Compactor-03', 'truck_plate' => 'SAB-1026', 'driver_name' => 'Jerry Villanueva', 'driver_phone' => '0917-882-4003', 'approach_road' => 'Banlag–Dagat-Kidavao Rd.'],
            ['slug' => 'tongantongan', 'name' => 'Tongantongan', 'cluster' => 'Cluster C (North & East)', 'captain' => 'Hon. Lorenzo K. Perez', 'officer' => 'Kag. Sylvia Ramos (SWMO)', 'contact' => '0917-882-1012', 'lat' => 7.9100, 'lng' => 125.1635, 'purok_count' => 7, 'mrf_capacity' => 51, 'truck_unit' => 'Compactor-04', 'truck_plate' => 'SAB-1027', 'driver_name' => 'Rolando Quizon', 'driver_phone' => '0917-882-4004', 'approach_road' => 'Batangan–Tongantongan Rd.'],
            ['slug' => 'laligan', 'name' => 'Laligan', 'cluster' => 'Cluster C (North & East)', 'captain' => 'Hon. Romeo G. Luna', 'officer' => 'Kag. Tomas Roque (SWMO)', 'contact' => '0917-882-1013', 'lat' => 7.8864, 'lng' => 125.1806, 'purok_count' => 7, 'mrf_capacity' => 65, 'truck_unit' => 'Compactor-04', 'truck_plate' => 'SAB-1027', 'driver_name' => 'Rolando Quizon', 'driver_phone' => '0917-882-4004', 'approach_road' => 'Laligan East Corridor Rd.'],
            ['slug' => 'concepcion', 'name' => 'Concepcion', 'cluster' => 'Cluster C (North & East)', 'captain' => 'Hon. Oscar D. Pangan', 'officer' => 'Kag. Teresa Aquino (SWMO)', 'contact' => '0917-882-1014', 'lat' => 7.8832, 'lng' => 125.2193, 'purok_count' => 6, 'mrf_capacity' => 71, 'truck_unit' => 'Compactor-04', 'truck_plate' => 'SAB-1027', 'driver_name' => 'Rolando Quizon', 'driver_phone' => '0917-882-4004', 'approach_road' => 'Laligan–Concepcion Eastern Rd.'],
            ['slug' => 'kahaponan', 'name' => 'Kahaponan', 'cluster' => 'Cluster C (North & East)', 'captain' => 'Hon. Manuel E. Castro', 'officer' => 'Kag. Rita David (SWMO)', 'contact' => '0917-882-1015', 'lat' => 7.9410, 'lng' => 125.1571, 'purok_count' => 8, 'mrf_capacity' => 58, 'truck_unit' => 'Compactor-04', 'truck_plate' => 'SAB-1027', 'driver_name' => 'Rolando Quizon', 'driver_phone' => '0917-882-4004', 'approach_road' => 'Kahaponan–Vintar Rd.'],
            ['slug' => 'vintar', 'name' => 'Vintar', 'cluster' => 'Cluster C (North & East)', 'captain' => 'Hon. Raul M. Navarro', 'officer' => 'Kag. Paulina Cruz (SWMO)', 'contact' => '0917-882-1016', 'lat' => 7.9463, 'lng' => 125.1747, 'purok_count' => 6, 'mrf_capacity' => 47, 'truck_unit' => 'Compactor-04', 'truck_plate' => 'SAB-1027', 'driver_name' => 'Rolando Quizon', 'driver_phone' => '0917-882-4004', 'approach_road' => 'Vintar–San Isidro Junction'],
            ['slug' => 'san-isidro', 'name' => 'San Isidro', 'cluster' => 'Cluster C (North & East)', 'captain' => 'Hon. Ignacio C. Roxas', 'officer' => 'Kag. Rebecca Dizon (SWMO)', 'contact' => '0917-882-1017', 'lat' => 7.9590, 'lng' => 125.1934, 'purok_count' => 7, 'mrf_capacity' => 45, 'truck_unit' => 'Compactor-04', 'truck_plate' => 'SAB-1027', 'driver_name' => 'Rolando Quizon', 'driver_phone' => '0917-882-4004', 'approach_road' => 'San Isidro–Sinabuagan Rd.'],
            ['slug' => 'sinabuagan', 'name' => 'Sinabuagan', 'cluster' => 'Cluster C (North & East)', 'captain' => 'Hon. Gregorio T. Lopez', 'officer' => 'Kag. Armando Cruz (SWMO)', 'contact' => '0917-882-1018', 'lat' => 7.9444, 'lng' => 125.2151, 'purok_count' => 6, 'mrf_capacity' => 50, 'truck_unit' => 'Compactor-04', 'truck_plate' => 'SAB-1027', 'driver_name' => 'Rolando Quizon', 'driver_phone' => '0917-882-4004', 'approach_road' => 'Sinabuagan–Lumbayao Highway'],
            ['slug' => 'lumbayao', 'name' => 'Lumbayao', 'cluster' => 'Cluster C (North & East)', 'captain' => 'Hon. Mario S. Alcantara', 'officer' => 'Kag. Leonor Chavez (SWMO)', 'contact' => '0917-882-1019', 'lat' => 7.9464, 'lng' => 125.2458, 'purok_count' => 6, 'mrf_capacity' => 39, 'truck_unit' => 'Compactor-04', 'truck_plate' => 'SAB-1027', 'driver_name' => 'Rolando Quizon', 'driver_phone' => '0917-882-4004', 'approach_road' => 'Lumbayao Eastern Boundary Rd.'],
            ['slug' => 'sugod', 'name' => 'Sugod', 'cluster' => 'Cluster C (North & East)', 'captain' => 'Hon. Felipe N. Bato', 'officer' => 'Kag. Ramon Reyes (SWMO)', 'contact' => '0917-882-1020', 'lat' => 7.9432, 'lng' => 125.1189, 'purok_count' => 7, 'mrf_capacity' => 53, 'truck_unit' => 'Compactor-02', 'truck_plate' => 'SAB-1025', 'driver_name' => 'Danilo Ramos', 'driver_phone' => '0917-882-4002', 'approach_road' => 'Sugod–Bagontaas Highway'],
            ['slug' => 'mailag', 'name' => 'Mailag', 'cluster' => 'Cluster C (North & East)', 'captain' => 'Hon. Danilo G. Yap', 'officer' => 'Kag. Pedro Gomez (SWMO)', 'contact' => '0917-882-1021', 'lat' => 7.9722, 'lng' => 125.1358, 'purok_count' => 9, 'mrf_capacity' => 45, 'truck_unit' => 'Compactor-02', 'truck_plate' => 'SAB-1025', 'driver_name' => 'Danilo Ramos', 'driver_phone' => '0917-882-4002', 'approach_road' => 'Sayre Highway / Mailag Junction'],
            ['slug' => 'colonia', 'name' => 'Colonia', 'cluster' => 'Cluster C (North & East)', 'captain' => 'Hon. Hernando C. Ruiz', 'officer' => 'Kag. Clara Santos (SWMO)', 'contact' => '0917-882-1022', 'lat' => 7.9903, 'lng' => 125.1163, 'purok_count' => 7, 'mrf_capacity' => 59, 'truck_unit' => 'Compactor-02', 'truck_plate' => 'SAB-1025', 'driver_name' => 'Danilo Ramos', 'driver_phone' => '0917-882-4002', 'approach_road' => 'Mailag–Colonia Northern Rd.'],
            ['slug' => 'nabag-o', 'name' => 'Nabag-o', 'cluster' => 'Cluster C (North & East)', 'captain' => 'Hon. Ricardo F. Tolentino', 'officer' => 'Kag. Victor Gomez (SWMO)', 'contact' => '0917-882-1023', 'lat' => 7.9649, 'lng' => 125.1559, 'purok_count' => 6, 'mrf_capacity' => 44, 'truck_unit' => 'Compactor-04', 'truck_plate' => 'SAB-1027', 'driver_name' => 'Rolando Quizon', 'driver_phone' => '0917-882-4004', 'approach_road' => 'Mailag–Nabag-o Access Rd.'],
            ['slug' => 'san-carlos', 'name' => 'San Carlos', 'cluster' => 'Cluster D (West)', 'captain' => 'Hon. Alberto C. Morales', 'officer' => 'Kag. Joel Mendoza (SWMO)', 'contact' => '0917-882-1024', 'lat' => 7.9618, 'lng' => 125.0729, 'purok_count' => 7, 'mrf_capacity' => 53, 'truck_unit' => 'Compactor-06', 'truck_plate' => 'SAB-1029', 'driver_name' => 'Arnel Mendoza', 'driver_phone' => '0917-882-4006', 'approach_road' => 'Bagontaas–San Carlos Rd.'],
            ['slug' => 'lurugan', 'name' => 'Lurugan', 'cluster' => 'Cluster D (West)', 'captain' => 'Hon. Gabriel M. Valenzuela', 'officer' => 'Kag. Hector Navarro (SWMO)', 'contact' => '0917-882-1025', 'lat' => 7.9670, 'lng' => 125.0460, 'purok_count' => 9, 'mrf_capacity' => 74, 'truck_unit' => 'Compactor-06', 'truck_plate' => 'SAB-1029', 'driver_name' => 'Arnel Mendoza', 'driver_phone' => '0917-882-4006', 'approach_road' => 'Lurugan Sanitary Landfill Highway'],
            ['slug' => 'barobo', 'name' => 'Barobo', 'cluster' => 'Cluster D (West)', 'captain' => 'Hon. Samuel R. Ocampo', 'officer' => 'Kag. Daisy Beltran (SWMO)', 'contact' => '0917-882-1026', 'lat' => 7.9061, 'lng' => 125.0325, 'purok_count' => 6, 'mrf_capacity' => 52, 'truck_unit' => 'Compactor-05', 'truck_plate' => 'SAB-1028', 'driver_name' => 'Crisanto Bual', 'driver_phone' => '0917-882-4005', 'approach_road' => 'Valencia–Barobo West Rd.'],
            ['slug' => 'tugaya', 'name' => 'Tugaya', 'cluster' => 'Cluster D (West)', 'captain' => 'Hon. Eduardo T. Roxas', 'officer' => 'Kag. Sarah Diaz (SWMO)', 'contact' => '0917-882-1027', 'lat' => 7.9159, 'lng' => 125.0163, 'purok_count' => 6, 'mrf_capacity' => 51, 'truck_unit' => 'Compactor-05', 'truck_plate' => 'SAB-1028', 'driver_name' => 'Crisanto Bual', 'driver_phone' => '0917-882-4005', 'approach_road' => 'Barobo–Tugaya Upland Rd.'],
            ['slug' => 'guinoyoran', 'name' => 'Guinoyoran', 'cluster' => 'Cluster D (West)', 'captain' => 'Hon. Fernando B. Vega', 'officer' => 'Kag. Mario Lopez (SWMO)', 'contact' => '0917-882-1028', 'lat' => 7.8952, 'lng' => 125.0018, 'purok_count' => 10, 'mrf_capacity' => 49, 'truck_unit' => 'Compactor-05', 'truck_plate' => 'SAB-1028', 'driver_name' => 'Crisanto Bual', 'driver_phone' => '0917-882-4005', 'approach_road' => 'Guinoyoran Highland Highway'],
            ['slug' => 'lourdes', 'name' => 'Lourdes', 'cluster' => 'Cluster D (West)', 'captain' => 'Hon. Danilo C. Oledan', 'officer' => 'Kag. Gloria Santos (SWMO)', 'contact' => '0917-882-1029', 'lat' => 7.8961, 'lng' => 124.9502, 'purok_count' => 6, 'mrf_capacity' => 38, 'truck_unit' => 'Compactor-05', 'truck_plate' => 'SAB-1028', 'driver_name' => 'Crisanto Bual', 'driver_phone' => '0917-882-4005', 'approach_road' => 'Guinoyoran–Lourdes Ridge Rd.'],
            ['slug' => 'mt-nebo', 'name' => 'Mt. Nebo', 'cluster' => 'Cluster D (West)', 'captain' => 'Hon. Alfonso D. Cruz', 'officer' => 'Kag. Noli Santos (SWMO)', 'contact' => '0917-882-1030', 'lat' => 7.9728, 'lng' => 124.9866, 'purok_count' => 6, 'mrf_capacity' => 44, 'truck_unit' => 'Compactor-06', 'truck_plate' => 'SAB-1029', 'driver_name' => 'Arnel Mendoza', 'driver_phone' => '0917-882-4006', 'approach_road' => 'Lurugan–Mt. Nebo Highland Rd.'],
            ['slug' => 'lilingayon', 'name' => 'Lilingayon', 'cluster' => 'Cluster D (West)', 'captain' => 'Hon. Arturo V. Tan', 'officer' => 'Kag. Gloria Soriano (SWMO)', 'contact' => '0917-882-1031', 'lat' => 7.9937, 'lng' => 124.9694, 'purok_count' => 8, 'mrf_capacity' => 56, 'truck_unit' => 'Compactor-06', 'truck_plate' => 'SAB-1029', 'driver_name' => 'Arnel Mendoza', 'driver_phone' => '0917-882-4006', 'approach_road' => 'Mt. Nebo–Lilingayon Ridge Rd.'],
        ];

        foreach ($barangays as $b) {
            Barangay::updateOrCreate(['slug' => $b['slug']], $b);
        }

        // 3. 6 Official CENRO Compactor Units
        $trucks = [
            ['code' => 'compactor-01', 'name' => 'Compactor-01', 'plate' => 'SAB-1024', 'driver_name' => 'Edgar Montemayor', 'driver_phone' => '0917-882-4001', 'cluster' => 'Cluster A (Urban Core)', 'waste_stream' => 'Biodegradable (Malata)', 'capacity_tons' => 6.5, 'current_tonnage' => 4.8, 'fill_percent' => 72, 'speed' => 22, 'fuel' => 84, 'status' => 'En Route', 'current_location' => 'Poblacion Proper', 'lat' => 7.9073, 'lng' => 125.0920, 'next_barangay' => 'Lumbo'],
            ['code' => 'compactor-02', 'name' => 'Compactor-02', 'plate' => 'SAB-1025', 'driver_name' => 'Danilo Ramos', 'driver_phone' => '0917-882-4002', 'cluster' => 'Cluster A & North Highway', 'waste_stream' => 'Biodegradable (Malata)', 'capacity_tons' => 6.5, 'current_tonnage' => 5.6, 'fill_percent' => 86, 'speed' => 18, 'fuel' => 76, 'status' => 'En Route', 'current_location' => 'Sayre Highway, Bagontaas', 'lat' => 7.9477, 'lng' => 125.1009, 'next_barangay' => 'Sugod'],
            ['code' => 'compactor-03', 'name' => 'Compactor-03', 'plate' => 'SAB-1026', 'driver_name' => 'Jerry Villanueva', 'driver_phone' => '0917-882-4003', 'cluster' => 'Cluster B (South Agri)', 'waste_stream' => 'Residuals (Di-Malata)', 'capacity_tons' => 6.5, 'current_tonnage' => 3.5, 'fill_percent' => 54, 'speed' => 32, 'fuel' => 91, 'status' => 'En Route', 'current_location' => 'Brgy. Pinatilan Crossing', 'lat' => 7.8881, 'lng' => 125.1038, 'next_barangay' => 'Maapag'],
            ['code' => 'compactor-04', 'name' => 'Compactor-04', 'plate' => 'SAB-1027', 'driver_name' => 'Rolando Quizon', 'driver_phone' => '0917-882-4004', 'cluster' => 'Cluster C (East Corridor)', 'waste_stream' => 'Residuals (Di-Malata)', 'capacity_tons' => 6.5, 'current_tonnage' => 4.1, 'fill_percent' => 63, 'speed' => 28, 'fuel' => 68, 'status' => 'En Route', 'current_location' => 'Brgy. Tongantongan', 'lat' => 7.9100, 'lng' => 125.1635, 'next_barangay' => 'Laligan'],
            ['code' => 'compactor-05', 'name' => 'Compactor-05', 'plate' => 'SAB-1028', 'driver_name' => 'Crisanto Bual', 'driver_phone' => '0917-882-4005', 'cluster' => 'Cluster D (West Highlands)', 'waste_stream' => 'Recyclables & Residuals', 'capacity_tons' => 6.0, 'current_tonnage' => 2.8, 'fill_percent' => 47, 'speed' => 24, 'fuel' => 82, 'status' => 'En Route', 'current_location' => 'Brgy. Barobo Proper', 'lat' => 7.9061, 'lng' => 125.0325, 'next_barangay' => 'Tugaya'],
            ['code' => 'compactor-06', 'name' => 'Compactor-06', 'plate' => 'SAB-1029', 'driver_name' => 'Arnel Mendoza', 'driver_phone' => '0917-882-4006', 'cluster' => 'Cluster D (North-West & SLF)', 'waste_stream' => 'Biodegradable & Landfill Transfer', 'capacity_tons' => 7.0, 'current_tonnage' => 6.2, 'fill_percent' => 89, 'speed' => 0, 'fuel' => 79, 'status' => 'At Landfill', 'current_location' => 'Lurugan Sanitary Landfill', 'lat' => 7.9670, 'lng' => 125.0460, 'next_barangay' => 'Mt. Nebo'],
        ];

        foreach ($trucks as $t) {
            Truck::updateOrCreate(['code' => $t['code']], $t);
        }

        // 4. Initial Citizen Complaints
        $complaints = [
            ['code' => 'VAL-2026-081', 'reporter_name' => 'Maria Santos', 'phone' => '0917-823-4512', 'barangay' => 'Poblacion', 'purok' => 'Purok 4', 'address' => 'Purok 4, Near Public Market', 'type' => 'Uncollected Household Waste', 'details' => 'Biodegradable bags left on sidewalk since 7 AM.', 'photo_url' => 'https://images.unsplash.com/photo-1605600659873-d808a13e4d2a?w=400&q=80', 'status' => 'Pending', 'assigned_truck' => null, 'action_note' => 'Awaiting CENRO dispatch'],
            ['code' => 'VAL-2026-079', 'reporter_name' => 'Junrey Alfeche', 'phone' => '0928-112-9043', 'barangay' => 'Bagontaas', 'purok' => 'Purok 7', 'address' => 'Purok 7, Beside Daycare Center', 'type' => 'Illegal Dumping Site', 'details' => 'Construction debris and mixed plastics piled up near creek.', 'photo_url' => 'https://images.unsplash.com/photo-1532996122724-e3c354a0b15b?w=400&q=80', 'status' => 'Dispatched', 'assigned_truck' => 'Compactor-02', 'action_note' => 'Compactor-02 dispatched for cleanup'],
            ['code' => 'VAL-2026-074', 'reporter_name' => 'Elena Carreon', 'phone' => '0905-443-8871', 'barangay' => 'Mailag', 'purok' => 'Purok 2', 'address' => 'Purok 2 Highway Corner', 'type' => 'Overflowing Public Bin', 'details' => 'Barangay segregation bin overflowing with cardboard boxes.', 'photo_url' => 'https://images.unsplash.com/photo-1528323273322-d81458248d40?w=400&q=80', 'status' => 'Pending', 'assigned_truck' => null, 'action_note' => 'Queued for review'],
        ];

        foreach ($complaints as $c) {
            Complaint::updateOrCreate(['code' => $c['code']], $c);
        }

        // 5. Initial Lurugan Landfill Weighbridge Logs
        $logs = [
            ['ticket' => 'WB-2026-1048', 'logged_time' => '10:45 AM', 'truck_name' => 'Compactor-06', 'plate' => 'SAB-1029', 'driver_name' => 'Arnel Mendoza', 'sector' => 'Landfill Transfer', 'gross_tons' => 14.20, 'tare_tons' => 8.00, 'net_tons' => 6.20, 'cell' => 'Cell 2 Dump Face'],
            ['ticket' => 'WB-2026-1045', 'logged_time' => '09:30 AM', 'truck_name' => 'Compactor-02', 'plate' => 'SAB-1025', 'driver_name' => 'Danilo Ramos', 'sector' => 'Cluster A (Commercial)', 'gross_tons' => 13.80, 'tare_tons' => 8.20, 'net_tons' => 5.60, 'cell' => 'Cell 2 Dump Face'],
            ['ticket' => 'WB-2026-1041', 'logged_time' => '08:50 AM', 'truck_name' => 'Compactor-01', 'plate' => 'SAB-1024', 'driver_name' => 'Edgar Montemayor', 'sector' => 'Cluster A (Urban)', 'gross_tons' => 12.90, 'tare_tons' => 8.10, 'net_tons' => 4.80, 'cell' => 'Central Composting'],
        ];

        foreach ($logs as $l) {
            WeighbridgeLog::updateOrCreate(['ticket' => $l['ticket']], $l);
        }

        // Upgrade to 31 Dedicated Barangay Trucks & Purok-by-Day Schedules
        $this->call(BarangayFleetAndPurokSeeder::class);
    }
}
