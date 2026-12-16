<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CENRO Command Center | Valencia CleanTrack</title>

    <!-- Tailwind CSS (CDN) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#f0fdf4',
                            100: '#dcfce7',
                            200: '#bbf7d0',
                            500: '#22c55e',
                            600: '#16a34a',
                            700: '#15803d',
                            800: '#166534',
                            900: '#14532d',
                        },
                        gold: {
                            50: '#fffbeb',
                            100: '#fef3c7',
                            400: '#fbbf24',
                            500: '#f59e0b',
                            600: '#d97706',
                        }
                    },
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'Inter', 'sans-serif'],
                        heading: ['Plus Jakarta Sans', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Leaflet CSS & JS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>

    <!-- Scroll-Morph & Fluid Motion Engine -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script defer src="{{ asset('js/motion.js') }}"></script>

    <style>
        [x-cloak] { display: none !important; }
        html {
            scrollbar-gutter: stable;
            overflow-y: scroll;
        }

        .custom-scrollbar::-webkit-scrollbar { width: 5px; height: 5px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #f8fafc; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
        
        .pulse-subtle {
            box-shadow: 0 0 0 0 rgba(22, 163, 74, 0.4);
            animation: pulse-ring 2.5s infinite cubic-bezier(0.66, 0, 0, 1);
        }
        @keyframes pulse-ring {
            to { box-shadow: 0 0 0 10px rgba(22, 163, 74, 0); }
        }

        @media print {
            body * { visibility: hidden; }
            #printable-report, #printable-report * { visibility: visible; }
            #printable-report { position: absolute; left: 0; top: 0; width: 100%; margin: 0; padding: 20px; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 font-sans antialiased min-h-screen flex" x-data="adminApp()" x-init="initAdmin()">

    <!-- Mobile Backdrop -->
    <div x-show="mobileSidebarOpen" x-transition.opacity @click="mobileSidebarOpen = false"
         class="fixed inset-0 bg-slate-900/40 backdrop-blur-xs z-30 lg:hidden no-print" x-cloak></div>

    <!-- ======================================================== -->
    <!-- SLIM & MINIMAL LEFT SIDEBAR (RESPONSIVE DRAWER)          -->
    <!-- ======================================================== -->
    <aside :class="mobileSidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
           class="fixed lg:sticky top-0 left-0 w-56 bg-white border-r border-slate-200/90 flex flex-col shrink-0 min-h-screen h-screen z-40 lg:z-30 shadow-lg lg:shadow-2xs transition-transform duration-300 no-print">
        
        <!-- App Branding -->
        <div class="px-5 py-4 border-b border-slate-100 flex items-center gap-2.5">
            <div class="w-8 h-8 rounded-lg bg-brand-600 flex items-center justify-center text-white font-bold shrink-0 shadow-xs">
                <i data-lucide="shield-check" class="w-4 h-4"></i>
            </div>
            <div>
                <h1 class="font-heading font-bold text-xs text-slate-900 leading-tight">CleanTrack</h1>
                <p class="text-[10px] text-slate-400 font-medium">CENRO Admin</p>
            </div>
        </div>

        <!-- Navigation Links -->
        <nav class="p-3 space-y-1 flex-1 custom-scrollbar overflow-y-auto text-xs">
            
            <!-- Nav 1: Fleet & Live Map -->
            <button @click="switchTab('dispatch')" 
                    :class="activeTab === 'dispatch' ? 'bg-slate-100 text-slate-900 font-bold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50 font-medium'" 
                    class="w-full flex items-center gap-2.5 py-2 px-3 rounded-xl transition-colors">
                <i data-lucide="map-pin" class="w-4 h-4 text-slate-500"></i>
                <span>Live Fleet Map</span>
            </button>

            <!-- Nav 2: Citizen Incidents -->
            <button @click="switchTab('triage')" 
                    :class="activeTab === 'triage' ? 'bg-slate-100 text-slate-900 font-bold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50 font-medium'" 
                    class="w-full flex items-center justify-between py-2 px-3 rounded-xl transition-colors">
                <div class="flex items-center gap-2.5">
                    <i data-lucide="inbox" class="w-4 h-4 text-slate-500"></i>
                    <span>Complaints</span>
                </div>
                <span x-show="pendingTicketsCount > 0" class="px-1.5 py-0.2 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800" x-text="pendingTicketsCount"></span>
            </button>

            <!-- Nav 3: Barobo Sanitary Landfill Disposal Logs -->
            <button @click="switchTab('weighbridge')" 
                    :class="activeTab === 'weighbridge' ? 'bg-slate-100 text-slate-900 font-bold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50 font-medium'" 
                    class="w-full flex items-center justify-between py-2 px-3 rounded-xl transition-colors">
                <div class="flex items-center gap-2.5">
                    <i data-lucide="truck" class="w-4 h-4 text-slate-500"></i>
                    <span>Barobo Disposal</span>
                </div>
                <span class="px-1.5 py-0.2 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800" x-text="disposalTrips.length"></span>
            </button>

            <!-- Nav 4: 31 Barangays Live Daily Monitor -->
            <button @click="switchTab('mrf')" 
                    :class="activeTab === 'mrf' ? 'bg-slate-100 text-slate-900 font-bold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50 font-medium'" 
                    class="w-full flex items-center gap-2.5 py-2 px-3 rounded-xl transition-colors">
                <i data-lucide="building-2" class="w-4 h-4 text-slate-500"></i>
                <span>31 Barangays</span>
            </button>

            <!-- Nav 5: Staff Accounts -->
            <button @click="switchTab('users')" 
                    :class="activeTab === 'users' ? 'bg-slate-100 text-slate-900 font-bold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50 font-medium'" 
                    class="w-full flex items-center justify-between py-2 px-3 rounded-xl transition-colors">
                <div class="flex items-center gap-2.5">
                    <i data-lucide="users" class="w-4 h-4 text-slate-500"></i>
                    <span>Staff Accounts</span>
                </div>
                <div class="flex items-center gap-1">
                    <span x-show="passwordResetRequests.length > 0" x-cloak
                          class="px-1.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800 animate-pulse"
                          x-text="passwordResetRequests.length + ' Reset'"></span>
                    <span x-show="passwordResetRequests.length === 0 && staffUsers.length > 0"
                          class="px-1.5 py-0.2 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600"
                          x-text="staffUsers.length"></span>
                </div>
            </button>

        </nav>

        <!-- Shortcuts & User Info -->
        <div class="p-3 border-t border-slate-100 space-y-1 text-xs">
            <a href="{{ route('landing') }}" class="w-full flex items-center gap-2 py-1.5 px-3 rounded-lg text-slate-500 hover:text-slate-900 hover:bg-slate-50 transition-colors">
                <i data-lucide="external-link" class="w-3.5 h-3.5 text-slate-400"></i>
                <span>Public Citizen Portal</span>
            </a>
            <button @click="openBroadcastModal = true" class="w-full flex items-center gap-2 py-1.5 px-3 rounded-lg text-slate-500 hover:text-slate-900 hover:bg-slate-50 transition-colors">
                <i data-lucide="megaphone" class="w-3.5 h-3.5 text-amber-500"></i>
                <span>Citywide Advisory</span>
            </button>
            <button @click="openReportModal = true" class="w-full flex items-center gap-2 py-1.5 px-3 rounded-lg text-slate-500 hover:text-slate-900 hover:bg-slate-50 transition-colors">
                <i data-lucide="printer" class="w-3.5 h-3.5 text-slate-400"></i>
                <span>Print Daily Log</span>
            </button>
            <button @click="openPasswordModal = true" class="w-full flex items-center gap-2 py-1.5 px-3 rounded-lg text-slate-500 hover:text-slate-900 hover:bg-slate-50 transition-colors">
                <i data-lucide="key-round" class="w-3.5 h-3.5 text-slate-400"></i>
                <span>Change Password</span>
            </button>
            <div class="pt-2 px-3 flex items-center justify-between gap-2 text-[11px] text-slate-500">
                <div class="flex items-center gap-1.5 truncate">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 shrink-0"></span>
                    <span class="truncate font-medium">{{ auth()->user()->name ?? 'CENRO Officer' }}</span>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="shrink-0">
                    @csrf
                    <button type="submit" class="text-[10px] font-semibold text-rose-600 hover:text-rose-700 hover:underline" title="Sign Out">Sign Out</button>
                </form>
            </div>
        </div>

    </aside>

    <!-- ======================================================== -->
    <!-- MAIN CONTENT AREA                                        -->
    <!-- ======================================================== -->
    <div class="flex-1 flex flex-col min-w-0 bg-slate-50">
        
        <!-- Top Minimal Executive Header -->
        <header data-scroll-header class="bg-white border-b border-slate-200/90 px-6 py-3 flex items-center justify-between sticky top-0 z-20 shadow-2xs no-print">
            
            <!-- Left: Mobile Drawer Button + Current Module Title -->
            <div class="flex items-center gap-3">
                <button @click="mobileSidebarOpen = !mobileSidebarOpen" class="lg:hidden p-1.5 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50" title="Toggle Menu">
                    <i data-lucide="menu" class="w-4 h-4"></i>
                </button>
                <h2 class="text-sm font-bold text-slate-900" x-text="tabTitles[activeTab]">Live Fleet Dispatch</h2>
                <span class="text-slate-300">|</span>
                <span class="text-xs text-slate-400 hidden sm:inline" x-text="tabSubtitles[activeTab]">Real-Time GPS Tracking</span>
            </div>

            <!-- Right: Status, Clock, Quick Export -->
            <div class="flex items-center gap-3 text-xs">
                <span class="inline-flex items-center gap-1.5 text-slate-500">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    <span class="font-medium hidden sm:inline">31 Barangays Online</span>
                </span>

                <span class="text-slate-300 hidden sm:inline">&bull;</span>

                <span class="font-mono text-slate-600 font-medium" x-text="currentTime">--:--:--</span>

                <button @click="openReportModal = true" class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-brand-600 hover:bg-brand-700 text-white transition-colors flex items-center gap-1.5 shadow-2xs active:scale-95">
                    <i data-lucide="printer" class="w-3.5 h-3.5"></i>
                    <span class="hidden md:inline">Print Log</span>
                </button>
            </div>

        </header>

        <!-- Main Body Content -->
        <main class="p-5 space-y-4 flex-1 max-w-[1600px] w-full mx-auto">
            
            <!-- ==================================================== -->
            <!-- COMPACT 1-ROW EXECUTIVE STAT STRIP (MINIMAL)         -->
            <!-- ==================================================== -->
            <div data-morph="stagger" data-morph-once class="grid grid-cols-2 lg:grid-cols-4 gap-3 no-print">
                
                <!-- Stat 1: Active Fleet -->
                <div @click="switchTab('dispatch')" 
                     class="morph-card px-4 py-2.5 rounded-xl bg-white border border-slate-200/80 shadow-2xs hover:border-slate-300 cursor-pointer flex items-center justify-between">
                    <div>
                        <div class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider">Barangay Fleet</div>
                        <div class="text-sm font-bold text-slate-900" x-text="trucks.length + ' Dedicated Trucks'">31 Dedicated Trucks</div>
                    </div>
                    <span class="text-[11px] font-semibold px-2 py-0.5 rounded-md"
                          :class="activeTrucksCount > 0 ? 'text-emerald-700 bg-emerald-50' : 'text-slate-600 bg-slate-100'"
                          x-text="activeTrucksCount + ' En Route'">0 En Route</span>
                </div>

                <!-- Stat 2: Today's Purok Progress -->
                <div @click="switchTab('mrf')" 
                     class="morph-card px-4 py-2.5 rounded-xl bg-white border border-slate-200/80 shadow-2xs hover:border-slate-300 cursor-pointer flex items-center justify-between">
                    <div>
                        <div class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider" x-text="'Today (' + todayDay + ') Puroks'">Today's Puroks</div>
                        <div class="text-sm font-bold text-slate-900" x-text="todayCollectedCount + ' / ' + todayScheduledCount + ' Collected'">0 / 0 Collected</div>
                    </div>
                    <span class="text-[11px] font-semibold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-md" x-text="todayCompletionPercent + '%'">0%</span>
                </div>

                <!-- Stat 3: Complaints -->
                <div @click="switchTab('triage'); triageStatusFilter = 'Pending'" 
                     class="morph-card px-4 py-2.5 rounded-xl bg-white border border-slate-200/80 shadow-2xs hover:border-slate-300 cursor-pointer flex items-center justify-between">
                    <div>
                        <div class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider">Complaints</div>
                        <div class="text-sm font-bold text-slate-900" x-text="pendingTicketsCount + ' Pending'">0 Pending</div>
                    </div>
                    <span class="text-[11px] text-slate-500 font-medium" x-text="tickets.length + ' Total'">0 Total</span>
                </div>

                <!-- Stat 4: Barobo Sanitary Landfill Trips -->
                <div @click="switchTab('weighbridge')" 
                     class="morph-card px-4 py-2.5 rounded-xl bg-white border border-slate-200/80 shadow-2xs hover:border-slate-300 cursor-pointer flex items-center justify-between">
                    <div>
                        <div class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider">Barobo SLF Trips</div>
                        <div class="text-sm font-bold text-slate-900" x-text="disposalTrips.length + ' Trips Logged'">0 Trips Logged</div>
                    </div>
                    <span class="text-[11px] text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-md font-semibold">Brgy. Barobo</span>
                </div>

            </div>

            <!-- ==================================================== -->
            <!-- TAB 1: FLEET & LIVE MAP                              -->
            <!-- ==================================================== -->
            <div x-show="activeTab === 'dispatch'" x-cloak class="panel-morph-enter space-y-4">

                <!-- LIVE PUBLIC ADVISORIES BAR (When active) -->
                <div x-show="activeAdvisories.length > 0" x-cloak class="p-3 rounded-xl bg-amber-50/90 border border-amber-200 flex items-center justify-between gap-3 no-print">
                    <div class="flex items-center gap-2 text-xs text-amber-950 min-w-0">
                        <span class="px-2 py-0.5 rounded bg-amber-600 text-white text-[10px] font-bold uppercase shrink-0">Live Advisory</span>
                        <span class="truncate"><strong x-text="activeAdvisories[0]?.title"></strong> — <span x-text="activeAdvisories[0]?.message"></span></span>
                    </div>
                    <button @click="dismissAdvisory(activeAdvisories[0].id)" class="text-[11px] font-bold text-amber-800 hover:text-amber-950 hover:underline shrink-0">End Broadcast</button>
                </div>

                <!-- LIVE INCOMING DRIVER HAZARDS & BARANGAY HAULING REQUESTS STRIP -->
                <div x-show="driverHazards.length > 0 || barangayHaulRequests.length > 0" class="grid grid-cols-1 lg:grid-cols-2 gap-3 no-print">
                    <!-- Driver Road Hazard Alerts -->
                    <div x-show="driverHazards.length > 0" class="p-3 rounded-xl bg-rose-50/80 border border-rose-200/90 space-y-2">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-1.5 text-xs font-bold text-rose-800">
                                <span class="w-2 h-2 rounded-full bg-rose-500 animate-ping"></span>
                                <span>Live Driver Hazard Alerts (<span x-text="driverHazards.length"></span>)</span>
                            </div>
                            <button @click="clearDriverHazards()" class="text-[10px] font-semibold text-rose-600 hover:underline">Clear All</button>
                        </div>
                        <div class="space-y-1.5 max-h-28 overflow-y-auto custom-scrollbar">
                            <template x-for="hz in driverHazards.slice(0, 4)" :key="hz.id">
                                <div class="px-2.5 py-1.5 rounded-lg bg-white border border-rose-100 flex items-center justify-between gap-2 text-[11px]">
                                    <div class="min-w-0 truncate">
                                        <span x-text="hz.icon"></span>
                                        <strong class="text-slate-800" x-text="hz.type"></strong>
                                        <span class="text-slate-500" x-text="' — ' + hz.unit + ' @ Brgy. ' + hz.barangay"></span>
                                    </div>
                                    <span class="text-[10px] font-mono text-slate-400 shrink-0" x-text="hz.time"></span>
                                </div>
                            </template>
                        </div>
                    </div>

                    <!-- Incoming Barangay LGU Hauling Requests (CENRO Approval & Dispatch Queue) -->
                    <div x-show="barangayHaulRequests.length > 0" class="p-3 rounded-xl bg-sky-50/80 border border-sky-200/90 space-y-2">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-1.5 text-xs font-bold text-sky-900">
                                <span class="w-2 h-2 rounded-full bg-sky-500 animate-pulse"></span>
                                <span>Barangay Special Pickup Requests (<span x-text="barangayHaulRequests.length"></span>)</span>
                            </div>
                            <button @click="clearHaulRequests()" class="text-[10px] font-semibold text-sky-700 hover:underline">Clear All</button>
                        </div>
                        <div class="space-y-1.5 max-h-44 overflow-y-auto custom-scrollbar">
                            <template x-for="req in barangayHaulRequests.slice(0, 6)" :key="req.id">
                                <div class="px-2.5 py-2 rounded-lg bg-white border border-sky-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-[11px]">
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-1.5 flex-wrap">
                                            <button @click="quickFlyTo(req.barangay || 'Poblacion')" class="font-bold text-slate-800 hover:text-sky-700 hover:underline" x-text="'Brgy. ' + (req.barangay || 'Poblacion')"></button>
                                            <span class="px-1.5 py-0.5 rounded text-[9px] font-bold"
                                                  :class="req.status === 'Completed' ? 'bg-emerald-100 text-emerald-700' : (req.status === 'Dispatched' ? 'bg-sky-100 text-sky-700' : 'bg-amber-100 text-amber-800')"
                                                  x-text="req.status || 'Pending'"></span>
                                        </div>
                                        <div class="text-[10px] text-slate-500 truncate mt-0.5" x-text="req.wasteType + (req.urgency ? ' • ' + req.urgency : '')"></div>
                                    </div>
                                    <div class="flex items-center gap-1.5 shrink-0">
                                        <select x-model="req.assignedUnit"
                                                @change="updateHaulRequestStatus(req, req.status || 'Pending')"
                                                :disabled="req.status === 'Completed'"
                                                class="text-[10px] font-semibold rounded-md border border-slate-200 bg-slate-50 px-1.5 py-1 text-slate-700 focus:outline-none focus:border-sky-500">
                                            <template x-for="t in trucks" :key="t.id">
                                                <option :value="t.name" x-text="t.name"></option>
                                            </template>
                                        </select>
                                        <button x-show="req.status !== 'Dispatched' && req.status !== 'Completed'"
                                                @click="updateHaulRequestStatus(req, 'Dispatched')"
                                                class="px-2 py-1 rounded-md bg-emerald-600 hover:bg-emerald-700 text-white text-[10px] font-bold transition">
                                            Dispatch
                                        </button>
                                        <button x-show="req.status === 'Dispatched'"
                                                @click="updateHaulRequestStatus(req, 'Completed')"
                                                class="px-2 py-1 rounded-md bg-slate-800 hover:bg-slate-900 text-white text-[10px] font-bold transition">
                                            Mark Done
                                        </button>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
                
                <!-- Action Controls Bar with Map Layer Switcher & Quick Zoom -->
                <div class="p-3 rounded-xl bg-white border border-slate-200/80 shadow-2xs flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2.5">
                    <div class="flex items-center gap-2 text-xs">
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                        <span class="font-semibold text-slate-800" x-text="trucks.length + ' Barangay Trucks Active'">31 Barangay Trucks Active</span>
                        <span class="text-slate-300">&bull;</span>
                        <span class="text-slate-400 text-[11px]">Valencia City GIS</span>
                    </div>

                    <div class="flex items-center gap-2 flex-wrap text-xs">
                        <!-- Quick Fly-to Zoom Selector -->
                        <select @change="quickFlyTo($event.target.value); $event.target.value = ''" 
                                class="px-2.5 py-1.5 rounded-lg text-xs bg-slate-50 border border-slate-200 text-slate-700 font-medium focus:outline-hidden">
                            <option value="">🎯 Quick Zoom...</option>
                            <optgroup label="Compactors">
                                <template x-for="t in trucks" :key="t.id">
                                    <option :value="'truck:' + t.id" x-text="t.name"></option>
                                </template>
                            </optgroup>
                            <optgroup label="31 Barangays">
                                <template x-for="b in valenciaBarangays" :key="b">
                                    <option :value="'brgy:' + b" x-text="'Brgy. ' + b"></option>
                                </template>
                            </optgroup>
                        </select>

                        <!-- Map Layer Switcher -->
                        <div class="flex items-center p-0.5 rounded-lg bg-slate-100 border border-slate-200 text-xs font-medium">
                            <button @click="setMapLayer('osm')" 
                                    :class="currentMapLayer === 'osm' ? 'bg-white text-slate-900 shadow-2xs font-bold' : 'text-slate-500 hover:text-slate-800'" 
                                    class="px-2.5 py-1 rounded-md transition-all">
                                Map
                            </button>
                            <button @click="setMapLayer('satellite')" 
                                    :class="currentMapLayer === 'satellite' ? 'bg-white text-slate-900 shadow-2xs font-bold' : 'text-slate-500 hover:text-slate-800'" 
                                    class="px-2.5 py-1 rounded-md transition-all">
                                Satellite
                            </button>
                        </div>

                        <!-- Simulate Movement -->
                        <button @click="toggleSimulation()" 
                                :class="isSimulating ? 'bg-amber-600 text-white' : 'bg-slate-100 hover:bg-slate-200 text-slate-700'" 
                                class="px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors flex items-center gap-1.5">
                            <i :data-lucide="isSimulating ? 'pause' : 'play'" class="w-3.5 h-3.5"></i>
                            <span x-text="isSimulating ? 'Pause' : 'Simulate GPS'"></span>
                        </button>

                        <!-- Quick Dispatch -->
                        <button @click="openQuickDispatchModal = true" class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-brand-600 hover:bg-brand-700 text-white transition-colors flex items-center gap-1 shadow-2xs">
                            <i data-lucide="send" class="w-3 h-3"></i>
                            <span>Dispatch</span>
                        </button>
                    </div>
                </div>

                <!-- Two-Column Map & Fleet Grid -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">
                    
                    <!-- Leaflet Map Container (Col 8) -->
                    <div class="lg:col-span-8 bg-white rounded-xl border border-slate-200/80 overflow-hidden relative shadow-2xs h-[560px] flex flex-col">
                        <div id="admin-map" class="w-full h-full z-0"></div>

                        <!-- Focused Barangay Floating Controls (Today Only / All / Open / All 31) -->
                        <div x-show="focusedMapBarangayName" x-cloak
                             class="absolute top-3 right-3 z-10 bg-white/95 backdrop-blur-md px-3 py-2 rounded-xl border border-emerald-200 shadow-md flex flex-col gap-1.5 max-w-[92%] sm:max-w-md text-[11px]">
                            <div class="flex items-center justify-between gap-2 flex-wrap">
                                <div class="flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse shrink-0"></span>
                                    <span class="font-bold text-slate-900" x-text="'Brgy. ' + focusedMapBarangayName"></span>
                                    <span class="text-slate-500 text-[10px]" x-text="focusedMapPurokSummary"></span>
                                </div>
                                <div class="flex items-center gap-1">
                                    <button @click="setAdminPurokFilterMode('today')"
                                            :class="adminPurokFilterMode === 'today' ? 'bg-emerald-600 text-white font-bold' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                                            class="px-2 py-0.5 rounded-md text-[10px] transition">
                                        Today Only
                                    </button>
                                    <button @click="setAdminPurokFilterMode('all')"
                                            :class="adminPurokFilterMode === 'all' ? 'bg-slate-800 text-white font-bold' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                                            class="px-2 py-0.5 rounded-md text-[10px] transition">
                                        All
                                    </button>
                                    <a :href="'/admin/barangay/' + focusedMapBarangaySlug"
                                       class="px-2 py-0.5 rounded-md bg-emerald-600 hover:bg-emerald-700 text-white text-[10px] font-bold transition">
                                        Open &rarr;
                                    </a>
                                    <button @click="clearMapBarangayFocus()" class="px-2 py-0.5 rounded-md bg-slate-100 hover:bg-slate-200 text-slate-700 text-[10px] font-semibold transition">
                                        All 31
                                    </button>
                                </div>
                            </div>

                            <!-- Clickable Today's Purok Quick Pills -->
                            <div x-show="focusedTodayPuroksList.length > 0" class="pt-1 border-t border-slate-100 flex items-center gap-1 flex-wrap">
                                <span class="text-[10px] font-semibold text-slate-400 mr-0.5" x-text="todayDay.slice(0,3) + ':'"></span>
                                <template x-for="p in focusedTodayPuroksList" :key="p.id">
                                    <button @click="focusPurokPin(p)"
                                            class="px-1.5 py-0.5 rounded-md text-[10px] font-semibold border transition"
                                            :class="p.collected ? 'bg-emerald-50 text-emerald-800 border-emerald-200 hover:bg-emerald-100' : 'bg-amber-50 text-amber-900 border-amber-200 hover:bg-amber-100'">
                                        <span x-text="(p.collected ? '✓ ' : '● ') + p.purok_name"></span>
                                    </button>
                                </template>
                            </div>
                        </div>

                        <!-- Gentle Floating Legend -->
                        <div class="absolute bottom-3 left-3 z-10 bg-white/95 backdrop-blur-md px-3 py-2 rounded-lg border border-slate-200 text-[11px] space-y-1 shadow-xs pointer-events-auto">
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="w-2.5 h-2.5 rounded-full bg-brand-600"></span>
                                <span class="text-slate-600">En Route</span>
                                <span class="w-2.5 h-2.5 rounded-full bg-amber-500 ml-1"></span>
                                <span class="text-slate-600">Standby / SLF</span>
                                <span class="w-2 h-2 rounded-full bg-sky-500 ml-1"></span>
                                <span class="text-slate-600">31 Barangays</span>
                                <span x-show="focusedMapBarangaySlug" class="inline-flex items-center gap-1 ml-1 text-amber-700 font-semibold">
                                    <span class="w-2.5 h-2.5 rounded-full bg-amber-500 border border-white"></span>
                                    Today Pending
                                </span>
                                <span x-show="focusedMapBarangaySlug" class="inline-flex items-center gap-1 ml-1 text-emerald-700 font-semibold">
                                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-600 border border-white"></span>
                                    Collected
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Fleet List Sidebar (Col 4) -->
                    <div class="lg:col-span-4 bg-white rounded-xl border border-slate-200/80 p-3.5 shadow-2xs flex flex-col h-[560px]">
                        <div class="flex items-center justify-between pb-2.5 border-b border-slate-100">
                            <div>
                                <h3 class="text-xs font-bold text-slate-900">Barangay Truck Fleet</h3>
                                <p class="text-[10px] text-slate-400" x-text="trucks.length + ' Dedicated Barangay Trucks'">31 Dedicated Barangay Trucks</p>
                            </div>
                            <span class="text-[10px] font-semibold px-2 py-0.5 rounded"
                                  :class="activeTrucksCount > 0 ? 'text-emerald-700 bg-emerald-50' : 'text-slate-600 bg-slate-100'"
                                  x-text="activeTrucksCount + ' En Route'">0 En Route</span>
                        </div>

                        <!-- Fleet Search Filter -->
                        <div class="pt-2">
                            <input type="text" x-model="fleetSearchQuery" placeholder="Search barangay truck, driver, plate..."
                                   class="w-full px-3 py-1.5 rounded-lg bg-slate-50 border border-slate-200 text-xs text-slate-800 focus:outline-none focus:border-brand-500">
                        </div>

                        <!-- Minimal Truck Cards -->
                        <div class="overflow-y-auto space-y-2 pt-2.5 pr-1 custom-scrollbar flex-1">
                            <template x-for="truck in filteredAdminTrucks" :key="truck.id">
                                <div @click="focusTruck(truck)" 
                                     class="p-3 rounded-xl border border-slate-100 bg-slate-50/60 hover:bg-white hover:border-slate-300 hover:shadow-2xs cursor-pointer transition-all space-y-2">
                                    
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <div class="font-bold text-xs text-slate-900" x-text="truck.name"></div>
                                            <div class="text-[11px] text-slate-500" x-text="truck.driver + ' &bull; ' + truck.plate"></div>
                                        </div>
                                        <span class="px-2 py-0.5 rounded text-[10px] font-semibold" 
                                              :class="truck.status === 'En Route' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700'" 
                                              x-text="truck.status"></span>
                                    </div>

                                    <div class="text-[11px] flex items-center justify-between text-slate-600">
                                        <span class="truncate" x-text="truck.location"></span>
                                        <span class="font-bold text-slate-800 ml-2 shrink-0" x-text="truck.fill + '% Load'"></span>
                                    </div>

                                    <div class="w-full bg-slate-200 h-1 rounded-full overflow-hidden">
                                        <div class="h-full rounded-full transition-all duration-300" 
                                             :style="'width: ' + truck.fill + '%'" 
                                             :class="truck.fill > 85 ? 'bg-rose-500' : 'bg-brand-600'"></div>
                                    </div>

                                    <div class="flex items-center justify-between pt-1 border-t border-slate-100 text-[10px]">
                                        <span class="text-slate-400" x-text="truck.speed + ' km/h &bull; ' + getTruckTodayPurokLabel(truck)"></span>
                                        <button @click.stop="openRadioDrawer(truck)" class="text-brand-700 hover:text-brand-900 font-bold flex items-center gap-1 hover:underline">
                                            <i data-lucide="radio" class="w-3 h-3"></i>
                                            <span>Radio</span>
                                        </button>
                                    </div>

                                </div>
                            </template>
                        </div>

                    </div>

                </div>

            </div>

            <!-- ==================================================== -->
            <!-- TAB 2: CITIZEN COMPLAINTS TRIAGE DESK (LIVE SYNCED)  -->
            <!-- ==================================================== -->
            <div x-show="activeTab === 'triage'" x-cloak class="panel-morph-enter space-y-4">
                
                <!-- Filter Bar -->
                <div class="p-4 rounded-2xl bg-white border border-slate-200/80 shadow-xs flex flex-col md:flex-row items-center justify-between gap-3">
                    
                    <!-- Status Filter Pills -->
                    <div class="flex items-center gap-1.5 flex-wrap w-full md:w-auto">
                        <button @click="triageStatusFilter = 'ALL'" 
                                :class="triageStatusFilter === 'ALL' ? 'bg-slate-900 text-white font-bold' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'" 
                                class="px-3 py-1.5 rounded-xl text-xs transition-colors">
                            All Tickets (<span x-text="tickets.length"></span>)
                        </button>
                        <button @click="triageStatusFilter = 'Pending'" 
                                :class="triageStatusFilter === 'Pending' ? 'bg-amber-100 text-amber-900 font-bold border border-amber-300' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'" 
                                class="px-3 py-1.5 rounded-xl text-xs transition-colors flex items-center gap-1">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                            Pending (<span x-text="pendingTicketsCount"></span>)
                        </button>
                        <button @click="triageStatusFilter = 'Dispatched'" 
                                :class="triageStatusFilter === 'Dispatched' ? 'bg-blue-100 text-blue-900 font-bold border border-blue-300' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'" 
                                class="px-3 py-1.5 rounded-xl text-xs transition-colors flex items-center gap-1">
                            <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                            Dispatched (<span x-text="dispatchedTicketsCount"></span>)
                        </button>
                        <button @click="triageStatusFilter = 'Resolved'" 
                                :class="triageStatusFilter === 'Resolved' ? 'bg-emerald-100 text-emerald-900 font-bold border border-emerald-300' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'" 
                                class="px-3 py-1.5 rounded-xl text-xs transition-colors flex items-center gap-1">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                            Resolved (<span x-text="resolvedTicketsCount"></span>)
                        </button>
                    </div>

                    <!-- Search & Barangay Filter -->
                    <div class="flex items-center gap-2.5 w-full md:w-auto">
                        <select x-model="triageBarangayFilter" class="px-3 py-2 rounded-xl text-xs bg-slate-50 border border-slate-200 text-slate-700 focus:outline-hidden focus:border-brand-500">
                            <option value="ALL">All 31 Barangays</option>
                            <template x-for="b in valenciaBarangays" :key="b">
                                <option :value="b" x-text="b"></option>
                            </template>
                        </select>

                        <div class="relative w-full md:w-60">
                            <i data-lucide="search" class="w-3.5 h-3.5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
                            <input type="text" x-model="triageSearchQuery" placeholder="Search ticket, resident..." class="w-full pl-9 pr-3 py-2 rounded-xl text-xs bg-slate-50 border border-slate-200 text-slate-800 placeholder-slate-400 focus:outline-hidden focus:border-brand-500">
                        </div>
                    </div>

                </div>

                <!-- Clean Table with Inline Status Dropdown & Avatars -->
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-slate-50 text-slate-500 uppercase tracking-wider text-[10px] border-b border-slate-200">
                                <tr>
                                    <th class="py-3.5 px-4 font-bold">Ticket Code</th>
                                    <th class="py-3.5 px-4 font-bold">Citizen Contact</th>
                                    <th class="py-3.5 px-4 font-bold">Barangay & Address</th>
                                    <th class="py-3.5 px-4 font-bold">Category</th>
                                    <th class="py-3.5 px-4 font-bold">Photo</th>
                                    <th class="py-3.5 px-4 font-bold">Assigned Compactor</th>
                                    <th class="py-3.5 px-4 font-bold">Status (Quick Update)</th>
                                    <th class="py-3.5 px-4 font-bold text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-slate-700">
                                <template x-for="ticket in filteredTickets" :key="ticket.code">
                                    <tr class="hover:bg-slate-50/70 transition-colors">
                                        <!-- Code -->
                                        <td class="py-3.5 px-4">
                                            <div class="font-mono font-bold text-brand-700" x-text="ticket.code"></div>
                                            <div class="text-[10px] text-slate-400" x-text="ticket.timestamp"></div>
                                        </td>

                                        <!-- Citizen with Avatar Initials -->
                                        <td class="py-3.5 px-4">
                                            <div class="flex items-center gap-2">
                                                <div class="w-7 h-7 rounded-full bg-slate-100 border border-slate-200 flex items-center justify-center font-bold text-[10px] text-slate-700 uppercase" 
                                                     x-text="ticket.reporter ? ticket.reporter.substring(0, 2) : 'CR'"></div>
                                                <div>
                                                    <div class="font-bold text-slate-900" x-text="ticket.reporter"></div>
                                                    <div class="text-[11px] text-slate-500 font-mono" x-text="ticket.phone"></div>
                                                </div>
                                            </div>
                                        </td>

                                        <!-- Location -->
                                        <td class="py-3.5 px-4">
                                            <div class="font-semibold text-slate-800" x-text="'Brgy. ' + ticket.barangay"></div>
                                            <div class="text-[11px] text-slate-500 truncate max-w-xs" x-text="ticket.address"></div>
                                        </td>

                                        <!-- Category -->
                                        <td class="py-3.5 px-4">
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold" 
                                                  :class="ticket.type === 'Illegal Dumping Site' ? 'bg-rose-50 text-rose-700 border border-rose-200' : 'bg-slate-100 text-slate-700 border border-slate-200'" 
                                                  x-text="ticket.type"></span>
                                        </td>

                                        <!-- Photo -->
                                        <td class="py-3.5 px-4">
                                            <div class="relative group cursor-pointer" @click="inspectPhoto(ticket)">
                                                <img :src="ticket.photo || 'https://images.unsplash.com/photo-1605600659873-d808a13e4d2a?w=100&q=80'" alt="Proof" class="w-10 h-10 object-cover rounded-lg border border-slate-200 shadow-2xs group-hover:opacity-80 transition-opacity">
                                            </div>
                                        </td>

                                        <!-- Truck -->
                                        <td class="py-3.5 px-4">
                                            <template x-if="ticket.assignedTruck">
                                                <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-brand-700">
                                                    <i data-lucide="truck" class="w-3.5 h-3.5"></i>
                                                    <span x-text="ticket.assignedTruck"></span>
                                                </span>
                                            </template>
                                            <template x-if="!ticket.assignedTruck">
                                                <span class="text-[11px] text-slate-400 italic">Unassigned</span>
                                            </template>
                                        </td>

                                        <!-- Interactive 1-Click Status Dropdown in Table Row -->
                                        <td class="py-3.5 px-4">
                                            <select :value="ticket.status" 
                                                    @change="markTicketStatus(ticket, $event.target.value)" 
                                                    class="px-2.5 py-1 rounded-full text-[10px] font-bold border focus:outline-hidden cursor-pointer transition-colors"
                                                    :class="ticket.status === 'Resolved' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : (ticket.status === 'Dispatched' ? 'bg-blue-50 text-blue-700 border-blue-200' : 'bg-amber-50 text-amber-700 border-amber-200')">
                                                <option value="Pending">🟡 Pending</option>
                                                <option value="Dispatched">🔵 Dispatched</option>
                                                <option value="Resolved">🟢 Resolved</option>
                                            </select>
                                        </td>

                                        <!-- Action -->
                                        <td class="py-3.5 px-4 text-right">
                                            <button @click="openTicketDetail(ticket)" class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-[11px] transition-colors">
                                                View Report
                                            </button>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>

                    <!-- Empty State -->
                    <div x-show="filteredTickets.length === 0" class="text-center py-12 text-slate-400">
                        <i data-lucide="inbox" class="w-8 h-8 mx-auto mb-2 text-slate-300"></i>
                        <p class="text-xs">No citizen reports match your filters.</p>
                    </div>
                </div>

            </div>

            <!-- ==================================================== -->
            <!-- TAB 3: BAROBO SANITARY LANDFILL DISPOSAL & TRIP LOGS -->
            <!-- ==================================================== -->
            <div x-show="activeTab === 'weighbridge'" x-cloak class="panel-morph-enter space-y-4">
                
                <!-- Barobo SLF Location & Export Header -->
                <div class="p-5 rounded-2xl bg-white border border-slate-200/80 shadow-xs flex flex-col lg:flex-row items-start lg:items-center justify-between gap-4">
                    <div class="flex items-start gap-3">
                        <div class="w-11 h-11 rounded-xl bg-emerald-50 border border-emerald-200 flex items-center justify-center text-emerald-700 shrink-0">
                            <i data-lucide="map-pin" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <div class="flex items-center gap-2 flex-wrap">
                                <h3 class="font-bold text-sm text-slate-900">Valencia City Sanitary Landfill &mdash; Disposal Trip Log</h3>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Purok 4, Brgy. Barobo</span>
                            </div>
                            <p class="text-xs text-slate-500 mt-0.5">Real-time dumping records submitted directly by Barangay Garbage Truck drivers upon unloading at Barobo SLF (7.9061&deg;N, 125.0325&deg;E).</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 flex-wrap shrink-0">
                        <button @click="quickFlyTo('barobo-slf')" class="px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs flex items-center gap-1.5 transition">
                            <i data-lucide="compass" class="w-3.5 h-3.5"></i>
                            <span>View SLF on Map</span>
                        </button>
                        <button @click="exportBaroboCsv()" class="px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs flex items-center gap-1.5 shadow-xs transition">
                            <i data-lucide="download" class="w-3.5 h-3.5"></i>
                            <span>Export CSV</span>
                        </button>
                        <button @click="openReportModal = true" class="px-3.5 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs flex items-center gap-1.5 shadow-xs transition">
                            <i data-lucide="printer" class="w-3.5 h-3.5"></i>
                            <span>Print Report</span>
                        </button>
                    </div>
                </div>

                <!-- Summary Strip -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div class="p-4 rounded-xl bg-white border border-slate-200/80 shadow-xs">
                        <span class="text-[11px] font-semibold text-slate-500 block">Total Logged Barobo Trips</span>
                        <div class="text-2xl font-bold font-heading text-slate-900 mt-1" x-text="disposalTrips.length + ' Trips'"></div>
                        <p class="text-[11px] text-slate-400 mt-0.5">Auto-synced from Driver Consoles</p>
                    </div>
                    <div class="p-4 rounded-xl bg-white border border-slate-200/80 shadow-xs">
                        <span class="text-[11px] font-semibold text-slate-500 block">Total Puroks Cleared</span>
                        <div class="text-2xl font-bold font-heading text-emerald-700 mt-1" x-text="totalPuroksDisposed + ' Puroks'"></div>
                        <p class="text-[11px] text-slate-400 mt-0.5">Verified from Driver shift logs</p>
                    </div>
                    <div class="p-4 rounded-xl bg-white border border-slate-200/80 shadow-xs">
                        <span class="text-[11px] font-semibold text-slate-500 block">Participating Barangays</span>
                        <div class="text-2xl font-bold font-heading text-slate-900 mt-1" x-text="uniqueDisposalBarangaysCount + ' / 31'"></div>
                        <p class="text-[11px] text-slate-400 mt-0.5">With confirmed Barobo SLF trips</p>
                    </div>
                </div>

                <!-- Filter Bar -->
                <div class="p-3.5 rounded-2xl bg-white border border-slate-200/80 shadow-xs flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
                    <div class="relative flex-1 max-w-md">
                        <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                        <input type="text" x-model="disposalSearchQuery" placeholder="Search trip code, barangay, truck, driver, or purok..."
                               class="w-full pl-9 pr-3 py-2 rounded-xl text-xs bg-slate-50 border border-slate-200 text-slate-800 focus:outline-hidden focus:border-brand-500">
                    </div>
                    <div class="text-[11px] text-slate-500 font-medium">
                        Showing <span class="font-bold text-slate-800" x-text="filteredDisposalTrips.length"></span> disposal records
                    </div>
                </div>

                <!-- Real Barobo Disposal Trips Table -->
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-slate-50 text-slate-500 uppercase tracking-wider text-[10px] border-b border-slate-200">
                                <tr>
                                    <th class="py-3 px-4 font-bold">Trip Code</th>
                                    <th class="py-3 px-4 font-bold">Time Logged</th>
                                    <th class="py-3 px-4 font-bold">Barangay</th>
                                    <th class="py-3 px-4 font-bold">Truck &amp; Plate</th>
                                    <th class="py-3 px-4 font-bold">Driver</th>
                                    <th class="py-3 px-4 font-bold">Puroks Collected</th>
                                    <th class="py-3 px-4 font-bold">Load Status</th>
                                    <th class="py-3 px-4 font-bold">Disposal Site</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-slate-700">
                                <template x-for="trip in filteredDisposalTrips" :key="trip.code || trip.id">
                                    <tr class="hover:bg-slate-50/70 transition-colors">
                                        <td class="py-3 px-4 font-mono font-bold text-brand-700" x-text="trip.code"></td>
                                        <td class="py-3 px-4 text-slate-500 whitespace-nowrap" x-text="trip.logged_time || trip.date || 'Today'"></td>
                                        <td class="py-3 px-4 font-bold text-slate-900" x-text="'Brgy. ' + trip.barangay_name"></td>
                                        <td class="py-3 px-4">
                                            <div class="font-semibold text-slate-800" x-text="trip.truck_name"></div>
                                            <div class="text-[10px] font-mono text-slate-400" x-text="trip.plate || ''"></div>
                                        </td>
                                        <td class="py-3 px-4 text-slate-700" x-text="trip.driver_name"></td>
                                        <td class="py-3 px-4 text-slate-600 max-w-xs truncate" :title="trip.puroks_collected" x-text="trip.puroks_collected || 'Scheduled Puroks'"></td>
                                        <td class="py-3 px-4 font-bold text-emerald-700 whitespace-nowrap" x-text="formatTripLoadStatus(trip)"></td>
                                        <td class="py-3 px-4">
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200 whitespace-nowrap" x-text="trip.disposal_site || 'Valencia City Sanitary Landfill (Purok 4, Brgy. Barobo)'"></span>
                                        </td>
                                    </tr>
                                </template>
                                <tr x-show="filteredDisposalTrips.length === 0">
                                    <td colspan="8" class="py-12 text-center text-slate-400 text-xs">
                                        No Barobo Sanitary Landfill trips recorded yet. Trips appear here automatically when drivers confirm dumping.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

            <!-- ==================================================== -->
            <!-- TAB 4: 31 BARANGAYS LIVE DAILY COLLECTION MONITOR    -->
            <!-- ==================================================== -->
            <div x-show="activeTab === 'mrf'" x-cloak class="panel-morph-enter space-y-5">
                
                <!-- Section Header -->
                <div class="p-5 rounded-2xl bg-white border border-slate-200/80 shadow-xs flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider" x-text="'Today: ' + todayDay + ' Purok Collection Operations'">Today's Purok Operations</span>
                        </div>
                        <h3 class="text-base font-bold text-slate-900 mt-0.5">31 Barangays Live Daily Collection Monitor</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Dedicated garbage truck status, today's scheduled purok progress, assigned driver contact, and direct Barobo SLF operations for all 31 Valencia City barangays.</p>
                    </div>

                    <div class="flex items-center gap-2 flex-wrap">
                        <button @click="openBroadcastModal = true" class="px-3.5 py-2 rounded-xl text-xs font-semibold bg-amber-50 text-amber-800 border border-amber-200 hover:bg-amber-100 transition-colors flex items-center gap-1.5">
                            <i data-lucide="megaphone" class="w-3.5 h-3.5"></i>
                            <span>Broadcast Citywide Notice</span>
                        </button>
                        <button @click="syncServerState(false); showToast('Synced live Purok & Fleet progress across all 31 Barangays.')" class="px-3.5 py-2 rounded-xl text-xs font-semibold bg-brand-600 hover:bg-brand-700 text-white transition-colors flex items-center gap-1.5 shadow-xs">
                            <i data-lucide="refresh-cw" class="w-3.5 h-3.5"></i>
                            <span>Refresh Live Data</span>
                        </button>
                    </div>
                </div>

                <!-- 4 Executive Stat Tiles -->
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
                    <div class="p-4 rounded-xl bg-white border border-slate-200/80 shadow-xs">
                        <span class="text-[11px] font-semibold text-slate-500 block">Barangays Covered</span>
                        <div class="flex items-baseline gap-2 mt-1">
                            <span class="text-2xl font-bold font-heading text-slate-900">31 / 31</span>
                            <span class="text-xs font-semibold text-emerald-700">1 Truck Each</span>
                        </div>
                        <p class="text-[11px] text-slate-400 mt-1">All 31 official Valencia barangays</p>
                    </div>

                    <div class="p-4 rounded-xl bg-white border border-slate-200/80 shadow-xs">
                        <span class="text-[11px] font-semibold text-slate-500 block">Total Mapped Puroks</span>
                        <div class="flex items-baseline gap-2 mt-1">
                            <span class="text-2xl font-bold font-heading text-slate-900" x-text="purokSchedules.length">291</span>
                            <span class="text-xs font-semibold text-emerald-700">Mon&ndash;Sat Split</span>
                        </div>
                        <p class="text-[11px] text-slate-400 mt-1">Divided evenly by collection day</p>
                    </div>

                    <div class="p-4 rounded-xl bg-white border border-slate-200/80 shadow-xs">
                        <span class="text-[11px] font-semibold text-slate-500 block" x-text="'Scheduled Today (' + todayDay + ')'">Scheduled Today</span>
                        <div class="flex items-baseline gap-2 mt-1">
                            <span class="text-2xl font-bold font-heading text-slate-900" x-text="todayCollectedCount + ' / ' + todayScheduledCount"></span>
                            <span class="text-xs font-semibold text-emerald-700" x-text="todayCompletionPercent + '%'"></span>
                        </div>
                        <p class="text-[11px] text-slate-400 mt-1">Live driver &amp; LGU collection marks</p>
                    </div>

                    <div class="p-4 rounded-xl bg-white border border-slate-200/80 shadow-xs">
                        <span class="text-[11px] font-semibold text-slate-500 block">Final Disposal Destination</span>
                        <div class="flex items-baseline gap-2 mt-1">
                            <span class="text-base font-bold font-heading text-emerald-700">Barobo SLF</span>
                        </div>
                        <p class="text-[11px] text-slate-400 mt-1">Purok 4, Brgy. Barobo (Direct Haul)</p>
                    </div>
                </div>

                <!-- Search & Cluster Filter Toolbar -->
                <div class="p-3.5 rounded-2xl bg-white border border-slate-200/80 shadow-xs flex flex-col md:flex-row items-stretch md:items-center justify-between gap-3">
                    <div class="relative flex-1 max-w-md">
                        <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                        <input type="text" 
                               x-model="mrfSearchQuery" 
                               placeholder="Search barangay, truck, driver, or today's purok..." 
                               class="w-full pl-9 pr-8 py-2 rounded-xl text-xs bg-slate-50 border border-slate-200 text-slate-800 placeholder-slate-400 focus:outline-hidden focus:border-brand-500 focus:bg-white font-medium transition-colors">
                        <button x-show="mrfSearchQuery" 
                                @click="mrfSearchQuery = ''" 
                                class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 p-0.5">
                            <i data-lucide="x" class="w-3.5 h-3.5"></i>
                        </button>
                    </div>

                    <div class="flex items-center gap-1.5 overflow-x-auto custom-scrollbar pb-1 md:pb-0 text-xs font-medium">
                        <button @click="mrfClusterFilter = 'ALL'" 
                                :class="mrfClusterFilter === 'ALL' ? 'bg-slate-900 text-white font-bold' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'" 
                                class="px-3 py-1.5 rounded-xl whitespace-nowrap transition-colors">
                            All (31)
                        </button>
                        <button @click="mrfClusterFilter = 'Cluster A'" 
                                :class="mrfClusterFilter === 'Cluster A' ? 'bg-brand-50 text-brand-800 font-bold border border-brand-200' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'" 
                                class="px-3 py-1.5 rounded-xl whitespace-nowrap transition-colors">
                            Cluster A
                        </button>
                        <button @click="mrfClusterFilter = 'Cluster B'" 
                                :class="mrfClusterFilter === 'Cluster B' ? 'bg-brand-50 text-brand-800 font-bold border border-brand-200' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'" 
                                class="px-3 py-1.5 rounded-xl whitespace-nowrap transition-colors">
                            Cluster B
                        </button>
                        <button @click="mrfClusterFilter = 'Cluster C'" 
                                :class="mrfClusterFilter === 'Cluster C' ? 'bg-brand-50 text-brand-800 font-bold border border-brand-200' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'" 
                                class="px-3 py-1.5 rounded-xl whitespace-nowrap transition-colors">
                            Cluster C
                        </button>
                        <button @click="mrfClusterFilter = 'Cluster D'" 
                                :class="mrfClusterFilter === 'Cluster D' ? 'bg-brand-50 text-brand-800 font-bold border border-brand-200' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'" 
                                class="px-3 py-1.5 rounded-xl whitespace-nowrap transition-colors">
                            Cluster D
                        </button>
                    </div>
                </div>

                <!-- Clean 31-Barangay Live Monitor Table -->
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-slate-50/90 text-slate-500 uppercase tracking-wider text-[10px] border-b border-slate-200">
                                <tr>
                                    <th class="py-3.5 px-4 font-bold">Barangay</th>
                                    <th class="py-3.5 px-4 font-bold">Dedicated Truck &amp; Status</th>
                                    <th class="py-3.5 px-4 font-bold">Driver &amp; Contact</th>
                                    <th class="py-3.5 px-4 font-bold" x-text="'Today (' + todayDay + ') Purok Progress'">Today's Progress</th>
                                    <th class="py-3.5 px-4 font-bold">Open Reports</th>
                                    <th class="py-3.5 px-4 font-bold text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-slate-700">
                                <template x-for="b in filteredMonitoredBarangays" :key="b.slug">
                                    <tr class="hover:bg-slate-50/80 transition-colors">
                                        <!-- Barangay -->
                                        <td class="py-3.5 px-4">
                                            <div class="font-bold text-slate-900" x-text="'Brgy. ' + b.name"></div>
                                            <div class="text-[11px] text-slate-400" x-text="b.cluster + ' • ' + b.totalPuroks + ' Puroks'"></div>
                                        </td>

                                        <!-- Dedicated Truck & Status -->
                                        <td class="py-3.5 px-4">
                                            <div class="flex items-center gap-1.5">
                                                <span class="font-semibold text-slate-800" x-text="b.truckName"></span>
                                                <span class="px-1.5 py-0.5 rounded text-[10px] font-bold"
                                                      :class="b.truckStatus === 'Shift Completed' ? 'bg-slate-100 text-slate-600' : (b.truckStatus === 'En Route' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700')"
                                                      x-text="b.truckStatus"></span>
                                            </div>
                                            <div class="text-[10px] font-mono text-slate-400" x-text="b.plate + ' • Load ' + b.fill + '%'"></div>
                                        </td>

                                        <!-- Driver & Contact -->
                                        <td class="py-3.5 px-4">
                                            <div class="font-semibold text-slate-800" x-text="b.driverName"></div>
                                            <div class="flex items-center gap-2 text-[11px] font-mono text-slate-500">
                                                <span x-text="b.driverPhone"></span>
                                                <a :href="'tel:' + b.driverPhone" class="text-emerald-700 hover:underline font-sans font-semibold text-[10px]">Call</a>
                                            </div>
                                            <div class="mt-1">
                                                <template x-if="!b.todayShift">
                                                    <span class="text-[10px] text-slate-400">Shift: Not started</span>
                                                </template>
                                                <template x-if="b.todayShift && b.todayShift.status === 'Ongoing'">
                                                    <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded bg-emerald-50 text-emerald-700 text-[10px] font-semibold">
                                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                                        <span x-text="'In ' + b.todayShift.start_time + ' • Ongoing'"></span>
                                                    </span>
                                                </template>
                                                <template x-if="b.todayShift && b.todayShift.status === 'Completed'">
                                                    <span class="inline-flex items-center px-1.5 py-0.5 rounded bg-slate-100 text-slate-700 text-[10px] font-semibold"
                                                          x-text="'✓ ' + b.todayShift.start_time + '–' + (b.todayShift.end_time || '') + (b.todayShift.duration_label ? ' (' + b.todayShift.duration_label + ')' : '')"></span>
                                                </template>
                                            </div>
                                        </td>

                                        <!-- Today's Puroks Progress -->
                                        <td class="py-3.5 px-4">
                                            <div class="w-48 space-y-1">
                                                <div class="flex justify-between items-center text-[11px]">
                                                    <span class="font-bold text-slate-900" x-text="b.todayDone + ' / ' + b.todayTotal + ' Puroks'"></span>
                                                    <span class="font-semibold text-[10px]" :class="b.todayPct === 100 && b.todayTotal > 0 ? 'text-emerald-700' : 'text-slate-500'" x-text="b.todayTotal > 0 ? (b.todayPct + '%') : 'No Sched'"></span>
                                                </div>
                                                <div class="w-full bg-slate-100 h-1.5 rounded-full overflow-hidden">
                                                    <div class="h-full rounded-full transition-all duration-300"
                                                         :style="'width: ' + b.todayPct + '%'"
                                                         :class="b.todayPct === 100 ? 'bg-emerald-600' : 'bg-brand-500'"></div>
                                                </div>
                                                <div class="text-[10px] text-slate-400 truncate" :title="b.todayPurokNames" x-text="b.todayPurokNames || 'Scheduled on other weekdays'"></div>
                                            </div>
                                        </td>

                                        <!-- Open Reports -->
                                        <td class="py-3.5 px-4">
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold"
                                                  :class="b.openComplaints > 0 ? 'bg-amber-100 text-amber-800' : 'bg-slate-100 text-slate-500'"
                                                  x-text="b.openComplaints + ' Open'"></span>
                                        </td>

                                        <!-- Actions -->
                                        <td class="py-3.5 px-4 text-right whitespace-nowrap space-x-1">
                                            <button @click="switchTab('dispatch'); setTimeout(() => quickFlyTo('brgy:' + b.name), 200)"
                                                    class="px-2.5 py-1 rounded-lg text-[11px] font-semibold bg-slate-100 hover:bg-slate-200 text-slate-700 transition">
                                                Map
                                            </button>
                                            <button @click="openBarangayMonitorDetail(b)"
                                                    class="px-2.5 py-1 rounded-lg text-[11px] font-semibold bg-brand-50 hover:bg-brand-100 text-brand-700 transition">
                                                Puroks
                                            </button>
                                            <a :href="'/admin/barangay/' + b.slug"
                                               class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[11px] font-bold bg-emerald-600 hover:bg-emerald-700 text-white transition">
                                                <span>Dashboard</span>
                                                <span>&rarr;</span>
                                            </a>
                                        </td>
                                    </tr>
                                </template>
                                <tr x-show="filteredMonitoredBarangays.length === 0">
                                    <td colspan="6" class="py-12 text-center text-slate-400 text-xs">
                                        No barangays match your filter.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="p-3.5 bg-slate-50 border-t border-slate-200/80 flex items-center justify-between text-xs text-slate-500 font-medium">
                        <div>
                            Showing <span class="font-bold text-slate-800" x-text="filteredMonitoredBarangays.length"></span> of <span class="font-bold text-slate-800" x-text="monitoredBarangays.length"></span> Valencia City Barangays
                        </div>
                        <div class="text-[11px]">Direct haul to <span class="font-semibold text-slate-700">Barobo Sanitary Landfill (Purok 4)</span></div>
                    </div>
                </div>

            </div>

            <!-- ==================================================== -->
            <!-- TAB 5: STAFF USER ACCOUNTS & RA 9003 VIOLATIONS      -->
            <!-- ==================================================== -->
            <div x-show="activeTab === 'users'" x-cloak class="panel-morph-enter space-y-5">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">

                    <!-- Left (4 cols): Create Portal Account -->
                    <div class="lg:col-span-4 lg:sticky lg:top-20">
                        <div class="p-5 rounded-2xl bg-white border border-slate-200/80 shadow-xs space-y-4">
                            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                                <div>
                                    <h3 class="text-sm font-bold text-slate-900">Create Portal Account</h3>
                                    <p class="text-[11px] text-slate-500">Add a CENRO, Barangay LGU, or Driver account.</p>
                                </div>
                                <span class="px-2 py-0.5 rounded-lg bg-emerald-50 text-emerald-700 text-[10px] font-bold shrink-0" x-text="staffUsers.length + ' Total'"></span>
                            </div>

                            <form @submit.prevent="createStaffUser()" class="space-y-3 text-xs">
                                <div>
                                    <label class="text-[11px] font-semibold text-slate-700 block mb-1">Full Name *</label>
                                    <input type="text" x-model="newUserForm.name" required placeholder="e.g. Kag. Maria Cruz" class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200">
                                </div>
                                <div>
                                    <label class="text-[11px] font-semibold text-slate-700 block mb-1">Official Email *</label>
                                    <input type="email" x-model="newUserForm.email" required placeholder="lumbo@valencia.gov.ph" class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200">
                                </div>
                                <div class="grid grid-cols-2 gap-2.5">
                                    <div>
                                        <label class="text-[11px] font-semibold text-slate-700 block mb-1">Contact Number</label>
                                        <input type="text" x-model="newUserForm.phone" placeholder="0917-xxx-xxxx" class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200">
                                    </div>
                                    <div>
                                        <label class="text-[11px] font-semibold text-slate-700 block mb-1">Password *</label>
                                        <input type="password" x-model="newUserForm.password" required minlength="6" placeholder="Min. 6 chars" class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200">
                                    </div>
                                </div>
                                <div>
                                    <label class="text-[11px] font-semibold text-slate-700 block mb-1">Portal Role *</label>
                                    <select x-model="newUserForm.role" class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 font-semibold">
                                        <option value="barangay_lgu">Barangay LGU Officer (/barangay)</option>
                                        <option value="driver">Barangay Garbage Truck Driver (/driver)</option>
                                        <option value="cenro_admin">CENRO Admin (/admin)</option>
                                    </select>
                                </div>
                                <div x-show="newUserForm.role === 'barangay_lgu'">
                                    <label class="text-[11px] font-semibold text-slate-700 block mb-1">Assigned Barangay</label>
                                    <select x-model="newUserForm.barangay_slug" class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200">
                                        <template x-for="b in valenciaBarangays" :key="b">
                                            <option :value="b.toLowerCase().replace(/\s+/g, '-')" x-text="'Brgy. ' + b"></option>
                                        </template>
                                    </select>
                                </div>
                                <div x-show="newUserForm.role === 'driver'">
                                    <label class="text-[11px] font-semibold text-slate-700 block mb-1">Assigned Barangay Garbage Truck</label>
                                    <select x-model="newUserForm.truck_code" class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200">
                                        <template x-for="t in trucks" :key="t.id">
                                            <option :value="t.code || t.name.toLowerCase()" x-text="t.name + ' (' + t.plate + ')'"></option>
                                        </template>
                                    </select>
                                </div>
                                <button type="submit" class="w-full py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-bold text-xs shadow-xs transition">
                                    Create Account
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Right (8 cols): Pending Reset Requests (auto-hides when 0) + All Registered Accounts -->
                    <div class="lg:col-span-8 space-y-4">

                        <!-- Pending Forgot Password Requests Queue (Only visible when there are active requests) -->
                        <div x-show="passwordResetRequests.length > 0" x-cloak
                             class="p-4 rounded-2xl bg-amber-50/90 border border-amber-200 shadow-xs space-y-2.5">
                            <div class="flex items-center justify-between gap-2 pb-2 border-b border-amber-200/70">
                                <div class="flex items-center gap-2">
                                    <span class="w-7 h-7 rounded-lg bg-amber-100 text-amber-800 flex items-center justify-center shrink-0">
                                        <i data-lucide="key-round" class="w-3.5 h-3.5"></i>
                                    </span>
                                    <div>
                                        <h3 class="text-xs font-bold text-amber-950">Pending Password Reset Requests</h3>
                                        <p class="text-[11px] text-amber-800/80">Submitted from the Login page by Barangay LGU or Driver accounts.</p>
                                    </div>
                                </div>
                                <span class="px-2 py-0.5 rounded-full bg-amber-200/80 text-amber-950 text-[10px] font-bold shrink-0"
                                      x-text="passwordResetRequests.length + ' Pending'"></span>
                            </div>

                            <div class="space-y-2">
                                <template x-for="req in passwordResetRequests" :key="req.id">
                                    <div class="p-3 rounded-xl bg-white border border-amber-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 text-xs">
                                        <div class="min-w-0">
                                            <div class="flex items-center gap-1.5 flex-wrap">
                                                <span class="font-bold text-slate-900" x-text="req.requester_name"></span>
                                                <span class="px-1.5 py-0.5 rounded text-[9px] font-bold uppercase"
                                                      :class="req.requester_role === 'barangay_lgu' ? 'bg-sky-100 text-sky-700' : (req.requester_role === 'driver' ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-700')"
                                                      x-text="(req.requester_role || '').replace('_', ' ')"></span>
                                                <span class="text-[10px] text-slate-400" x-text="req.time"></span>
                                            </div>
                                            <div class="text-[11px] text-slate-600 font-mono truncate mt-0.5"
                                                 x-text="req.email + (req.contact_phone ? ' • ' + req.contact_phone : '')"></div>
                                            <div class="text-[11px] text-slate-500 mt-0.5" x-text="'Note: ' + (req.reason || 'Forgotten login password')"></div>
                                        </div>
                                        <div class="flex items-center gap-1.5 shrink-0 flex-wrap">
                                            <a x-show="req.contact_phone" :href="'tel:' + req.contact_phone"
                                               class="px-2.5 py-1.5 rounded-lg text-[10px] font-semibold bg-slate-100 hover:bg-slate-200 text-slate-700 transition">
                                                Call
                                            </a>
                                            <button @click="openResetRequestModal(req)"
                                                    class="px-3 py-1.5 rounded-lg text-[10px] font-bold bg-emerald-600 hover:bg-emerald-700 text-white transition">
                                                Reset Password
                                            </button>
                                            <button @click="dismissResetRequest(req)"
                                                    class="px-2 py-1.5 rounded-lg text-[10px] font-semibold text-slate-500 hover:text-rose-600 hover:bg-rose-50 transition">
                                                Dismiss
                                            </button>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>

                        <div class="p-5 rounded-2xl bg-white border border-slate-200/80 shadow-xs space-y-3.5">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-100 pb-3">
                                <div>
                                    <h3 class="text-sm font-bold text-slate-900">All Registered Accounts (CENRO, 31 Barangays &amp; Drivers)</h3>
                                    <p class="text-[11px] text-slate-500">Edit details, reset forgotten passwords, block/unblock access immediately, or remove accounts.</p>
                                </div>
                                <span class="text-[11px] font-bold text-slate-600 bg-slate-100 px-2.5 py-1 rounded-lg shrink-0" x-text="filteredStaffUsers.length + ' shown'"></span>
                            </div>

                            <!-- Search + Role Filter Pills -->
                            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
                                <div class="relative flex-1">
                                    <i data-lucide="search" class="w-3.5 h-3.5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
                                    <input type="text" x-model="userSearchQuery" placeholder="Search name, email, barangay, truck, phone..."
                                           class="w-full pl-8 pr-3 py-2 rounded-xl text-xs bg-slate-50 border border-slate-200 focus:outline-hidden focus:border-brand-500">
                                </div>
                                <div class="flex items-center gap-1 text-[11px] font-semibold">
                                    <button @click="userRoleFilter = 'ALL'" :class="userRoleFilter === 'ALL' ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'" class="px-3 py-2 rounded-xl transition">All</button>
                                    <button @click="userRoleFilter = 'cenro_admin'" :class="userRoleFilter === 'cenro_admin' ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'" class="px-3 py-2 rounded-xl transition">CENRO</button>
                                    <button @click="userRoleFilter = 'barangay_lgu'" :class="userRoleFilter === 'barangay_lgu' ? 'bg-sky-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'" class="px-3 py-2 rounded-xl transition">Barangay</button>
                                    <button @click="userRoleFilter = 'driver'" :class="userRoleFilter === 'driver' ? 'bg-amber-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'" class="px-3 py-2 rounded-xl transition">Drivers</button>
                                </div>
                            </div>

                            <div class="divide-y divide-slate-100 max-h-[620px] overflow-y-auto custom-scrollbar pr-1">
                                <template x-for="u in filteredStaffUsers" :key="u.id">
                                    <div class="py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 text-xs hover:bg-slate-50/70 px-2 rounded-xl transition"
                                         :class="u.is_active === false ? 'opacity-70 bg-rose-50/40' : ''">
                                        <div class="min-w-0">
                                            <div class="font-bold text-slate-800 flex items-center gap-1.5 flex-wrap">
                                                <span x-text="u.name"></span>
                                                <span class="px-1.5 py-0.5 rounded text-[9px] font-bold uppercase"
                                                      :class="u.role === 'cenro_admin' ? 'bg-emerald-100 text-emerald-700' : (u.role === 'barangay_lgu' ? 'bg-sky-100 text-sky-700' : 'bg-amber-100 text-amber-800')"
                                                      x-text="u.role.replace('_', ' ')"></span>
                                                <span class="px-1.5 py-0.5 rounded text-[9px] font-bold uppercase"
                                                      :class="u.is_active === false ? 'bg-rose-100 text-rose-700' : 'bg-emerald-50 text-emerald-700'"
                                                      x-text="u.is_active === false ? 'Blocked' : 'Active'"></span>
                                            </div>
                                            <div class="text-[11px] text-slate-500 font-mono truncate mt-0.5" x-text="u.email + (u.phone ? ' • ' + u.phone : '') + (u.barangay_slug ? ' • Brgy: ' + u.barangay_slug : '') + (u.truck_code ? ' • Unit: ' + u.truck_code : '')"></div>
                                            <div x-show="u.role === 'driver' && u.duty_days_list && u.duty_days_list.length" class="flex items-center gap-1 flex-wrap mt-1">
                                                <span class="text-[9px] font-semibold text-slate-400">Duty:</span>
                                                <template x-for="d in (u.duty_days_list || [])" :key="d">
                                                    <span class="px-1.5 py-0.2 rounded text-[9px] font-bold"
                                                          :class="d === todayDay ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-600'"
                                                          x-text="d.slice(0,3)"></span>
                                                </template>
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-1.5 shrink-0">
                                            <button @click="openEditUserModal(u)"
                                                    class="px-2.5 py-1.5 rounded-lg text-[10px] font-semibold bg-slate-100 hover:bg-slate-200 text-slate-700 transition">
                                                Edit / Pass
                                            </button>
                                            <button @click="toggleUserActive(u)"
                                                    :class="u.is_active === false ? 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100' : 'bg-amber-50 text-amber-800 hover:bg-amber-100'"
                                                    class="px-2.5 py-1.5 rounded-lg text-[10px] font-semibold transition"
                                                    x-text="u.is_active === false ? 'Unblock' : 'Block'"></button>
                                            <button @click="deleteStaffUser(u)"
                                                    class="px-2.5 py-1.5 rounded-lg text-[10px] font-semibold text-rose-600 hover:bg-rose-50 transition">
                                                Remove
                                            </button>
                                        </div>
                                    </div>
                                </template>
                                <div x-show="filteredStaffUsers.length === 0" class="py-10 text-center text-xs text-slate-400">
                                    No accounts match your search filter.
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </main>

    </div>

    <!-- ======================================================== -->
    <!-- SLIDE-OUT 2-WAY DRIVER RADIO DISPATCH DRAWER (FEATURE 3)  -->
    <!-- ======================================================== -->
    <div x-show="activeRadioTruck" x-cloak class="fixed inset-0 z-50 overflow-hidden no-print" x-transition.opacity>
        <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-2xs" @click="activeRadioTruck = null"></div>

        <div class="fixed inset-y-0 right-0 max-w-full flex pl-10">
            <div class="w-screen max-w-md bg-white shadow-2xl flex flex-col border-l border-slate-200">
                
                <!-- Drawer Header -->
                <div class="p-5 bg-slate-900 text-white flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-brand-600 flex items-center justify-center text-white font-bold">
                            <i data-lucide="radio" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <h3 class="font-bold text-sm" x-text="activeRadioTruck?.name"></h3>
                                <span class="px-2 py-0.5 rounded text-[10px] font-mono font-bold bg-brand-500/20 text-brand-300 border border-brand-500/30" x-text="activeRadioTruck?.plate"></span>
                            </div>
                            <p class="text-[11px] text-slate-400">Two-Way VHF Dispatch & Mobile Telemetry</p>
                        </div>
                    </div>
                    <button @click="activeRadioTruck = null" class="text-slate-400 hover:text-white p-1 rounded-lg">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>

                <!-- Driver & Truck Stats Box -->
                <div class="p-4 bg-slate-50 border-b border-slate-200 space-y-3 text-xs">
                    <div class="flex items-center justify-between gap-2">
                        <div>
                            <span class="text-[10px] text-slate-500 block">Lead Driver</span>
                            <span class="font-bold text-slate-900" x-text="activeRadioTruck?.driver"></span>
                            <div class="text-[11px] font-mono text-slate-500" x-text="activeRadioTruck?.phone || '0917-882-4001'"></div>
                        </div>
                        <div class="flex items-center gap-1.5 shrink-0">
                            <button type="button" @click="copyTruckDriverPhone(activeRadioTruck)"
                                    class="px-2.5 py-1.5 rounded-lg text-[11px] font-semibold border border-slate-200 bg-white hover:bg-slate-100 text-slate-700 transition">
                                Copy
                            </button>
                            <a :href="'tel:' + (activeRadioTruck?.phone || '0917-882-4001')"
                               class="px-3 py-1.5 rounded-lg text-[11px] font-bold bg-emerald-600 hover:bg-emerald-700 text-white transition flex items-center gap-1">
                                <i data-lucide="phone" class="w-3 h-3"></i>
                                <span>Call</span>
                            </a>
                        </div>
                    </div>

                    <div class="grid grid-cols-3 gap-2 text-center pt-2 border-t border-slate-200/70">
                        <div class="p-2 rounded-lg bg-white border border-slate-200">
                            <span class="text-[10px] text-slate-400 block">Speed</span>
                            <span class="font-bold text-slate-800" x-text="activeRadioTruck?.speed + ' km/h'"></span>
                        </div>
                        <div class="p-2 rounded-lg bg-white border border-slate-200">
                            <span class="text-[10px] text-slate-400 block">Today's Puroks</span>
                            <span class="font-bold text-brand-700" x-text="getTruckTodayPurokLabel(activeRadioTruck, true)"></span>
                        </div>
                        <div class="p-2 rounded-lg bg-white border border-slate-200">
                            <span class="text-[10px] text-slate-400 block">Compactor</span>
                            <span class="font-bold text-slate-800" x-text="activeRadioTruck?.fill + '%'"></span>
                        </div>
                    </div>
                </div>

                <!-- Simulated Live Radio Chat Thread -->
                <div class="flex-1 p-4 overflow-y-auto space-y-3 custom-scrollbar text-xs bg-white">
                    <div class="text-center">
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-semibold bg-slate-100 text-slate-500">
                            Radio Channel Connected &bull; Encrypted LGU VHF
                        </span>
                    </div>

                    <template x-for="(msg, idx) in radioMessages" :key="idx">
                        <div :class="msg.sender === 'CENRO Dispatch' ? 'flex flex-col items-end' : 'flex flex-col items-start'">
                            <div class="flex items-center gap-1.5 mb-0.5 text-[10px] text-slate-400">
                                <span class="font-bold" x-text="msg.sender"></span>
                                <span x-text="msg.time"></span>
                            </div>
                            <div :class="msg.sender === 'CENRO Dispatch' ? 'bg-brand-600 text-white rounded-2xl rounded-tr-none' : 'bg-slate-100 text-slate-800 rounded-2xl rounded-tl-none border border-slate-200'" 
                                 class="p-3 max-w-[85%] text-xs shadow-2xs" 
                                 x-text="msg.text"></div>
                        </div>
                    </template>
                </div>

                <!-- Radio Message Input -->
                <div class="p-3.5 border-t border-slate-200 bg-slate-50 flex items-center gap-2">
                    <input type="text" 
                           x-model="radioInput" 
                           @keydown.enter="sendRadioMessage()"
                           placeholder="Type dispatcher instruction (e.g., Reroute to Purok 3)..." 
                           class="flex-1 px-3 py-2 rounded-xl text-xs bg-white border border-slate-200 text-slate-800 focus:outline-hidden focus:border-brand-500">
                    <button @click="sendRadioMessage()" class="px-3.5 py-2 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold flex items-center gap-1">
                        <i data-lucide="send" class="w-3.5 h-3.5"></i>
                        <span>Transmit</span>
                    </button>
                </div>

            </div>
        </div>
    </div>

    <!-- ======================================================== -->
    <!-- MODAL: PRINTABLE OFFICIAL CENRO DAILY OPERATIONS REPORT   -->
    <!-- ======================================================== -->
    <div x-show="openReportModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs no-print" x-transition.opacity>
        <div @click.away="openReportModal = false" class="bg-white rounded-2xl max-w-3xl w-full p-6 shadow-2xl space-y-5 border border-slate-200 max-h-[90vh] flex flex-col">
            
            <div class="flex justify-between items-center pb-3 border-b border-slate-100">
                <div class="flex items-center gap-2">
                    <i data-lucide="file-text" class="w-5 h-5 text-brand-700"></i>
                    <h3 class="text-sm font-bold text-slate-900">Official CENRO Daily Operations Report (Print View)</h3>
                </div>
                <div class="flex items-center gap-2">
                    <button @click="printReport()" class="px-3.5 py-1.5 rounded-lg text-xs font-bold bg-brand-600 hover:bg-brand-700 text-white flex items-center gap-1.5 shadow-xs">
                        <i data-lucide="printer" class="w-3.5 h-3.5"></i>
                        <span>Print Report (PDF)</span>
                    </button>
                    <button @click="openReportModal = false" class="text-slate-400 hover:text-slate-600 p-1">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>
            </div>

            <!-- Printable Body Container -->
            <div id="printable-report" class="flex-1 overflow-y-auto space-y-4 p-4 border border-slate-200 rounded-xl bg-white text-slate-800 custom-scrollbar font-sans text-xs">
                
                <!-- Republic of the Philippines Municipal Header -->
                <div class="text-center border-b border-slate-300 pb-4">
                    <p class="text-[10px] uppercase tracking-widest text-slate-500 font-semibold">Republic of the Philippines &bull; Province of Bukidnon</p>
                    <h2 class="text-base font-extrabold uppercase text-slate-900 tracking-tight">City Government of Valencia</h2>
                    <h3 class="text-xs font-bold text-brand-800 uppercase">City Environment & Natural Resources Office (CENRO)</h3>
                    <p class="text-[10px] text-slate-500 mt-1">Valencia CleanTrack &bull; Daily Solid Waste Collection &amp; Barobo Sanitary Landfill Disposal Report</p>
                    <p class="text-[11px] font-bold text-slate-700 mt-1" x-text="'Date of Operation: ' + currentDate + ' | Site: Valencia City Sanitary Landfill (Purok 4, Brgy. Barobo)'"></p>
                </div>

                <!-- Executive Summary Table -->
                <div class="grid grid-cols-4 gap-3 text-center">
                    <div class="p-2.5 rounded-lg bg-slate-50 border border-slate-200">
                        <span class="text-[10px] text-slate-500 block">Barobo SLF Trips</span>
                        <span class="font-bold text-sm text-slate-900" x-text="disposalTrips.length + ' Trips'">0 Trips</span>
                    </div>
                    <div class="p-2.5 rounded-lg bg-slate-50 border border-slate-200">
                        <span class="text-[10px] text-slate-500 block">Barangay Fleet</span>
                        <span class="font-bold text-sm text-emerald-700" x-text="activeTrucksCount + ' / ' + trucks.length + ' En Route'">0 / 31 En Route</span>
                    </div>
                    <div class="p-2.5 rounded-lg bg-slate-50 border border-slate-200">
                        <span class="text-[10px] text-slate-500 block">Complaints Resolved</span>
                        <span class="font-bold text-sm text-slate-900" x-text="resolvedTicketsCount + ' of ' + tickets.length"></span>
                    </div>
                    <div class="p-2.5 rounded-lg bg-slate-50 border border-slate-200">
                        <span class="text-[10px] text-slate-500 block">Today's Purok Progress</span>
                        <span class="font-bold text-sm text-brand-700" x-text="todayCollectedCount + ' / ' + todayScheduledCount + ' (' + todayCompletionPercent + '%)'"></span>
                    </div>
                </div>

                <!-- Barobo SLF Disposal Trips Manifest -->
                <div>
                    <h4 class="font-bold text-[11px] text-slate-800 uppercase mb-2">I. Barobo Sanitary Landfill Disposal Trips (Purok 4, Brgy. Barobo)</h4>
                    <table class="w-full text-left text-[11px] border border-slate-200">
                        <thead class="bg-slate-100 text-slate-700 font-bold border-b border-slate-200">
                            <tr>
                                <th class="p-2">Trip Code</th>
                                <th class="p-2">Barangay</th>
                                <th class="p-2">Truck &amp; Plate</th>
                                <th class="p-2">Driver</th>
                                <th class="p-2">Load Status</th>
                                <th class="p-2">Time</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            <template x-for="trip in disposalTrips.slice(0, 20)" :key="trip.code || trip.id">
                                <tr>
                                    <td class="p-2 font-mono font-bold" x-text="trip.code"></td>
                                    <td class="p-2 font-bold" x-text="'Brgy. ' + trip.barangay_name"></td>
                                    <td class="p-2" x-text="trip.truck_name + (trip.plate ? ' (' + trip.plate + ')' : '')"></td>
                                    <td class="p-2" x-text="trip.driver_name"></td>
                                    <td class="p-2 font-bold" x-text="formatTripLoadStatus(trip)"></td>
                                    <td class="p-2" x-text="trip.logged_time || trip.date || 'Today'"></td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>

                <!-- Compactor Dispatch Manifest Table -->
                <div>
                    <h4 class="font-bold text-[11px] text-slate-800 uppercase mb-2">II. 31 Barangay Garbage Truck Fleet Manifest</h4>
                    <table class="w-full text-left text-[11px] border border-slate-200">
                        <thead class="bg-slate-100 text-slate-700 font-bold border-b border-slate-200">
                            <tr>
                                <th class="p-2">Unit</th>
                                <th class="p-2">Plate</th>
                                <th class="p-2">Lead Driver</th>
                                <th class="p-2">Route Sector</th>
                                <th class="p-2">Load Level</th>
                                <th class="p-2">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            <template x-for="t in trucks" :key="t.id">
                                <tr>
                                    <td class="p-2 font-bold" x-text="t.name"></td>
                                    <td class="p-2 font-mono" x-text="t.plate"></td>
                                    <td class="p-2" x-text="t.driver"></td>
                                    <td class="p-2" x-text="t.sector"></td>
                                    <td class="p-2 font-bold" x-text="t.fill + '% Load'"></td>
                                    <td class="p-2" x-text="t.status"></td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>

                <!-- Sign-off Block -->
                <div class="pt-6 grid grid-cols-2 gap-8 text-center text-xs">
                    <div>
                        <p class="text-[10px] text-slate-500">Prepared by:</p>
                        <div class="mt-8 font-bold text-slate-900 border-t border-slate-300 pt-1">Engr. D. Macasarte</div>
                        <p class="text-[10px] text-slate-500">CENRO Dispatcher & Telemetry Officer</p>
                    </div>
                    <div>
                        <p class="text-[10px] text-slate-500">Approved by:</p>
                        <div class="mt-8 font-bold text-slate-900 border-t border-slate-300 pt-1">City Environment Officer</div>
                        <p class="text-[10px] text-slate-500">City Government of Valencia, Bukidnon</p>
                    </div>
                </div>

            </div>

        </div>
    </div>

    <!-- ======================================================== -->
    <!-- TICKET DETAIL MODAL                                      -->
    <!-- ======================================================== -->
    <div x-show="selectedTicketModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs no-print" x-transition.opacity>
        <div @click.away="selectedTicketModal = null" class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl space-y-4 border border-slate-200">
            
            <div class="flex justify-between items-start pb-3 border-b border-slate-100">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="font-mono font-bold text-brand-700 text-base" x-text="selectedTicketModal?.code"></span>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold" 
                              :class="selectedTicketModal?.status === 'Resolved' ? 'bg-emerald-50 text-emerald-700' : (selectedTicketModal?.status === 'Dispatched' ? 'bg-blue-50 text-blue-700' : 'bg-amber-50 text-amber-700')" 
                              x-text="selectedTicketModal?.status"></span>
                    </div>
                    <p class="text-xs text-slate-500">Citizen Report Review &bull; CENRO Dispatch</p>
                </div>
                <button @click="selectedTicketModal = null" class="text-slate-400 hover:text-slate-600 p-1 rounded-lg">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <div class="space-y-3 text-xs">
                <div class="grid grid-cols-2 gap-3 bg-slate-50 p-3 rounded-xl">
                    <div>
                        <span class="text-[10px] text-slate-400 block">Resident</span>
                        <span class="font-bold text-slate-800" x-text="selectedTicketModal?.reporter"></span>
                        <span class="text-slate-500 text-[11px] font-mono block" x-text="selectedTicketModal?.phone"></span>
                    </div>
                    <div>
                        <span class="text-[10px] text-slate-400 block">Location</span>
                        <span class="font-bold text-slate-800" x-text="'Brgy. ' + selectedTicketModal?.barangay"></span>
                        <span class="text-slate-500 text-[11px] block truncate" x-text="selectedTicketModal?.address"></span>
                    </div>
                </div>

                <div>
                    <span class="text-[10px] text-slate-400 block">Issue Category</span>
                    <span class="font-semibold text-slate-800" x-text="selectedTicketModal?.type"></span>
                    <p class="text-slate-600 mt-1 bg-slate-50 p-2.5 rounded-lg text-xs" x-text="selectedTicketModal?.notes"></p>
                </div>

                <!-- Photo Proof -->
                <div>
                    <span class="text-[10px] text-slate-400 block mb-1">Attached Photo Proof</span>
                    <div class="rounded-xl overflow-hidden border border-slate-200 max-h-44 bg-slate-100 flex items-center justify-center">
                        <img :src="selectedTicketModal?.photo || 'https://images.unsplash.com/photo-1605600659873-d808a13e4d2a?w=400&q=80'" alt="Proof" class="max-h-44 w-full object-cover">
                    </div>
                </div>

                <!-- Assign Compactor -->
                <div class="pt-2 border-t border-slate-100">
                    <label class="text-[11px] font-semibold text-slate-700 block mb-1">Assign Compactor for Immediate Clearing:</label>
                    <select x-model="selectedTicketModal.assignedTruck" class="w-full px-3 py-2 rounded-xl text-xs bg-slate-50 border border-slate-200 text-slate-800 focus:outline-hidden focus:border-brand-500">
                        <option value="">-- Select Compactor --</option>
                        <template x-for="truck in trucks" :key="truck.id">
                            <option :value="truck.name" x-text="truck.name + ' (' + truck.plate + ') - ' + truck.sector"></option>
                        </template>
                    </select>
                </div>
            </div>

            <!-- Modal Actions -->
            <div class="flex items-center justify-between gap-2 pt-3 border-t border-slate-100">
                <button @click="markTicketStatus(selectedTicketModal, 'Pending')" class="px-3 py-2 rounded-xl text-xs font-semibold bg-amber-50 text-amber-800 hover:bg-amber-100">
                    Mark Pending
                </button>
                <div class="flex items-center gap-2">
                    <button @click="markTicketStatus(selectedTicketModal, 'Dispatched')" class="px-3 py-2 rounded-xl text-xs font-semibold bg-blue-600 hover:bg-blue-700 text-white">
                        Dispatch Compactor
                    </button>
                    <button @click="markTicketStatus(selectedTicketModal, 'Resolved')" class="px-3 py-2 rounded-xl text-xs font-bold bg-brand-600 hover:bg-brand-700 text-white">
                        Mark Resolved
                    </button>
                </div>
            </div>

        </div>
    </div>

    <!-- QUICK DISPATCH MODAL -->
    <div x-show="openQuickDispatchModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs no-print" x-transition.opacity>
        <div @click.away="openQuickDispatchModal = false" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl space-y-4 border border-slate-200">
            <div class="flex justify-between items-start pb-3 border-b border-slate-100">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Issue Compactor Dispatch Order</h3>
                    <p class="text-xs text-slate-500">Directly route a compactor to a priority sector</p>
                </div>
                <button @click="openQuickDispatchModal = false" class="text-slate-400 hover:text-slate-600 p-1">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <div class="space-y-3 text-xs">
                <div>
                    <label class="text-[11px] font-semibold text-slate-700 block mb-1">Target Barangay:</label>
                    <select x-model="dispatchForm.barangay" class="w-full px-3 py-2 rounded-xl text-xs bg-slate-50 border border-slate-200 text-slate-800">
                        <template x-for="b in valenciaBarangays" :key="b">
                            <option :value="b" x-text="b"></option>
                        </template>
                    </select>
                </div>

                <div>
                    <label class="text-[11px] font-semibold text-slate-700 block mb-1">Select Compactor:</label>
                    <select x-model="dispatchForm.truck" class="w-full px-3 py-2 rounded-xl text-xs bg-slate-50 border border-slate-200 text-slate-800">
                        <template x-for="truck in trucks" :key="truck.id">
                            <option :value="truck.name" x-text="truck.name + ' - ' + truck.plate + ' (' + truck.location + ')'"></option>
                        </template>
                    </select>
                </div>

                <div>
                    <label class="text-[11px] font-semibold text-slate-700 block mb-1">Dispatch Instructions:</label>
                    <textarea x-model="dispatchForm.instructions" rows="2" placeholder="e.g., Proceed to Market area for unscheduled overflow..." class="w-full px-3 py-2 rounded-xl text-xs bg-slate-50 border border-slate-200 text-slate-800"></textarea>
                </div>
            </div>

            <div class="flex justify-end gap-2 pt-3 border-t border-slate-100">
                <button @click="openQuickDispatchModal = false" class="px-3 py-2 rounded-xl text-xs font-semibold bg-slate-100 text-slate-600 hover:bg-slate-200">Cancel</button>
                <button @click="submitDispatchOrder()" class="px-4 py-2 rounded-xl text-xs font-bold bg-brand-600 hover:bg-brand-700 text-white">Transmit Order</button>
            </div>
        </div>
    </div>

    <!-- ADVISORY BROADCAST MODAL -->
    <div x-show="openBroadcastModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs no-print" x-transition.opacity>
        <div @click.away="openBroadcastModal = false" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl space-y-4 border border-slate-200">
            <div class="flex justify-between items-start pb-3 border-b border-slate-100">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-amber-50 text-amber-700 flex items-center justify-center font-bold">
                        <i data-lucide="megaphone" class="w-4 h-4"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Broadcast Public Advisory</h3>
                        <p class="text-xs text-slate-500">Pushes announcement to Citizen & Barangay Portals</p>
                    </div>
                </div>
                <button @click="openBroadcastModal = false" class="text-slate-400 hover:text-slate-600 p-1">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <div class="space-y-3 text-xs">
                <div>
                    <label class="text-[11px] font-semibold text-slate-700 block mb-1">Advisory Title:</label>
                    <input type="text" x-model="broadcastForm.title" placeholder="e.g., Araw ng Valencia Holiday Waste Shift" class="w-full px-3 py-2 rounded-xl text-xs bg-slate-50 border border-slate-200 text-slate-800">
                </div>

                <div>
                    <label class="text-[11px] font-semibold text-slate-700 block mb-1">Message:</label>
                    <textarea x-model="broadcastForm.message" rows="3" placeholder="Notice to all residents: Collection schedules are adjusted as follows..." class="w-full px-3 py-2 rounded-xl text-xs bg-slate-50 border border-slate-200 text-slate-800"></textarea>
                </div>
            </div>

            <div class="flex justify-end gap-2 pt-3 border-t border-slate-100">
                <button @click="openBroadcastModal = false" class="px-3 py-2 rounded-xl text-xs font-semibold bg-slate-100 text-slate-600 hover:bg-slate-200">Cancel</button>
                <button @click="sendBroadcast()" class="px-4 py-2 rounded-xl text-xs font-bold bg-amber-600 hover:bg-amber-700 text-white">Broadcast Now</button>
            </div>
        </div>
    </div>

    <!-- RESET PASSWORD REQUEST FULFILLMENT MODAL -->
    <div x-show="resetRequestModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs no-print" x-transition.opacity>
        <div @click.away="resetRequestModal = null" class="bg-white rounded-2xl max-w-md w-full p-5 shadow-2xl space-y-4 border border-slate-200">
            <div class="flex items-start justify-between pb-3 border-b border-slate-100">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Issue Temporary Password</h3>
                    <p class="text-[11px] text-slate-500" x-text="(resetRequestModal?.requester_name || '') + ' • ' + (resetRequestModal?.email || '')"></p>
                </div>
                <button @click="resetRequestModal = null" class="text-slate-400 hover:text-slate-600 p-1">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>

            <form @submit.prevent="submitResetRequestFulfillment()" class="space-y-3 text-xs">
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label class="text-[11px] font-semibold text-slate-700">New Temporary Password *</label>
                        <button type="button" @click="generateTempPassword()" class="text-[11px] font-bold text-emerald-700 hover:underline">
                            Generate Random
                        </button>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <input type="text" x-model="resetTempPassword" required minlength="6" placeholder="Min. 6 characters"
                               class="flex-1 px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 font-mono font-bold text-slate-900">
                        <button type="button" @click="copyTempPassword()"
                                class="px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold shrink-0 transition">
                            Copy
                        </button>
                    </div>
                    <p class="text-[10px] text-slate-500 mt-1.5">
                        Share this password with the user<span x-show="resetRequestModal?.contact_phone" x-text="' (' + resetRequestModal?.contact_phone + ')'"></span>. They can change it anytime via <strong>Change Password</strong> once signed in.
                    </p>
                </div>

                <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
                    <button type="button" @click="resetRequestModal = null" class="px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold">Cancel</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold">
                        Save &amp; Reset Password
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- PHOTO INSPECTION MODAL -->
    <div x-show="inspectedPhoto" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/70 backdrop-blur-xs no-print" x-transition.opacity>
        <div @click.away="inspectedPhoto = null" class="bg-white rounded-2xl max-w-2xl w-full p-4 shadow-2xl space-y-3 border border-slate-200">
            <div class="flex justify-between items-center pb-2 border-b border-slate-100">
                <span class="text-xs font-bold text-slate-800" x-text="'Resident Photo Inspection &bull; ' + (inspectedPhoto?.code || '')"></span>
                <button @click="inspectedPhoto = null" class="text-slate-400 hover:text-slate-600 p-1">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
            <div class="rounded-xl overflow-hidden bg-slate-100 flex items-center justify-center max-h-[460px]">
                <img :src="inspectedPhoto?.photo" alt="Full Proof" class="max-h-[460px] w-auto object-contain">
            </div>
            <div class="text-[11px] text-slate-500 flex justify-between items-center pt-1">
                <span x-text="'Reported in Brgy. ' + inspectedPhoto?.barangay + ' (' + inspectedPhoto?.address + ')'"></span>
                <span class="font-semibold text-brand-700" x-text="inspectedPhoto?.type"></span>
            </div>
        </div>
    </div>

    <!-- BARANGAY PUROK SCHEDULE & TRUCK INSPECTOR MODAL -->
    <div x-show="selectedBarangayMonitor" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs no-print" x-transition.opacity>
        <div @click.away="selectedBarangayMonitor = null" class="bg-white rounded-2xl max-w-2xl w-full p-6 shadow-2xl space-y-4 border border-slate-200 max-h-[85vh] flex flex-col">
            <div class="flex justify-between items-start pb-3 border-b border-slate-100">
                <div>
                    <div class="flex items-center gap-2">
                        <h3 class="text-base font-bold text-slate-900" x-text="'Brgy. ' + selectedBarangayMonitor?.name"></h3>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200" x-text="selectedBarangayMonitor?.cluster"></span>
                    </div>
                    <p class="text-xs text-slate-500 mt-0.5" x-text="selectedBarangayMonitor?.truckName + ' (' + selectedBarangayMonitor?.plate + ') • Driver: ' + selectedBarangayMonitor?.driverName + ' (' + selectedBarangayMonitor?.driverPhone + ')'"></p>
                </div>
                <button @click="selectedBarangayMonitor = null" class="text-slate-400 hover:text-slate-600 p-1">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <div class="overflow-y-auto custom-scrollbar flex-1 space-y-2 pr-1">
                <template x-for="day in ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday']" :key="day">
                    <div class="p-3 rounded-xl border"
                         :class="day === todayDay ? 'bg-emerald-50/70 border-emerald-300' : 'bg-slate-50/60 border-slate-200/80'">
                        <div class="flex items-center justify-between mb-1.5">
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-bold text-slate-900" x-text="day"></span>
                                <span x-show="day === todayDay" class="px-1.5 py-0.5 rounded bg-emerald-600 text-white text-[9px] font-bold uppercase">Today</span>
                            </div>
                            <span class="text-[10px] font-semibold text-slate-500" x-text="(selectedBarangayMonitor?.puroksByDay?.[day] || []).length + ' Puroks'"></span>
                        </div>
                        <div class="flex flex-wrap gap-1.5">
                            <template x-for="p in (selectedBarangayMonitor?.puroksByDay?.[day] || [])" :key="p.id">
                                <span class="inline-flex items-center gap-1 px-2 py-1 rounded-lg text-[11px] font-semibold border"
                                      :class="p.collected ? 'bg-emerald-600 text-white border-emerald-600' : 'bg-white text-slate-700 border-slate-200'">
                                    <span x-text="p.collected ? '✓ ' : ''"></span>
                                    <span x-text="p.purok_name"></span>
                                    <span class="opacity-75 text-[10px]" x-text="'(' + p.waste_type + ')'"></span>
                                </span>
                            </template>
                            <span x-show="(selectedBarangayMonitor?.puroksByDay?.[day] || []).length === 0" class="text-[11px] text-slate-400 italic">No puroks assigned</span>
                        </div>
                    </div>
                </template>
            </div>

            <div class="flex items-center justify-between pt-3 border-t border-slate-100">
                <span class="text-[11px] text-slate-500">Direct hauling to <strong>Barobo Sanitary Landfill (Purok 4)</strong></span>
                <button @click="selectedBarangayMonitor = null" class="px-4 py-2 rounded-xl text-xs font-semibold bg-slate-100 text-slate-700 hover:bg-slate-200 transition">Close</button>
            </div>
        </div>
    </div>

    <!-- EDIT ACCOUNT & RESET PASSWORD MODAL -->
    <div x-show="editingUserModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs no-print" x-transition.opacity>
        <div @click.away="editingUserModal = null" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl space-y-4 border border-slate-200">
            <div class="flex justify-between items-start pb-3 border-b border-slate-100">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Edit Account &amp; Reset Password</h3>
                    <p class="text-[11px] text-slate-500">Changes sync immediately to login &amp; live fleet profiles.</p>
                </div>
                <button @click="editingUserModal = null" class="text-slate-400 hover:text-slate-600 p-1">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <form @submit.prevent="saveEditedUser()" class="space-y-3 text-xs" x-if="editingUserModal">
                <div>
                    <label class="text-[11px] font-semibold text-slate-700 block mb-1">Full Name *</label>
                    <input type="text" x-model="editingUserModal.name" required class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200">
                </div>
                <div>
                    <label class="text-[11px] font-semibold text-slate-700 block mb-1">Email *</label>
                    <input type="email" x-model="editingUserModal.email" required class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200">
                </div>
                <div>
                    <label class="text-[11px] font-semibold text-slate-700 block mb-1">Contact Number</label>
                    <input type="text" x-model="editingUserModal.phone" placeholder="0917-xxx-xxxx" class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200">
                </div>
                <div>
                    <label class="text-[11px] font-semibold text-slate-700 block mb-1">Role</label>
                    <select x-model="editingUserModal.role" class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 font-semibold">
                        <option value="cenro_admin">CENRO Admin</option>
                        <option value="barangay_lgu">Barangay LGU Officer</option>
                        <option value="driver">Barangay Truck Driver</option>
                    </select>
                </div>
                <div x-show="editingUserModal.role === 'barangay_lgu'">
                    <label class="text-[11px] font-semibold text-slate-700 block mb-1">Assigned Barangay</label>
                    <select x-model="editingUserModal.barangay_slug" class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200">
                        <template x-for="b in valenciaBarangays" :key="b">
                            <option :value="b.toLowerCase().replace(/\s+/g, '-')" x-text="'Brgy. ' + b"></option>
                        </template>
                    </select>
                </div>
                <div x-show="editingUserModal.role === 'driver'" class="space-y-3">
                    <div>
                        <label class="text-[11px] font-semibold text-slate-700 block mb-1">Assigned Barangay Truck</label>
                        <select x-model="editingUserModal.truck_code" class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200">
                            <template x-for="t in trucks" :key="t.id">
                                <option :value="t.code" x-text="t.name + ' (' + t.plate + ')'"></option>
                            </template>
                        </select>
                    </div>
                    <div class="space-y-1.5">
                        <div class="flex items-center justify-between">
                            <label class="text-[11px] font-semibold text-slate-700">Assigned Driving Days (Mon–Fri)</label>
                            <div class="flex items-center gap-1 text-[10px]">
                                <button type="button" @click="editingUserModal.duty_days = ['Monday','Tuesday','Wednesday','Thursday','Friday']" class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-600 hover:bg-slate-200 font-semibold">Mon–Fri</button>
                                <button type="button" @click="editingUserModal.duty_days = ['Monday','Wednesday','Friday']" class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-600 hover:bg-slate-200 font-semibold">M/W/F</button>
                                <button type="button" @click="editingUserModal.duty_days = ['Tuesday','Thursday']" class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-600 hover:bg-slate-200 font-semibold">Tue/Thu</button>
                            </div>
                        </div>
                        <div class="grid grid-cols-5 gap-1.5">
                            <template x-for="day in ['Monday','Tuesday','Wednesday','Thursday','Friday']" :key="day">
                                <button type="button" @click="toggleAdminEditDutyDay(day)"
                                        :class="(editingUserModal.duty_days || []).includes(day) ? 'bg-emerald-600 text-white border-emerald-600 font-bold' : 'bg-slate-50 text-slate-600 border-slate-200 hover:bg-slate-100 font-medium'"
                                        class="py-1.5 rounded-lg border text-[11px] text-center transition" x-text="day.slice(0,3)"></button>
                            </template>
                        </div>
                    </div>
                </div>
                <div>
                    <label class="text-[11px] font-semibold text-slate-700 block mb-1">New Password (leave blank to keep current)</label>
                    <input type="password" x-model="editingUserModal.password" minlength="6" placeholder="Optional — min. 6 characters" class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200">
                </div>
                <div class="flex items-center justify-between pt-2 border-t border-slate-100">
                    <label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-700 cursor-pointer">
                        <input type="checkbox" x-model="editingUserModal.is_active" class="rounded border-slate-300 text-emerald-600">
                        <span>Account Active (uncheck to block login)</span>
                    </label>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="editingUserModal = null" class="px-3.5 py-2 rounded-xl bg-slate-100 text-slate-600 font-semibold">Cancel</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-bold">Save Changes</button>
                </div>
            </form>
        </div>
    </div>

    <!-- CHANGE OWN PASSWORD MODAL -->
    <div x-show="openPasswordModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs no-print" x-transition.opacity>
        <div @click.away="openPasswordModal = false" class="bg-white rounded-2xl max-w-sm w-full p-6 shadow-2xl space-y-4 border border-slate-200">
            <div class="flex justify-between items-start pb-3 border-b border-slate-100">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Change My Password</h3>
                    <p class="text-[11px] text-slate-500">Update your CENRO Admin login password.</p>
                </div>
                <button @click="openPasswordModal = false" class="text-slate-400 hover:text-slate-600 p-1">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
            <form @submit.prevent="submitOwnPassword()" class="space-y-3 text-xs">
                <div>
                    <label class="text-[11px] font-semibold text-slate-700 block mb-1">Current Password *</label>
                    <input type="password" x-model="passwordForm.current_password" required class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200">
                </div>
                <div>
                    <label class="text-[11px] font-semibold text-slate-700 block mb-1">New Password *</label>
                    <input type="password" x-model="passwordForm.new_password" required minlength="6" placeholder="Min. 6 characters" class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200">
                </div>
                <div>
                    <label class="text-[11px] font-semibold text-slate-700 block mb-1">Confirm New Password *</label>
                    <input type="password" x-model="passwordForm.new_password_confirmation" required minlength="6" class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200">
                </div>
                <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
                    <button type="button" @click="openPasswordModal = false" class="px-3.5 py-2 rounded-xl bg-slate-100 text-slate-600 font-semibold">Cancel</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-bold">Update Password</button>
                </div>
            </form>
        </div>
    </div>

    <!-- GENTLE TOAST NOTIFICATION -->
    <div x-show="toastMessage" x-cloak x-transition class="fixed bottom-6 right-6 z-50 px-4 py-3 rounded-xl bg-slate-900 text-white text-xs font-semibold shadow-xl flex items-center gap-2 border border-slate-800 no-print">
        <i data-lucide="check-circle" class="w-4 h-4 text-emerald-400"></i>
        <span x-text="toastMessage"></span>
    </div>

    <!-- ======================================================== -->
    <!-- LOGIC SCRIPT (ALPINE.JS & LEAFLET)                       -->
    <!-- ======================================================== -->
    <script>
        function adminApp() {
            // Non-proxied Leaflet registry (keeps all Leaflet objects outside Alpine.js 3 Proxy so zoom stays 100% pixel-locked)
            const _am = {
                map: null,
                osmLayer: null,
                satelliteLayer: null,
                truckMarkers: {},
                truckPolylines: {},
                barangayMarkers: {},
                baroboLandfillMarker: null,
                purokGroup: null,
                purokMarkerById: {},
                routeGroup: null,
                hazardGroup: null,
                lastAdminHazardSig: null,
            };

            return {
                activeTab: 'dispatch',
                isSimulating: false,
                simInterval: null,
                currentTime: '',
                currentDate: '',
                toastMessage: '',
                currentMapLayer: 'osm', // 'osm' or 'satellite'
                scaleDisplayReading: '00.00 TONS',
                
                // Modals & Drawers
                mobileSidebarOpen: false,
                selectedTicketModal: null,
                openQuickDispatchModal: false,
                openBroadcastModal: false,
                openReportModal: false,
                activeRadioTruck: null,
                inspectedPhoto: null,

                // Live Synced Driver & Barangay Streams
                driverHazards: [],
                barangayHaulRequests: [],
                hazardMapMarkers: [],
                lastHazardCount: 0,
                lastHaulCount: 0,

                // 2-Way Radio Simulation
                radioInput: '',
                radioMessages: [
                    { sender: 'CENRO Dispatch', time: '10:14 AM', text: 'Compactor-01, status update on Poblacion Purok 4?' },
                    { sender: 'Driver Edgar M.', time: '10:15 AM', text: 'Copy CENRO, Purok 4 market sector is 80% cleared. Compactor at 72% capacity.' }
                ],

                tabTitles: {
                    'dispatch': 'Live Fleet Dispatch',
                    'triage': 'Citizen Incident Desk',
                    'weighbridge': 'Barobo Sanitary Landfill Disposal Log',
                    'mrf': '31 Barangays Live Daily Monitor',
                    'users': 'Staff Accounts'
                },

                tabSubtitles: {
                    'dispatch': 'Real-Time 31 Barangay Truck GPS Tracking & Dual-Layer GIS',
                    'triage': 'Live Public Complaints Intake & Truck Routing',
                    'weighbridge': 'Direct Dumping Records — Purok 4, Brgy. Barobo SLF',
                    'mrf': 'Daily Purok Collection Progress, Assigned Trucks & Drivers',
                    'users': 'CENRO Admin, 31 Barangay LGU & Driver Account Management'
                },

                // Live Advisories, Radio Chat, Violations, Accounts, Barobo Trips & Purok Schedules
                activeAdvisories: [],
                allRadioMessages: [],
                lastRadioMsgId: 0,
                barangayViolations: [],
                staffUsers: [],
                passwordResetRequests: [],
                lastResetReqCount: 0,
                resetRequestModal: null,
                resetTempPassword: '',
                userSearchQuery: '',
                userRoleFilter: 'ALL',
                editingUserModal: null,
                openPasswordModal: false,
                passwordForm: {
                    current_password: '',
                    new_password: '',
                    new_password_confirmation: ''
                },
                newUserForm: {
                    name: '',
                    email: '',
                    phone: '',
                    password: '',
                    role: 'barangay_lgu',
                    barangay_slug: 'poblacion',
                    truck_code: 'truck-poblacion'
                },
                disposalTrips: @json($disposalTrips ?? []),
                disposalSearchQuery: '',
                barangayList: @json($barangayList ?? []),
                purokSchedules: @json($purokSchedules ?? []),
                driverShifts: @json($driverShifts ?? []),
                todayDate: @json($todayDate ?? now('Asia/Manila')->format('Y-m-d')),
                todayDay: @json($todayDay ?? 'Monday'),
                selectedBarangayMonitor: null,
                focusedMapBarangaySlug: '',
                focusedMapBarangayName: '',
                adminPurokFilterMode: 'today',

                // Form states
                dispatchForm: {
                    barangay: 'Poblacion',
                    truck: 'Brgy. Poblacion Truck-01',
                    instructions: ''
                },
                broadcastForm: {
                    title: '',
                    message: ''
                },

                // Filters
                fleetSearchQuery: '',
                triageStatusFilter: 'ALL',
                triageBarangayFilter: 'ALL',
                triageSearchQuery: '',

                // 31 Barangay MRF Filters & State
                mrfSearchQuery: '',
                mrfClusterFilter: 'ALL',
                mrfStatusFilter: 'ALL',
                selectedMRFBarangay: null,

                // 31 Official Valencia Barangays
                valenciaBarangays: [
                    'Bagontaas', 'Banlag', 'Barobo', 'Batangan', 'Catumbalon', 'Colonia', 'Concepcion',
                    'Dagat-Kidavao', 'Guinoyoran', 'Kahaponan', 'Laligan', 'Lilingayon', 'Lourdes',
                    'Lumbayao', 'Lumbo', 'Lurugan', 'Maapag', 'Mabuhay', 'Mailag', 'Mount Nebo',
                    'Nabago', 'Pinatilan', 'Poblacion', 'San Carlos', 'San Isidro', 'Sinabuagan',
                    'Sinayawan', 'Sugod', 'Tongantongan', 'Tugaya', 'Vintar'
                ],

                // Verified PhilAtlas / OpenStreetMap Barangay GIS Coordinates
                barangayCoords: {
                    'Poblacion': [7.9068, 125.0894],
                    'Bagontaas': [7.9477, 125.1009],
                    'Banlag': [7.8340, 125.1684],
                    'Barobo': [7.9061, 125.0325],
                    'Batangan': [7.9058, 125.1172],
                    'Catumbalon': [7.8494, 125.1013],
                    'Colonia': [7.9903, 125.1163],
                    'Concepcion': [7.8832, 125.2193],
                    'Dagat-Kidavao': [7.8265, 125.1305],
                    'Guinoyoran': [7.8952, 125.0018],
                    'Kahaponan': [7.9410, 125.1571],
                    'Laligan': [7.8864, 125.1806],
                    'Lilingayon': [7.9937, 124.9694],
                    'Lourdes': [7.8961, 124.9502],
                    'Lumbayao': [7.9464, 125.2458],
                    'Lumbo': [7.8971, 125.0818],
                    'Lurugan': [7.9670, 125.0460],
                    'Maapag': [7.8625, 125.1090],
                    'Mabuhay': [7.8440, 125.1354],
                    'Mailag': [7.9722, 125.1358],
                    'Mount Nebo': [7.9728, 124.9866],
                    'Nabago': [7.9649, 125.1559],
                    'Pinatilan': [7.8881, 125.1038],
                    'San Carlos': [7.9618, 125.0729],
                    'San Isidro': [7.9590, 125.1934],
                    'Sinabuagan': [7.9444, 125.2151],
                    'Sinayawan': [7.8717, 125.1419],
                    'Sugod': [7.9432, 125.1189],
                    'Tongantongan': [7.9100, 125.1635],
                    'Tugaya': [7.9159, 125.0163],
                    'Vintar': [7.9463, 125.1747]
                },

                // 31 Dedicated Barangay Trucks loaded live from Database
                trucks: @json($fleetTrucks ?? []),

                // Citizen Incident Tickets (Populated live from Laravel Database API)
                tickets: [],

                // Leaflet Map Objects live in non-reactive `_am` above to prevent Alpine Proxy zoom-drift

                get filteredAdminTrucks() {
                    const q = (this.fleetSearchQuery || '').trim().toLowerCase();
                    if (!q) return this.trucks;
                    return this.trucks.filter(t =>
                        (t.name || '').toLowerCase().includes(q) ||
                        (t.driver || '').toLowerCase().includes(q) ||
                        (t.plate || '').toLowerCase().includes(q) ||
                        (t.location || '').toLowerCase().includes(q) ||
                        (t.barangay_name || '').toLowerCase().includes(q)
                    );
                },

                get activeTrucksCount() {
                    return this.trucks.filter(t => (t.status || '') === 'En Route').length;
                },

                getTruckTodayPurokLabel(truck, shortOnly = false) {
                    if (!truck || !truck.barangay_slug) return shortOnly ? '0/0' : '0/0 Puroks Today';
                    const todayList = this.purokSchedules.filter(p =>
                        p.barangay_slug === truck.barangay_slug && p.collection_day === this.todayDay
                    );
                    const done = todayList.filter(p => p.collected).length;
                    return shortOnly
                        ? `${done}/${todayList.length}`
                        : `${done}/${todayList.length} Puroks Today`;
                },

                buildAdminTruckIcon(t) {
                    const color = t.status === 'En Route' ? '#16a34a' : '#f59e0b';
                    return L.divIcon({
                        className: 'custom-truck-marker',
                        html: `<div style="background-color: ${color}; width: 32px; height: 32px; border-radius: 50%; border: 2.5px solid white; display: flex; align-items: center; justify-content: center; box-shadow: 0 3px 10px rgba(0,0,0,0.25); color: white;">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="1" y="3" width="15" height="13"></rect><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon><circle cx="5.5" cy="18.5" r="2.5"></circle><circle cx="18.5" cy="18.5" r="2.5"></circle></svg>
                        </div>`,
                        iconSize: [32, 32],
                        iconAnchor: [16, 16]
                    });
                },

                buildAdminTruckPopupHtml(t) {
                    const statusColor = t.status === 'En Route' ? '#16a34a' : '#d97706';
                    return `
                        <div style="font-family: inherit; font-size: 12px; color: #0f172a; line-height: 1.45;">
                            <strong style="color: ${statusColor}; font-size: 13px;">${t.name} (${t.plate})</strong><br>
                            <span>Status: <b style="color:${statusColor};">${t.status || 'Standby'}</b></span><br>
                            <span>Driver: <b>${t.driver}</b></span><br>
                            <span>Sector: ${t.sector}</span><br>
                            <span>Load Level: <b>${t.fill}%</b></span><br>
                            <span style="color: #64748b; font-size: 10px;">Speed: ${t.speed} km/h &bull; ${this.getTruckTodayPurokLabel(t)}</span>
                        </div>
                    `;
                },

                get totalPuroksDisposed() {
                    return this.disposalTrips.reduce((sum, trip) => {
                        const cnt = Number(trip.puroks_count || 0);
                        if (cnt > 0) return sum + cnt;
                        const parts = (trip.puroks_collected || '').split(',').filter(s => s.trim().length > 0);
                        return sum + Math.max(1, parts.length);
                    }, 0);
                },

                formatTripLoadStatus(trip) {
                    const v = Number(trip?.est_tons || 0);
                    if (v >= 3.5) return 'Full Load';
                    if (v >= 2.2) return '3/4 Load';
                    return 'Half Load';
                },

                get uniqueDisposalBarangaysCount() {
                    return new Set(this.disposalTrips.map(t => t.barangay_slug || t.barangay_name)).size;
                },

                get filteredDisposalTrips() {
                    const q = (this.disposalSearchQuery || '').trim().toLowerCase();
                    if (!q) return this.disposalTrips;
                    return this.disposalTrips.filter(t =>
                        (t.code || '').toLowerCase().includes(q) ||
                        (t.barangay_name || '').toLowerCase().includes(q) ||
                        (t.truck_name || '').toLowerCase().includes(q) ||
                        (t.driver_name || '').toLowerCase().includes(q) ||
                        (t.puroks_collected || '').toLowerCase().includes(q)
                    );
                },

                get todayScheduledCount() {
                    return this.purokSchedules.filter(p => p.collection_day === this.todayDay).length;
                },

                get todayCollectedCount() {
                    return this.purokSchedules.filter(p => p.collection_day === this.todayDay && p.collected).length;
                },

                get todayCompletionPercent() {
                    if (!this.todayScheduledCount) return 0;
                    return Math.round((this.todayCollectedCount / this.todayScheduledCount) * 100);
                },

                get monitoredBarangays() {
                    return this.barangayList.map(b => {
                        const truck = this.trucks.find(t => t.barangay_slug === b.slug || t.code === b.truck_code);
                        const myPuroks = this.purokSchedules.filter(p => p.barangay_slug === b.slug);
                        const todayPuroks = myPuroks.filter(p => p.collection_day === this.todayDay);
                        const todayDone = todayPuroks.filter(p => p.collected).length;
                        const todayTotal = todayPuroks.length;
                        const todayPct = todayTotal > 0 ? Math.round((todayDone / todayTotal) * 100) : 0;
                        const openComplaints = this.tickets.filter(t =>
                            (t.barangay || '').toLowerCase() === (b.name || '').toLowerCase() && t.status !== 'Resolved'
                        ).length;
                        const todayShift = (this.driverShifts || []).find(s =>
                            s.barangay_slug === b.slug && s.shift_date === this.todayDate
                        ) || null;

                        const puroksByDay = { Monday: [], Tuesday: [], Wednesday: [], Thursday: [], Friday: [] };
                        myPuroks.forEach(p => {
                            if (puroksByDay[p.collection_day]) puroksByDay[p.collection_day].push(p);
                        });

                        return {
                            slug: b.slug,
                            name: b.name,
                            cluster: b.cluster || 'Cluster A',
                            clusterCode: (b.cluster || 'Cluster A').split(' ')[0] + ' ' + ((b.cluster || 'Cluster A').split(' ')[1] || 'A'),
                            truckName: truck?.name || b.truck_name || ('Brgy. ' + b.name + ' Truck'),
                            plate: truck?.plate || '',
                            truckStatus: truck?.status || 'Standby',
                            fill: truck ? Number(truck.fill || 0) : 0,
                            driverName: truck?.driver || b.driver_name || 'Assigned Driver',
                            driverPhone: truck?.phone || b.driver_phone || '0917-000-0000',
                            totalPuroks: myPuroks.length,
                            todayDone,
                            todayTotal,
                            todayPct,
                            todayPurokNames: todayPuroks.map(p => p.purok_name).join(', '),
                            openComplaints,
                            todayShift,
                            puroksByDay
                        };
                    });
                },

                get filteredMonitoredBarangays() {
                    const q = (this.mrfSearchQuery || '').trim().toLowerCase();
                    return this.monitoredBarangays.filter(b => {
                        const matchesCluster = this.mrfClusterFilter === 'ALL' || (b.cluster || '').startsWith(this.mrfClusterFilter);
                        const matchesSearch = !q ||
                            b.name.toLowerCase().includes(q) ||
                            b.truckName.toLowerCase().includes(q) ||
                            b.driverName.toLowerCase().includes(q) ||
                            b.todayPurokNames.toLowerCase().includes(q) ||
                            b.cluster.toLowerCase().includes(q);
                        return matchesCluster && matchesSearch;
                    });
                },

                get focusedMapPurokSummary() {
                    if (!this.focusedMapBarangaySlug) return '';
                    const all = this.purokSchedules.filter(p => p.barangay_slug === this.focusedMapBarangaySlug);
                    const today = all.filter(p => p.collection_day === this.todayDay);
                    const done = today.filter(p => p.collected).length;
                    return `${all.length} Puroks • ${this.todayDay.slice(0, 3)}: ${done}/${today.length}`;
                },

                get focusedBarangayPuroksList() {
                    if (!this.focusedMapBarangaySlug) return [];
                    return this.purokSchedules.filter(p => p.barangay_slug === this.focusedMapBarangaySlug);
                },

                get focusedTodayPuroksList() {
                    return this.focusedBarangayPuroksList.filter(p => p.collection_day === this.todayDay);
                },

                get filteredStaffUsers() {
                    const q = (this.userSearchQuery || '').trim().toLowerCase();
                    return this.staffUsers.filter(u => {
                        const matchesRole = this.userRoleFilter === 'ALL' || u.role === this.userRoleFilter;
                        const matchesSearch = !q ||
                            (u.name || '').toLowerCase().includes(q) ||
                            (u.email || '').toLowerCase().includes(q) ||
                            (u.phone || '').toLowerCase().includes(q) ||
                            (u.barangay_slug || '').toLowerCase().includes(q) ||
                            (u.truck_code || '').toLowerCase().includes(q);
                        return matchesRole && matchesSearch;
                    });
                },

                get pendingTicketsCount() {
                    return this.tickets.filter(t => t.status === 'Pending').length;
                },

                get dispatchedTicketsCount() {
                    return this.tickets.filter(t => t.status === 'Dispatched').length;
                },

                get resolvedTicketsCount() {
                    return this.tickets.filter(t => t.status === 'Resolved').length;
                },

                get filteredTickets() {
                    return this.tickets.filter(t => {
                        const matchesStatus = this.triageStatusFilter === 'ALL' || t.status === this.triageStatusFilter;
                        const matchesBarangay = this.triageBarangayFilter === 'ALL' || t.barangay === this.triageBarangayFilter;
                        const matchesSearch = this.triageSearchQuery === '' || 
                            t.code.toLowerCase().includes(this.triageSearchQuery.toLowerCase()) ||
                            t.reporter.toLowerCase().includes(this.triageSearchQuery.toLowerCase()) ||
                            t.address.toLowerCase().includes(this.triageSearchQuery.toLowerCase()) ||
                            t.barangay.toLowerCase().includes(this.triageSearchQuery.toLowerCase());
                        return matchesStatus && matchesBarangay && matchesSearch;
                    });
                },

                initAdmin() {
                    this.updateClock();
                    setInterval(() => this.updateClock(), 1000);

                    // Sync live cross-portal streams from Laravel DB API + localStorage
                    this.syncCitizenTickets();
                    this.syncDriverAndBarangayFeeds(false);
                    this.syncServerState(false);
                    this.loadStaffUsers();

                    window.addEventListener('storage', (e) => {
                        if (e.key === 'valencia_citizen_tickets') {
                            this.syncCitizenTickets(true);
                        }
                        if (e.key === 'cleanTrack_driverTelemetry' || e.key === 'cleanTrack_driverHazards' || e.key === 'cleanTrack_dispatchRequests') {
                            this.syncDriverAndBarangayFeeds(true);
                        }
                    });
                    setInterval(() => {
                        if (document.hidden) return;
                        this.syncServerState(true);
                        this.syncCitizenTickets(true);
                        this.syncDriverAndBarangayFeeds(true);
                    }, 5000);
                    document.addEventListener('visibilitychange', () => {
                        if (!document.hidden) this.syncServerState(false);
                    });

                    this.$nextTick(() => {
                        if (window.lucide) lucide.createIcons();
                        this.initMap();
                        this.plotDriverHazardsOnMap();
                    });
                },

                syncDriverAndBarangayFeeds(notify = false) {
                    try {
                        // 1. Live Driver GPS Telemetry -> moves matching Barangay truck on Admin Map
                        const rawTel = localStorage.getItem('cleanTrack_driverTelemetry');
                        if (rawTel) {
                            const tel = JSON.parse(rawTel);
                            const truck = this.trucks.find(t =>
                                (t.code && tel.unitId && t.code.toLowerCase() === tel.unitId.toLowerCase()) ||
                                (t.name && tel.unitName && t.name.toLowerCase() === tel.unitName.toLowerCase())
                            );
                            if (truck && tel.lat && tel.lng) {
                                const newLat = Number(tel.lat);
                                const newLng = Number(tel.lng);
                                const moved = Math.abs(Number(truck.lat) - newLat) > 0.00001 || Math.abs(Number(truck.lng) - newLng) > 0.00001;
                                truck.lat = newLat;
                                truck.lng = newLng;
                                truck.speed = Number(tel.speed || 0);
                                if (typeof tel.loadPercent === 'number') truck.fill = tel.loadPercent;
                                if (tel.nextBarangay) truck.location = 'En route: Brgy. ' + tel.nextBarangay;

                                if (_am.truckMarkers[truck.id] && _am.map && !_am.map._animatingZoom) {
                                    _am.truckMarkers[truck.id].setLatLng([truck.lat, truck.lng]);
                                }
                                if (moved) {
                                    truck.trail.push([truck.lat, truck.lng]);
                                    if (truck.trail.length > 30) truck.trail.shift();
                                    if (_am.truckPolylines[truck.id] && _am.map && !_am.map._animatingZoom) {
                                        _am.truckPolylines[truck.id].setLatLngs(truck.trail);
                                    }
                                    if (this.focusedMapBarangaySlug && this.focusedMapBarangaySlug === truck.barangay_slug) {
                                        this.plotFocusedBarangayPuroks(this.focusedMapBarangaySlug, this.focusedMapBarangayName);
                                    }
                                }
                            }
                        }

                        // 2. Driver 1-Tap Road Hazards
                        const hazards = JSON.parse(localStorage.getItem('cleanTrack_driverHazards') || '[]');
                        if (Array.isArray(hazards)) {
                            if (notify && hazards.length > this.lastHazardCount && hazards[0]) {
                                this.showToast(`⚠️ Driver Hazard: ${hazards[0].type} (${hazards[0].unit} @ Brgy. ${hazards[0].barangay})`);
                            }
                            this.lastHazardCount = hazards.length;
                            this.driverHazards = hazards;
                            this.plotDriverHazardsOnMap();
                        }

                        // 3. Barangay LGU Hauling Requests
                        const reqs = JSON.parse(localStorage.getItem('cleanTrack_dispatchRequests') || '[]');
                        if (Array.isArray(reqs)) {
                            if (notify && reqs.length > this.lastHaulCount && reqs[0]) {
                                this.showToast(`🚛 Hauling Request: Brgy. ${reqs[0].barangay || 'Poblacion'} (${reqs[0].estTons}t)`);
                            }
                            this.lastHaulCount = reqs.length;
                            this.barangayHaulRequests = reqs;
                        }
                    } catch (e) {}
                },

                plotDriverHazardsOnMap(force = false) {
                    if (!_am.map) return;
                    if (_am.map._animatingZoom) {
                        _am.map.once('zoomend', () => this.plotDriverHazardsOnMap(true));
                        return;
                    }

                    const activeHazards = (this.driverHazards || []).filter(hz => {
                        const st = (hz.status || '').trim().toLowerCase();
                        return st !== 'resolved' && st !== 'closed' && st !== 'cleared';
                    });

                    const sig = activeHazards.map(h => `${h.id}|${h.type}|${h.coords || ''}`).join(';;');
                    if (!force && _am.lastAdminHazardSig === sig) return;
                    _am.lastAdminHazardSig = sig;

                    if (!_am.hazardGroup) {
                        _am.hazardGroup = L.layerGroup().addTo(_am.map);
                    } else {
                        _am.hazardGroup.clearLayers();
                    }
                    this.hazardMapMarkers = [];

                    activeHazards.forEach(hz => {
                        let lat = 7.9073, lng = 125.0920;
                        if (hz.coords) {
                            const match = hz.coords.match(/([0-9.]+).*?([0-9.]+)/);
                            if (match) { lat = parseFloat(match[1]); lng = parseFloat(match[2]); }
                        } else if (hz.barangay && this.barangayCoords[hz.barangay]) {
                            [lat, lng] = this.barangayCoords[hz.barangay];
                        }
                        const icon = L.divIcon({
                            className: 'leaflet-div-icon clean-report-pin',
                            html: `<div style="width:26px;height:26px;border-radius:8px;background:#e11d48;border:2px solid #ffffff;box-shadow:0 2px 8px rgba(225,29,72,0.45);display:flex;align-items:center;justify-content:center;"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg></div>`,
                            iconSize: [26, 26],
                            iconAnchor: [13, 13]
                        });
                        L.marker([lat, lng], { icon }).addTo(_am.hazardGroup)
                            .bindPopup(`<div style="font-size:12px;"><strong style="color:#e11d48;">${hz.type}</strong><br>${hz.unit} (${hz.driver})<br>Brgy. ${hz.barangay} &bull; ${hz.time}${hz.note ? '<br><em>' + hz.note + '</em>' : ''}</div>`);
                    });
                },

                syncServerState(notify = false) {
                    fetch('/api/state', { headers: { 'Accept': 'application/json' } })
                        .then(r => r.ok ? r.json() : null)
                        .then(data => {
                            if (!data) return;

                            // 1. Live Trucks GPS Telemetry from Database (Exact Driver GPS)
                            if (Array.isArray(data.trucks)) {
                                let focusedTruckMoved = false;
                                data.trucks.forEach(srv => {
                                    const truck = this.trucks.find(t =>
                                        (t.code && srv.code && t.code.toLowerCase() === srv.code.toLowerCase()) ||
                                        (t.barangay_slug && srv.barangay_slug && t.barangay_slug.toLowerCase() === srv.barangay_slug.toLowerCase()) ||
                                        (t.name && srv.name && t.name.toLowerCase() === srv.name.toLowerCase())
                                    );
                                    if (truck && srv.lat && srv.lng) {
                                        const newLat = Number(srv.lat);
                                        const newLng = Number(srv.lng);
                                        const moved = Math.abs(Number(truck.lat) - newLat) > 0.00001 || Math.abs(Number(truck.lng) - newLng) > 0.00001;
                                        const statusChanged = srv.status && srv.status !== truck.status;
                                        const metaChanged = statusChanged ||
                                            (typeof srv.speed === 'number' && srv.speed !== truck.speed) ||
                                            (typeof srv.fill_percent === 'number' && srv.fill_percent !== truck.fill);
                                        truck.lat = newLat;
                                        truck.lng = newLng;
                                        if (typeof srv.speed === 'number') truck.speed = srv.speed;
                                        if (typeof srv.fill_percent === 'number') truck.fill = srv.fill_percent;
                                        if (srv.status) truck.status = srv.status;
                                        if (srv.current_location) truck.location = srv.current_location;
                                        else if (srv.next_barangay) truck.location = 'En route: Brgy. ' + srv.next_barangay;
                                        if (srv.driver_name) truck.driver = srv.driver_name;
                                        if (srv.driver_phone) truck.phone = srv.driver_phone;
                                        if (_am.truckMarkers[truck.id] && _am.map && !_am.map._animatingZoom) {
                                            if (moved) _am.truckMarkers[truck.id].setLatLng([truck.lat, truck.lng]);
                                            if (statusChanged) _am.truckMarkers[truck.id].setIcon(this.buildAdminTruckIcon(truck));
                                            if (moved || metaChanged) _am.truckMarkers[truck.id].setPopupContent(this.buildAdminTruckPopupHtml(truck));
                                        }
                                        if (moved) {
                                            truck.trail.push([truck.lat, truck.lng]);
                                            if (truck.trail.length > 30) truck.trail.shift();
                                            if (_am.truckPolylines[truck.id] && _am.map && !_am.map._animatingZoom) {
                                                _am.truckPolylines[truck.id].setLatLngs(truck.trail);
                                            }
                                            if (this.focusedMapBarangaySlug && this.focusedMapBarangaySlug === truck.barangay_slug) {
                                                focusedTruckMoved = true;
                                            }
                                        }
                                    }
                                });
                                if (focusedTruckMoved) {
                                    this.plotFocusedBarangayPuroks(this.focusedMapBarangaySlug, this.focusedMapBarangayName);
                                }
                            }

                            // 2. Live Citizen Complaints from Database (Server is single source of truth)
                            if (Array.isArray(data.complaints)) {
                                const prevCodes = new Set(this.tickets.map(t => t.code));
                                const mappedTickets = data.complaints.map(c => {
                                    const normStatus = (c.status === 'Received (Under Review)' || !c.status) ? 'Pending' : c.status;
                                    if (notify && !prevCodes.has(c.code)) {
                                        this.showToast(`🚨 New Citizen Report: ${c.code} in Brgy. ${c.barangay}`);
                                    }
                                    return {
                                        code: c.code,
                                        reporter: c.reporter_name || 'Valencia Resident',
                                        phone: c.phone || '0917-000-0000',
                                        barangay: c.barangay,
                                        address: c.address || c.purok || ('Brgy. ' + c.barangay),
                                        type: c.type,
                                        status: normStatus,
                                        assignedTruck: c.assigned_truck || '',
                                        timestamp: c.time || 'Today',
                                        photo: c.photo_url || null,
                                        notes: c.details || 'Submitted via Citizen Portal'
                                    };
                                });
                                this.tickets = mappedTickets;
                                try { localStorage.setItem('valencia_citizen_tickets', JSON.stringify(mappedTickets)); } catch (e) {}
                            }

                            // 3. Live Driver Hazards from Database
                            if (Array.isArray(data.hazards)) {
                                const mappedHz = data.hazards.map(h => ({
                                    id: h.code,
                                    unit: h.unit_name,
                                    driver: h.driver_name,
                                    icon: h.icon || '⚠️',
                                    type: h.type,
                                    severity: h.severity,
                                    barangay: h.barangay,
                                    note: h.note || '',
                                    coords: `${Number(h.lat || 7.9073).toFixed(4)}°N, ${Number(h.lng || 125.0920).toFixed(4)}°E`,
                                    time: h.time || 'Just now'
                                }));
                                if (notify && mappedHz.length > this.lastHazardCount && mappedHz[0]) {
                                    this.showToast(`⚠️ Driver Hazard: ${mappedHz[0].type} (${mappedHz[0].unit} @ Brgy. ${mappedHz[0].barangay})`);
                                }
                                this.lastHazardCount = mappedHz.length;
                                this.driverHazards = mappedHz;
                                this.plotDriverHazardsOnMap();
                            }

                            // 4. Live Barangay Hauling Requests from Database
                            if (Array.isArray(data.haul_requests)) {
                                const mappedReq = data.haul_requests.map(r => ({
                                    id: r.code,
                                    barangay: r.barangay,
                                    wasteType: r.waste_type,
                                    estTons: r.est_tons,
                                    urgency: r.urgency,
                                    location: r.pickup_location,
                                    requestedBy: r.requested_by,
                                    assignedUnit: r.assigned_unit,
                                    status: r.status,
                                    date: r.time || 'Today'
                                }));
                                if (notify && mappedReq.length > this.lastHaulCount && mappedReq[0]) {
                                    this.showToast(`🚛 Special Pickup Request: Brgy. ${mappedReq[0].barangay}`);
                                }
                                this.lastHaulCount = mappedReq.length;
                                this.barangayHaulRequests = mappedReq;
                            }

                            // 5. Live Barobo Sanitary Landfill Disposal Trips from Database
                            if (Array.isArray(data.disposal_trips)) {
                                if (notify && data.disposal_trips.length > this.disposalTrips.length && data.disposal_trips[0]) {
                                    const newest = data.disposal_trips[0];
                                    this.showToast(`🗑️ Barobo SLF Dump Logged: ${newest.truck_name} (${this.formatTripLoadStatus(newest)})`);
                                }
                                this.disposalTrips = data.disposal_trips;
                            }

                            // 5b. Live Purok Collection Schedules across all 31 Barangays
                            if (Array.isArray(data.purok_schedules)) {
                                this.purokSchedules = data.purok_schedules;
                                if (this.focusedMapBarangaySlug) {
                                    this.plotFocusedBarangayPuroks(this.focusedMapBarangaySlug, this.focusedMapBarangayName);
                                }
                            }

                            // 5c. Live Pending Forgot Password Requests (CENRO Admin only)
                            if (Array.isArray(data.password_reset_requests)) {
                                if (notify && data.password_reset_requests.length > this.lastResetReqCount && data.password_reset_requests[0]) {
                                    const newest = data.password_reset_requests[0];
                                    this.showToast(`🔑 Password Reset Request: ${newest.requester_name} (${newest.email})`);
                                }
                                this.lastResetReqCount = data.password_reset_requests.length;
                                this.passwordResetRequests = data.password_reset_requests;
                            }

                            // 6. Live Public Advisories from Database
                            if (Array.isArray(data.advisories)) {
                                this.activeAdvisories = data.advisories;
                            }

                            // 7. Live 2-Way Radio Dispatch Messages from Database
                            if (Array.isArray(data.radio_messages)) {
                                if (notify && data.radio_messages.length > 0) {
                                    const newest = data.radio_messages[0];
                                    if (this.lastRadioMsgId && newest.id > this.lastRadioMsgId && newest.sender_role === 'driver') {
                                        this.showToast(`📻 ${newest.truck_name}: ${newest.text}`);
                                    }
                                }
                                if (data.radio_messages.length > 0) {
                                    this.lastRadioMsgId = data.radio_messages[0].id;
                                }
                                this.allRadioMessages = data.radio_messages;
                                if (this.activeRadioTruck) {
                                    this.syncActiveRadioThread();
                                }
                            }

                            // 8. Live RA 9003 Barangay Violations from Database
                            if (Array.isArray(data.violations)) {
                                this.barangayViolations = data.violations;
                            }

                            // 9. Live Driver Shift Attendance across all 31 Barangays
                            if (Array.isArray(data.driver_shifts)) {
                                this.driverShifts = data.driver_shifts;
                            }
                        })
                        .catch(() => {});
                },

                loadStaffUsers() {
                    fetch('/api/users', { headers: { 'Accept': 'application/json' } })
                        .then(r => r.ok ? r.json() : null)
                        .then(data => {
                            if (data && Array.isArray(data.users)) {
                                this.staffUsers = data.users;
                            }
                        })
                        .catch(() => {});
                },

                async createStaffUser() {
                    try {
                        const res = await fetch('/api/users', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                            body: JSON.stringify(this.newUserForm)
                        });
                        const data = await res.json();
                        if (!res.ok) {
                            this.showToast(data.message || 'Could not create account.');
                            return;
                        }
                        this.staffUsers.push(data.user);
                        this.newUserForm.name = '';
                        this.newUserForm.email = '';
                        this.newUserForm.phone = '';
                        this.newUserForm.password = '';
                        this.showToast(`Account created for ${data.user.name} (${data.user.email}).`);
                    } catch (e) {
                        this.showToast('Network error while creating account.');
                    }
                },

                toggleAdminEditDutyDay(day) {
                    if (!this.editingUserModal) return;
                    const order = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
                    let cur = Array.isArray(this.editingUserModal.duty_days) ? [...this.editingUserModal.duty_days] : [...order];
                    if (cur.includes(day)) {
                        if (cur.length <= 1) {
                            this.showToast('Driver must have at least 1 assigned driving day.');
                            return;
                        }
                        cur = cur.filter(d => d !== day);
                    } else {
                        cur = order.filter(d => cur.includes(d) || d === day);
                    }
                    this.editingUserModal.duty_days = cur;
                },

                openEditUserModal(u) {
                    const defaultDays = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
                    const days = (Array.isArray(u.duty_days_list) && u.duty_days_list.length)
                        ? u.duty_days_list.filter(d => defaultDays.includes(d))
                        : (u.duty_days ? u.duty_days.split(',').map(s => s.trim()).filter(d => defaultDays.includes(d)) : [...defaultDays]);
                    this.editingUserModal = {
                        id: u.id,
                        name: u.name,
                        email: u.email,
                        phone: u.phone || '',
                        role: u.role,
                        barangay_slug: u.barangay_slug || 'poblacion',
                        truck_code: u.truck_code || 'truck-poblacion',
                        duty_days: days,
                        is_active: u.is_active !== false,
                        password: ''
                    };
                    this.$nextTick(() => { if (window.lucide) lucide.createIcons(); });
                },

                async saveEditedUser() {
                    if (!this.editingUserModal) return;
                    const payload = {
                        name: this.editingUserModal.name,
                        email: this.editingUserModal.email,
                        phone: this.editingUserModal.phone,
                        role: this.editingUserModal.role,
                        barangay_slug: this.editingUserModal.role === 'barangay_lgu' ? this.editingUserModal.barangay_slug : null,
                        truck_code: this.editingUserModal.role === 'driver' ? this.editingUserModal.truck_code : null,
                        duty_days: this.editingUserModal.role === 'driver' ? this.editingUserModal.duty_days : null,
                        is_active: !!this.editingUserModal.is_active
                    };
                    if ((this.editingUserModal.password || '').trim().length > 0) {
                        payload.password = this.editingUserModal.password.trim();
                    }
                    try {
                        const res = await fetch('/api/users/' + this.editingUserModal.id, {
                            method: 'PATCH',
                            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                            body: JSON.stringify(payload)
                        });
                        const data = await res.json();
                        if (!res.ok) {
                            this.showToast(data.message || 'Could not update account.');
                            return;
                        }
                        const idx = this.staffUsers.findIndex(u => u.id === data.user.id);
                        if (idx >= 0) this.staffUsers.splice(idx, 1, data.user);
                        this.editingUserModal = null;
                        this.syncServerState(false);
                        this.showToast(`Updated account ${data.user.name}${payload.password ? ' & reset password' : ''}.`);
                    } catch (e) {
                        this.showToast('Network error while saving account.');
                    }
                },

                async toggleUserActive(u) {
                    const nextState = !(u.is_active !== false);
                    try {
                        const res = await fetch('/api/users/' + u.id, {
                            method: 'PATCH',
                            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                            body: JSON.stringify({ is_active: nextState })
                        });
                        const data = await res.json();
                        if (!res.ok) {
                            this.showToast(data.message || 'Could not change account status.');
                            return;
                        }
                        u.is_active = data.user.is_active;
                        this.showToast(nextState ? `Unblocked ${u.email}. Login restored.` : `Blocked ${u.email}. Login & active session revoked.`);
                    } catch (e) {
                        this.showToast('Network error while updating account status.');
                    }
                },

                async submitOwnPassword() {
                    if (this.passwordForm.new_password !== this.passwordForm.new_password_confirmation) {
                        this.showToast('New password and confirmation do not match.');
                        return;
                    }
                    try {
                        const res = await fetch('/api/account/password', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                            body: JSON.stringify(this.passwordForm)
                        });
                        const data = await res.json();
                        if (!res.ok) {
                            this.showToast(data.message || 'Could not update password.');
                            return;
                        }
                        this.passwordForm = { current_password: '', new_password: '', new_password_confirmation: '' };
                        this.openPasswordModal = false;
                        this.showToast('Password updated successfully.');
                    } catch (e) {
                        this.showToast('Network error while updating password.');
                    }
                },

                openBarangayMonitorDetail(b) {
                    this.selectedBarangayMonitor = b;
                    this.$nextTick(() => { if (window.lucide) lucide.createIcons(); });
                },

                exportBaroboCsv() {
                    const headers = ['Trip Code', 'Time Logged', 'Barangay', 'Truck', 'Plate', 'Driver', 'Puroks Collected', 'Load Status', 'Disposal Site'];
                    const rows = this.filteredDisposalTrips.map(t => [
                        t.code || '',
                        t.logged_time || t.date || '',
                        'Brgy. ' + (t.barangay_name || ''),
                        t.truck_name || '',
                        t.plate || '',
                        t.driver_name || '',
                        t.puroks_collected || '',
                        this.formatTripLoadStatus(t),
                        t.disposal_site || 'Valencia City Sanitary Landfill (Purok 4, Brgy. Barobo)'
                    ]);
                    const csv = [headers, ...rows]
                        .map(r => r.map(v => `"${String(v).replace(/"/g, '""')}"`).join(','))
                        .join('\n');
                    const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
                    const url = URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.href = url;
                    a.download = `barobo-slf-disposal-log-${new Date().toISOString().slice(0, 10)}.csv`;
                    a.click();
                    URL.revokeObjectURL(url);
                    this.showToast('Exported Barobo Sanitary Landfill disposal log (CSV).');
                },

                openResetRequestModal(req) {
                    this.resetRequestModal = req;
                    this.generateTempPassword();
                    this.$nextTick(() => { if (window.lucide) lucide.createIcons(); });
                },

                generateTempPassword() {
                    const num = Math.floor(1000 + Math.random() * 9000);
                    this.resetTempPassword = 'Valencia' + num;
                },

                copyTempPassword() {
                    if (!this.resetTempPassword) return;
                    if (navigator.clipboard) navigator.clipboard.writeText(this.resetTempPassword).catch(() => {});
                    this.showToast('Copied temporary password: ' + this.resetTempPassword);
                },

                async submitResetRequestFulfillment() {
                    if (!this.resetRequestModal || !this.resetTempPassword || this.resetTempPassword.length < 6) {
                        this.showToast('Password must be at least 6 characters.');
                        return;
                    }
                    try {
                        const res = await fetch('/api/password-reset-requests/' + this.resetRequestModal.id + '/resolve', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                            body: JSON.stringify({ new_password: this.resetTempPassword })
                        });
                        const data = await res.json();
                        if (!res.ok) {
                            this.showToast(data.message || 'Could not reset password.');
                            return;
                        }
                        const resolvedEmail = this.resetRequestModal.email;
                        this.passwordResetRequests = this.passwordResetRequests.filter(r => r.email !== resolvedEmail);
                        this.lastResetReqCount = this.passwordResetRequests.length;
                        if (navigator.clipboard) navigator.clipboard.writeText(this.resetTempPassword).catch(() => {});
                        this.showToast(`Password reset & copied (${this.resetTempPassword}) for ${this.resetRequestModal.requester_name}!`);
                        this.resetRequestModal = null;
                        this.resetTempPassword = '';
                    } catch (e) {
                        this.showToast('Network error resetting password.');
                    }
                },

                async dismissResetRequest(req) {
                    try {
                        const res = await fetch('/api/password-reset-requests/' + req.id, {
                            method: 'DELETE',
                            headers: { 'Accept': 'application/json' }
                        });
                        if (res.ok) {
                            this.passwordResetRequests = this.passwordResetRequests.filter(r => r.id !== req.id);
                            this.lastResetReqCount = this.passwordResetRequests.length;
                            this.showToast(`Dismissed reset request from ${req.requester_name}.`);
                        }
                    } catch (e) {}
                },

                async deleteStaffUser(user) {
                    try {
                        const res = await fetch('/api/users/' + user.id, {
                            method: 'DELETE',
                            headers: { 'Accept': 'application/json' }
                        });
                        const data = await res.json();
                        if (!res.ok) {
                            this.showToast(data.message || 'Cannot remove account.');
                            return;
                        }
                        this.staffUsers = this.staffUsers.filter(u => u.id !== user.id);
                        this.showToast(`Removed account ${user.email}.`);
                    } catch (e) {}
                },

                resolveViolation(v) {
                    v.status = 'Resolved';
                    fetch('/api/violations/' + encodeURIComponent(v.code), {
                        method: 'PATCH',
                        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                        body: JSON.stringify({ status: 'Resolved' })
                    }).catch(() => {});
                    this.showToast(`Citation ${v.code} marked Resolved.`);
                },

                dismissAdvisory(id) {
                    this.activeAdvisories = this.activeAdvisories.filter(a => a.id !== id);
                    fetch('/api/advisories/' + id, {
                        method: 'DELETE',
                        headers: { 'Accept': 'application/json' }
                    }).catch(() => {});
                    this.showToast('Public advisory ended.');
                },

                syncActiveRadioThread() {
                    if (!this.activeRadioTruck) return;
                    const tName = (this.activeRadioTruck.name || '').toLowerCase();
                    const thread = this.allRadioMessages
                        .filter(m => (m.truck_name || '').toLowerCase() === tName)
                        .slice()
                        .reverse();
                    this.radioMessages = thread.length > 0 ? thread : [
                        { sender: 'CENRO Dispatch', time: 'System', text: `Radio channel open for ${this.activeRadioTruck.name}. Messages sync live to Driver Console.` }
                    ];
                },

                clearDriverHazards() {
                    this.driverHazards = [];
                    this.lastHazardCount = 0;
                    localStorage.setItem('cleanTrack_driverHazards', '[]');
                    fetch('/api/hazards', { method: 'DELETE', headers: { 'Accept': 'application/json' } }).catch(() => {});
                    this.plotDriverHazardsOnMap();
                    this.showToast('Driver hazard alerts cleared.');
                },

                updateHaulRequestStatus(req, newStatus) {
                    req.status = newStatus;
                    const unit = req.assignedUnit || 'Brgy. Poblacion Truck-01';
                    req.assignedUnit = unit;

                    try {
                        const existing = JSON.parse(localStorage.getItem('cleanTrack_dispatchRequests') || '[]');
                        const found = existing.find(r => r.id === req.id);
                        if (found) {
                            found.status = newStatus;
                            found.assignedUnit = unit;
                            localStorage.setItem('cleanTrack_dispatchRequests', JSON.stringify(existing));
                        }
                    } catch (e) {}

                    fetch('/api/haul-requests/' + encodeURIComponent(req.id), {
                        method: 'PATCH',
                        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                        body: JSON.stringify({
                            status: newStatus,
                            assigned_unit: unit
                        })
                    }).catch(() => {});

                    if (newStatus === 'Dispatched') {
                        this.showToast(`🚛 Dispatched ${unit} for Brgy. ${req.barangay || 'Poblacion'} pickup.`);
                    } else if (newStatus === 'Completed') {
                        this.showToast(`✅ Hauling request ${req.id} for Brgy. ${req.barangay || 'Poblacion'} marked Completed.`);
                    } else {
                        this.showToast(`Assigned ${unit} to hauling request ${req.id}.`);
                    }
                },

                clearHaulRequests() {
                    this.barangayHaulRequests = [];
                    this.lastHaulCount = 0;
                    localStorage.setItem('cleanTrack_dispatchRequests', '[]');
                    fetch('/api/haul-requests', { method: 'DELETE', headers: { 'Accept': 'application/json' } }).catch(() => {});
                    this.showToast('Hauling request queue cleared.');
                },

                syncCitizenTickets(notify = false) {
                    try {
                        const stored = JSON.parse(localStorage.getItem('valencia_citizen_tickets') || '[]');
                        if (stored.length > 0) {
                            stored.forEach(sTicket => {
                                const code = sTicket.code || sTicket.id;
                                const exists = this.tickets.find(t => t.code === code);
                                const normalizedStatus = (sTicket.status === 'Received (Under Review)' || !sTicket.status) ? 'Pending' : sTicket.status;
                                if (!exists) {
                                    this.tickets.unshift({
                                        code: code,
                                        reporter: sTicket.reporter || sTicket.name || ('Resident of ' + sTicket.barangay),
                                        phone: sTicket.phone || '09xx-xxx-xxxx',
                                        barangay: sTicket.barangay,
                                        address: sTicket.address || ('Brgy. ' + sTicket.barangay),
                                        type: sTicket.type || sTicket.title || 'Uncollected Waste',
                                        photo: sTicket.photo || 'https://images.unsplash.com/photo-1605600659873-d808a13e4d2a?w=400&q=80',
                                        status: normalizedStatus,
                                        assignedTruck: sTicket.assignedTruck || null,
                                        notes: sTicket.notes || sTicket.details || 'Submitted via Citizen Public Portal',
                                        timestamp: sTicket.timestamp || 'Just now'
                                    });
                                    if (notify) {
                                        this.showToast(`🚨 New Incident Reported in Brgy. ${sTicket.barangay} (${code})`);
                                    }
                                } else {
                                    // Sync updates coming back from Driver or Barangay LGU
                                    exists.status = normalizedStatus;
                                    if (sTicket.assignedTruck) exists.assignedTruck = sTicket.assignedTruck;
                                }
                            });
                        }
                    } catch (e) {
                        console.error('Storage sync error:', e);
                    }
                },

                updateClock() {
                    const now = new Date();
                    this.currentTime = now.toLocaleTimeString('en-US', { timeZone: 'Asia/Manila' });
                    this.currentDate = now.toLocaleDateString('en-US', { 
                        weekday: 'short', 
                        month: 'short', 
                        day: 'numeric',
                        timeZone: 'Asia/Manila'
                    });
                },

                switchTab(tab) {
                    this.activeTab = tab;
                    this.mobileSidebarOpen = false;
                    this.$nextTick(() => {
                        if (window.lucide) lucide.createIcons();
                        if (window.refreshScrollMorph) window.refreshScrollMorph();
                        if (tab === 'dispatch' && _am.map) {
                            setTimeout(() => {
                                _am.map.invalidateSize();
                            }, 150);
                        }
                    });
                },

                initMap() {
                    const mapContainer = document.getElementById('admin-map');
                    if (!mapContainer || _am.map) return;

                    // Centered at Valencia City proper (7.9064, 125.0949)
                    _am.map = L.map('admin-map', {
                        zoomControl: true,
                        attributionControl: true
                    }).setView([7.9064, 125.0949], 12);

                    const syncZoomClass = () => {
                        const el = document.getElementById('admin-map');
                        if (!el || !_am.map) return;
                        el.classList.toggle('map-zoom-far', _am.map.getZoom() <= 12);
                    };
                    _am.map.on('zoomend', syncZoomClass);
                    syncZoomClass();

                    // Layer 1: Leaflet OpenStreetMap
                    _am.osmLayer = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        maxZoom: 19,
                        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors | Valencia City CENRO'
                    }).addTo(_am.map);

                    // Layer 2: ESRI World Imagery (Satellite)
                    _am.satelliteLayer = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                        maxZoom: 18,
                        attribution: '&copy; Esri, Maxar, Earthstar Geographics | Valencia City GIS'
                    });

                    _am.routeGroup = L.layerGroup().addTo(_am.map);
                    _am.purokGroup = L.layerGroup().addTo(_am.map);
                    _am.hazardGroup = L.layerGroup().addTo(_am.map);

                    // Valencia City Sanitary Landfill (Purok 4, Brgy. Barobo) Marker
                    const landfillIcon = L.divIcon({
                        className: 'custom-landfill-icon',
                        html: `<div style="background-color: #e11d48; width: 30px; height: 30px; border-radius: 9px; border: 2.5px solid white; display: flex; align-items: center; justify-content: center; box-shadow: 0 3px 10px rgba(225,29,72,0.4);"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5"><polygon points="12 2 2 7 12 12 22 7 12 2"></polygon><polyline points="2 17 12 22 22 17"></polyline><polyline points="2 12 12 17 22 12"></polyline></svg></div>`,
                        iconSize: [30, 30],
                        iconAnchor: [15, 15]
                    });

                    _am.baroboLandfillMarker = L.marker([7.9061, 125.0325], { icon: landfillIcon })
                        .addTo(_am.map)
                        .bindPopup(`
                            <div style="font-family: inherit; font-size: 12px; color: #0f172a;">
                                <strong style="color: #e11d48; font-size: 13px;">Valencia City Sanitary Landfill (SLF)</strong><br>
                                <span style="font-size: 11px; color: #475569; font-weight: 600;">Purok 4, Barangay Barobo, Valencia City</span><br>
                                <span style="font-size: 11px; color: #64748b;">Final Disposal Destination for all 31 Barangay Trucks</span>
                            </div>
                        `);

                    // 31 Barangays
                    for (const [name, coords] of Object.entries(this.barangayCoords)) {
                        const bIcon = L.divIcon({
                            className: 'custom-b-marker',
                            html: `<div style="background-color: #0284c7; width: 8px; height: 8px; border-radius: 50%; border: 1.5px solid white; box-shadow: 0 1px 4px rgba(0,0,0,0.2);"></div>`,
                            iconSize: [8, 8],
                            iconAnchor: [4, 4]
                        });

                        const marker = L.marker(coords, { icon: bIcon }).addTo(_am.map);
                        const bSlug = name.toLowerCase().replace(/\s+/g, '-');
                        marker.on('click', () => {
                            this.plotFocusedBarangayPuroks(bSlug, name);
                        });
                        marker.bindPopup(`
                            <div style="font-family: inherit; font-size: 12px; color: #0f172a;">
                                <strong>Brgy. ${name}</strong><br>
                                <span style="font-size: 11px; color: #64748b;">Valencia City, Bukidnon</span><br>
                                <span style="font-size: 10px; color: #16a34a; font-weight: bold;">Dedicated Barangay Truck &bull; Mon&ndash;Fri Purok Split</span>
                            </div>
                        `);
                        _am.barangayMarkers[name] = marker;
                    }

                    // 31 Trucks with breadcrumb polylines
                    this.trucks.forEach(t => {
                        const marker = L.marker([t.lat, t.lng], { icon: this.buildAdminTruckIcon(t) }).addTo(_am.map);
                        marker.on('click', () => {
                            if (t.barangay_slug) {
                                this.plotFocusedBarangayPuroks(t.barangay_slug, t.barangay_name || t.name);
                            }
                        });
                        marker.bindPopup(this.buildAdminTruckPopupHtml(t));
                        _am.truckMarkers[t.id] = marker;

                        // Initialize Breadcrumb Trail Polyline (Feature 2)
                        t.trail = [[t.lat, t.lng]];
                        _am.truckPolylines[t.id] = L.polyline(t.trail, {
                            color: '#16a34a',
                            weight: 3.5,
                            opacity: 0.65,
                            dashArray: '5, 8'
                        }).addTo(_am.map);
                    });
                },

                setMapLayer(layer) {
                    this.currentMapLayer = layer;
                    if (layer === 'satellite') {
                        _am.map.removeLayer(_am.osmLayer);
                        _am.satelliteLayer.addTo(_am.map);
                        this.showToast('Switched to ESRI Satellite Aerial View');
                    } else {
                        _am.map.removeLayer(_am.satelliteLayer);
                        _am.osmLayer.addTo(_am.map);
                        this.showToast('Switched to OpenStreetMap Standard View');
                    }
                },

                quickFlyTo(val) {
                    if (!val) return;
                    if (val === 'barobo-slf') {
                        this.switchTab('dispatch');
                        setTimeout(() => {
                            if (_am.map) {
                                _am.map.flyTo([7.9061, 125.0325], 15, { duration: 1.2 });
                                if (_am.baroboLandfillMarker) setTimeout(() => _am.baroboLandfillMarker.openPopup(), 1200);
                                this.showToast('Centered map on Valencia City Sanitary Landfill (Purok 4, Brgy. Barobo)');
                            }
                        }, 180);
                        return;
                    }
                    if (!_am.map) return;
                    if (val.startsWith('truck:')) {
                        const id = parseInt(val.split(':')[1]);
                        const truck = this.trucks.find(t => t.id === id);
                        if (truck) this.focusTruck(truck);
                    } else if (val.startsWith('brgy:')) {
                        const name = val.split(':')[1];
                        const coords = this.barangayCoords[name];
                        if (coords) {
                            const slug = name.toLowerCase().replace(/\s+/g, '-');
                            this.plotFocusedBarangayPuroks(slug, name);
                            _am.map.flyTo(coords, 15, { duration: 1.2 });
                            const marker = _am.barangayMarkers[name];
                            if (marker) setTimeout(() => marker.openPopup(), 1200);
                            this.showToast(`Showing Brgy. ${name} & its Purok collection pins`);
                        }
                    } else if (this.barangayCoords[val]) {
                        const slug = val.toLowerCase().replace(/\s+/g, '-');
                        this.plotFocusedBarangayPuroks(slug, val);
                        _am.map.flyTo(this.barangayCoords[val], 15, { duration: 1.2 });
                        const marker = _am.barangayMarkers[val];
                        if (marker) setTimeout(() => marker.openPopup(), 1200);
                    }
                },

                focusTruck(truck) {
                    if (!_am.map) return;
                    if (truck.barangay_slug) {
                        this.plotFocusedBarangayPuroks(truck.barangay_slug, truck.barangay_name || truck.name);
                    }
                    _am.map.flyTo([truck.lat, truck.lng], 15, { duration: 1 });
                    const marker = _am.truckMarkers[truck.id];
                    if (marker) {
                        setTimeout(() => marker.openPopup(), 1000);
                    }
                },

                setAdminPurokFilterMode(mode) {
                    this.adminPurokFilterMode = mode;
                    if (this.focusedMapBarangaySlug) {
                        this.plotFocusedBarangayPuroks(this.focusedMapBarangaySlug, this.focusedMapBarangayName);
                    }
                },

                focusPurokPin(p) {
                    if (!_am.map || !p) return;
                    if (p.lat && p.lng) {
                        _am.map.flyTo([Number(p.lat), Number(p.lng)], 16, { duration: 0.7 });
                    }
                    const mk = _am.purokMarkerById[p.id];
                    if (mk) setTimeout(() => mk.openPopup(), 720);
                },

                plotFocusedBarangayPuroks(slug, name) {
                    if (!_am.map || !slug) return;
                    if (_am.map._animatingZoom) {
                        _am.map.once('zoomend', () => this.plotFocusedBarangayPuroks(slug, name));
                        return;
                    }
                    if (!_am.purokGroup) _am.purokGroup = L.layerGroup().addTo(_am.map);
                    else _am.purokGroup.clearLayers();
                    if (!_am.routeGroup) _am.routeGroup = L.layerGroup().addTo(_am.map);
                    else _am.routeGroup.clearLayers();
                    _am.purokMarkerById = {};

                    this.focusedMapBarangaySlug = slug;
                    this.focusedMapBarangayName = name || slug;

                    const allPuroks = this.purokSchedules.filter(p => p.barangay_slug === slug);
                    const visiblePuroks = this.adminPurokFilterMode === 'today'
                        ? allPuroks.filter(p => p.collection_day === this.todayDay)
                        : allPuroks;

                    // Draw clean dashed collection route from Truck -> Today's Puroks
                    const truck = this.trucks.find(t => t.barangay_slug === slug);
                    const todayPuroks = allPuroks.filter(p => p.collection_day === this.todayDay && p.lat && p.lng);
                    if (todayPuroks.length > 0) {
                        const routePts = [];
                        if (truck && truck.lat && truck.lng) routePts.push([Number(truck.lat), Number(truck.lng)]);
                        todayPuroks.forEach(p => routePts.push([Number(p.lat), Number(p.lng)]));
                        if (routePts.length >= 2) {
                            L.polyline(routePts, {
                                color: '#059669',
                                weight: 3,
                                opacity: 0.75,
                                dashArray: '6, 8'
                            }).addTo(_am.routeGroup);
                        }
                    }

                    visiblePuroks.forEach(p => {
                        if (!p.lat || !p.lng) return;
                        const isToday = p.collection_day === this.todayDay;
                        const shortNum = 'P' + (p.sort_order || '');
                        let html, size;

                        if (isToday) {
                            const bg = p.collected ? '#059669' : '#d97706';
                            const ring = p.collected
                                ? 'box-shadow:0 2px 8px rgba(5,150,105,0.45);'
                                : 'box-shadow:0 0 0 5px rgba(217,119,6,0.28), 0 2px 8px rgba(15,23,42,0.25);';
                            const label = p.collected ? '✓' : shortNum;
                            html = `<div class="purok-pin-dot" style="background:${bg};color:white;width:28px;height:28px;border-radius:9999px;border:2.5px solid white;display:flex;align-items:center;justify-content:center;font-size:10px;font-weight:800;letter-spacing:-0.02em;${ring}">${label}</div>`;
                            size = [28, 28];
                        } else {
                            html = `<div class="purok-pin-dot" style="background:#475569;color:white;width:20px;height:20px;border-radius:9999px;border:2px solid white;display:flex;align-items:center;justify-content:center;font-size:9px;font-weight:700;opacity:0.85;box-shadow:0 1px 4px rgba(15,23,42,0.25);">${p.sort_order || '•'}</div>`;
                            size = [20, 20];
                        }

                        const pIcon = L.divIcon({
                            className: 'admin-purok-pin',
                            html: html,
                            iconSize: size,
                            iconAnchor: [size[0] / 2, size[1] / 2]
                        });

                        const statusBadge = p.collected
                            ? `<span style="color:#059669;font-weight:700;">✓ Collected (${p.collected_at || 'Today'})</span>`
                            : (isToday
                                ? `<span style="color:#d97706;font-weight:700;">● Scheduled Today (${p.time_window || '06:00 AM'})</span>`
                                : `<span style="color:#64748b;">Scheduled: ${p.collection_day}</span>`);

                        const m = L.marker([Number(p.lat), Number(p.lng)], { icon: pIcon }).addTo(_am.purokGroup)
                            .bindTooltip(`${p.purok_name}${isToday ? (p.collected ? ' ✓' : ' • TODAY') : ' (' + p.collection_day.slice(0,3) + ')'}`, {
                                direction: 'top',
                                offset: [0, -12],
                                opacity: 0.95
                            })
                            .bindPopup(`<div style="font-size:12px;line-height:1.45;">
                                <strong>${p.purok_name}</strong> — Brgy. ${p.barangay_name}<br>
                                ${statusBadge}<br>
                                <span style="font-size:11px;color:#475569;">${p.waste_type || 'Segregated Collection'}</span><br>
                                <span style="font-size:10px;color:#94a3b8;font-family:monospace;">${Number(p.lat).toFixed(5)}, ${Number(p.lng).toFixed(5)}</span>
                            </div>`);
                        _am.purokMarkerById[p.id] = m;
                    });
                },

                clearMapBarangayFocus() {
                    if (_am.purokGroup) _am.purokGroup.clearLayers();
                    if (_am.routeGroup) _am.routeGroup.clearLayers();
                    _am.purokMarkerById = {};
                    this.focusedMapBarangaySlug = '';
                    this.focusedMapBarangayName = '';
                    this.centerValencia();
                },

                centerValencia() {
                    if (_am.map) {
                        _am.map.flyTo([7.9064, 125.0949], 12, { duration: 1 });
                    }
                },

                toggleSimulation() {
                    this.isSimulating = !this.isSimulating;
                    if (this.isSimulating) {
                        this.showToast('Simulating live GPS movement for all 31 Barangay trucks...');
                        this.simInterval = setInterval(() => {
                            this.simulateStep();
                        }, 2500);
                    } else {
                        clearInterval(this.simInterval);
                        this.showToast('GPS movement simulation paused.');
                    }
                },

                simulateStep() {
                    if (_am.map && _am.map._animatingZoom) return;
                    this.trucks.forEach(t => {
                        if (t.status === 'En Route') {
                            const dLat = (Math.random() - 0.5) * 0.0016;
                            const dLng = (Math.random() - 0.5) * 0.0016;
                            t.lat = parseFloat((t.lat + dLat).toFixed(6));
                            t.lng = parseFloat((t.lng + dLng).toFixed(6));
                            t.speed = Math.floor(18 + Math.random() * 14);

                            const marker = _am.truckMarkers[t.id];
                            if (marker) {
                                marker.setLatLng([t.lat, t.lng]);
                            }

                            t.trail.push([t.lat, t.lng]);
                            if (t.trail.length > 25) t.trail.shift();
                            if (_am.truckPolylines[t.id]) {
                                _am.truckPolylines[t.id].setLatLngs(t.trail);
                            }
                        }
                    });
                },

                copyTruckDriverPhone(truck) {
                    const num = truck?.phone || '0917-882-4001';
                    if (navigator.clipboard) navigator.clipboard.writeText(num).catch(() => {});
                    this.showToast(`Copied ${truck?.driver || 'Driver'}'s number: ${num}`);
                },

                openRadioDrawer(truck) {
                    this.activeRadioTruck = truck;
                    this.syncActiveRadioThread();
                    this.$nextTick(() => { if (window.lucide) lucide.createIcons(); });
                },

                sendRadioMessage() {
                    if (!this.radioInput.trim() || !this.activeRadioTruck) return;
                    const text = this.radioInput.trim();
                    const now = new Date().toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' });

                    this.radioMessages.push({
                        sender: 'CENRO Dispatch',
                        time: now,
                        text: text
                    });
                    this.radioInput = '';

                    fetch('/api/radio', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                        body: JSON.stringify({
                            truck_code: this.activeRadioTruck.name.toLowerCase(),
                            truck_name: this.activeRadioTruck.name,
                            message: text
                        })
                    })
                    .then(r => r.ok ? r.json() : null)
                    .then(data => {
                        if (data && data.radio_message) {
                            this.allRadioMessages.unshift(data.radio_message);
                            this.lastRadioMsgId = data.radio_message.id;
                        }
                    })
                    .catch(() => {});
                },

                inspectPhoto(ticket) {
                    this.inspectedPhoto = ticket;
                    this.$nextTick(() => { if (window.lucide) lucide.createIcons(); });
                },

                openTicketDetail(ticket) {
                    this.selectedTicketModal = JSON.parse(JSON.stringify(ticket));
                    this.$nextTick(() => { if (window.lucide) lucide.createIcons(); });
                },

                markTicketStatus(ticket, newStatus) {
                    const original = this.tickets.find(t => t.code === ticket.code);
                    if (original) {
                        original.status = newStatus;
                        original.assignedTruck = ticket.assignedTruck;

                        // Persist ticket update & truck assignment to localStorage so Driver & Barangay receive it live
                        try {
                            const stored = JSON.parse(localStorage.getItem('valencia_citizen_tickets') || '[]');
                            const idx = stored.findIndex(s => (s.code || s.id) === original.code);
                            const actionMsg = newStatus === 'Resolved'
                                ? `Resolved by ${original.assignedTruck || 'CENRO Crew'}`
                                : (newStatus === 'Dispatched'
                                    ? `Dispatched ${original.assignedTruck || 'CENRO Compactor'} to site`
                                    : 'Under CENRO review');

                            if (idx >= 0) {
                                stored[idx].status = newStatus;
                                stored[idx].assignedTruck = original.assignedTruck || null;
                                stored[idx].action = actionMsg;
                            } else {
                                stored.unshift({
                                    id: original.code,
                                    code: original.code,
                                    reporter: original.reporter,
                                    phone: original.phone,
                                    barangay: original.barangay,
                                    address: original.address,
                                    title: original.type,
                                    type: original.type,
                                    status: newStatus,
                                    assignedTruck: original.assignedTruck || null,
                                    action: actionMsg,
                                    photo: original.photo,
                                    details: original.notes,
                                    notes: original.notes,
                                    timestamp: original.timestamp || 'Today'
                                });
                            }
                            localStorage.setItem('valencia_citizen_tickets', JSON.stringify(stored));
                        } catch (e) {
                            console.error('Ticket sync write error:', e);
                        }

                        // Persist ticket status & assigned truck directly to Laravel DB
                        fetch('/api/complaints/' + encodeURIComponent(original.code), {
                            method: 'PATCH',
                            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                            body: JSON.stringify({
                                status: newStatus,
                                assigned_truck: original.assignedTruck || null
                            })
                        }).catch(() => {});

                        this.showToast(`Ticket ${ticket.code} updated to ${newStatus}${original.assignedTruck ? ' • Sent to ' + original.assignedTruck : ''}`);
                    }
                    this.selectedTicketModal = null;
                },

                submitDispatchOrder() {
                    const customNote = (this.dispatchForm.instructions || '').trim();
                    const newOrder = {
                        id: 'CENRO-' + Math.floor(1000 + Math.random() * 9000),
                        wasteType: customNote || 'Priority CENRO Cleanup Order',
                        estTons: 2.0,
                        urgency: 'High (CENRO Dispatch)',
                        requestedBy: 'CENRO Command Center',
                        location: 'Brgy. ' + this.dispatchForm.barangay,
                        barangay: this.dispatchForm.barangay,
                        date: new Date().toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' }),
                        status: 'Dispatched',
                        assignedUnit: this.dispatchForm.truck
                    };
                    this.barangayHaulRequests.unshift(newOrder);
                    try {
                        const existing = JSON.parse(localStorage.getItem('cleanTrack_dispatchRequests') || '[]');
                        existing.unshift(newOrder);
                        localStorage.setItem('cleanTrack_dispatchRequests', JSON.stringify(existing));
                    } catch (e) {}

                    // Persist priority dispatch order to Laravel DB
                    fetch('/api/haul-requests', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                        body: JSON.stringify({
                            code: newOrder.id,
                            barangay: newOrder.barangay,
                            waste_type: newOrder.wasteType,
                            est_tons: newOrder.estTons,
                            urgency: newOrder.urgency,
                            pickup_location: newOrder.location,
                            requested_by: newOrder.requestedBy,
                            assigned_unit: newOrder.assignedUnit,
                            status: 'Dispatched'
                        })
                    }).catch(() => {});

                    this.showToast(`Dispatch order sent to ${this.dispatchForm.truck} for Brgy. ${this.dispatchForm.barangay}`);
                    this.dispatchForm.instructions = '';
                    this.openQuickDispatchModal = false;
                },

                async sendBroadcast() {
                    if (!this.broadcastForm.title || !this.broadcastForm.message) {
                        this.showToast('Please fill out both the advisory title and message.');
                        return;
                    }
                    try {
                        const res = await fetch('/api/advisories', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                            body: JSON.stringify({
                                title: this.broadcastForm.title.trim(),
                                message: this.broadcastForm.message.trim(),
                                severity: 'warning'
                            })
                        });
                        if (res.ok) {
                            const data = await res.json();
                            if (data && data.advisory) {
                                this.activeAdvisories.unshift(data.advisory);
                            }
                        }
                    } catch (e) {}
                    this.showToast(`Advisory "${this.broadcastForm.title}" broadcasted live to Citizen & Barangay Portals!`);
                    this.openBroadcastModal = false;
                    this.broadcastForm.title = '';
                    this.broadcastForm.message = '';
                },

                printReport() {
                    window.print();
                },

                showToast(msg) {
                    this.toastMessage = msg;
                    this.$nextTick(() => { if (window.lucide) lucide.createIcons(); });
                    setTimeout(() => {
                        this.toastMessage = '';
                    }, 4000);
                }
            }
        }
    </script>
</body>
</html>
