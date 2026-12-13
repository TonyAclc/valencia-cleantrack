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

            <!-- Nav 3: Landfill Weighbridge Log -->
            <button @click="switchTab('weighbridge')" 
                    :class="activeTab === 'weighbridge' ? 'bg-slate-100 text-slate-900 font-bold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50 font-medium'" 
                    class="w-full flex items-center gap-2.5 py-2 px-3 rounded-xl transition-colors">
                <i data-lucide="scale" class="w-4 h-4 text-slate-500"></i>
                <span>Landfill Scale</span>
            </button>

            <!-- Nav 4: 31 Barangay MRF Network -->
            <button @click="switchTab('mrf')" 
                    :class="activeTab === 'mrf' ? 'bg-slate-100 text-slate-900 font-bold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50 font-medium'" 
                    class="w-full flex items-center gap-2.5 py-2 px-3 rounded-xl transition-colors">
                <i data-lucide="building" class="w-4 h-4 text-slate-500"></i>
                <span>Barangay MRFs</span>
            </button>

            <!-- Nav 5: Collection Schedule Matrix -->
            <button @click="switchTab('schedule')" 
                    :class="activeTab === 'schedule' ? 'bg-slate-100 text-slate-900 font-bold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50 font-medium'" 
                    class="w-full flex items-center gap-2.5 py-2 px-3 rounded-xl transition-colors">
                <i data-lucide="calendar" class="w-4 h-4 text-slate-500"></i>
                <span>Schedule</span>
            </button>

            <!-- Nav 6: Staff Accounts & RA 9003 Citations -->
            <button @click="switchTab('users')" 
                    :class="activeTab === 'users' ? 'bg-slate-100 text-slate-900 font-bold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50 font-medium'" 
                    class="w-full flex items-center justify-between py-2 px-3 rounded-xl transition-colors">
                <div class="flex items-center gap-2.5">
                    <i data-lucide="users" class="w-4 h-4 text-slate-500"></i>
                    <span>Accounts &amp; Citations</span>
                </div>
                <span x-show="barangayViolations.filter(v => v.status === 'Open').length > 0"
                      class="px-1.5 py-0.2 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800"
                      x-text="barangayViolations.filter(v => v.status === 'Open').length"></span>
            </button>

        </nav>

        <!-- Shortcuts & User Info -->
        <div class="p-3 border-t border-slate-100 space-y-1 text-xs">
            <a href="{{ route('landing') }}" class="w-full flex items-center gap-2 py-1.5 px-3 rounded-lg text-slate-500 hover:text-slate-900 hover:bg-slate-50 transition-colors">
                <i data-lucide="external-link" class="w-3.5 h-3.5 text-slate-400"></i>
                <span>Public Citizen Portal</span>
            </a>
            <button @click="openReportModal = true" class="w-full flex items-center gap-2 py-1.5 px-3 rounded-lg text-slate-500 hover:text-slate-900 hover:bg-slate-50 transition-colors">
                <i data-lucide="printer" class="w-3.5 h-3.5 text-slate-400"></i>
                <span>Print Daily Log</span>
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
                
                <!-- Stat 1: Daily Waste -->
                <div @click="switchTab('weighbridge')" 
                     class="morph-card px-4 py-2.5 rounded-xl bg-white border border-slate-200/80 shadow-2xs hover:border-slate-300 cursor-pointer flex items-center justify-between">
                    <div>
                        <div class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider">Collected Today</div>
                        <div class="text-sm font-bold text-slate-900" x-text="totalDailyTonnage + ' Tons'">42.8 Tons</div>
                    </div>
                    <span class="text-[11px] font-semibold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-md">66% Target</span>
                </div>

                <!-- Stat 2: Active Fleet -->
                <div @click="switchTab('dispatch')" 
                     class="morph-card px-4 py-2.5 rounded-xl bg-white border border-slate-200/80 shadow-2xs hover:border-slate-300 cursor-pointer flex items-center justify-between">
                    <div>
                        <div class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider">Active Fleet</div>
                        <div class="text-sm font-bold text-slate-900">6 Compactors</div>
                    </div>
                    <span class="text-[11px] font-semibold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-md">All Online</span>
                </div>

                <!-- Stat 3: Complaints -->
                <div @click="switchTab('triage'); triageStatusFilter = 'Pending'" 
                     class="morph-card px-4 py-2.5 rounded-xl bg-white border border-slate-200/80 shadow-2xs hover:border-slate-300 cursor-pointer flex items-center justify-between">
                    <div>
                        <div class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider">Complaints</div>
                        <div class="text-sm font-bold text-slate-900" x-text="pendingTicketsCount + ' Pending'">3 Pending</div>
                    </div>
                    <span class="text-[11px] text-slate-500 font-medium" x-text="tickets.length + ' Total'">14 Total</span>
                </div>

                <!-- Stat 4: Landfill -->
                <div @click="switchTab('weighbridge')" 
                     class="morph-card px-4 py-2.5 rounded-xl bg-white border border-slate-200/80 shadow-2xs hover:border-slate-300 cursor-pointer flex items-center justify-between">
                    <div>
                        <div class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider">Lurugan Landfill</div>
                        <div class="text-sm font-bold text-slate-900" x-text="(74 + (totalDailyTonnage * 0.05)).toFixed(1) + '% Fill'">74% Fill</div>
                    </div>
                    <span class="text-[11px] text-slate-500 font-medium">Cell 2</span>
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
                                <span>Barangay MRF Hauling Requests (<span x-text="barangayHaulRequests.length"></span>)</span>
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
                                        <div class="text-[10px] text-slate-500 truncate mt-0.5" x-text="req.estTons + 't • ' + req.wasteType + (req.urgency ? ' • ' + req.urgency : '')"></div>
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
                        <span class="font-semibold text-slate-800">6 Compactors Active</span>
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

                        <!-- Gentle Floating Legend -->
                        <div class="absolute bottom-3 left-3 z-10 bg-white/95 backdrop-blur-md px-3 py-2 rounded-lg border border-slate-200 text-[11px] space-y-1 shadow-xs pointer-events-auto">
                            <div class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-brand-600"></span>
                                <span class="text-slate-600">En Route</span>
                                <span class="w-2.5 h-2.5 rounded-full bg-amber-500 ml-1"></span>
                                <span class="text-slate-600">At Landfill</span>
                                <span class="w-2 h-2 rounded-full bg-sky-500 ml-1"></span>
                                <span class="text-slate-600">31 Barangays</span>
                            </div>
                        </div>
                    </div>

                    <!-- Fleet List Sidebar (Col 4) -->
                    <div class="lg:col-span-4 bg-white rounded-xl border border-slate-200/80 p-3.5 shadow-2xs flex flex-col h-[560px]">
                        <div class="flex items-center justify-between pb-2.5 border-b border-slate-100">
                            <div>
                                <h3 class="text-xs font-bold text-slate-900">Compactor Fleet</h3>
                                <p class="text-[10px] text-slate-400">6 Vehicles with Palero Crew</p>
                            </div>
                            <span class="text-[10px] font-semibold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded">All Online</span>
                        </div>

                        <!-- Minimal Truck Cards -->
                        <div class="overflow-y-auto space-y-2 pt-2.5 pr-1 custom-scrollbar flex-1">
                            <template x-for="truck in trucks" :key="truck.id">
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
                                        <span class="font-bold text-slate-800 ml-2 shrink-0" x-text="truck.fill + '% (' + truck.tonnage + 't)'"></span>
                                    </div>

                                    <div class="w-full bg-slate-200 h-1 rounded-full overflow-hidden">
                                        <div class="h-full rounded-full transition-all duration-300" 
                                             :style="'width: ' + truck.fill + '%'" 
                                             :class="truck.fill > 85 ? 'bg-rose-500' : 'bg-brand-600'"></div>
                                    </div>

                                    <div class="flex items-center justify-between pt-1 border-t border-slate-100 text-[10px]">
                                        <span class="text-slate-400" x-text="truck.speed + ' km/h &bull; ' + truck.fuel + '% Fuel'"></span>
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
                                                Triage Details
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
            <!-- TAB 3: LURUGAN LANDFILL WEIGHBRIDGE SCALE LOG        -->
            <!-- ==================================================== -->
            <div x-show="activeTab === 'weighbridge'" x-cloak class="panel-morph-enter space-y-4">
                
                <!-- Real-Time Digital Scale Display Simulation -->
                <div class="p-5 rounded-2xl bg-slate-900 border border-slate-800 text-white shadow-md flex flex-col md:flex-row items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-xl bg-slate-800 border border-slate-700 flex items-center justify-center text-emerald-400 shrink-0">
                            <i data-lucide="scale" class="w-6 h-6"></i>
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="font-bold text-sm tracking-wide">LURUGAN SLF DIGITAL WEIGHBRIDGE SCALE #1</span>
                                <span class="px-2 py-0.5 rounded text-[10px] font-mono font-bold bg-emerald-500/20 text-emerald-400 border border-emerald-500/30">ONLINE &bull; CALIBRATED</span>
                            </div>
                            <p class="text-[11px] text-slate-400 mt-0.5">Heavy Vehicle Platform Strain Gauge Scale &bull; 60 Metric Ton Capacity &bull; DENR-EMB Region 10 Log</p>
                        </div>
                    </div>

                    <!-- Digital LED Display Box -->
                    <div class="flex items-center gap-3 w-full md:w-auto justify-end">
                        <div class="px-6 py-2.5 rounded-xl bg-black border border-slate-700 text-right font-mono shadow-inner">
                            <span class="text-[9px] uppercase tracking-wider text-slate-500 block">Current Platform Load</span>
                            <span class="text-2xl font-bold tracking-widest text-emerald-400" x-text="scaleDisplayReading">00.00 TONS</span>
                        </div>
                        <button @click="simulateTruckWeighing()" class="px-4 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs flex items-center gap-2 shadow-xs transition-colors shrink-0">
                            <i data-lucide="zap" class="w-4 h-4 text-amber-300"></i>
                            <span>Simulate Weighing</span>
                        </button>
                    </div>
                </div>

                <div class="p-5 rounded-2xl bg-white border border-slate-200/80 shadow-xs flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Inbound Vehicle Weighbridge Manifest Log</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Automated inbound waste tonnage weight measurements at City Landfill Entry Gate.</p>
                    </div>
                    <div class="text-right">
                        <span class="text-xs text-slate-400">Total Scale Inflow Today:</span>
                        <div class="text-base font-extrabold font-heading text-brand-700" x-text="totalDailyTonnage + ' Metric Tons'">42.8 Metric Tons</div>
                    </div>
                </div>

                <!-- Weighbridge Scale Table -->
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-slate-50 text-slate-500 uppercase tracking-wider text-[10px] border-b border-slate-200">
                                <tr>
                                    <th class="py-3 px-4 font-bold">Ticket #</th>
                                    <th class="py-3 px-4 font-bold">Timestamp In / Out</th>
                                    <th class="py-3 px-4 font-bold">Compactor Unit & Plate</th>
                                    <th class="py-3 px-4 font-bold">Driver & Palero Crew</th>
                                    <th class="py-3 px-4 font-bold">Origin Sector</th>
                                    <th class="py-3 px-4 font-bold">Gross (Tons)</th>
                                    <th class="py-3 px-4 font-bold">Tare (Tons)</th>
                                    <th class="py-3 px-4 font-bold">Net Waste</th>
                                    <th class="py-3 px-4 font-bold">Disposal Cell</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-slate-700 font-mono">
                                <template x-for="log in weighbridgeLogs" :key="log.ticket">
                                    <tr class="hover:bg-slate-50/70 transition-colors">
                                        <td class="py-3 px-4 font-bold text-slate-900" x-text="log.ticket"></td>
                                        <td class="py-3 px-4 font-sans text-slate-500" x-text="log.time"></td>
                                        <td class="py-3 px-4 font-sans font-bold text-slate-800" x-text="log.truck + ' (' + log.plate + ')'"></td>
                                        <td class="py-3 px-4 font-sans text-slate-600" x-text="log.driver + ' (3 crew)'"></td>
                                        <td class="py-3 px-4 font-sans text-slate-600" x-text="log.sector"></td>
                                        <td class="py-3 px-4 text-slate-500" x-text="log.gross + ' t'"></td>
                                        <td class="py-3 px-4 text-slate-400" x-text="log.tare + ' t'"></td>
                                        <td class="py-3 px-4 font-bold text-brand-700 font-sans" x-text="'+' + log.net + ' Tons'"></td>
                                        <td class="py-3 px-4 font-sans">
                                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-purple-50 text-purple-700 border border-purple-200" x-text="log.cell"></span>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

            <!-- ==================================================== -->
            <!-- TAB 4: 31 BARANGAY MRF NETWORK (SEARCHABLE TABLE)     -->
            <!-- ==================================================== -->
            <div x-show="activeTab === 'mrf'" x-cloak class="panel-morph-enter space-y-5">
                
                <!-- Section Header & Executive Overview -->
                <div class="p-5 rounded-2xl bg-white border border-slate-200/80 shadow-xs flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">RA 9003 Compliance Matrix & Organic Composting</span>
                        </div>
                        <h3 class="text-base font-bold text-slate-900 mt-0.5">Valencia City 31 Barangay MRF Network</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Decentralized Materials Recovery Facilities, segregation audits, and local composting diversion logs.</p>
                    </div>

                    <!-- Clean Quick Action Strip -->
                    <div class="flex items-center gap-2 flex-wrap">
                        <button @click="openReportModal = true" class="px-3.5 py-2 rounded-xl text-xs font-semibold bg-slate-100 hover:bg-slate-200 text-slate-700 transition-colors flex items-center gap-1.5">
                            <i data-lucide="printer" class="w-3.5 h-3.5 text-slate-500"></i>
                            <span>Print MRF Audit Report</span>
                        </button>
                        <button @click="showToast('Initiating citywide MRF monthly audit sync...')" class="px-3.5 py-2 rounded-xl text-xs font-semibold bg-brand-600 hover:bg-brand-700 text-white transition-colors flex items-center gap-1.5 shadow-xs">
                            <i data-lucide="refresh-cw" class="w-3.5 h-3.5"></i>
                            <span>Sync Compliance</span>
                        </button>
                    </div>
                </div>

                <!-- 4 Minimalist Executive Stat Tiles (Zero-Glitter, Soothing) -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    
                    <div class="p-4 rounded-xl bg-white border border-slate-200/80 shadow-xs">
                        <span class="text-[11px] font-semibold text-slate-500 block">Established MRFs</span>
                        <div class="flex items-baseline gap-2 mt-1">
                            <span class="text-2xl font-bold font-heading text-slate-900">31 / 31</span>
                            <span class="text-xs font-semibold text-emerald-700">100% Citywide</span>
                        </div>
                        <p class="text-[11px] text-slate-400 mt-1">Compliant under RA 9003 Sec. 32</p>
                    </div>

                    <div class="p-4 rounded-xl bg-white border border-slate-200/80 shadow-xs">
                        <span class="text-[11px] font-semibold text-slate-500 block">Average Segregation Score</span>
                        <div class="flex items-baseline gap-2 mt-1">
                            <span class="text-2xl font-bold font-heading text-slate-900" x-text="mrfAverageCompliance">91.8%</span>
                            <span class="text-xs font-semibold text-emerald-700">&uarr; +2.4% MoM</span>
                        </div>
                        <p class="text-[11px] text-slate-400 mt-1">Target Threshold: &ge; 85%</p>
                    </div>

                    <div class="p-4 rounded-xl bg-white border border-slate-200/80 shadow-xs">
                        <span class="text-[11px] font-semibold text-slate-500 block">Monthly Organic Diverted</span>
                        <div class="flex items-baseline gap-2 mt-1">
                            <span class="text-2xl font-bold font-heading text-slate-900" x-text="mrfTotalCompostMonthly">48.6 t/mo</span>
                            <span class="text-xs font-semibold text-emerald-700">Composted</span>
                        </div>
                        <p class="text-[11px] text-slate-400 mt-1">Kept out of Lurugan Landfill</p>
                    </div>

                    <div class="p-4 rounded-xl bg-white border border-slate-200/80 shadow-xs">
                        <span class="text-[11px] font-semibold text-slate-500 block">Collection Sectors</span>
                        <div class="flex items-baseline gap-2 mt-1">
                            <span class="text-2xl font-bold font-heading text-slate-900">4 Clusters</span>
                            <span class="text-xs font-semibold text-slate-600">6 Compactors</span>
                        </div>
                        <p class="text-[11px] text-slate-400 mt-1">Synchronized Route Schedules</p>
                    </div>

                </div>

                <!-- Filter & Search Toolbar (Linear Style) -->
                <div class="p-3.5 rounded-2xl bg-white border border-slate-200/80 shadow-xs flex flex-col md:flex-row items-stretch md:items-center justify-between gap-3">
                    
                    <!-- Search Input -->
                    <div class="relative flex-1 max-w-md">
                        <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                        <input type="text" 
                               x-model="mrfSearchQuery" 
                               placeholder="Search barangay, cluster, truck, or officer..." 
                               class="w-full pl-9 pr-8 py-2 rounded-xl text-xs bg-slate-50 border border-slate-200 text-slate-800 placeholder-slate-400 focus:outline-hidden focus:border-brand-500 focus:bg-white font-medium transition-colors">
                        <button x-show="mrfSearchQuery" 
                                @click="mrfSearchQuery = ''" 
                                class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 p-0.5">
                            <i data-lucide="x" class="w-3.5 h-3.5"></i>
                        </button>
                    </div>

                    <!-- Cluster Filter Segmented Pills -->
                    <div class="flex items-center gap-1.5 overflow-x-auto custom-scrollbar pb-1 md:pb-0 text-xs font-medium">
                        <button @click="mrfClusterFilter = 'ALL'" 
                                :class="mrfClusterFilter === 'ALL' ? 'bg-slate-900 text-white font-bold' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'" 
                                class="px-3 py-1.5 rounded-xl whitespace-nowrap transition-colors">
                            All (31)
                        </button>
                        <button @click="mrfClusterFilter = 'Cluster A'" 
                                :class="mrfClusterFilter === 'Cluster A' ? 'bg-brand-50 text-brand-800 font-bold border border-brand-200' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'" 
                                class="px-3 py-1.5 rounded-xl whitespace-nowrap transition-colors">
                            Cluster A &bull; Urban (4)
                        </button>
                        <button @click="mrfClusterFilter = 'Cluster B'" 
                                :class="mrfClusterFilter === 'Cluster B' ? 'bg-brand-50 text-brand-800 font-bold border border-brand-200' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'" 
                                class="px-3 py-1.5 rounded-xl whitespace-nowrap transition-colors">
                            Cluster B &bull; South (10)
                        </button>
                        <button @click="mrfClusterFilter = 'Cluster C'" 
                                :class="mrfClusterFilter === 'Cluster C' ? 'bg-brand-50 text-brand-800 font-bold border border-brand-200' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'" 
                                class="px-3 py-1.5 rounded-xl whitespace-nowrap transition-colors">
                            Cluster C &bull; North (9)
                        </button>
                        <button @click="mrfClusterFilter = 'Cluster D'" 
                                :class="mrfClusterFilter === 'Cluster D' ? 'bg-brand-50 text-brand-800 font-bold border border-brand-200' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'" 
                                class="px-3 py-1.5 rounded-xl whitespace-nowrap transition-colors">
                            Cluster D &bull; West (8)
                        </button>
                    </div>

                    <!-- Status Filter Dropdown -->
                    <div class="flex items-center gap-2 shrink-0">
                        <select x-model="mrfStatusFilter" class="px-3 py-2 rounded-xl text-xs bg-slate-50 border border-slate-200 text-slate-700 font-semibold focus:outline-hidden focus:border-brand-500">
                            <option value="ALL">All Statuses</option>
                            <option value="Operational">Operational</option>
                            <option value="Needs Audit">Needs Audit</option>
                        </select>
                    </div>

                </div>

                <!-- Clean, Calming Searchable Data Table -->
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
                    
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-slate-50/90 text-slate-500 uppercase tracking-wider text-[10px] border-b border-slate-200">
                                <tr>
                                    <th class="py-3.5 px-4 font-bold">Barangay & Puroks</th>
                                    <th class="py-3.5 px-4 font-bold">Cluster Sector</th>
                                    <th class="py-3.5 px-4 font-bold">Facility Status</th>
                                    <th class="py-3.5 px-4 font-bold">Segregation Compliance</th>
                                    <th class="py-3.5 px-4 font-bold">Monthly Composting</th>
                                    <th class="py-3.5 px-4 font-bold">Assigned Compactor</th>
                                    <th class="py-3.5 px-4 font-bold">Collection Schedule</th>
                                    <th class="py-3.5 px-4 font-bold text-right">Audit Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-slate-700">
                                
                                <template x-for="b in filteredMRFList" :key="b.name">
                                    <tr class="hover:bg-slate-50/80 transition-colors group cursor-pointer" @click="openMRFDetail(b)">
                                        
                                        <!-- Col 1: Barangay Name & Puroks -->
                                        <td class="py-3.5 px-4">
                                            <div class="flex items-center gap-2.5">
                                                <div class="w-8 h-8 rounded-lg bg-slate-100 text-slate-700 group-hover:bg-brand-50 group-hover:text-brand-700 flex items-center justify-center font-bold text-xs shrink-0 transition-colors">
                                                    <i data-lucide="building" class="w-4 h-4"></i>
                                                </div>
                                                <div>
                                                    <div class="font-bold text-slate-900 group-hover:text-brand-700 transition-colors" x-text="'Brgy. ' + b.name"></div>
                                                    <div class="text-[11px] text-slate-400" x-text="b.puroks + ' Puroks &bull; MRF Center'"></div>
                                                </div>
                                            </div>
                                        </td>

                                        <!-- Col 2: Cluster -->
                                        <td class="py-3.5 px-4">
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-medium bg-slate-100 text-slate-700" x-text="b.cluster"></span>
                                        </td>

                                        <!-- Col 3: Facility Status -->
                                        <td class="py-3.5 px-4">
                                            <div class="flex items-center gap-1.5">
                                                <span class="w-2 h-2 rounded-full" :class="b.status === 'Operational' ? 'bg-emerald-500' : 'bg-amber-500'"></span>
                                                <span class="font-semibold text-[11px]" :class="b.status === 'Operational' ? 'text-emerald-800' : 'text-amber-800'" x-text="b.status"></span>
                                            </div>
                                        </td>

                                        <!-- Col 4: Segregation Compliance -->
                                        <td class="py-3.5 px-4">
                                            <div class="w-36 space-y-1">
                                                <div class="flex justify-between items-center text-[11px]">
                                                    <span class="font-bold text-slate-900" x-text="b.complianceScore + '%'"></span>
                                                    <span class="font-semibold text-[10px] px-1.5 py-0.2 rounded bg-slate-100 text-slate-600" x-text="'Grade ' + b.grade"></span>
                                                </div>
                                                <div class="w-full bg-slate-100 h-1.5 rounded-full overflow-hidden">
                                                    <div class="h-full rounded-full transition-all duration-300" 
                                                         :style="'width: ' + b.complianceScore + '%'" 
                                                         :class="b.complianceScore >= 90 ? 'bg-emerald-600' : (b.complianceScore >= 80 ? 'bg-brand-500' : 'bg-amber-500')"></div>
                                                </div>
                                            </div>
                                        </td>

                                        <!-- Col 5: Monthly Composting -->
                                        <td class="py-3.5 px-4">
                                            <div class="text-[11px]">
                                                <div class="font-bold text-slate-900" x-text="b.compostTons + ' Tons/mo'"></div>
                                                <div class="text-[10px] text-slate-400" x-text="b.compostTech"></div>
                                            </div>
                                        </td>

                                        <!-- Col 6: Assigned Truck -->
                                        <td class="py-3.5 px-4">
                                            <button @click.stop="quickFlyTo('truck:' + b.truckId)" 
                                                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[11px] font-semibold bg-slate-100 hover:bg-brand-50 text-slate-700 hover:text-brand-800 transition-colors" 
                                                    title="View compactor on live map">
                                                <i data-lucide="truck" class="w-3 h-3 text-brand-600"></i>
                                                <span x-text="b.truck"></span>
                                            </button>
                                        </td>

                                        <!-- Col 7: Collection Schedule -->
                                        <td class="py-3.5 px-4 font-mono text-[11px] text-slate-600" x-text="b.scheduleDays"></td>

                                        <!-- Col 8: Action -->
                                        <td class="py-3.5 px-4 text-right">
                                            <button @click.stop="openMRFDetail(b)" class="px-2.5 py-1 rounded-lg text-xs font-semibold text-brand-700 hover:bg-brand-50 transition-colors inline-flex items-center gap-1">
                                                <span>View Audit</span>
                                                <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                                            </button>
                                        </td>

                                    </tr>
                                </template>

                                <!-- Empty State -->
                                <tr x-show="filteredMRFList.length === 0">
                                    <td colspan="8" class="py-12 text-center text-slate-400">
                                        <i data-lucide="building" class="w-8 h-8 mx-auto mb-2 opacity-40"></i>
                                        <p class="text-xs font-semibold text-slate-600">No barangay MRFs found matching your search.</p>
                                        <button @click="mrfSearchQuery = ''; mrfClusterFilter = 'ALL'; mrfStatusFilter = 'ALL'" 
                                                class="mt-2 text-xs font-bold text-brand-700 hover:underline">
                                            Reset Filters
                                        </button>
                                    </td>
                                </tr>

                            </tbody>
                        </table>
                    </div>

                    <!-- Table Footer: Count Summary -->
                    <div class="p-3.5 bg-slate-50 border-t border-slate-200/80 flex items-center justify-between text-xs text-slate-500 font-medium">
                        <div>
                            Showing <span class="font-bold text-slate-800" x-text="filteredMRFList.length"></span> of <span class="font-bold text-slate-800" x-text="barangayMRFList.length"></span> Barangay Facilities
                        </div>
                        <div class="flex items-center gap-1.5 text-[11px]">
                            <span>All facilities synced with</span>
                            <span class="font-semibold text-slate-700">Valencia City CENRO Solid Waste Section</span>
                        </div>
                    </div>

                </div>

            </div>

            <!-- ==================================================== -->
            <!-- TAB 5: COLLECTION SCHEDULE MATRIX (RA 9003)          -->
            <!-- ==================================================== -->
            <div x-show="activeTab === 'schedule'" x-cloak class="panel-morph-enter space-y-4">
                
                <div class="p-5 rounded-2xl bg-white border border-slate-200/80 shadow-xs flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Valencia City RA 9003 Municipal Collection Schedule</h3>
                        <p class="text-xs text-slate-500">Strict segregation enforcement across all 4 Clusters covering 31 Barangays.</p>
                    </div>
                    <button @click="openBroadcastModal = true" class="px-3.5 py-2 rounded-xl text-xs font-semibold bg-amber-50 text-amber-800 border border-amber-200 hover:bg-amber-100 transition-colors flex items-center gap-1.5">
                        <i data-lucide="megaphone" class="w-3.5 h-3.5"></i>
                        <span>Broadcast Holiday Shift</span>
                    </button>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    
                    <!-- Cluster A -->
                    <div class="p-5 rounded-2xl bg-white border border-slate-200/80 shadow-xs space-y-3">
                        <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                            <div>
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-brand-50 text-brand-700 border border-brand-200 uppercase">Cluster A</span>
                                <h4 class="text-sm font-bold text-slate-900 mt-1">Urban Commercial & Poblacion Core</h4>
                                <p class="text-[11px] text-slate-500">Poblacion, Bagontaas, Lumbo, Catumbalon</p>
                            </div>
                            <span class="text-xs font-bold text-brand-700">Compactors 01 & 02</span>
                        </div>
                        <div class="space-y-2 text-xs">
                            <div class="p-2.5 rounded-xl bg-slate-50 flex justify-between items-center">
                                <span class="font-semibold text-slate-800">Mon & Thu</span>
                                <span class="text-emerald-700 font-bold text-[11px]">Biodegradable (Malata)</span>
                            </div>
                            <div class="p-2.5 rounded-xl bg-slate-50 flex justify-between items-center">
                                <span class="font-semibold text-slate-800">Tue & Fri</span>
                                <span class="text-blue-700 font-bold text-[11px]">Recyclables (Mabaligya)</span>
                            </div>
                            <div class="p-2.5 rounded-xl bg-slate-50 flex justify-between items-center">
                                <span class="font-semibold text-slate-800">Wed & Sat</span>
                                <span class="text-amber-700 font-bold text-[11px]">Residual Waste</span>
                            </div>
                        </div>
                    </div>

                    <!-- Cluster B -->
                    <div class="p-5 rounded-2xl bg-white border border-slate-200/80 shadow-xs space-y-3">
                        <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                            <div>
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200 uppercase">Cluster B</span>
                                <h4 class="text-sm font-bold text-slate-900 mt-1">Southern Agricultural Corridor</h4>
                                <p class="text-[11px] text-slate-500">Batangan, San Carlos, Kahaponan, Sugod, Pinatilan</p>
                            </div>
                            <span class="text-xs font-bold text-blue-700">Compactor 03</span>
                        </div>
                        <div class="space-y-2 text-xs">
                            <div class="p-2.5 rounded-xl bg-slate-50 flex justify-between items-center">
                                <span class="font-semibold text-slate-800">Tue & Fri</span>
                                <span class="text-emerald-700 font-bold text-[11px]">Biodegradable (Malata)</span>
                            </div>
                            <div class="p-2.5 rounded-xl bg-slate-50 flex justify-between items-center">
                                <span class="font-semibold text-slate-800">Wednesday</span>
                                <span class="text-blue-700 font-bold text-[11px]">Recyclables (Mabaligya)</span>
                            </div>
                            <div class="p-2.5 rounded-xl bg-slate-50 flex justify-between items-center">
                                <span class="font-semibold text-slate-800">Saturday</span>
                                <span class="text-amber-700 font-bold text-[11px]">Residual Waste</span>
                            </div>
                        </div>
                    </div>

                    <!-- Cluster C -->
                    <div class="p-5 rounded-2xl bg-white border border-slate-200/80 shadow-xs space-y-3">
                        <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                            <div>
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200 uppercase">Cluster C</span>
                                <h4 class="text-sm font-bold text-slate-900 mt-1">Northern Agro-Industrial Highway</h4>
                                <p class="text-[11px] text-slate-500">Mailag, Colonia, Banlag, Barobo, Sinayawan</p>
                            </div>
                            <span class="text-xs font-bold text-amber-700">Compactors 04 & 05</span>
                        </div>
                        <div class="space-y-2 text-xs">
                            <div class="p-2.5 rounded-xl bg-slate-50 flex justify-between items-center">
                                <span class="font-semibold text-slate-800">Mon & Wed</span>
                                <span class="text-emerald-700 font-bold text-[11px]">Biodegradable (Malata)</span>
                            </div>
                            <div class="p-2.5 rounded-xl bg-slate-50 flex justify-between items-center">
                                <span class="font-semibold text-slate-800">Thursday</span>
                                <span class="text-blue-700 font-bold text-[11px]">Recyclables (Mabaligya)</span>
                            </div>
                            <div class="p-2.5 rounded-xl bg-slate-50 flex justify-between items-center">
                                <span class="font-semibold text-slate-800">Friday</span>
                                <span class="text-amber-700 font-bold text-[11px]">Residual Waste</span>
                            </div>
                        </div>
                    </div>

                    <!-- Cluster D -->
                    <div class="p-5 rounded-2xl bg-white border border-slate-200/80 shadow-xs space-y-3">
                        <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                            <div>
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-purple-50 text-purple-700 border border-purple-200 uppercase">Cluster D</span>
                                <h4 class="text-sm font-bold text-slate-900 mt-1">Western Watershed & Highland Barangays</h4>
                                <p class="text-[11px] text-slate-500">Guinoyoran, Lilingayon, Lurugan, Mount Nebo</p>
                            </div>
                            <span class="text-xs font-bold text-purple-700">Compactor 06</span>
                        </div>
                        <div class="space-y-2 text-xs">
                            <div class="p-2.5 rounded-xl bg-slate-50 flex justify-between items-center">
                                <span class="font-semibold text-slate-800">Tuesday</span>
                                <span class="text-emerald-700 font-bold text-[11px]">Biodegradable (Malata)</span>
                            </div>
                            <div class="p-2.5 rounded-xl bg-slate-50 flex justify-between items-center">
                                <span class="font-semibold text-slate-800">Thursday</span>
                                <span class="text-blue-700 font-bold text-[11px]">Recyclables to MRF</span>
                            </div>
                            <div class="p-2.5 rounded-xl bg-slate-50 flex justify-between items-center">
                                <span class="font-semibold text-slate-800">Saturday</span>
                                <span class="text-amber-700 font-bold text-[11px]">Residual Transfer</span>
                            </div>
                        </div>
                    </div>

                </div>

            </div>

            <!-- ==================================================== -->
            <!-- TAB 6: STAFF USER ACCOUNTS & RA 9003 VIOLATIONS      -->
            <!-- ==================================================== -->
            <div x-show="activeTab === 'users'" x-cloak class="panel-morph-enter space-y-5">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">

                    <!-- Left: Create & Manage Role-Based Staff Accounts -->
                    <div class="lg:col-span-7 space-y-4">
                        <div class="p-5 rounded-2xl bg-white border border-slate-200/80 shadow-xs space-y-4">
                            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                                <div>
                                    <h3 class="text-sm font-bold text-slate-900">Create Role-Based Portal Account</h3>
                                    <p class="text-[11px] text-slate-500">Provision login credentials for CENRO Admins, Barangay LGU Officers, or Compactor Drivers.</p>
                                </div>
                                <span class="px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 text-[10px] font-bold" x-text="staffUsers.length + ' Active Accounts'"></span>
                            </div>

                            <form @submit.prevent="createStaffUser()" class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                                <div>
                                    <label class="text-[11px] font-semibold text-slate-700 block mb-1">Full Name *</label>
                                    <input type="text" x-model="newUserForm.name" required placeholder="e.g. Kag. Maria Cruz" class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200">
                                </div>
                                <div>
                                    <label class="text-[11px] font-semibold text-slate-700 block mb-1">Official Email *</label>
                                    <input type="email" x-model="newUserForm.email" required placeholder="lumbo@valencia.gov.ph" class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200">
                                </div>
                                <div>
                                    <label class="text-[11px] font-semibold text-slate-700 block mb-1">Password *</label>
                                    <input type="password" x-model="newUserForm.password" required minlength="6" placeholder="Min. 6 characters" class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200">
                                </div>
                                <div>
                                    <label class="text-[11px] font-semibold text-slate-700 block mb-1">Portal Role *</label>
                                    <select x-model="newUserForm.role" class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 font-semibold">
                                        <option value="barangay_lgu">Barangay LGU Officer (/barangay)</option>
                                        <option value="driver">Compactor Driver (/driver)</option>
                                        <option value="cenro_admin">CENRO Admin (/admin)</option>
                                    </select>
                                </div>
                                <div x-show="newUserForm.role === 'barangay_lgu'" class="sm:col-span-2">
                                    <label class="text-[11px] font-semibold text-slate-700 block mb-1">Assigned Barangay</label>
                                    <select x-model="newUserForm.barangay_slug" class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200">
                                        <template x-for="b in valenciaBarangays" :key="b">
                                            <option :value="b.toLowerCase().replace(/\s+/g, '-')" x-text="'Brgy. ' + b"></option>
                                        </template>
                                    </select>
                                </div>
                                <div x-show="newUserForm.role === 'driver'" class="sm:col-span-2">
                                    <label class="text-[11px] font-semibold text-slate-700 block mb-1">Assigned Compactor Unit</label>
                                    <select x-model="newUserForm.truck_code" class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200">
                                        <template x-for="t in trucks" :key="t.id">
                                            <option :value="t.name.toLowerCase()" x-text="t.name + ' (' + t.plate + ')'"></option>
                                        </template>
                                    </select>
                                </div>
                                <div class="sm:col-span-2 flex justify-end">
                                    <button type="submit" class="px-4 py-2 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-bold text-xs shadow-xs transition">
                                        Create Account
                                    </button>
                                </div>
                            </form>
                        </div>

                        <div class="p-5 rounded-2xl bg-white border border-slate-200/80 shadow-xs space-y-3">
                            <h3 class="text-sm font-bold text-slate-900">Registered Staff Accounts</h3>
                            <div class="divide-y divide-slate-100">
                                <template x-for="u in staffUsers" :key="u.id">
                                    <div class="py-2.5 flex items-center justify-between gap-3 text-xs">
                                        <div class="min-w-0">
                                            <div class="font-bold text-slate-800 flex items-center gap-2">
                                                <span x-text="u.name"></span>
                                                <span class="px-1.5 py-0.5 rounded text-[10px] font-bold uppercase"
                                                      :class="u.role === 'cenro_admin' ? 'bg-emerald-100 text-emerald-700' : (u.role === 'barangay_lgu' ? 'bg-sky-100 text-sky-700' : 'bg-amber-100 text-amber-800')"
                                                      x-text="u.role.replace('_', ' ')"></span>
                                            </div>
                                            <div class="text-[11px] text-slate-500 font-mono" x-text="u.email + (u.barangay_slug ? ' • Brgy: ' + u.barangay_slug : '') + (u.truck_code ? ' • Unit: ' + u.truck_code : '')"></div>
                                        </div>
                                        <button @click="deleteStaffUser(u)" class="px-2.5 py-1 rounded-lg text-[11px] font-semibold text-rose-600 hover:bg-rose-50 transition shrink-0">Remove</button>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Live RA 9003 Barangay Citations -->
                    <div class="lg:col-span-5">
                        <div class="p-5 rounded-2xl bg-white border border-slate-200/80 shadow-xs space-y-3">
                            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                                <div>
                                    <h3 class="text-sm font-bold text-slate-900">RA 9003 Barangay Citations</h3>
                                    <p class="text-[11px] text-slate-500">Logged from Barangay LGU portals in real time</p>
                                </div>
                                <span class="px-2 py-0.5 rounded bg-amber-50 text-amber-800 text-[10px] font-bold" x-text="barangayViolations.length + ' Logged'"></span>
                            </div>

                            <div x-show="barangayViolations.length === 0" class="py-8 text-center text-xs text-slate-400">
                                No RA 9003 citations logged yet. Citations filed by Barangay LGU officers will appear here automatically.
                            </div>

                            <div class="space-y-2.5 max-h-[460px] overflow-y-auto custom-scrollbar">
                                <template x-for="v in barangayViolations" :key="v.code">
                                    <div class="p-3 rounded-xl border border-slate-200/80 bg-slate-50/60 space-y-1.5 text-xs">
                                        <div class="flex items-center justify-between gap-2">
                                            <span class="font-mono text-[10px] font-bold text-slate-500" x-text="v.code + ' • Brgy. ' + v.barangay + ' (' + (v.purok || 'Proper') + ')'"></span>
                                            <span class="px-1.5 py-0.5 rounded text-[10px] font-bold"
                                                  :class="v.status === 'Resolved' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-800'"
                                                  x-text="v.status"></span>
                                        </div>
                                        <div class="font-bold text-slate-800" x-text="v.subject"></div>
                                        <p class="text-[11px] text-slate-600" x-text="v.description"></p>
                                        <div class="pt-1 flex items-center justify-between text-[10px] text-slate-400">
                                            <span x-text="(v.reported_by || 'BSWMC') + ' • ' + (v.date || '')"></span>
                                            <button x-show="v.status !== 'Resolved'" @click="resolveViolation(v)"
                                                    class="px-2 py-0.5 rounded bg-emerald-600 hover:bg-emerald-700 text-white font-bold">Mark Resolved</button>
                                        </div>
                                    </div>
                                </template>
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
                            <span class="text-[10px] text-slate-400 block">Fuel Tank</span>
                            <span class="font-bold text-brand-700" x-text="activeRadioTruck?.fuel + '%'"></span>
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
                    <p class="text-[10px] text-slate-500 mt-1">Valencia CleanTrack &bull; Daily Solid Waste Collection & Landfill Weighbridge Manifest</p>
                    <p class="text-[11px] font-bold text-slate-700 mt-1" x-text="'Date of Operation: ' + currentDate + ' | Shift: 06:00 - 18:00 PST'"></p>
                </div>

                <!-- Executive Summary Table -->
                <div class="grid grid-cols-4 gap-3 text-center">
                    <div class="p-2.5 rounded-lg bg-slate-50 border border-slate-200">
                        <span class="text-[10px] text-slate-500 block">Total Waste Collected</span>
                        <span class="font-bold text-sm text-slate-900" x-text="totalDailyTonnage + ' Tons'">42.8 Tons</span>
                    </div>
                    <div class="p-2.5 rounded-lg bg-slate-50 border border-slate-200">
                        <span class="text-[10px] text-slate-500 block">Compactor Fleet</span>
                        <span class="font-bold text-sm text-emerald-700">6/6 Operational</span>
                    </div>
                    <div class="p-2.5 rounded-lg bg-slate-50 border border-slate-200">
                        <span class="text-[10px] text-slate-500 block">Complaints Resolved</span>
                        <span class="font-bold text-sm text-slate-900" x-text="resolvedTicketsCount + ' of ' + tickets.length"></span>
                    </div>
                    <div class="p-2.5 rounded-lg bg-slate-50 border border-slate-200">
                        <span class="text-[10px] text-slate-500 block">Diversion Compliance</span>
                        <span class="font-bold text-sm text-brand-700">38.5% (RA 9003)</span>
                    </div>
                </div>

                <!-- Compactor Dispatch Manifest Table -->
                <div>
                    <h4 class="font-bold text-[11px] text-slate-800 uppercase mb-2">I. Fleet Dispatch & Tonnage Manifest</h4>
                    <table class="w-full text-left text-[11px] border border-slate-200">
                        <thead class="bg-slate-100 text-slate-700 font-bold border-b border-slate-200">
                            <tr>
                                <th class="p-2">Unit</th>
                                <th class="p-2">Plate</th>
                                <th class="p-2">Lead Driver</th>
                                <th class="p-2">Route Sector</th>
                                <th class="p-2">Tonnage</th>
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
                                    <td class="p-2 font-bold" x-text="t.tonnage + ' Tons'"></td>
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
                    <p class="text-xs text-slate-500">Citizen Incident Triage &bull; CENRO Dispatch</p>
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

    <!-- BARANGAY MRF AUDIT SHEET & INSPECTION MODAL -->
    <div x-show="selectedMRFBarangay" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs no-print" x-transition.opacity>
        <div @click.away="selectedMRFBarangay = null" class="bg-white rounded-2xl max-w-xl w-full p-6 shadow-2xl space-y-5 border border-slate-200">
            
            <div class="flex justify-between items-start pb-3 border-b border-slate-100">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-brand-50 text-brand-700 flex items-center justify-center font-bold">
                        <i data-lucide="building" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <h3 class="text-base font-bold text-slate-900" x-text="'Brgy. ' + selectedMRFBarangay?.name + ' MRF Center'"></h3>
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold" 
                                  :class="selectedMRFBarangay?.status === 'Operational' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-700 border border-amber-200'" 
                                  x-text="selectedMRFBarangay?.status"></span>
                        </div>
                        <p class="text-xs text-slate-500" x-text="selectedMRFBarangay?.cluster + ' &bull; ' + selectedMRFBarangay?.puroks + ' Puroks Covered'"></p>
                    </div>
                </div>
                <button @click="selectedMRFBarangay = null" class="text-slate-400 hover:text-slate-600 p-1">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <!-- Metric Cards -->
            <div class="grid grid-cols-3 gap-3 text-center text-xs">
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                    <span class="text-[10px] text-slate-400 block font-semibold">Segregation</span>
                    <span class="text-base font-bold text-slate-900" x-text="selectedMRFBarangay?.complianceScore + '%'"></span>
                    <span class="text-[10px] text-emerald-700 block font-medium" x-text="'Grade ' + selectedMRFBarangay?.grade"></span>
                </div>
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                    <span class="text-[10px] text-slate-400 block font-semibold">Organic Compost</span>
                    <span class="text-base font-bold text-brand-700" x-text="selectedMRFBarangay?.compostTons + ' t/mo'"></span>
                    <span class="text-[10px] text-slate-500 block truncate" x-text="selectedMRFBarangay?.compostTech"></span>
                </div>
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                    <span class="text-[10px] text-slate-400 block font-semibold">Assigned Route</span>
                    <span class="text-base font-bold text-slate-900 font-mono" x-text="selectedMRFBarangay?.truck"></span>
                    <span class="text-[10px] text-slate-500 block" x-text="selectedMRFBarangay?.scheduleDays"></span>
                </div>
            </div>

            <!-- Waste Characterization & Equipment -->
            <div class="space-y-3 text-xs">
                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100 space-y-2">
                    <div class="flex justify-between items-center text-[11px] font-bold text-slate-700">
                        <span>Waste Stream Characterization (RA 9003 Audit)</span>
                        <span class="text-brand-700">100% Accounted</span>
                    </div>
                    <div class="grid grid-cols-3 gap-2 text-center text-[11px]">
                        <div class="bg-white p-2 rounded-lg border border-slate-200">
                            <span class="text-[10px] text-emerald-700 font-bold block">Biodegradable</span>
                            <span class="font-bold text-slate-800">54% (Malata)</span>
                        </div>
                        <div class="bg-white p-2 rounded-lg border border-slate-200">
                            <span class="text-[10px] text-blue-700 font-bold block">Recyclables</span>
                            <span class="font-bold text-slate-800">28% (Mabaligya)</span>
                        </div>
                        <div class="bg-white p-2 rounded-lg border border-slate-200">
                            <span class="text-[10px] text-amber-700 font-bold block">Residuals</span>
                            <span class="font-bold text-slate-800">18% (Landfill)</span>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3 text-xs">
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                        <span class="text-[10px] text-slate-400 block uppercase font-bold">Barangay MRF Officer</span>
                        <span class="font-bold text-slate-800" x-text="selectedMRFBarangay?.officer"></span>
                        <span class="text-[10px] text-slate-500 block mt-0.5">Comm. on Solid Waste Management</span>
                    </div>
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                        <span class="text-[10px] text-slate-400 block uppercase font-bold">Facility Equipment</span>
                        <span class="font-semibold text-slate-800 block">Waste Shredder &bull; Sifter</span>
                        <span class="text-[10px] text-slate-500 block mt-0.5">Eco-Brick Compactor on Standby</span>
                    </div>
                </div>
            </div>

            <!-- Modal Action Footer -->
            <div class="flex items-center justify-between pt-3 border-t border-slate-100">
                <button @click="showToast('Issued CENRO Commendation Certificate to Brgy. ' + selectedMRFBarangay?.name); selectedMRFBarangay = null" 
                        class="px-3 py-2 rounded-xl text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200 hover:bg-emerald-100 transition-colors flex items-center gap-1.5">
                    <i data-lucide="award" class="w-3.5 h-3.5 text-emerald-600"></i>
                    <span>Issue Commendation</span>
                </button>
                <div class="flex gap-2">
                    <button @click="selectedMRFBarangay = null" class="px-4 py-2 rounded-xl text-xs font-semibold bg-slate-100 text-slate-600 hover:bg-slate-200 transition-colors">
                        Close
                    </button>
                </div>
            </div>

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
                    'weighbridge': 'Lurugan Landfill Scale Inflow',
                    'mrf': '31 Barangay MRF Network',
                    'schedule': 'RA 9003 Collection Schedule',
                    'users': 'Staff Accounts & RA 9003 Citations'
                },

                tabSubtitles: {
                    'dispatch': 'Real-Time Compactor GPS Tracking & Dual-Layer GIS',
                    'triage': 'Live Public Complaints Intake & Truck Routing',
                    'weighbridge': 'Electronic Landfill Weighbridge Scale Records',
                    'mrf': 'Decentralized Materials Recovery & Organic Composting',
                    'schedule': '4-Cluster Segregation Schedule Matrix',
                    'users': 'Role-Based Portal Accounts & Barangay Enforcement Logs'
                },

                // Live Advisories, Radio Chat, Violations & Staff Accounts (Batches 2 & 3)
                activeAdvisories: [],
                allRadioMessages: [],
                lastRadioMsgId: 0,
                barangayViolations: [],
                staffUsers: [],
                newUserForm: {
                    name: '',
                    email: '',
                    password: '',
                    role: 'barangay_lgu',
                    barangay_slug: 'poblacion',
                    truck_code: 'compactor-01'
                },

                // Form states
                dispatchForm: {
                    barangay: 'Poblacion',
                    truck: 'Compactor-01',
                    instructions: ''
                },
                broadcastForm: {
                    title: '',
                    message: ''
                },

                // Filters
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
                    'Poblacion': [7.9073, 125.0920],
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

                // 6 Active Trucks with Fuel and Trail breadcrumbs
                trucks: [
                    { id: 1, name: 'Compactor-01', plate: 'SAB-1024', driver: 'Edgar Montemayor', sector: 'Cluster A (Urban Core)', location: 'Poblacion Proper', fill: 72, tonnage: 4.8, speed: 22, fuel: 84, status: 'En Route', lat: 7.9080, lng: 125.0930, trail: [] },
                    { id: 2, name: 'Compactor-02', plate: 'SAB-1025', driver: 'Danilo Ramos', sector: 'Cluster A (Commercial)', location: 'Sayre Highway, Bagontaas', fill: 88, tonnage: 5.6, speed: 18, fuel: 76, status: 'En Route', lat: 7.9240, lng: 125.1150, trail: [] },
                    { id: 3, name: 'Compactor-03', plate: 'SAB-1026', driver: 'Jerry Villanueva', sector: 'Cluster B (South Agri)', location: 'Brgy. Batangan Market', fill: 54, tonnage: 3.5, speed: 32, fuel: 91, status: 'En Route', lat: 7.8750, lng: 125.0720, trail: [] },
                    { id: 4, name: 'Compactor-04', plate: 'SAB-1027', driver: 'Rolando Quizon', sector: 'Cluster C (North Valley)', location: 'Brgy. Mailag Junction', fill: 65, tonnage: 4.1, speed: 28, fuel: 68, status: 'En Route', lat: 7.9810, lng: 125.0990, trail: [] },
                    { id: 5, name: 'Compactor-05', plate: 'SAB-1028', driver: 'Crisanto Bual', sector: 'Cluster D (West Highlands)', location: 'Brgy. Guinoyoran Proper', fill: 42, tonnage: 2.8, speed: 24, fuel: 82, status: 'En Route', lat: 7.8960, lng: 125.0010, trail: [] },
                    { id: 6, name: 'Compactor-06', plate: 'SAB-1029', driver: 'Arnel Mendoza', sector: 'Landfill Transfer Cell 2', location: 'Lurugan Sanitary Landfill', fill: 96, tonnage: 6.2, speed: 0, fuel: 59, status: 'At Landfill', lat: 7.9405, lng: 125.0350, trail: [] }
                ],

                // Lurugan Landfill Digital Weighbridge Scale Inflow Logs
                weighbridgeLogs: [
                    { ticket: 'WB-2026-1048', time: '10:45 AM', truck: 'Compactor-06', plate: 'SAB-1029', driver: 'Arnel Mendoza', sector: 'Landfill Transfer', gross: 14.20, tare: 8.00, net: 6.20, cell: 'Cell 2 Dump Face' },
                    { ticket: 'WB-2026-1045', time: '09:30 AM', truck: 'Compactor-02', plate: 'SAB-1025', driver: 'Danilo Ramos', sector: 'Cluster A (Commercial)', gross: 13.80, tare: 8.20, net: 5.60, cell: 'Cell 2 Dump Face' },
                    { ticket: 'WB-2026-1041', time: '08:50 AM', truck: 'Compactor-01', plate: 'SAB-1024', driver: 'Edgar Montemayor', sector: 'Cluster A (Urban)', gross: 12.90, tare: 8.10, net: 4.80, cell: 'Central Composting' },
                    { ticket: 'WB-2026-1038', time: '08:10 AM', truck: 'Compactor-04', plate: 'SAB-1027', driver: 'Rolando Quizon', sector: 'Cluster C (North Valley)', gross: 12.20, tare: 8.10, net: 4.10, cell: 'Cell 2 Dump Face' },
                    { ticket: 'WB-2026-1032', time: '07:25 AM', truck: 'Compactor-03', plate: 'SAB-1026', driver: 'Jerry Villanueva', sector: 'Cluster B (South Agri)', gross: 11.60, tare: 8.10, net: 3.50, cell: 'Cell 2 Dump Face' },
                    { ticket: 'WB-2026-1029', time: '06:40 AM', truck: 'Compactor-05', plate: 'SAB-1028', driver: 'Crisanto Bual', sector: 'Cluster D (West)', gross: 10.90, tare: 8.10, net: 2.80, cell: 'Central Composting' }
                ],

                // 31 Barangay MRF Status List
                barangayMRFList: [],

                // Citizen Incident Tickets (Populated live from Laravel Database API)
                tickets: [],

                // Leaflet Map Objects
                map: null,
                osmLayer: null,
                satelliteLayer: null,
                truckMarkers: {},
                truckPolylines: {},
                barangayMarkers: {},

                get totalDailyTonnage() {
                    return this.trucks.reduce((sum, t) => sum + t.tonnage, 15.8).toFixed(1);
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

                get filteredMRFList() {
                    return this.barangayMRFList.filter(b => {
                        const matchesCluster = this.mrfClusterFilter === 'ALL' || b.clusterCode === this.mrfClusterFilter;
                        const matchesStatus = this.mrfStatusFilter === 'ALL' || b.status === this.mrfStatusFilter;
                        const matchesSearch = this.mrfSearchQuery === '' || 
                            b.name.toLowerCase().includes(this.mrfSearchQuery.toLowerCase()) ||
                            b.cluster.toLowerCase().includes(this.mrfSearchQuery.toLowerCase()) ||
                            b.truck.toLowerCase().includes(this.mrfSearchQuery.toLowerCase()) ||
                            b.officer.toLowerCase().includes(this.mrfSearchQuery.toLowerCase());
                        return matchesCluster && matchesStatus && matchesSearch;
                    });
                },

                get mrfAverageCompliance() {
                    if (!this.barangayMRFList.length) return '91.8%';
                    const total = this.barangayMRFList.reduce((acc, b) => acc + b.complianceScore, 0);
                    return (total / this.barangayMRFList.length).toFixed(1) + '%';
                },

                get mrfTotalCompostMonthly() {
                    if (!this.barangayMRFList.length) return '48.6 t/mo';
                    const total = this.barangayMRFList.reduce((acc, b) => acc + b.compostTons, 0);
                    return total.toFixed(1) + ' t/mo';
                },

                initAdmin() {
                    this.updateClock();
                    setInterval(() => this.updateClock(), 1000);

                    // Initialize 31 Barangay MRFs
                    this.initBarangayMRFList();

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
                        this.syncServerState(true);
                        this.syncCitizenTickets(true);
                        this.syncDriverAndBarangayFeeds(true);
                    }, 4000);

                    this.$nextTick(() => {
                        if (window.lucide) lucide.createIcons();
                        this.initMap();
                        this.plotDriverHazardsOnMap();
                    });
                },

                syncDriverAndBarangayFeeds(notify = false) {
                    try {
                        // 1. Live Driver GPS Telemetry -> moves matching compactor on Admin Map
                        const rawTel = localStorage.getItem('cleanTrack_driverTelemetry');
                        if (rawTel) {
                            const tel = JSON.parse(rawTel);
                            const truck = this.trucks.find(t => t.name.toLowerCase() === (tel.unitName || '').toLowerCase());
                            if (truck && tel.lat && tel.lng) {
                                truck.lat = Number(tel.lat);
                                truck.lng = Number(tel.lng);
                                truck.speed = Number(tel.speed || 0);
                                if (typeof tel.loadPercent === 'number') truck.fill = tel.loadPercent;
                                if (tel.nextBarangay) truck.location = 'En route: Brgy. ' + tel.nextBarangay;

                                if (this.truckMarkers[truck.id]) {
                                    this.truckMarkers[truck.id].setLatLng([truck.lat, truck.lng]);
                                }
                                truck.trail.push([truck.lat, truck.lng]);
                                if (truck.trail.length > 30) truck.trail.shift();
                                if (this.truckPolylines[truck.id]) {
                                    this.truckPolylines[truck.id].setLatLngs(truck.trail);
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

                plotDriverHazardsOnMap() {
                    if (!this.map) return;
                    this.hazardMapMarkers.forEach(m => { try { this.map.removeLayer(m); } catch (e) {} });
                    this.hazardMapMarkers = [];

                    this.driverHazards.forEach(hz => {
                        let lat = 7.9073, lng = 125.0920;
                        if (hz.coords) {
                            const match = hz.coords.match(/([0-9.]+).*?([0-9.]+)/);
                            if (match) { lat = parseFloat(match[1]); lng = parseFloat(match[2]); }
                        } else if (hz.barangay && this.barangayCoords[hz.barangay]) {
                            [lat, lng] = this.barangayCoords[hz.barangay];
                        }
                        const icon = L.divIcon({
                            className: 'admin-hazard-pin',
                            html: `<div style="background:#e11d48;color:white;width:24px;height:24px;border-radius:7px;display:flex;align-items:center;justify-content:center;font-size:12px;border:2px solid white;box-shadow:0 2px 8px rgba(225,29,72,0.5);">⚠️</div>`,
                            iconSize: [24, 24],
                            iconAnchor: [12, 12]
                        });
                        const m = L.marker([lat, lng], { icon }).addTo(this.map)
                            .bindPopup(`<div style="font-size:12px;"><strong style="color:#e11d48;">${hz.type}</strong><br>${hz.unit} (${hz.driver})<br>Brgy. ${hz.barangay} &bull; ${hz.time}${hz.note ? '<br><em>' + hz.note + '</em>' : ''}</div>`);
                        this.hazardMapMarkers.push(m);
                    });
                },

                syncServerState(notify = false) {
                    fetch('/api/state', { headers: { 'Accept': 'application/json' } })
                        .then(r => r.ok ? r.json() : null)
                        .then(data => {
                            if (!data) return;

                            // 1. Live Trucks GPS Telemetry from Database
                            if (Array.isArray(data.trucks)) {
                                data.trucks.forEach(srv => {
                                    const truck = this.trucks.find(t => t.name.toLowerCase() === (srv.name || '').toLowerCase());
                                    if (truck && srv.lat && srv.lng) {
                                        const moved = Math.abs(truck.lat - Number(srv.lat)) > 0.00005 || Math.abs(truck.lng - Number(srv.lng)) > 0.00005;
                                        truck.lat = Number(srv.lat);
                                        truck.lng = Number(srv.lng);
                                        if (typeof srv.speed === 'number') truck.speed = srv.speed;
                                        if (typeof srv.fill_percent === 'number' && srv.fill_percent > 0) truck.fill = srv.fill_percent;
                                        if (srv.next_barangay) truck.location = 'En route: Brgy. ' + srv.next_barangay;
                                        if (srv.driver_phone) truck.phone = srv.driver_phone;
                                        if (this.truckMarkers[truck.id]) {
                                            this.truckMarkers[truck.id].setLatLng([truck.lat, truck.lng]);
                                        }
                                        if (moved) {
                                            truck.trail.push([truck.lat, truck.lng]);
                                            if (truck.trail.length > 30) truck.trail.shift();
                                            if (this.truckPolylines[truck.id]) {
                                                this.truckPolylines[truck.id].setLatLngs(truck.trail);
                                            }
                                        }
                                    }
                                });
                            }

                            // 2. Live Citizen Complaints from Database
                            if (Array.isArray(data.complaints)) {
                                data.complaints.forEach(c => {
                                    const existing = this.tickets.find(t => t.code === c.code);
                                    const normStatus = (c.status === 'Received (Under Review)' || !c.status) ? 'Pending' : c.status;
                                    if (!existing) {
                                        this.tickets.unshift({
                                            code: c.code,
                                            reporter: c.reporter_name || 'Valencia Resident',
                                            phone: c.phone || '0917-000-0000',
                                            barangay: c.barangay,
                                            address: c.address || c.purok || ('Brgy. ' + c.barangay),
                                            type: c.type,
                                            status: normStatus,
                                            assignedTruck: c.assigned_truck || '',
                                            timestamp: c.time || 'Today',
                                            photo: c.photo_url || 'https://images.unsplash.com/photo-1605600659873-d808a13e4d2a?w=400&q=80',
                                            notes: c.details || 'Submitted via Citizen Portal'
                                        });
                                        if (notify) {
                                            this.showToast(`🚨 New Citizen Report: ${c.code} in Brgy. ${c.barangay}`);
                                        }
                                    } else {
                                        existing.status = normStatus;
                                        if (c.assigned_truck) existing.assignedTruck = c.assigned_truck;
                                        if (c.photo_url) existing.photo = c.photo_url;
                                    }
                                });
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
                                    this.showToast(`🚛 Hauling Request: Brgy. ${mappedReq[0].barangay} (${mappedReq[0].estTons}t)`);
                                }
                                this.lastHaulCount = mappedReq.length;
                                this.barangayHaulRequests = mappedReq;
                            }

                            // 5. Live Weighbridge Logs from Database
                            if (Array.isArray(data.weighbridge_logs) && data.weighbridge_logs.length > 0) {
                                this.weighbridgeLogs = data.weighbridge_logs;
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
                        this.newUserForm.password = '';
                        this.showToast(`Account created for ${data.user.name} (${data.user.email}).`);
                    } catch (e) {
                        this.showToast('Network error while creating account.');
                    }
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
                    const unit = req.assignedUnit || 'Compactor-01';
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
                        this.showToast(`🚛 Dispatched ${unit} to haul Brgy. ${req.barangay || 'Poblacion'} MRF (${req.estTons}t).`);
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

                initBarangayMRFList() {
                    const clusterMeta = {
                        // Cluster A: Urban Core
                        'Poblacion': { cluster: 'Cluster A (Urban)', code: 'Cluster A', puroks: 14, score: 96, grade: 'A+', tons: 3.2, tech: 'Vermiculture & Shredder', truck: 'Compactor-01', truckId: 1, schedule: 'Mon & Thu • 06:00', status: 'Operational', officer: 'Kag. Ramon Tan' },
                        'Bagontaas': { cluster: 'Cluster A (Urban)', code: 'Cluster A', puroks: 9, score: 94, grade: 'A', tons: 2.6, tech: 'Rotary Biocomposter', truck: 'Compactor-02', truckId: 2, schedule: 'Mon & Thu • 06:00', status: 'Operational', officer: 'Kag. Danilo Lopez' },
                        'Lumbo': { cluster: 'Cluster A (Urban)', code: 'Cluster A', puroks: 8, score: 92, grade: 'A', tons: 2.1, tech: 'Windrow Composting', truck: 'Compactor-01', truckId: 1, schedule: 'Tue & Fri • 06:00', status: 'Operational', officer: 'Kag. Sergio Alcantara' },
                        'Catumbalon': { cluster: 'Cluster A (Urban)', code: 'Cluster A', puroks: 7, score: 91, grade: 'A', tons: 1.8, tech: 'Vermicomposting Beds', truck: 'Compactor-01', truckId: 1, schedule: 'Wed & Sat • 06:00', status: 'Operational', officer: 'Kag. Felix Cruz' },

                        // Cluster B: South Agricultural Corridor
                        'Batangan': { cluster: 'Cluster B (South)', code: 'Cluster B', puroks: 11, score: 95, grade: 'A+', tons: 2.9, tech: 'Agro-Waste Bioreactor', truck: 'Compactor-03', truckId: 3, schedule: 'Tue & Fri • 06:00', status: 'Operational', officer: 'Kag. Jerry Villanueva' },
                        'San Carlos': { cluster: 'Cluster B (South)', code: 'Cluster B', puroks: 7, score: 93, grade: 'A', tons: 1.9, tech: 'Windrow Composting', truck: 'Compactor-03', truckId: 3, schedule: 'Tue & Fri • 08:30', status: 'Operational', officer: 'Kag. Oscar Mercado' },
                        'Kahaponan': { cluster: 'Cluster B (South)', code: 'Cluster B', puroks: 8, score: 90, grade: 'A', tons: 2.0, tech: 'Vermicomposting Beds', truck: 'Compactor-03', truckId: 3, schedule: 'Wed & Sat • 06:00', status: 'Operational', officer: 'Kag. Belinda Ramos' },
                        'Sugod': { cluster: 'Cluster B (South)', code: 'Cluster B', puroks: 8, score: 92, grade: 'A', tons: 2.2, tech: 'Agro-Waste Shredding', truck: 'Compactor-03', truckId: 3, schedule: 'Wed & Sat • 08:30', status: 'Operational', officer: 'Kag. Alberto Neri' },
                        'Pinatilan': { cluster: 'Cluster B (South)', code: 'Cluster B', puroks: 6, score: 89, grade: 'B+', tons: 1.5, tech: 'Compost Pit System', truck: 'Compactor-03', truckId: 3, schedule: 'Mon & Thu • 08:30', status: 'Operational', officer: 'Kag. Rolando Yap' },
                        'Maapag': { cluster: 'Cluster B (South)', code: 'Cluster B', puroks: 5, score: 88, grade: 'B+', tons: 1.3, tech: 'Vermiculture Nursery', truck: 'Compactor-03', truckId: 3, schedule: 'Mon & Thu • 10:30', status: 'Operational', officer: 'Kag. Evelyn Bual' },
                        'Concepcion': { cluster: 'Cluster B (South)', code: 'Cluster B', puroks: 6, score: 91, grade: 'A', tons: 1.6, tech: 'Windrow Composting', truck: 'Compactor-03', truckId: 3, schedule: 'Tue & Fri • 10:30', status: 'Operational', officer: 'Kag. Nestor Gomez' },
                        'Dagat-Kidavao': { cluster: 'Cluster B (South)', code: 'Cluster B', puroks: 7, score: 85, grade: 'B', tons: 1.2, tech: 'Organic Pit System', truck: 'Compactor-03', truckId: 3, schedule: 'Wed & Sat • 10:30', status: 'Needs Audit', officer: 'Kag. Jimmy Dizon' },
                        'Lumbayao': { cluster: 'Cluster B (South)', code: 'Cluster B', puroks: 6, score: 89, grade: 'B+', tons: 1.4, tech: 'Vermiculture Nursery', truck: 'Compactor-03', truckId: 3, schedule: 'Mon & Thu • 13:00', status: 'Operational', officer: 'Kag. Mario Salcedo' },
                        'Sinabuagan': { cluster: 'Cluster B (South)', code: 'Cluster B', puroks: 5, score: 92, grade: 'A', tons: 1.5, tech: 'Agro Shredder Units', truck: 'Compactor-03', truckId: 3, schedule: 'Tue & Fri • 13:00', status: 'Operational', officer: 'Kag. Dante Magno' },

                        // Cluster C: North Agro-Industrial Highway
                        'Mailag': { cluster: 'Cluster C (North)', code: 'Cluster C', puroks: 9, score: 95, grade: 'A+', tons: 2.7, tech: 'Rotary Biocomposter', truck: 'Compactor-04', truckId: 4, schedule: 'Mon & Thu • 06:00', status: 'Operational', officer: 'Kag. Elena Carreon' },
                        'Colonia': { cluster: 'Cluster C (North)', code: 'Cluster C', puroks: 7, score: 92, grade: 'A', tons: 1.8, tech: 'Windrow Composting', truck: 'Compactor-04', truckId: 4, schedule: 'Mon & Thu • 08:30', status: 'Operational', officer: 'Kag. Vicente Reyes' },
                        'Banlag': { cluster: 'Cluster C (North)', code: 'Cluster C', puroks: 8, score: 93, grade: 'A', tons: 2.1, tech: 'Vermiculture & Pit', truck: 'Compactor-04', truckId: 4, schedule: 'Tue & Fri • 06:00', status: 'Operational', officer: 'Kag. Rodrigo Lim' },
                        'Barobo': { cluster: 'Cluster C (North)', code: 'Cluster C', puroks: 6, score: 90, grade: 'A', tons: 1.6, tech: 'Organic Composter', truck: 'Compactor-04', truckId: 4, schedule: 'Tue & Fri • 08:30', status: 'Operational', officer: 'Kag. Corazon Te' },
                        'Sinayawan': { cluster: 'Cluster C (North)', code: 'Cluster C', puroks: 8, score: 94, grade: 'A', tons: 2.3, tech: 'Bioreactor Chamber', truck: 'Compactor-04', truckId: 4, schedule: 'Wed & Sat • 06:00', status: 'Operational', officer: 'Kag. Antonio Uy' },
                        'Laligan': { cluster: 'Cluster C (North)', code: 'Cluster C', puroks: 7, score: 91, grade: 'A', tons: 1.7, tech: 'Windrow System', truck: 'Compactor-04', truckId: 4, schedule: 'Wed & Sat • 08:30', status: 'Operational', officer: 'Kag. Francisca Go' },
                        'Mabuhay': { cluster: 'Cluster C (North)', code: 'Cluster C', puroks: 6, score: 88, grade: 'B+', tons: 1.4, tech: 'Vermicomposting Beds', truck: 'Compactor-04', truckId: 4, schedule: 'Mon & Thu • 11:00', status: 'Operational', officer: 'Kag. Carlos Yu' },
                        'Nabago': { cluster: 'Cluster C (North)', code: 'Cluster C', puroks: 6, score: 90, grade: 'A', tons: 1.5, tech: 'Composting Pits', truck: 'Compactor-04', truckId: 4, schedule: 'Tue & Fri • 11:00', status: 'Operational', officer: 'Kag. Leticia Sy' },
                        'Tugaya': { cluster: 'Cluster D (West)', code: 'Cluster D', puroks: 6, score: 89, grade: 'B+', tons: 1.3, tech: 'Organic Pit System', truck: 'Compactor-05', truckId: 5, schedule: 'Wed & Sat • 11:00', status: 'Operational', officer: 'Kag. Sarah Diaz' },

                        // Cluster D: Western Highland & Watershed
                        'Guinoyoran': { cluster: 'Cluster D (West)', code: 'Cluster D', puroks: 10, score: 93, grade: 'A', tons: 2.5, tech: 'Eco-Shed & Shredder', truck: 'Compactor-05', truckId: 5, schedule: 'Mon & Thu • 06:00', status: 'Operational', officer: 'Kag. Grace Navarro' },
                        'Lilingayon': { cluster: 'Cluster D (West)', code: 'Cluster D', puroks: 8, score: 89, grade: 'B+', tons: 1.7, tech: 'Highland Compost Unit', truck: 'Compactor-05', truckId: 5, schedule: 'Mon & Thu • 09:00', status: 'Operational', officer: 'Kag. Arthur Silva' },
                        'Lurugan': { cluster: 'Cluster D (West)', code: 'Cluster D', puroks: 9, score: 97, grade: 'A+', tons: 3.4, tech: 'Central Facility & Vermi', truck: 'Compactor-06', truckId: 6, schedule: 'Daily Transfer • 06:00', status: 'Operational', officer: 'Kag. Roberto Tan' },
                        'Mount Nebo': { cluster: 'Cluster D (West)', code: 'Cluster D', puroks: 6, score: 84, grade: 'B', tons: 1.1, tech: 'Highland Compost Pits', truck: 'Compactor-05', truckId: 5, schedule: 'Tue & Fri • 09:00', status: 'Needs Audit', officer: 'Kag. Bernardo Olaso' },
                        'Tongantongan': { cluster: 'Cluster D (West)', code: 'Cluster D', puroks: 7, score: 91, grade: 'A', tons: 1.6, tech: 'Windrow Composting', truck: 'Compactor-05', truckId: 5, schedule: 'Wed & Sat • 06:00', status: 'Operational', officer: 'Kag. Remedios Paul' },
                        'Vintar': { cluster: 'Cluster D (West)', code: 'Cluster D', puroks: 6, score: 90, grade: 'A', tons: 1.4, tech: 'Vermicomposting Beds', truck: 'Compactor-05', truckId: 5, schedule: 'Wed & Sat • 09:00', status: 'Operational', officer: 'Kag. Felipe Dizon' },
                        'Lourdes': { cluster: 'Cluster D (West)', code: 'Cluster D', puroks: 6, score: 88, grade: 'B+', tons: 1.3, tech: 'Compost Pit System', truck: 'Compactor-05', truckId: 5, schedule: 'Mon & Thu • 12:00', status: 'Operational', officer: 'Kag. Gloria Santos' },
                        'San Isidro': { cluster: 'Cluster D (West)', code: 'Cluster D', puroks: 7, score: 92, grade: 'A', tons: 1.7, tech: 'Rotary Biocomposter', truck: 'Compactor-05', truckId: 5, schedule: 'Tue & Fri • 12:00', status: 'Operational', officer: 'Kag. Pedro Castro' }
                    };

                    this.barangayMRFList = this.valenciaBarangays.map(name => {
                        const meta = clusterMeta[name] || {
                            cluster: 'Cluster A (Urban)', code: 'Cluster A', puroks: 7, score: 90, grade: 'A', tons: 1.5, tech: 'Vermicomposting', truck: 'Compactor-01', truckId: 1, schedule: 'Mon & Thu • 06:00', status: 'Operational', officer: 'Kag. Brgy. Official'
                        };

                        return {
                            name: name,
                            cluster: meta.cluster,
                            clusterCode: meta.code,
                            puroks: meta.puroks,
                            complianceScore: meta.score,
                            grade: meta.grade,
                            compostTons: meta.tons,
                            compostTech: meta.tech,
                            truck: meta.truck,
                            truckId: meta.truckId,
                            scheduleDays: meta.schedule,
                            status: meta.status,
                            officer: meta.officer
                        };
                    });
                },

                openMRFDetail(barangay) {
                    this.selectedMRFBarangay = barangay;
                    this.$nextTick(() => {
                        if (window.lucide) lucide.createIcons();
                    });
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
                        if (tab === 'dispatch' && this.map) {
                            setTimeout(() => {
                                this.map.invalidateSize();
                            }, 150);
                        }
                    });
                },

                initMap() {
                    const mapContainer = document.getElementById('admin-map');
                    if (!mapContainer || this.map) return;

                    // Centered at Valencia City proper (7.9064, 125.0949)
                    this.map = L.map('admin-map', {
                        zoomControl: true,
                        attributionControl: true
                    }).setView([7.9064, 125.0949], 12);

                    // Layer 1: Leaflet OpenStreetMap
                    this.osmLayer = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        maxZoom: 19,
                        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors | Valencia City CENRO'
                    }).addTo(this.map);

                    // Layer 2: ESRI World Imagery (Satellite)
                    this.satelliteLayer = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                        maxZoom: 18,
                        attribution: '&copy; Esri, Maxar, Earthstar Geographics | Valencia City GIS'
                    });

                    // Lurugan Landfill Special Marker
                    const landfillIcon = L.divIcon({
                        className: 'custom-landfill-icon',
                        html: `<div style="background-color: #e11d48; width: 28px; height: 28px; border-radius: 8px; border: 2px solid white; display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 8px rgba(0,0,0,0.25);"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5"><polygon points="12 2 2 7 12 12 22 7 12 2"></polygon><polyline points="2 17 12 22 22 17"></polyline><polyline points="2 12 12 17 22 12"></polyline></svg></div>`,
                        iconSize: [28, 28],
                        iconAnchor: [14, 14]
                    });

                    L.marker([7.9405, 125.0350], { icon: landfillIcon })
                        .addTo(this.map)
                        .bindPopup(`
                            <div style="font-family: inherit; font-size: 12px; color: #0f172a;">
                                <strong style="color: #e11d48; font-size: 13px;">Lurugan Sanitary Landfill (SLF)</strong><br>
                                <span style="font-size: 11px; color: #64748b;">Cell 2 Operational &bull; 74% Fill Level</span><br>
                                <span style="font-size: 11px;">Weighbridge Scale & Flare Active</span>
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

                        const marker = L.marker(coords, { icon: bIcon }).addTo(this.map);
                        marker.bindPopup(`
                            <div style="font-family: inherit; font-size: 12px; color: #0f172a;">
                                <strong>Brgy. ${name}</strong><br>
                                <span style="font-size: 11px; color: #64748b;">Valencia City, Bukidnon</span><br>
                                <span style="font-size: 10px; color: #16a34a; font-weight: bold;">Status: Active Route & MRF</span>
                            </div>
                        `);
                        this.barangayMarkers[name] = marker;
                    }

                    // 6 Trucks with breadcrumb polylines
                    this.trucks.forEach(t => {
                        const color = t.status === 'En Route' ? '#16a34a' : '#f59e0b';
                        const tIcon = L.divIcon({
                            className: 'custom-truck-marker',
                            html: `<div style="background-color: ${color}; width: 32px; height: 32px; border-radius: 50%; border: 2.5px solid white; display: flex; align-items: center; justify-content: center; box-shadow: 0 3px 10px rgba(0,0,0,0.25); color: white;">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="1" y="3" width="15" height="13"></rect><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon><circle cx="5.5" cy="18.5" r="2.5"></circle><circle cx="18.5" cy="18.5" r="2.5"></circle></svg>
                            </div>`,
                            iconSize: [32, 32],
                            iconAnchor: [16, 16]
                        });

                        const marker = L.marker([t.lat, t.lng], { icon: tIcon }).addTo(this.map);
                        marker.bindPopup(`
                            <div style="font-family: inherit; font-size: 12px; color: #0f172a; line-height: 1.4;">
                                <strong style="color: #16a34a; font-size: 13px;">${t.name} (${t.plate})</strong><br>
                                <span>Driver: <b>${t.driver}</b></span><br>
                                <span>Sector: ${t.sector}</span><br>
                                <span>Fill Level: <b>${t.fill}% (${t.tonnage} t)</b></span><br>
                                <span style="color: #64748b; font-size: 10px;">Speed: ${t.speed} km/h &bull; Fuel: ${t.fuel}%</span>
                            </div>
                        `);
                        this.truckMarkers[t.id] = marker;

                        // Initialize Breadcrumb Trail Polyline (Feature 2)
                        t.trail = [[t.lat, t.lng]];
                        this.truckPolylines[t.id] = L.polyline(t.trail, {
                            color: '#16a34a',
                            weight: 3.5,
                            opacity: 0.65,
                            dashArray: '5, 8'
                        }).addTo(this.map);
                    });
                },

                setMapLayer(layer) {
                    this.currentMapLayer = layer;
                    if (layer === 'satellite') {
                        this.map.removeLayer(this.osmLayer);
                        this.satelliteLayer.addTo(this.map);
                        this.showToast('Switched to ESRI Satellite Aerial View');
                    } else {
                        this.map.removeLayer(this.satelliteLayer);
                        this.osmLayer.addTo(this.map);
                        this.showToast('Switched to OpenStreetMap Standard View');
                    }
                },

                quickFlyTo(val) {
                    if (!val || !this.map) return;
                    if (val.startsWith('truck:')) {
                        const id = parseInt(val.split(':')[1]);
                        const truck = this.trucks.find(t => t.id === id);
                        if (truck) this.focusTruck(truck);
                    } else if (val.startsWith('brgy:')) {
                        const name = val.split(':')[1];
                        const coords = this.barangayCoords[name];
                        if (coords) {
                            this.map.flyTo(coords, 15, { duration: 1.2 });
                            const marker = this.barangayMarkers[name];
                            if (marker) setTimeout(() => marker.openPopup(), 1200);
                            this.showToast(`Centered map on Brgy. ${name}`);
                        }
                    }
                },

                focusTruck(truck) {
                    if (!this.map) return;
                    this.map.flyTo([truck.lat, truck.lng], 15, { duration: 1 });
                    const marker = this.truckMarkers[truck.id];
                    if (marker) {
                        setTimeout(() => marker.openPopup(), 1000);
                    }
                },

                centerValencia() {
                    if (this.map) {
                        this.map.flyTo([7.9064, 125.0949], 12, { duration: 1 });
                    }
                },

                toggleSimulation() {
                    this.isSimulating = !this.isSimulating;
                    if (this.isSimulating) {
                        this.showToast('Simulating live GPS movement for all 6 compactors...');
                        this.simInterval = setInterval(() => {
                            this.simulateStep();
                        }, 2500);
                    } else {
                        clearInterval(this.simInterval);
                        this.showToast('GPS movement simulation paused.');
                    }
                },

                simulateStep() {
                    this.trucks.forEach(t => {
                        if (t.status === 'En Route') {
                            const dLat = (Math.random() - 0.5) * 0.0016;
                            const dLng = (Math.random() - 0.5) * 0.0016;
                            t.lat = parseFloat((t.lat + dLat).toFixed(6));
                            t.lng = parseFloat((t.lng + dLng).toFixed(6));
                            t.speed = Math.floor(18 + Math.random() * 14);

                            const marker = this.truckMarkers[t.id];
                            if (marker) {
                                marker.setLatLng([t.lat, t.lng]);
                            }

                            // Update breadcrumbs (Feature 2)
                            t.trail.push([t.lat, t.lng]);
                            if (t.trail.length > 25) t.trail.shift();
                            if (this.truckPolylines[t.id]) {
                                this.truckPolylines[t.id].setLatLngs(t.trail);
                            }
                        }
                    });

                    // Trigger occasional Geofence Alert (Feature 4)
                    if (Math.random() > 0.75) {
                        const randomTruck = this.trucks[Math.floor(Math.random() * 5)];
                        this.showToast(`📍 Geofence Alert: ${randomTruck.name} reached ${randomTruck.location} &bull; Purok Collection Active`);
                    }
                },

                simulateTruckWeighing() {
                    const candidateTrucks = this.trucks.filter(t => t.id !== 6);
                    const selected = candidateTrucks[Math.floor(Math.random() * candidateTrucks.length)];
                    const netGain = parseFloat((3.8 + Math.random() * 2.5).toFixed(2));
                    const gross = parseFloat((8.2 + netGain).toFixed(2));
                    const tare = 8.20;

                    this.scaleDisplayReading = `${gross.toFixed(2)} TONS`;
                    this.showToast(`⚡ Truck ${selected.name} entered Lurugan Landfill Scale!`);

                    setTimeout(() => {
                        const newTicketNum = `WB-2026-${Math.floor(1050 + Math.random() * 90)}`;
                        const nowTime = new Date().toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' });

                        this.weighbridgeLogs.unshift({
                            ticket: newTicketNum,
                            time: nowTime,
                            truck: selected.name,
                            plate: selected.plate,
                            driver: selected.driver,
                            sector: selected.sector,
                            gross: gross,
                            tare: tare,
                            net: netGain,
                            cell: 'Cell 2 Dump Face'
                        });

                        fetch('/api/weighbridge', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                            body: JSON.stringify({
                                ticket: newTicketNum,
                                truck_name: selected.name,
                                plate: selected.plate,
                                driver_name: selected.driver,
                                sector: selected.sector,
                                gross_tons: gross,
                                tare_tons: tare,
                                net_tons: netGain,
                                cell: 'Cell 2 Dump Face',
                                logged_time: nowTime
                            })
                        }).catch(() => {});

                        selected.tonnage = parseFloat((selected.tonnage + netGain).toFixed(1));
                        selected.fill = 98;
                        selected.status = 'At Landfill';

                        this.scaleDisplayReading = '00.00 TONS';
                        this.showToast(`⚖️ Scale Logged: ${newTicketNum} &bull; +${netGain} Tons Net Waste Recorded!`);
                        this.$nextTick(() => { if (window.lucide) lucide.createIcons(); });
                    }, 1800);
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
