<!DOCTYPE html>
<html lang="en" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barangay LGU Portal — Valencia CleanTrack</title>

    <!-- Tailwind CSS (CDN) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#ECFDF5',
                            100: '#D1FAE5',
                            500: '#10B981',
                            600: '#059669',
                            700: '#047857',
                            800: '#065F46',
                            900: '#064E3B',
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'system-ui', 'sans-serif'],
                        heading: ['Plus Jakarta Sans', 'system-ui', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- Leaflet 1.9.4 -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- Alpine.js 3.14.8 -->
    <script defer src="https://unpkg.com/alpinejs@3.14.8/dist/cdn.min.js"></script>

    <!-- Scroll-Morph & Fluid Motion Engine -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script defer src="{{ asset('js/motion.js') }}"></script>

    <style>
        [x-cloak] { display: none !important; }
        .custom-scrollbar::-webkit-scrollbar { width: 4px; height: 4px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #f1f5f9; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
        @media print {
            .no-print { display: none !important; }
            body { background: white !important; }
        }
    </style>
</head>
<body class="h-full text-slate-800 antialiased font-sans" x-data="barangayPortal()" x-init="initApp()" x-cloak>

<div class="min-h-screen flex bg-slate-50">

    <!-- Mobile Drawer Backdrop -->
    <div x-show="mobileSidebarOpen" x-transition.opacity @click="mobileSidebarOpen = false"
         class="fixed inset-0 bg-slate-900/40 backdrop-blur-xs z-30 lg:hidden no-print" x-cloak></div>

    <!-- ======================================================== -->
    <!-- SLIM MINIMAL SIDEBAR (w-60 RESPONSIVE DRAWER)            -->
    <!-- ======================================================== -->
    <aside :class="mobileSidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
           class="fixed lg:sticky top-0 left-0 w-60 bg-slate-50/95 lg:bg-slate-50/70 backdrop-blur-md border-r border-slate-200/90 flex flex-col shrink-0 min-h-screen h-screen z-40 lg:z-30 shadow-lg lg:shadow-2xs transition-transform duration-300 no-print">
        
        <!-- App Branding -->
        <div class="px-5 py-4 border-b border-slate-200/70 bg-white/50 flex items-center gap-2.5">
            <div class="w-8 h-8 rounded-lg bg-emerald-600 flex items-center justify-center text-white font-bold shrink-0 shadow-xs">
                <i data-lucide="shield-check" class="w-4 h-4"></i>
            </div>
            <div>
                <h1 class="font-heading font-bold text-xs text-slate-900 leading-tight">CleanTrack</h1>
                <p class="text-[10px] text-slate-500 font-medium">Barangay LGU Portal</p>
            </div>
        </div>

        <!-- Barangay Selector & Profile Card in Sidebar -->
        <div class="p-3 border-b border-slate-200/70 space-y-2">
            <div class="bg-white rounded-xl border border-slate-200/80 p-2.5 shadow-2xs space-y-2">
                <div class="flex items-center justify-between text-[10px]">
                    <span class="uppercase font-bold tracking-wider text-slate-400">Jurisdiction</span>
                    <span class="font-bold text-emerald-700 bg-emerald-50 px-1.5 py-0.2 rounded border border-emerald-200">LGU Node</span>
                </div>
                
                <div class="relative">
                    <select x-model="selectedBarangayId" @change="onBarangayChange()" 
                            class="w-full appearance-none bg-slate-50 hover:bg-slate-100 border border-slate-200 text-slate-800 text-xs font-bold rounded-lg py-1.5 pl-2.5 pr-7 focus:outline-hidden focus:ring-1 focus:ring-emerald-500 transition cursor-pointer">
                        <template x-for="b in barangaysList" :key="b.id">
                            <option :value="b.id" x-text="b.name"></option>
                        </template>
                    </select>
                    <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-slate-400 absolute right-2.5 top-2.5 pointer-events-none"></i>
                </div>

                <!-- Barangay Officer Mini Badge -->
                <div class="pt-1.5 border-t border-slate-100 text-[11px] space-y-0.5">
                    <div class="flex items-center justify-between text-[10px]">
                        <span class="text-slate-400 font-medium" x-text="currentBarangay.cluster"></span>
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                    </div>
                    <div class="font-bold text-slate-800 truncate" x-text="currentBarangay.captain"></div>
                    <div class="text-slate-500 text-[10px] truncate" x-text="currentBarangay.officer"></div>
                </div>
            </div>
        </div>

        <!-- Navigation Links -->
        <nav class="p-3 space-y-1.5 flex-1 custom-scrollbar overflow-y-auto text-xs">
            
            <!-- Nav 1: Truck Arrival Radar -->
            <button @click="switchTab('radar')" 
                    :class="activeTab === 'radar' ? 'bg-white text-slate-900 font-bold border border-slate-200/90 shadow-2xs' : 'text-slate-600 hover:text-slate-900 hover:bg-white/80 font-medium border border-transparent'" 
                    class="w-full flex items-center justify-between py-2 px-3 rounded-xl transition-all">
                <div class="flex items-center gap-2.5">
                    <i data-lucide="radar" class="w-4 h-4" :class="activeTab === 'radar' ? 'text-emerald-600' : 'text-slate-400'"></i>
                    <span>Arrival Radar</span>
                </div>
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
            </button>

            <!-- Nav 2: Purok Collection Checklist -->
            <button @click="switchTab('purok')" 
                    :class="activeTab === 'purok' ? 'bg-white text-slate-900 font-bold border border-slate-200/90 shadow-2xs' : 'text-slate-600 hover:text-slate-900 hover:bg-white/80 font-medium border border-transparent'" 
                    class="w-full flex items-center justify-between py-2 px-3 rounded-xl transition-all">
                <div class="flex items-center gap-2.5">
                    <i data-lucide="clipboard-check" class="w-4 h-4" :class="activeTab === 'purok' ? 'text-emerald-600' : 'text-slate-400'"></i>
                    <span>Purok Checklist</span>
                </div>
                <span class="text-[10px] text-slate-400 font-mono" x-text="puroksCompletedCount + '/' + purokList.length"></span>
            </button>

            <!-- Nav 3: Barangay MRF & Storage -->
            <button @click="switchTab('mrf')" 
                    :class="activeTab === 'mrf' ? 'bg-white text-slate-900 font-bold border border-slate-200/90 shadow-2xs' : 'text-slate-600 hover:text-slate-900 hover:bg-white/80 font-medium border border-transparent'" 
                    class="w-full flex items-center justify-between py-2 px-3 rounded-xl transition-all">
                <div class="flex items-center gap-2.5">
                    <i data-lucide="recycle" class="w-4 h-4" :class="activeTab === 'mrf' ? 'text-emerald-600' : 'text-slate-400'"></i>
                    <span>Barangay MRF</span>
                </div>
                <span class="text-[10px] font-bold" :class="currentBarangay.mrf_cap > 75 ? 'text-rose-600' : 'text-slate-400'" x-text="currentBarangay.mrf_cap + '%'"></span>
            </button>

            <!-- Nav 4: Citizen Reports Queue -->
            <button @click="switchTab('complaints')" 
                    :class="activeTab === 'complaints' ? 'bg-white text-slate-900 font-bold border border-slate-200/90 shadow-2xs' : 'text-slate-600 hover:text-slate-900 hover:bg-white/80 font-medium border border-transparent'" 
                    class="w-full flex items-center justify-between py-2 px-3 rounded-xl transition-all">
                <div class="flex items-center gap-2.5">
                    <i data-lucide="inbox" class="w-4 h-4" :class="activeTab === 'complaints' ? 'text-emerald-600' : 'text-slate-400'"></i>
                    <span>Citizen Reports</span>
                </div>
                <span x-show="localComplaints.length > 0" class="px-1.5 py-0.2 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800" x-text="localComplaints.length"></span>
            </button>

            <!-- Nav 5: Eco-Aides & Waste Crew -->
            <button @click="switchTab('team')" 
                    :class="activeTab === 'team' ? 'bg-white text-slate-900 font-bold border border-slate-200/90 shadow-2xs' : 'text-slate-600 hover:text-slate-900 hover:bg-white/80 font-medium border border-transparent'" 
                    class="w-full flex items-center justify-between py-2 px-3 rounded-xl transition-all">
                <div class="flex items-center gap-2.5">
                    <i data-lucide="users" class="w-4 h-4" :class="activeTab === 'team' ? 'text-emerald-600' : 'text-slate-400'"></i>
                    <span>Eco-Aides</span>
                </div>
                <span class="text-[10px] text-slate-400">4 Crew</span>
            </button>

        </nav>

        <!-- Sidebar Footer: Actions & Portal Switchers -->
        <div class="p-3 border-t border-slate-200/70 space-y-1 text-xs bg-white/40">
            <button @click="openHotlineModal = true" class="w-full flex items-center gap-2 py-1.5 px-3 rounded-lg text-emerald-800 bg-emerald-50 hover:bg-emerald-100/80 border border-emerald-200/70 font-semibold transition-colors">
                <i data-lucide="phone-call" class="w-3.5 h-3.5 text-emerald-600"></i>
                <span>Radio Dispatch</span>
            </button>
            <button @click="openAuditModal = true" class="w-full flex items-center gap-2 py-1.5 px-3 rounded-lg text-slate-600 hover:text-slate-900 hover:bg-white transition-colors">
                <i data-lucide="printer" class="w-3.5 h-3.5 text-slate-400"></i>
                <span>Print BSWMC Log</span>
            </button>
            <a href="{{ route('landing') }}" class="w-full flex items-center gap-2 py-1.5 px-3 rounded-lg text-slate-500 hover:text-slate-900 hover:bg-white transition-colors">
                <i data-lucide="external-link" class="w-3.5 h-3.5 text-slate-400"></i>
                <span>Public Citizen Portal</span>
            </a>
            <div class="pt-2 px-3 flex items-center justify-between gap-2 text-[11px] text-slate-500 border-t border-slate-200/60 mt-1">
                <span class="truncate font-medium">{{ auth()->user()->name ?? 'BSWMC Officer' }}</span>
                <form method="POST" action="{{ route('logout') }}" class="shrink-0">
                    @csrf
                    <button type="submit" class="text-[10px] font-semibold text-rose-600 hover:text-rose-700 hover:underline">Sign Out</button>
                </form>
            </div>
        </div>

    </aside>

    <!-- ======================================================== -->
    <!-- MAIN CONTENT AREA                                        -->
    <!-- ======================================================== -->
    <div class="flex-1 flex flex-col min-w-0 bg-slate-50">
        
        <!-- Top Minimal Header (~45px height) -->
        <header data-scroll-header class="bg-white border-b border-slate-200/90 px-6 py-3 flex items-center justify-between sticky top-0 z-20 shadow-2xs no-print">
            
            <!-- Left: Mobile Menu Button + Current Module Title & Active Barangay -->
            <div class="flex items-center gap-3">
                <button @click="mobileSidebarOpen = !mobileSidebarOpen" class="lg:hidden p-1.5 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50" title="Toggle Menu">
                    <i data-lucide="menu" class="w-4 h-4"></i>
                </button>
                <h2 class="text-sm font-bold text-slate-900" x-text="tabTitles[activeTab]">Truck Arrival Radar</h2>
                <span class="text-slate-300">|</span>
                <span class="text-xs text-slate-500">Barangay <strong class="text-slate-700" x-text="currentBarangay.name"></strong></span>
                <span class="hidden md:inline-flex items-center gap-1.5 text-[11px] text-slate-500 ml-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    <span>CENRO 148.650 MHz</span>
                </span>
            </div>

            <!-- Right: Clock, Request Button -->
            <div class="flex items-center gap-3">
                <div class="hidden sm:flex items-center gap-1.5 text-xs text-slate-500 font-mono">
                    <i data-lucide="clock" class="w-3.5 h-3.5 text-slate-400"></i>
                    <span x-text="currentTime">--:--:--</span>
                    <span class="text-[10px] text-slate-400">PHT</span>
                </div>

                <button @click="openRequestDispatchModal = true" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 shadow-xs transition active:scale-95">
                    <i data-lucide="truck" class="w-3.5 h-3.5"></i>
                    <span>Request Hauling</span>
                </button>
            </div>

        </header>

        <!-- LIVE CENRO ADVISORY BANNER -->
        <div x-show="activeAdvisories.length > 0 && !dismissedAdvisory" x-cloak x-transition
             class="mx-6 mt-4 p-3 rounded-xl bg-amber-50 border border-amber-200/90 text-amber-950 flex items-center justify-between gap-3 no-print">
            <div class="flex items-start sm:items-center gap-2.5 min-w-0">
                <span class="px-2 py-0.5 rounded-md bg-amber-600 text-white text-[10px] font-bold uppercase shrink-0">CENRO Notice</span>
                <div class="text-xs min-w-0">
                    <strong class="font-bold" x-text="activeAdvisories[0]?.title"></strong>
                    <span class="text-amber-800 ml-1" x-text="'— ' + (activeAdvisories[0]?.message || '')"></span>
                </div>
            </div>
            <button @click="dismissedAdvisory = true" class="text-amber-700 hover:text-amber-950 p-1 rounded hover:bg-amber-100 shrink-0">&times;</button>
        </div>

        <!-- Compact 4-Card Executive Stat Cluster (Bordered & Structured) -->
        <div class="px-6 pt-5 pb-1 no-print">
            <div data-morph="stagger" data-morph-once class="grid grid-cols-2 lg:grid-cols-4 gap-3.5">
                
                <!-- Card 1: Segregation Compliance -->
                <div @click="switchTab('purok')" 
                     class="morph-card px-4 py-2.5 rounded-xl bg-white border border-slate-200/90 shadow-2xs hover:border-slate-300 cursor-pointer flex items-center justify-between">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="w-8 h-8 rounded-lg bg-emerald-50 border border-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                            <i data-lucide="shield-check" class="w-4 h-4"></i>
                        </div>
                        <div class="min-w-0">
                            <div class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider truncate">Segregation Rate</div>
                            <div class="text-sm font-bold text-slate-900 mt-0.5" x-text="currentComplianceRate + '%'">90%</div>
                        </div>
                    </div>
                    <span class="text-[10px] font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-md border border-emerald-200 shrink-0">RA 9003</span>
                </div>

                <!-- Card 2: Today's Puroks Progress -->
                <div @click="switchTab('purok')" 
                     class="morph-card px-4 py-2.5 rounded-xl bg-white border border-slate-200/90 shadow-2xs hover:border-slate-300 cursor-pointer flex items-center justify-between">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="w-8 h-8 rounded-lg bg-sky-50 border border-sky-100 text-sky-600 flex items-center justify-center shrink-0">
                            <i data-lucide="check-circle" class="w-4 h-4"></i>
                        </div>
                        <div class="min-w-0">
                            <div class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider truncate">Today's Puroks</div>
                            <div class="text-sm font-bold text-slate-900 mt-0.5"><span x-text="puroksCompletedCount"></span> / <span x-text="purokList.length"></span> Done</div>
                        </div>
                    </div>
                    <span class="text-[10px] text-slate-500 font-semibold bg-slate-50 px-2 py-0.5 rounded-md border border-slate-200 shrink-0" x-text="Math.round((puroksCompletedCount / (purokList.length || 1)) * 100) + '%'"></span>
                </div>

                <!-- Card 3: Local MRF Capacity -->
                <div @click="switchTab('mrf')" 
                     class="morph-card px-4 py-2.5 rounded-xl bg-white border border-slate-200/90 shadow-2xs hover:border-slate-300 cursor-pointer flex items-center justify-between">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="w-8 h-8 rounded-lg bg-amber-50 border border-amber-100 text-amber-600 flex items-center justify-center shrink-0">
                            <i data-lucide="package" class="w-4 h-4"></i>
                        </div>
                        <div class="min-w-0">
                            <div class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider truncate">MRF Storage</div>
                            <div class="text-sm font-bold text-slate-900 mt-0.5" x-text="currentBarangay.mrf_cap + '%'">49%</div>
                        </div>
                    </div>
                    <div class="flex items-center gap-1.5 shrink-0">
                        <span class="w-2 h-2 rounded-full" :class="currentBarangay.mrf_cap > 80 ? 'bg-rose-500' : (currentBarangay.mrf_cap > 60 ? 'bg-amber-500' : 'bg-emerald-500')"></span>
                        <span class="text-[10px] font-semibold text-slate-500" x-text="currentBarangay.mrf_cap > 75 ? 'Near Full' : 'Normal'"></span>
                    </div>
                </div>

                <!-- Card 4: Local Citizen Complaints -->
                <div @click="switchTab('complaints')" 
                     class="morph-card px-4 py-2.5 rounded-xl bg-white border border-slate-200/90 shadow-2xs hover:border-slate-300 cursor-pointer flex items-center justify-between">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="w-8 h-8 rounded-lg bg-rose-50 border border-rose-100 text-rose-600 flex items-center justify-center shrink-0">
                            <i data-lucide="inbox" class="w-4 h-4"></i>
                        </div>
                        <div class="min-w-0">
                            <div class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider truncate">Local Reports</div>
                            <div class="text-sm font-bold text-slate-900 mt-0.5" x-text="localComplaints.length + ' Registered'">0 Registered</div>
                        </div>
                    </div>
                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-md border shrink-0"
                          :class="localComplaints.length > 0 ? 'bg-amber-50 text-amber-800 border-amber-200' : 'bg-slate-50 text-slate-500 border-slate-200'"
                          x-text="localComplaints.length > 0 ? 'Pending' : 'Clear'"></span>
                </div>

            </div>
        </div>

        <!-- Scrollable Main Workspace -->
        <main data-scroll-container class="flex-1 p-6 space-y-6 overflow-y-auto custom-scrollbar">

            <!-- ==================================================== -->
            <!-- TAB 1: TRUCK ARRIVAL RADAR                           -->
            <!-- ==================================================== -->
            <section x-show="activeTab === 'radar'" class="panel-morph-enter space-y-4">
                
                <!-- 2-Column Grid: Radar Mini Map + Assigned Truck Profile -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
                    
                    <!-- Live Radar Map Card (Flexible 8 or 12 cols) -->
                    <div :class="isMapExpanded ? 'lg:col-span-12' : 'lg:col-span-8'" class="bg-white rounded-xl border border-slate-200/90 shadow-2xs overflow-hidden flex flex-col transition-all duration-300">
                        <div class="p-3 border-b border-slate-100 flex flex-wrap items-center justify-between gap-2 bg-slate-50/60">
                            <div class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-ping"></span>
                                <span class="text-xs font-bold text-slate-800">Compactor Proximity Radar</span>
                                <span class="text-[11px] text-slate-400">&bull; Geofence: Barangay <strong class="text-slate-700" x-text="currentBarangay.name"></strong></span>
                            </div>
                            
                            <!-- Map Controls -->
                            <div class="flex items-center gap-1.5 text-xs">
                                <!-- Layer Switcher -->
                                <button @click="toggleMapTile()" class="px-2.5 py-1 rounded-md text-[11px] font-semibold border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 transition flex items-center gap-1">
                                    <i data-lucide="layers" class="w-3 h-3 text-slate-500"></i>
                                    <span x-text="isSatellite ? 'Street Map' : 'Satellite'"></span>
                                </button>

                                <!-- Toggle Puroks Overlay -->
                                <button @click="togglePurokOverlay()" class="px-2 py-1 rounded-md text-[11px] font-semibold border transition flex items-center gap-1"
                                        :class="showPurokPins ? 'bg-sky-50 text-sky-700 border-sky-200' : 'bg-white text-slate-500 border-slate-200 hover:bg-slate-50'">
                                    <span>Purok Pins</span>
                                </button>

                                <!-- Recenter -->
                                <button @click="recenterRadarMap()" class="px-2 py-1 rounded-md text-[11px] font-semibold border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 transition flex items-center gap-1">
                                    <i data-lucide="crosshair" class="w-3 h-3 text-slate-500"></i>
                                    <span>Recenter</span>
                                </button>

                                <!-- Fullscreen/Expand -->
                                <button @click="toggleMapExpand()" class="px-2 py-1 rounded-md text-[11px] font-semibold border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 transition flex items-center gap-1" :title="isMapExpanded ? 'Compact View' : 'Expand Full Width'">
                                    <i :data-lucide="isMapExpanded ? 'minimize-2' : 'maximize-2'" class="w-3 h-3 text-slate-500"></i>
                                    <span x-text="isMapExpanded ? 'Compact' : 'Expand'"></span>
                                </button>
                            </div>
                        </div>

                        <!-- Map Canvas -->
                        <div id="barangay-radar-map" class="w-full z-10 transition-all duration-300" :class="isMapExpanded ? 'h-[540px]' : 'h-[460px]'"></div>

                        <!-- Map Footer Status & Legend -->
                        <div class="p-3 bg-white border-t border-slate-100 flex flex-wrap items-center justify-between gap-3 text-xs">
                            <div class="flex flex-wrap items-center gap-4 text-[11px]">
                                <div class="flex items-center gap-1.5">
                                    <span class="w-3 h-3 rounded-md bg-sky-600 inline-flex items-center justify-center text-[8px] text-white font-bold">🏛</span>
                                    <span class="text-slate-600 font-medium">Barangay Hall / MRF</span>
                                </div>
                                <div class="flex items-center gap-1.5">
                                    <span class="w-3 h-3 rounded-full bg-emerald-600 inline-flex items-center justify-center text-[8px] text-white">🚛</span>
                                    <span class="text-slate-600 font-medium" x-text="assignedTruck.name">Compactor-01</span>
                                </div>
                                <div class="flex items-center gap-1.5">
                                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 inline-block border border-white"></span>
                                    <span class="text-slate-500">Purok (Done)</span>
                                </div>
                                <div class="flex items-center gap-1.5">
                                    <span class="w-2.5 h-2.5 rounded-full bg-amber-500 inline-block border border-white"></span>
                                    <span class="text-slate-500">Purok (In Progress)</span>
                                </div>
                                <div class="flex items-center gap-1.5" x-show="localComplaints.length > 0">
                                    <span class="w-2.5 h-2.5 rounded-full bg-rose-500 inline-block border border-white"></span>
                                    <span class="text-slate-500">Citizen Report</span>
                                </div>
                            </div>
                            <div class="text-[11px] text-slate-400 font-mono">
                                GPS: <strong class="text-slate-600" x-text="(currentBarangay.lat ? Number(currentBarangay.lat).toFixed(4) : '7.9073') + '° N, ' + (currentBarangay.lng ? Number(currentBarangay.lng).toFixed(4) : '125.0920') + '° E'"></strong> &bull; <strong>148.650 MHz</strong>
                            </div>
                        </div>
                    </div>

                    <!-- Right 4-cols: Assigned Compactor Card -->
                    <div class="lg:col-span-4 space-y-4 flex flex-col">
                        
                        <!-- Compactor Status Card -->
                        <div class="bg-white rounded-xl border border-slate-200/90 p-4 shadow-2xs space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="text-[10px] uppercase font-bold tracking-wider px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 border border-emerald-200">En Route to Barangay</span>
                                <span class="text-xs font-mono font-bold text-sky-700" x-text="assignedTruck.eta + ' mins away'">14 mins away</span>
                            </div>

                            <div class="flex items-start gap-3">
                                <div class="w-12 h-12 rounded-xl bg-slate-900 text-white flex items-center justify-center font-bold text-lg shrink-0">
                                    🚛
                                </div>
                                <div class="min-w-0">
                                    <h3 class="text-sm font-bold text-slate-900" x-text="assignedTruck.name">Compactor Unit 1</h3>
                                    <p class="text-xs text-slate-500" x-text="assignedTruck.plate">SAB-4921 &bull; 10-CBM</p>
                                    <p class="text-xs text-slate-700 mt-1 font-medium">
                                        Driver: <strong class="text-slate-900" x-text="assignedTruck.driver">Junnel O.</strong> 
                                        <span class="text-[11px] text-slate-500" x-text="'(' + assignedTruck.phone + ')'"></span>
                                    </p>
                                </div>
                            </div>

                            <!-- Compactor Fill Meter -->
                            <div class="space-y-1 pt-1">
                                <div class="flex items-center justify-between text-[11px]">
                                    <span class="text-slate-500">Compactor Load:</span>
                                    <span class="font-bold text-slate-800" x-text="assignedTruck.load + '%'">65%</span>
                                </div>
                                <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                                    <div class="bg-emerald-600 h-2 rounded-full transition-all duration-500" :style="'width: ' + assignedTruck.load + '%'"></div>
                                </div>
                            </div>

                            <!-- Route Details -->
                            <div class="bg-slate-50 rounded-lg p-2.5 text-xs text-slate-600 border border-slate-100 space-y-1">
                                <div class="flex items-center justify-between text-[11px]">
                                    <span class="text-slate-400">Position:</span>
                                    <span class="font-semibold text-slate-700 truncate ml-2" x-text="assignedTruck.currentRoad">Sayre Highway</span>
                                </div>
                                <div class="flex items-center justify-between text-[11px]">
                                    <span class="text-slate-400">Destination:</span>
                                    <span class="font-semibold text-sky-700 truncate ml-2" x-text="'Brgy. ' + currentBarangay.name + ' MRF'"></span>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="grid grid-cols-2 gap-2 pt-1">
                                <button @click="openCallDriverModal = true" class="py-2 text-center rounded-lg text-xs font-semibold border border-slate-200 hover:bg-slate-50 text-slate-700 transition flex items-center justify-center gap-1.5">
                                    <i data-lucide="phone" class="w-3.5 h-3.5 text-emerald-600"></i>
                                    <span>Call Driver</span>
                                </button>
                                <button @click="notifyTruckArrivalReady()" class="py-2 text-center rounded-lg text-xs font-bold bg-sky-600 hover:bg-sky-700 text-white transition flex items-center justify-center gap-1.5">
                                    <i data-lucide="bell" class="w-3.5 h-3.5"></i>
                                    <span>Signal Ready</span>
                                </button>
                            </div>
                        </div>

                        <!-- Schedule Guide -->
                        <div class="bg-white rounded-xl border border-slate-200/90 p-4 shadow-2xs space-y-2 flex-1">
                            <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                                <h4 class="text-xs font-bold text-slate-900">Collection Schedule Matrix</h4>
                                <span class="text-[10px] text-slate-400">Valencia CENRO</span>
                            </div>
                            
                            <div class="space-y-2 text-xs">
                                <div class="flex items-center justify-between p-2 rounded-lg bg-emerald-50/70 border border-emerald-100">
                                    <div>
                                        <div class="font-bold text-emerald-900 text-xs">Mon, Wed, Fri</div>
                                        <div class="text-[10px] text-emerald-700">Biodegradable / Malata</div>
                                    </div>
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-200 text-emerald-900">Today</span>
                                </div>

                                <div class="flex items-center justify-between p-2 rounded-lg bg-sky-50/70 border border-sky-100">
                                    <div>
                                        <div class="font-bold text-sky-900 text-xs">Tue & Saturday</div>
                                        <div class="text-[10px] text-sky-700">Residual & Non-Biodegradable</div>
                                    </div>
                                    <span class="text-[10px] text-sky-600 font-semibold">City Truck</span>
                                </div>

                                <div class="flex items-center justify-between p-2 rounded-lg bg-amber-50/70 border border-amber-100">
                                    <div>
                                        <div class="font-bold text-amber-900 text-xs">Thursday</div>
                                        <div class="text-[10px] text-amber-700">MRF Recyclables Buyback</div>
                                    </div>
                                    <span class="text-[10px] text-amber-700 font-semibold">Junk Traders</span>
                                </div>
                            </div>
                        </div>

                    </div>

                </div>

            </section>

            <!-- ==================================================== -->
            <!-- TAB 2: PUROK COLLECTION & SEPARATION CHECKLIST       -->
            <!-- ==================================================== -->
            <section x-show="activeTab === 'purok'" class="panel-morph-enter space-y-4">
                
                <div class="bg-white rounded-xl border border-slate-200/90 p-4 shadow-2xs flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <h2 class="text-sm font-bold text-slate-900">Purok Waste Collection Checklist & Segregation Audit</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Republic Act 9003 Mandate: <strong class="text-slate-700">"No Segregation, No Collection"</strong>. Log daily status per Purok.</p>
                    </div>
                    <div class="flex items-center gap-2 flex-wrap">
                        <button @click="showAddPurokBar = !showAddPurokBar" class="px-3 py-1.5 rounded-lg text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 transition flex items-center gap-1.5">
                            <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                            <span>Add Purok / Sitio</span>
                        </button>
                        <button @click="markAllPuroksCollected()" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 border border-slate-200 transition">
                            Mark All Collected
                        </button>
                        <button @click="openViolationModal = true" class="px-3 py-1.5 rounded-lg text-xs font-bold text-rose-700 bg-rose-50 hover:bg-rose-100 border border-rose-200 transition flex items-center gap-1.5">
                            <i data-lucide="alert-triangle" class="w-3.5 h-3.5"></i>
                            <span>Log Violation Notice</span>
                        </button>
                    </div>
                </div>

                <!-- Add New Purok / Sitio Form (Synced Live to Resident & Driver Portals) -->
                <div x-show="showAddPurokBar" x-cloak class="bg-emerald-50/70 rounded-xl border border-emerald-200 p-4">
                    <form @submit.prevent="addNewPurok()" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end text-xs">
                        <div class="sm:col-span-4">
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">Purok / Sitio Name *</label>
                            <input type="text" x-model="newPurokForm.name" required placeholder="e.g. Purok 14 (Sitio Malabuaya)"
                                   class="w-full px-3 py-2 rounded-lg bg-white border border-slate-200 text-xs">
                        </div>
                        <div class="sm:col-span-3">
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">Collection Day *</label>
                            <select x-model="newPurokForm.day" class="w-full px-3 py-2 rounded-lg bg-white border border-slate-200 text-xs font-semibold">
                                <template x-for="d in weekDays" :key="d">
                                    <option :value="d" x-text="d"></option>
                                </template>
                            </select>
                        </div>
                        <div class="sm:col-span-3">
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">Time Window</label>
                            <input type="text" x-model="newPurokForm.time_window" placeholder="06:00 AM – 10:00 AM"
                                   class="w-full px-3 py-2 rounded-lg bg-white border border-slate-200 text-xs">
                        </div>
                        <div class="sm:col-span-2 flex gap-1.5">
                            <button type="submit" class="flex-1 py-2 px-3 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs">Save</button>
                            <button type="button" @click="showAddPurokBar = false" class="py-2 px-2.5 rounded-lg bg-white border border-slate-200 text-slate-600 font-semibold text-xs">Cancel</button>
                        </div>
                    </form>
                </div>

                <!-- Day Filter Pills (Mon–Sat Split) -->
                <div class="flex flex-wrap items-center gap-1.5">
                    <button @click="purokDayFilter = 'ALL'"
                            :class="purokDayFilter === 'ALL' ? 'bg-slate-900 text-white' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50'"
                            class="px-3 py-1.5 rounded-lg text-xs font-bold transition">
                        All Days (<span x-text="purokList.length"></span>)
                    </button>
                    <template x-for="d in weekDays" :key="d">
                        <button @click="purokDayFilter = d"
                                :class="purokDayFilter === d ? 'bg-emerald-600 text-white' : (d === todayDay ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50')"
                                class="px-3 py-1.5 rounded-lg text-xs font-bold transition flex items-center gap-1">
                            <span x-text="d.slice(0,3)"></span>
                            <span x-show="d === todayDay" class="text-[9px] uppercase opacity-80">(Today)</span>
                            <span class="opacity-75" x-text="'(' + purokList.filter(p => p.collection_day === d).length + ')'"></span>
                        </button>
                    </template>
                </div>

                <!-- Table of Puroks -->
                <div class="bg-white rounded-xl border border-slate-200/90 shadow-2xs overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-slate-50/80 border-b border-slate-200 text-slate-500 font-semibold uppercase text-[10px] tracking-wider">
                                <tr>
                                    <th class="py-3 px-4">Purok / Sitio</th>
                                    <th class="py-3 px-3">Scheduled Day</th>
                                    <th class="py-3 px-3">Biodegradable</th>
                                    <th class="py-3 px-3">Recyclables</th>
                                    <th class="py-3 px-3">Status</th>
                                    <th class="py-3 px-3">Time</th>
                                    <th class="py-3 px-4 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <template x-for="purok in filteredPurokList" :key="purok.id">
                                    <tr class="hover:bg-slate-50/80 transition-colors">
                                        <!-- Purok Name -->
                                        <td class="py-3 px-4">
                                            <div class="font-bold text-slate-900" x-text="purok.name">Purok 1</div>
                                            <div class="text-[10px] text-slate-400" x-text="purok.time_window || '06:00 AM – 10:00 AM'"></div>
                                        </td>

                                        <!-- Editable Collection Day -->
                                        <td class="py-3 px-3">
                                            <select x-model="purok.collection_day" @change="updatePurokDay(purok)"
                                                    class="text-[11px] font-bold rounded-lg border px-2 py-1 focus:outline-none focus:border-emerald-500"
                                                    :class="purok.collection_day === todayDay ? 'bg-emerald-50 border-emerald-300 text-emerald-800' : 'bg-slate-50 border-slate-200 text-slate-700'">
                                                <template x-for="d in weekDays" :key="d">
                                                    <option :value="d" x-text="d"></option>
                                                </template>
                                            </select>
                                        </td>

                                        <!-- Biodegradable Checkbox -->
                                        <td class="py-3 px-3">
                                            <label class="inline-flex items-center gap-1.5 cursor-pointer">
                                                <input type="checkbox" x-model="purok.biodegradable" @change="recalcPurokCompliance(purok)" 
                                                       class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                                                <span class="text-[11px]" :class="purok.biodegradable ? 'text-emerald-700 font-semibold' : 'text-slate-400'">Cleared</span>
                                            </label>
                                        </td>

                                        <!-- Recyclables Checkbox -->
                                        <td class="py-3 px-3">
                                            <label class="inline-flex items-center gap-1.5 cursor-pointer">
                                                <input type="checkbox" x-model="purok.recyclable" @change="recalcPurokCompliance(purok)" 
                                                       class="rounded border-slate-300 text-amber-600 focus:ring-amber-500">
                                                <span class="text-[11px]" :class="purok.recyclable ? 'text-amber-700 font-semibold' : 'text-slate-400'">In MRF</span>
                                            </label>
                                        </td>

                                        <!-- Status Today -->
                                        <td class="py-3 px-3">
                                            <span x-show="purok.collected" class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                <i data-lucide="check" class="w-3 h-3"></i> Collected
                                            </span>
                                            <span x-show="!purok.collected" class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                                <i data-lucide="clock" class="w-3 h-3"></i> Pending
                                            </span>
                                        </td>

                                        <!-- Collection Time -->
                                        <td class="py-3 px-3 text-slate-500 font-mono text-[11px]" x-text="purok.collectedTime || '—'">
                                        </td>

                                        <!-- Actions -->
                                        <td class="py-3 px-4 text-right space-x-1 whitespace-nowrap">
                                            <button @click="togglePurokCollected(purok)" 
                                                    class="px-2.5 py-1 rounded-md text-xs font-semibold transition"
                                                    :class="purok.collected ? 'bg-slate-100 text-slate-600 hover:bg-slate-200' : 'bg-emerald-600 hover:bg-emerald-700 text-white'">
                                                <span x-text="purok.collected ? 'Undo' : 'Mark Done'"></span>
                                            </button>
                                            <button @click="deletePurokItem(purok)" title="Remove Purok"
                                                    class="px-2 py-1 rounded-md text-xs font-semibold text-rose-600 hover:bg-rose-50 transition">
                                                &times;
                                            </button>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>

            </section>

            <!-- ==================================================== -->
            <!-- TAB 3: BARANGAY MRF & STORAGE FACILITY               -->
            <!-- ==================================================== -->
            <section x-show="activeTab === 'mrf'" class="panel-morph-enter space-y-4">
                
                <div class="bg-white rounded-xl border border-slate-200/90 p-4 shadow-2xs flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <h2 class="text-sm font-bold text-slate-900" x-text="'Materials Recovery Facility (MRF) — Barangay ' + currentBarangay.name"></h2>
                        <p class="text-xs text-slate-500 mt-0.5">Section 32 of RA 9003: Barangay is mandated to operate an MRF for sorting, segregation, and composting.</p>
                    </div>
                    <button @click="openRequestDispatchModal = true" class="px-3 py-1.5 rounded-lg text-xs font-bold text-white bg-sky-600 hover:bg-sky-700 shadow-xs transition flex items-center gap-1.5">
                        <i data-lucide="truck" class="w-3.5 h-3.5"></i>
                        <span>Request Residual Waste Hauling</span>
                    </button>
                </div>

                <!-- 3 MRF Bays: Compost Pit, Recyclables, Residual Holding -->
                <div data-morph="stagger" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    
                    <!-- Bay 1: Compost Pit -->
                    <div class="morph-card bg-white rounded-xl border border-slate-200/90 p-5 shadow-2xs space-y-4 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between">
                                <span class="text-2xl">🌱</span>
                                <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 border border-emerald-200">Composting Bay</span>
                            </div>
                            <h3 class="font-heading font-bold text-sm text-slate-900 mt-2">Organic & Compost Pits</h3>
                            <p class="text-xs text-slate-500 mt-1">Kitchen scraps, market peelings, yard trimmings for organic fertilizer.</p>
                            
                            <div class="mt-4 space-y-2">
                                <div class="flex items-center justify-between text-xs">
                                    <span class="text-slate-500">Compost Bin Level:</span>
                                    <span class="font-bold text-emerald-700">62% Fill</span>
                                </div>
                                <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                                    <div class="bg-emerald-600 h-2 rounded-full" style="width: 62%"></div>
                                </div>
                                <div class="text-[11px] text-slate-500 flex justify-between pt-1">
                                    <span>Batch in Curing: <strong>1.4 Tons</strong></span>
                                    <span>Ready in: <strong>12 days</strong></span>
                                </div>
                            </div>
                        </div>

                        <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-[11px]">
                            <span class="text-slate-500">Distribution:</span>
                            <span class="font-semibold text-slate-700">Distributed to Local Farmers</span>
                        </div>
                    </div>

                    <!-- Bay 2: Recyclables Sorting Bay -->
                    <div class="bg-white rounded-xl border border-slate-200/90 p-5 shadow-2xs space-y-4 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between">
                                <span class="text-2xl">📦</span>
                                <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-amber-50 text-amber-700 border border-amber-200">Recyclables Bay</span>
                            </div>
                            <h3 class="font-heading font-bold text-sm text-slate-900 mt-2">Segregated Recyclables</h3>
                            <p class="text-xs text-slate-500 mt-1">Clean plastic bottles, cartons, tin cans, and scrap metals stored for buyback.</p>
                            
                            <div class="mt-4 space-y-2">
                                <div class="flex items-center justify-between text-xs">
                                    <span class="text-slate-500">Current Storage:</span>
                                    <span class="font-bold text-amber-700">480 kg</span>
                                </div>
                                <div class="grid grid-cols-2 gap-2 text-[11px] bg-slate-50 p-2.5 rounded-lg border border-slate-100">
                                    <div>PET Plastics: <strong>190 kg</strong></div>
                                    <div>Cardboard: <strong>160 kg</strong></div>
                                    <div>Scrap Metal: <strong>85 kg</strong></div>
                                    <div>Glassware: <strong>45 kg</strong></div>
                                </div>
                            </div>
                        </div>

                        <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-[11px]">
                            <span class="text-slate-500">Estimated Value:</span>
                            <span class="font-bold text-slate-900">₱ 4,320.00 (LGU Fund)</span>
                        </div>
                    </div>

                    <!-- Bay 3: Residual Waste Holding -->
                    <div class="bg-white rounded-xl border border-slate-200/90 p-5 shadow-2xs space-y-4 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between">
                                <span class="text-2xl">🚛</span>
                                <span class="text-[10px] font-bold px-2 py-0.5 rounded" 
                                      :class="currentBarangay.mrf_cap > 75 ? 'bg-rose-50 text-rose-700 border border-rose-200' : 'bg-sky-50 text-sky-700 border border-sky-200'">
                                    <span x-text="currentBarangay.mrf_cap > 75 ? 'Action Required' : 'City Hauling Bay'"></span>
                                </span>
                            </div>
                            <h3 class="font-heading font-bold text-sm text-slate-900 mt-2">Residual Holding Bay</h3>
                            <p class="text-xs text-slate-500 mt-1">Non-recyclable wrappers, sanitary waste for final disposal at Lurugan Landfill.</p>
                            
                            <div class="mt-4 space-y-2">
                                <div class="flex items-center justify-between text-xs">
                                    <span class="text-slate-500">Holding Bay Fill:</span>
                                    <span class="font-bold" :class="currentBarangay.mrf_cap > 75 ? 'text-rose-600' : 'text-slate-900'" x-text="currentBarangay.mrf_cap + '%'"></span>
                                </div>
                                <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                                    <div class="h-2 rounded-full transition-all" 
                                         :class="currentBarangay.mrf_cap > 75 ? 'bg-rose-500' : 'bg-sky-600'" 
                                         :style="'width: ' + currentBarangay.mrf_cap + '%'"></div>
                                </div>
                                <div class="text-[11px] text-slate-500 flex justify-between pt-1">
                                    <span>Max Volume: <strong>4.0 Tons</strong></span>
                                    <span>Status: <strong x-text="currentBarangay.mrf_cap > 75 ? 'Near Full' : 'Manageable'"></strong></span>
                                </div>
                            </div>
                        </div>

                        <div class="pt-3 border-t border-slate-100">
                            <button @click="openRequestDispatchModal = true" class="w-full py-1.5 text-center rounded-lg text-xs font-bold bg-sky-600 hover:bg-sky-700 text-white shadow-xs transition">
                                Request Compactor Hauling &rarr;
                            </button>
                        </div>
                    </div>

                </div>

                <!-- Recent Dispatch Requests History -->
                <div class="bg-white rounded-xl border border-slate-200/90 p-4 shadow-2xs space-y-3">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                        <h3 class="text-xs font-bold text-slate-900">Recent Hauling Requests to CENRO Command Center</h3>
                        <span class="text-[10px] text-slate-400">Synced with City Dispatch</span>
                    </div>

                    <template x-if="dispatchRequests.length === 0">
                        <div class="text-center py-6 text-slate-400 text-xs">
                            No pending hauling requests. Storage is within normal parameters.
                        </div>
                    </template>

                    <div class="space-y-2" x-show="dispatchRequests.length > 0">
                        <template x-for="req in dispatchRequests" :key="req.id">
                            <div class="flex items-center justify-between p-3 rounded-lg border border-slate-100 hover:bg-slate-50/80 transition text-xs">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-sky-50 text-sky-700 flex items-center justify-center font-bold">
                                        <i data-lucide="truck" class="w-4 h-4"></i>
                                    </div>
                                    <div>
                                        <div class="font-bold text-slate-900" x-text="req.wasteType + ' Collection (' + req.estTons + ' tons)'"></div>
                                        <div class="text-[11px] text-slate-500" x-text="'Requested by ' + req.requestedBy + ' &bull; ' + req.date"></div>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold" 
                                          :class="req.status === 'Dispatched' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-700 border border-amber-200'" 
                                          x-text="req.status"></span>
                                    <span class="text-[11px] font-mono text-slate-400" x-text="req.assignedUnit || 'Queued'"></span>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

            </section>

            <!-- ==================================================== -->
            <!-- TAB 4: CITIZEN COMPLAINTS QUEUE                      -->
            <!-- ==================================================== -->
            <section x-show="activeTab === 'complaints'" class="panel-morph-enter space-y-4">
                
                <div class="bg-white rounded-xl border border-slate-200/90 p-4 shadow-2xs flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <h2 class="text-sm font-bold text-slate-900" x-text="'Citizen Waste Reports — Barangay ' + currentBarangay.name"></h2>
                        <p class="text-xs text-slate-500 mt-0.5">Direct reports submitted by residents via the CleanTrack Public Portal.</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-xs text-slate-500">Filter:</span>
                        <button @click="complaintFilter = 'all'" :class="complaintFilter === 'all' ? 'bg-slate-800 text-white' : 'bg-slate-100 text-slate-600'" class="px-2.5 py-1 rounded-md text-xs font-semibold">All</button>
                        <button @click="complaintFilter = 'Pending'" :class="complaintFilter === 'Pending' ? 'bg-amber-600 text-white' : 'bg-slate-100 text-slate-600'" class="px-2.5 py-1 rounded-md text-xs font-semibold">Pending</button>
                        <button @click="complaintFilter = 'Resolved'" :class="complaintFilter === 'Resolved' ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-600'" class="px-2.5 py-1 rounded-md text-xs font-semibold">Resolved</button>
                    </div>
                </div>

                <!-- Empty State -->
                <div x-show="filteredComplaints.length === 0" class="bg-white rounded-xl border border-slate-200/90 p-8 text-center space-y-2">
                    <div class="w-10 h-10 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center mx-auto">
                        <i data-lucide="check-circle" class="w-5 h-5"></i>
                    </div>
                    <h3 class="text-xs font-bold text-slate-800">No Citizen Reports for this Barangay</h3>
                    <p class="text-xs text-slate-500 max-w-sm mx-auto">All reports have been resolved or no new incidents have been filed in Barangay <span x-text="currentBarangay.name"></span>.</p>
                </div>

                <!-- List of Complaints -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4" x-show="filteredComplaints.length > 0">
                    <template x-for="item in filteredComplaints" :key="item.id || item.ticket">
                        <div class="morph-card bg-white rounded-xl border border-slate-200/90 p-4 shadow-2xs space-y-3 flex flex-col justify-between">
                            
                            <div>
                                <!-- Header: Ticket & Status -->
                                <div class="flex items-center justify-between text-xs">
                                    <span class="font-mono font-bold text-slate-700" x-text="item.ticket || item.id"></span>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold"
                                          :class="{
                                              'bg-amber-50 text-amber-800 border border-amber-200': item.status === 'Pending',
                                              'bg-sky-50 text-sky-800 border border-sky-200': item.status === 'Action Taken' || item.status === 'Investigating',
                                              'bg-emerald-50 text-emerald-800 border border-emerald-200': item.status === 'Resolved'
                                          }"
                                          x-text="item.status"></span>
                                </div>

                                <!-- Title & Location -->
                                <div class="mt-2">
                                    <h4 class="font-bold text-slate-900 text-xs" x-text="item.type">Uncollected Waste</h4>
                                    <p class="text-xs text-slate-600 font-medium mt-0.5">
                                        <i data-lucide="map-pin" class="w-3 h-3 inline text-slate-400"></i>
                                        <span x-text="(item.purok ? item.purok + ', ' : '') + 'Brgy. ' + item.barangay"></span>
                                    </p>
                                    <p class="text-xs text-slate-500 mt-1 italic bg-slate-50 p-2 rounded-lg border border-slate-100" x-text="item.details || 'No additional details provided.'"></p>
                                </div>

                                <!-- Photo Proof if available (Click to zoom in Lightbox) -->
                                <template x-if="item.photoPreview">
                                    <div class="mt-2 relative group cursor-pointer" @click="inspectedPhoto = item">
                                        <img :src="item.photoPreview" alt="Report Proof" class="w-full h-32 object-cover rounded-lg border border-slate-200 group-hover:opacity-90 transition">
                                        <span class="absolute bottom-2 right-2 px-2 py-0.5 rounded-md bg-slate-900/75 text-white text-[10px] font-semibold backdrop-blur-xs">Inspect Photo</span>
                                    </div>
                                </template>

                                <!-- Citizen Contact -->
                                <div class="mt-2 pt-2 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-500">
                                    <span>Reporter: <strong class="text-slate-700" x-text="item.name || 'Anonymous Citizen'"></strong></span>
                                    <span class="font-mono" x-text="item.phone || 'No phone'"></span>
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="mt-3 pt-3 border-t border-slate-100 flex items-center gap-2">
                                <button @click="updateComplaintStatus(item, 'Investigating')" 
                                        x-show="item.status === 'Pending'" 
                                        class="flex-1 py-1.5 rounded-lg text-xs font-semibold bg-sky-50 hover:bg-sky-100 text-sky-700 border border-sky-200 transition">
                                    Deploy Eco-Aide
                                </button>
                                <button @click="updateComplaintStatus(item, 'Resolved')" 
                                        x-show="item.status !== 'Resolved'" 
                                        class="flex-1 py-1.5 rounded-lg text-xs font-bold bg-emerald-600 hover:bg-emerald-700 text-white shadow-xs transition">
                                    Mark Resolved
                                </button>
                                <button @click="escalateToCenro(item)" 
                                        class="px-2.5 py-1.5 rounded-lg text-xs font-semibold text-rose-700 hover:bg-rose-50 border border-rose-200 transition" 
                                        title="Escalate to CENRO Enforcement">
                                    Escalate
                                </button>
                            </div>

                        </div>
                    </template>
                </div>

            </section>

            <!-- ==================================================== -->
            <!-- TAB 5: BARANGAY ECO-AIDES & WASTE CREW DIRECTORY    -->
            <!-- ==================================================== -->
            <section x-show="activeTab === 'team'" class="panel-morph-enter space-y-4">
                
                <div class="bg-white rounded-xl border border-slate-200/90 p-4 shadow-2xs flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <h2 class="text-sm font-bold text-slate-900" x-text="'Barangay Solid Waste Committee & Eco-Aides — ' + currentBarangay.name"></h2>
                        <p class="text-xs text-slate-500 mt-0.5">Roster of Barangay Tanods, pushcart collectors, and MRF caretakers.</p>
                    </div>
                </div>

                <!-- Team Cards Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <template x-for="aide in ecoAidesList" :key="aide.id">
                        <div class="morph-card bg-white rounded-xl border border-slate-200/90 p-4 shadow-2xs space-y-3 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between">
                                    <span class="w-8 h-8 rounded-full bg-slate-100 flex items-center justify-center font-bold text-xs text-slate-700" x-text="aide.initials"></span>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold" 
                                          :class="aide.onDuty ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-500'" 
                                          x-text="aide.onDuty ? 'On Duty' : 'Off Duty'"></span>
                                </div>

                                <div class="mt-2">
                                    <h3 class="font-bold text-slate-900 text-xs" x-text="aide.name"></h3>
                                    <p class="text-[11px] text-slate-500" x-text="aide.role"></p>
                                    <p class="text-xs text-slate-700 mt-1 font-medium" x-text="'Area: ' + aide.area"></p>
                                    <p class="text-[11px] text-slate-400 font-mono mt-0.5" x-text="aide.contact"></p>
                                </div>
                            </div>

                            <div class="pt-2 border-t border-slate-100 flex items-center justify-between">
                                <span class="text-[11px] text-slate-500" x-text="aide.trikeId ? 'Trike: ' + aide.trikeId : 'MRF Caretaker'"></span>
                                <button @click="toggleAideDuty(aide)" class="text-[11px] font-semibold text-sky-600 hover:underline">
                                    <span x-text="aide.onDuty ? 'Set Off' : 'Set Active'"></span>
                                </button>
                            </div>
                        </div>
                    </template>
                </div>

            </section>

        </main>

    </div>

</div>

<!-- ============================================================ -->
<!-- MODALS                                                       -->
<!-- ============================================================ -->

<!-- MODAL 1: REQUEST COMPACTOR DISPATCH -->
<div x-show="openRequestDispatchModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-xs" x-cloak>
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl border border-slate-200 space-y-4" @click.away="openRequestDispatchModal = false">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-sky-100 text-sky-700 flex items-center justify-center font-bold">
                    <i data-lucide="truck" class="w-4 h-4"></i>
                </div>
                <div>
                    <h3 class="font-heading font-bold text-sm text-slate-900">Request CENRO Compactor Hauler</h3>
                    <p class="text-[11px] text-slate-500" x-text="'Barangay ' + currentBarangay.name + ' MRF'"></p>
                </div>
            </div>
            <button @click="openRequestDispatchModal = false" class="text-slate-400 hover:text-slate-600">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <form @submit.prevent="submitDispatchHaulingRequest()" class="space-y-3 text-xs">
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Waste Stream Type</label>
                <select x-model="dispatchForm.wasteType" class="w-full bg-slate-50 border border-slate-200 rounded-lg p-2 font-medium focus:ring-1 focus:ring-sky-500">
                    <option value="Residual Waste (City Landfill)">Residual Waste (For Lurugan Sanitary Landfill)</option>
                    <option value="Special / Bulky Waste">Special / Bulky Waste (Old furniture, e-waste)</option>
                    <option value="Overfilled Recyclables">Bulk Recyclables (Baled plastic/carton transport)</option>
                </select>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Estimated Load (Tons)</label>
                    <input type="number" step="0.1" min="0.5" max="10" x-model="dispatchForm.estTons" class="w-full bg-slate-50 border border-slate-200 rounded-lg p-2 font-medium">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Urgency Level</label>
                    <select x-model="dispatchForm.urgency" class="w-full bg-slate-50 border border-slate-200 rounded-lg p-2 font-medium">
                        <option value="Normal">Normal (Next Routine Cycle)</option>
                        <option value="High (MRF >80% Full)">High (MRF >80% Full)</option>
                        <option value="Critical">Critical (Overfill Risk)</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block font-semibold text-slate-700 mb-1">Pickup Location Details</label>
                <input type="text" x-model="dispatchForm.pickupLocation" class="w-full bg-slate-50 border border-slate-200 rounded-lg p-2 font-medium">
            </div>

            <div>
                <label class="block font-semibold text-slate-700 mb-1">Barangay Official in Charge</label>
                <input type="text" x-model="dispatchForm.requestedBy" class="w-full bg-slate-50 border border-slate-200 rounded-lg p-2 font-medium">
            </div>

            <div class="pt-2 flex items-center justify-end gap-2 border-t border-slate-100">
                <button type="button" @click="openRequestDispatchModal = false" class="px-4 py-2 rounded-lg text-slate-600 hover:bg-slate-100 font-semibold transition">
                    Cancel
                </button>
                <button type="submit" class="px-4 py-2 rounded-lg bg-sky-600 hover:bg-sky-700 text-white font-bold transition shadow-xs">
                    Send Request to CENRO
                </button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL 2: LOG SEGREGATION VIOLATION -->
<div x-show="openViolationModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-xs" x-cloak>
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl border border-slate-200 space-y-4" @click.away="openViolationModal = false">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-rose-100 text-rose-700 flex items-center justify-center font-bold">
                    <i data-lucide="alert-triangle" class="w-4 h-4"></i>
                </div>
                <div>
                    <h3 class="font-heading font-bold text-sm text-slate-900">Record RA 9003 Violation</h3>
                    <p class="text-[11px] text-slate-500">Notice of Non-Segregation / Illegal Dumping</p>
                </div>
            </div>
            <button @click="openViolationModal = false" class="text-slate-400 hover:text-slate-600">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <form @submit.prevent="submitViolationNotice()" class="space-y-3 text-xs">
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Purok</label>
                <select x-model="violationForm.purok" class="w-full bg-slate-50 border border-slate-200 rounded-lg p-2 font-medium">
                    <template x-for="p in purokList" :key="p.id">
                        <option :value="p.name" x-text="p.name"></option>
                    </template>
                </select>
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Household / Business Location</label>
                <input type="text" x-model="violationForm.subject" class="w-full bg-slate-50 border border-slate-200 rounded-lg p-2 font-medium" placeholder="e.g. Near Purok 4 Chapel" required>
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Violation Details</label>
                <textarea rows="3" x-model="violationForm.description" class="w-full bg-slate-50 border border-slate-200 rounded-lg p-2 font-medium" placeholder="Unsegregated mixed plastics..." required></textarea>
            </div>

            <div class="pt-2 flex items-center justify-end gap-2 border-t border-slate-100">
                <button type="button" @click="openViolationModal = false" class="px-4 py-2 rounded-lg text-slate-600 hover:bg-slate-100 font-semibold transition">
                    Cancel
                </button>
                <button type="submit" class="px-4 py-2 rounded-lg bg-rose-600 hover:bg-rose-700 text-white font-bold transition shadow-xs">
                    Issue Citation
                </button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL 3: BSWMC AUDIT REPORT -->
<div x-show="openAuditModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-xs" x-cloak>
    <div class="bg-white rounded-2xl max-w-2xl w-full p-6 shadow-xl border border-slate-200 space-y-4 max-h-[90vh] overflow-y-auto custom-scrollbar" @click.away="openAuditModal = false">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-sky-100 text-sky-700 flex items-center justify-center font-bold">
                    <i data-lucide="file-text" class="w-4 h-4"></i>
                </div>
                <div>
                    <h3 class="font-heading font-bold text-sm text-slate-900">Barangay Solid Waste Audit Report</h3>
                    <p class="text-[11px] text-slate-500" x-text="'Official Compliance Document &bull; Barangay ' + currentBarangay.name"></p>
                </div>
            </div>
            <button @click="openAuditModal = false" class="text-slate-400 hover:text-slate-600">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <div class="p-4 bg-slate-50 rounded-xl border border-slate-200 text-xs space-y-3 font-mono">
            <div class="text-center font-bold text-slate-800">
                REPUBLIC OF THE PHILIPPINES &bull; CITY OF VALENCIA, BUKIDNON<br>
                BARANGAY SOLID WASTE MANAGEMENT COUNCIL (BSWMC)<br>
                <span class="text-sky-700" x-text="'BARANGAY ' + currentBarangay.name.toUpperCase()"></span>
            </div>
            <hr class="border-slate-200">
            <div class="grid grid-cols-2 gap-2 text-[11px]">
                <div>Date: <span x-text="new Date().toLocaleDateString()"></span></div>
                <div>Punong Barangay: <span x-text="currentBarangay.captain"></span></div>
                <div>Solid Waste Officer: <span x-text="currentBarangay.officer"></span></div>
                <div>Purok Count: <span x-text="purokList.length"></span> Puroks</div>
            </div>
            <hr class="border-slate-200">
            <div class="space-y-1 text-[11px]">
                <div class="font-bold text-slate-700">1. RA 9003 Compliance Status:</div>
                <div class="pl-3 text-slate-600">
                    &bull; Segregation at Source: <strong x-text="currentComplianceRate + '%'"></strong><br>
                    &bull; Mandatory MRF Status: <strong class="text-emerald-700">Operational</strong> (Capacity: <span x-text="currentBarangay.mrf_cap + '%'"></span>)<br>
                    &bull; Organic Compost Curing: <strong>1.4 Tons</strong> in progress
                </div>
            </div>
            <div class="space-y-1 text-[11px]">
                <div class="font-bold text-slate-700">2. Collection Summary:</div>
                <div class="pl-3 text-slate-600">
                    &bull; Puroks Completed Today: <strong x-text="puroksCompletedCount + ' / ' + purokList.length"></strong><br>
                    &bull; Assigned CENRO Hauler: <strong x-text="assignedTruck.name"></strong> (<span x-text="assignedTruck.driver"></span>)<br>
                    &bull; Citizen Complaints: <strong x-text="localComplaints.length + ' registered, ' + localComplaints.filter(c => c.status === 'Resolved').length + ' resolved'"></strong>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-2 border-t border-slate-100 pt-3 text-xs">
            <button @click="window.print()" class="px-4 py-2 rounded-lg bg-slate-900 hover:bg-slate-800 text-white font-bold transition flex items-center gap-1.5">
                <i data-lucide="printer" class="w-3.5 h-3.5"></i>
                <span>Print Formal Copy</span>
            </button>
        </div>
    </div>
</div>

<!-- MODAL 4B: DRIVER CONTACT & LIVE IN-APP RADIO ALERT -->
<div x-show="openCallDriverModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/45 backdrop-blur-xs" x-cloak>
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl border border-slate-200 space-y-4" @click.away="openCallDriverModal = false">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center border border-emerald-200/70">
                    <i data-lucide="phone-call" class="w-4 h-4"></i>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-slate-900" x-text="assignedTruck.driver"></h3>
                    <p class="text-[11px] text-slate-500" x-text="assignedTruck.name + ' • ' + assignedTruck.plate"></p>
                </div>
            </div>
            <button @click="openCallDriverModal = false" class="text-slate-400 hover:text-slate-600 p-1 rounded-lg">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <!-- Direct Phone Contact Bar (Works on both Mobile & PC) -->
        <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/80 flex items-center justify-between gap-3">
            <div>
                <div class="text-[10px] font-semibold uppercase text-slate-400">Driver Mobile Number</div>
                <div class="text-sm font-mono font-bold text-slate-900" x-text="assignedTruck.phone"></div>
            </div>
            <div class="flex items-center gap-1.5 shrink-0">
                <button type="button" @click="copyDriverPhone()" class="px-2.5 py-1.5 rounded-lg text-[11px] font-semibold border border-slate-200 bg-white hover:bg-slate-100 text-slate-700 transition">
                    Copy
                </button>
                <a :href="'tel:' + assignedTruck.phone" class="px-3 py-1.5 rounded-lg text-[11px] font-bold bg-emerald-600 hover:bg-emerald-700 text-white transition flex items-center gap-1">
                    <i data-lucide="phone" class="w-3 h-3"></i>
                    <span>Dial</span>
                </a>
            </div>
        </div>

        <!-- Live In-App Radio Alert (Instant Sync to Driver Console & CENRO Admin) -->
        <div class="space-y-2">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold text-slate-700">Send Live In-App Radio Alert</span>
                <span class="text-[10px] font-semibold text-emerald-600">Synced to Driver Console</span>
            </div>
            <div class="flex flex-wrap gap-1.5">
                <button type="button" @click="sendBarangayRadioAlert('MRF gate is open and waste sacks are ready for pickup.')"
                        class="px-2.5 py-1 rounded-lg text-[10px] font-semibold bg-sky-50 hover:bg-sky-100 text-sky-800 border border-sky-200/70 transition">
                    MRF Ready
                </button>
                <button type="button" @click="sendBarangayRadioAlert('Please confirm your ETA to our Barangay MRF.')"
                        class="px-2.5 py-1 rounded-lg text-[10px] font-semibold bg-slate-100 hover:bg-slate-200 text-slate-700 transition">
                    Request ETA
                </button>
                <button type="button" @click="sendBarangayRadioAlert('High waste volume along main road — assistance needed.')"
                        class="px-2.5 py-1 rounded-lg text-[10px] font-semibold bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200/70 transition">
                    High Volume
                </button>
            </div>
            <form @submit.prevent="sendBarangayRadioAlert(driverRadioInput)" class="flex gap-2 pt-1">
                <input type="text" x-model="driverRadioInput" placeholder="Type live radio message to driver..."
                       class="flex-1 px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs focus:outline-none focus:border-emerald-500">
                <button type="submit" class="px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shrink-0 transition">
                    Send
                </button>
            </form>
        </div>

        <!-- Recent Live Radio Replies -->
        <div x-show="driverRadioThread.length > 0" class="space-y-1.5 pt-2 border-t border-slate-100 max-h-36 overflow-y-auto custom-scrollbar">
            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Recent Channel Messages</div>
            <template x-for="m in driverRadioThread.slice(0, 4)" :key="m.id">
                <div class="p-2 rounded-lg text-[11px] border"
                     :class="m.sender_role === 'driver' ? 'bg-emerald-50/70 border-emerald-200/70 text-emerald-950' : 'bg-slate-50 border-slate-200/70 text-slate-700'">
                    <div class="flex items-center justify-between text-[10px] font-semibold mb-0.5 opacity-75">
                        <span x-text="m.sender"></span>
                        <span x-text="m.time"></span>
                    </div>
                    <div x-text="m.text"></div>
                </div>
            </template>
        </div>
    </div>
</div>

<!-- MODAL 4: CENRO HOTLINE & DISPATCH COMMUNICATOR -->
<div x-show="openHotlineModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-xs" x-cloak>
    <div class="bg-white rounded-2xl max-w-sm w-full p-6 shadow-xl border border-slate-200 space-y-4" @click.away="openHotlineModal = false">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold">
                    <i data-lucide="phone-call" class="w-4 h-4"></i>
                </div>
                <div>
                    <h3 class="font-heading font-bold text-sm text-slate-900">CENRO Dispatch Hotline</h3>
                    <p class="text-[11px] text-slate-500">Valencia City Hall 2-Way Link</p>
                </div>
            </div>
            <button @click="openHotlineModal = false" class="text-slate-400 hover:text-slate-600">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <div class="space-y-3 text-xs">
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-100 space-y-2">
                <div class="flex items-center justify-between">
                    <span class="text-slate-500">Direct Radio Channel:</span>
                    <span class="font-bold text-emerald-700 font-mono">148.650 MHz (Ch 4)</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-slate-500">CENRO Hotline:</span>
                    <a href="tel:09178822367" class="font-bold text-sky-700 font-mono hover:underline">0917-882-CENRO</a>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-slate-500">Weighbridge Landfill:</span>
                    <a href="tel:09178825263" class="font-bold text-sky-700 font-mono hover:underline">0917-882-LAND</a>
                </div>
            </div>

            <div class="p-3 rounded-xl bg-sky-50 text-sky-800 text-[11px] border border-sky-100">
                <strong>Notice:</strong> For impassable roads or bridge flooding in rural Puroks, notify Dispatch immediately to reroute compactor units.
            </div>
        </div>

        <div class="pt-2">
            <button @click="openHotlineModal = false" class="w-full py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold">
                Close
            </button>
        </div>
    </div>
</div>

<!-- MODAL 5: PHOTO LIGHTBOX VIEWER -->
<div x-show="inspectedPhoto" x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/75 backdrop-blur-xs" x-cloak @click.self="inspectedPhoto = null">
    <div class="bg-white rounded-2xl max-w-xl w-full overflow-hidden shadow-2xl border border-slate-200" x-show="inspectedPhoto">
        <div class="px-4 py-3 border-b border-slate-100 flex items-center justify-between text-xs">
            <div>
                <span class="font-mono font-bold text-slate-800" x-text="inspectedPhoto ? (inspectedPhoto.ticket || inspectedPhoto.id) : ''"></span>
                <span class="text-slate-400 mx-1">&bull;</span>
                <span class="text-slate-600 font-semibold" x-text="inspectedPhoto ? inspectedPhoto.type : ''"></span>
            </div>
            <button @click="inspectedPhoto = null" class="p-1 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <div class="bg-slate-900 flex items-center justify-center max-h-[65vh] overflow-hidden">
            <img :src="inspectedPhoto ? inspectedPhoto.photoPreview : ''" alt="Full Incident Photo" class="w-full h-full object-contain max-h-[65vh]">
        </div>
        <div class="p-3.5 text-xs text-slate-600 bg-slate-50 flex items-center justify-between">
            <span x-text="inspectedPhoto ? (inspectedPhoto.purok + ' • Brgy. ' + inspectedPhoto.barangay) : ''"></span>
            <span class="font-semibold text-slate-800" x-text="inspectedPhoto ? inspectedPhoto.status : ''"></span>
        </div>
    </div>
</div>

<!-- SLEEK TOAST NOTIFICATION -->
<div x-show="toastMessage" x-transition
     class="fixed bottom-5 right-5 z-50 max-w-sm px-4 py-2.5 rounded-xl bg-slate-900 text-white text-xs font-semibold shadow-xl border border-slate-700 flex items-center gap-2 no-print" x-cloak>
    <span class="w-2 h-2 rounded-full bg-emerald-400 shrink-0"></span>
    <span x-text="toastMessage"></span>
</div>

<!-- ============================================================ -->
<!-- ALPINE.JS ENGINE & DATA STORE                                -->
<!-- ============================================================ -->
<script>
function barangayPortal() {
    return {
        activeTab: 'radar',
        currentTime: '',
        selectedBarangayId: 'poblacion',
        currentBarangay: {},
        isSatellite: false,
        isRefreshingRadar: false,
        openRequestDispatchModal: false,
        openViolationModal: false,
        openAuditModal: false,
        openHotlineModal: false,
        openCallDriverModal: false,
        driverRadioInput: '',
        driverRadioThread: [],
        mobileSidebarOpen: false,
        inspectedPhoto: null,
        toastMessage: '',
        toastTimer: null,
        complaintFilter: 'all',
        radarMap: null,
        tileLayer: null,
        truckMarker: null,
        truckPulseCircle: null,
        barangayMarker: null,
        purokMarkers: [],
        hazardMarkers: [],
        routePolyline: null,
        radarInterval: null,
        isMapExpanded: false,
        showPurokPins: true,

        tabTitles: {
            'radar': 'Compactor Truck Arrival Radar',
            'purok': 'Purok Collection Checklist & RA 9003 Compliance',
            'mrf': 'Materials Recovery Facility (MRF) Capacity',
            'complaints': 'Citizen Incident Reports & Complaints Queue',
            'team': 'Barangay Eco-Aides & Waste Crew Directory'
        },

        // Official 31 Barangays & DB Purok Schedules from server
        barangaysList: @json($barangays),
        allPurokSchedules: @json($purokSchedules ?? []),
        todayDay: @json($todayDay ?? 'Monday'),
        weekDays: ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'],
        purokDayFilter: 'ALL',
        showAddPurokBar: false,
        newPurokForm: {
            name: '',
            day: 'Monday',
            time_window: '06:00 AM – 10:00 AM'
        },

        // Default Assigned Compactor Truck for this Barangay
        assignedTruck: {
            id: 1,
            name: 'Compactor Unit 1',
            plate: 'SAB-4921',
            driver: 'Junnel O.',
            phone: '0917-882-4921',
            load: 65,
            eta: 14,
            currentRoad: 'Sayre Highway passing Purok 2',
            lat: 7.9010,
            lng: 125.0910
        },

        // Dynamic Puroks per selected Barangay
        purokList: [],

        // Local Citizen Complaints
        localComplaints: [],
        activeAdvisories: [],
        dismissedAdvisory: false,

        // Dispatch Requests
        dispatchRequests: [
            { id: 'DSP-01', wasteType: 'Residual Waste', estTons: 3.2, requestedBy: 'Kag. Elena Ramos', date: '2026-10-24', status: 'Dispatched', assignedUnit: 'Unit 1' }
        ],

        // Dispatch Form
        dispatchForm: {
            wasteType: 'Residual Waste (City Landfill)',
            estTons: 2.5,
            urgency: 'Normal',
            pickupLocation: 'Barangay MRF Compound',
            requestedBy: ''
        },

        // Violation Form
        violationForm: {
            purok: '',
            subject: '',
            description: ''
        },

        // Eco-Aides Directory
        ecoAidesList: [],

        initApp() {
            this.updateClock();
            setInterval(() => this.updateClock(), 1000);

            // Select initial barangay
            this.currentBarangay = this.barangaysList.find(b => b.id === this.selectedBarangayId) || this.barangaysList[0];
            this.dispatchForm.requestedBy = this.currentBarangay.officer;
            this.dispatchForm.pickupLocation = 'Barangay ' + this.currentBarangay.name + ' MRF Compound';
            this.syncAssignedTruck();

            this.generatePuroks();
            this.generateEcoAides();
            this.syncLocalComplaints();
            this.syncHaulingRequests();
            this.syncServerState();

            window.addEventListener('storage', (e) => {
                if (e.key === 'valencia_citizen_tickets') {
                    this.syncLocalComplaints();
                    this.plotComplaintHazardMarkers();
                }
                if (e.key === 'cleanTrack_dispatchRequests') {
                    this.syncHaulingRequests();
                }
                if (e.key === 'cleanTrack_driverTelemetry') {
                    this.syncLiveDriverPosition();
                }
            });
            setInterval(() => {
                this.syncServerState();
                this.syncLiveDriverPosition();
            }, 4000);

            // Initialize Map on next tick
            this.$nextTick(() => {
                this.initRadarMap();
                if (window.lucide) lucide.createIcons();
            });
        },

        syncAssignedTruck() {
            const b = this.currentBarangay || {};
            this.assignedTruck.name = b.truck_unit || 'Compactor-01';
            this.assignedTruck.plate = b.truck_plate || 'SAB-1024';
            this.assignedTruck.driver = b.driver || 'Edgar Montemayor';
            this.assignedTruck.phone = b.driver_phone || '0917-882-4001';
            this.assignedTruck.currentRoad = b.approach_road || ('Approaching Brgy. ' + (b.name || 'Poblacion'));
            this.assignedTruck.load = 45 + ((b.mrf_cap || 50) % 40);
            this.assignedTruck.eta = 11;
        },

        switchTab(tab) {
            this.activeTab = tab;
            this.mobileSidebarOpen = false;
            if (tab === 'radar') {
                this.$nextTick(() => {
                    if (this.radarMap) {
                        setTimeout(() => { this.radarMap.invalidateSize(); }, 150);
                    } else {
                        this.initRadarMap();
                    }
                });
            }
            this.$nextTick(() => {
                if (window.lucide) lucide.createIcons();
                if (window.refreshScrollMorph) window.refreshScrollMorph();
            });
        },

        updateClock() {
            const now = new Date();
            this.currentTime = now.toLocaleTimeString('en-US', { timeZone: 'Asia/Manila', hour12: true });
        },

        onBarangayChange() {
            this.currentBarangay = this.barangaysList.find(b => b.id === this.selectedBarangayId) || this.barangaysList[0];
            this.dispatchForm.requestedBy = this.currentBarangay.officer;
            this.dispatchForm.pickupLocation = 'Barangay ' + this.currentBarangay.name + ' MRF Compound';
            this.syncAssignedTruck();
            
            this.generatePuroks();
            this.generateEcoAides();
            this.syncLocalComplaints();
            this.syncHaulingRequests();
            this.syncServerState();
            this.updateMapPosition();

            this.$nextTick(() => {
                if (window.lucide) lucide.createIcons();
            });
        },

        get filteredPurokList() {
            if (this.purokDayFilter === 'ALL') return this.purokList;
            return this.purokList.filter(p => p.collection_day === this.purokDayFilter);
        },

        generatePuroks() {
            const dbRows = (this.allPurokSchedules || []).filter(p => p.barangay_slug === this.currentBarangay.id);
            if (dbRows.length > 0) {
                this.purokList = dbRows.map((p, idx) => ({
                    id: p.id,
                    dbId: p.id,
                    name: p.purok_name,
                    collection_day: p.collection_day,
                    time_window: p.time_window,
                    lat: p.lat,
                    lng: p.lng,
                    leader: 'Purok Leader',
                    biodegradable: !!p.collected,
                    recyclable: !!p.collected,
                    collected: !!p.collected,
                    compliance: p.collected ? 94 : (84 + (idx * 3 % 11)),
                    collectedTime: p.collected_at || null
                }));
                return;
            }

            const count = this.currentBarangay.puroks || 7;
            this.purokList = [];
            for (let i = 1; i <= count; i++) {
                this.purokList.push({
                    id: 'purok-' + i,
                    dbId: null,
                    name: 'Purok ' + i,
                    collection_day: this.weekDays[(i - 1) % 6],
                    time_window: '06:00 AM – 10:00 AM',
                    leader: 'Purok Leader',
                    biodegradable: false,
                    recyclable: false,
                    collected: false,
                    compliance: 88,
                    collectedTime: null
                });
            }
        },

        async addNewPurok() {
            const name = (this.newPurokForm.name || '').trim();
            if (!name) return;
            try {
                const res = await fetch('/api/puroks', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify({
                        barangay_slug: this.currentBarangay.id,
                        purok_name: name,
                        collection_day: this.newPurokForm.day,
                        time_window: this.newPurokForm.time_window || '06:00 AM – 10:00 AM'
                    })
                });
                if (res.ok) {
                    const data = await res.json();
                    if (data && data.purok) {
                        this.allPurokSchedules.push(data.purok);
                        this.generatePuroks();
                        this.currentBarangay.puroks = this.purokList.length;
                        if (this.radarMap) this.plotPurokMarkers(this.currentBarangay.lat || 7.9073, this.currentBarangay.lng || 125.0920);
                        this.showToast(`Added "${data.purok.purok_name}" (${data.purok.collection_day}) — live on Resident & Driver portals!`);
                    }
                }
            } catch (e) {}
            this.newPurokForm.name = '';
            this.showAddPurokBar = false;
        },

        updatePurokDay(purok) {
            if (!purok.dbId) return;
            fetch('/api/puroks/' + purok.dbId, {
                method: 'PATCH',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify({ collection_day: purok.collection_day })
            }).catch(() => {});
            const cached = this.allPurokSchedules.find(p => p.id === purok.dbId);
            if (cached) cached.collection_day = purok.collection_day;
            this.showToast(`${purok.name} moved to ${purok.collection_day} — synced live!`);
        },

        deletePurokItem(purok) {
            if (!purok.dbId) return;
            fetch('/api/puroks/' + purok.dbId, {
                method: 'DELETE',
                headers: { 'Accept': 'application/json' }
            }).catch(() => {});
            this.allPurokSchedules = this.allPurokSchedules.filter(p => p.id !== purok.dbId);
            this.generatePuroks();
            this.currentBarangay.puroks = this.purokList.length;
            this.showToast(`Removed ${purok.name} from schedule.`);
        },

        savePuroks() {
            try {
                localStorage.setItem('cleanTrack_puroks_' + this.currentBarangay.id, JSON.stringify(this.purokList));
            } catch (e) {}
        },

        generateEcoAides() {
            const storageKey = 'cleanTrack_aides_' + this.currentBarangay.id;
            try {
                const saved = JSON.parse(localStorage.getItem(storageKey) || 'null');
                if (Array.isArray(saved) && saved.length > 0) {
                    this.ecoAidesList = saved;
                    return;
                }
            } catch (e) {}

            this.ecoAidesList = [
                { id: 1, name: 'Danilo P. Mendoza', initials: 'DM', role: 'Lead Eco-Aide (Trike)', area: 'Purok 1 & 2', contact: '0917-882-3011', trikeId: 'ET-01', onDuty: true },
                { id: 2, name: 'Rodrigo S. Cruz', initials: 'RC', role: 'Eco-Aide Collector', area: 'Purok 3 & 4', contact: '0917-882-3012', trikeId: 'ET-02', onDuty: true },
                { id: 3, name: 'Benito M. Ramos', initials: 'BR', role: 'MRF Sorter & Operator', area: 'Barangay MRF Bay', contact: '0917-882-3013', trikeId: null, onDuty: true },
                { id: 4, name: 'Kag. Nestor Tan', initials: 'NT', role: 'Solid Waste Committee Chair', area: 'Whole Barangay', contact: this.currentBarangay.contact, trikeId: null, onDuty: true },
            ];
        },

        saveEcoAides() {
            try {
                localStorage.setItem('cleanTrack_aides_' + this.currentBarangay.id, JSON.stringify(this.ecoAidesList));
            } catch (e) {}
        },

        syncHaulingRequests() {
            try {
                const all = JSON.parse(localStorage.getItem('cleanTrack_dispatchRequests') || '[]');
                if (Array.isArray(all) && all.length > 0) {
                    const matched = all.filter(r => !r.barangay || r.barangay.toLowerCase() === this.currentBarangay.name.toLowerCase());
                    if (matched.length > 0) {
                        this.dispatchRequests = matched;
                        return;
                    }
                }
            } catch (e) {}
        },

        syncServerState() {
            fetch('/api/state', { headers: { 'Accept': 'application/json' } })
                .then(r => r.ok ? r.json() : null)
                .then(data => {
                    if (!data) return;

                    if (Array.isArray(data.advisories)) {
                        const prevId = this.activeAdvisories[0]?.id;
                        if (data.advisories[0]?.id && data.advisories[0].id !== prevId) {
                            this.dismissedAdvisory = false;
                        }
                        this.activeAdvisories = data.advisories;
                    }

                    // 1. Live Citizen Complaints for this Barangay from Database
                    if (Array.isArray(data.complaints)) {
                        const matched = data.complaints
                            .filter(c => c.barangay && c.barangay.toLowerCase() === (this.currentBarangay.name || '').toLowerCase())
                            .map(c => ({
                                id: c.code,
                                ticket: c.code,
                                type: c.type || 'Uncollected Garbage',
                                barangay: c.barangay,
                                purok: c.purok || c.address || '',
                                details: c.details || '',
                                name: c.reporter_name || 'Citizen Reporter',
                                phone: c.phone || 'No phone',
                                photoPreview: c.photo_url || null,
                                status: (c.status === 'Received (Under Review)' || !c.status) ? 'Pending' : c.status
                            }));
                        if (matched.length > 0) {
                            this.localComplaints = matched;
                            this.plotComplaintHazardMarkers();
                        }
                    }

                    // 2. Live Hauling Requests for this Barangay from Database
                    if (Array.isArray(data.haul_requests)) {
                        const matchedReqs = data.haul_requests
                            .filter(r => r.barangay && r.barangay.toLowerCase() === (this.currentBarangay.name || '').toLowerCase())
                            .map(r => ({
                                id: r.code,
                                wasteType: r.waste_type,
                                estTons: r.est_tons,
                                urgency: r.urgency,
                                requestedBy: r.requested_by,
                                location: r.pickup_location,
                                barangay: r.barangay,
                                date: r.time || 'Today',
                                status: r.status,
                                assignedUnit: r.assigned_unit
                            }));
                        if (matchedReqs.length > 0) {
                            this.dispatchRequests = matchedReqs;
                        }
                    }

                    // 3. Live Assigned Compactor GPS from Database
                    if (Array.isArray(data.trucks)) {
                        const srvTruck = data.trucks.find(t => (t.name || '').toLowerCase() === (this.assignedTruck.name || '').toLowerCase());
                        if (srvTruck && srvTruck.lat && srvTruck.lng) {
                            this.assignedTruck.lat = Number(srvTruck.lat);
                            this.assignedTruck.lng = Number(srvTruck.lng);
                            if (typeof srvTruck.fill_percent === 'number' && srvTruck.fill_percent > 0) {
                                this.assignedTruck.load = srvTruck.fill_percent;
                            }
                            if (this.truckMarker) {
                                this.truckMarker.setLatLng([this.assignedTruck.lat, this.assignedTruck.lng]);
                                this.truckMarker.setPopupContent(this.buildTruckPopupHtml());
                            }
                            if (this.truckPulseCircle) {
                                this.truckPulseCircle.setLatLng([this.assignedTruck.lat, this.assignedTruck.lng]);
                            }
                        }
                    }
                    // 4. Live Radio Messages for Assigned Compactor Unit
                    if (Array.isArray(data.radio_messages)) {
                        const unitName = (this.assignedTruck.name || '').toLowerCase();
                        this.driverRadioThread = data.radio_messages.filter(m => (m.truck_name || '').toLowerCase() === unitName);
                    }

                    // 5. Live Purok Collection Progress from Database (syncs Driver checkoffs!)
                    if (Array.isArray(data.purok_schedules) && data.purok_schedules.length > 0) {
                        this.allPurokSchedules = data.purok_schedules;
                        this.generatePuroks();
                    }
                })
                .catch(() => {});
        },

        syncLiveDriverPosition() {
            try {
                const rawTel = localStorage.getItem('cleanTrack_driverTelemetry');
                if (!rawTel) return;
                const tel = JSON.parse(rawTel);
                if (tel.unitName && tel.unitName.toLowerCase() === (this.assignedTruck.name || '').toLowerCase() && tel.lat && tel.lng) {
                    this.assignedTruck.lat = Number(tel.lat);
                    this.assignedTruck.lng = Number(tel.lng);
                    if (typeof tel.loadPercent === 'number') this.assignedTruck.load = tel.loadPercent;
                    if (this.truckMarker) {
                        this.truckMarker.setLatLng([this.assignedTruck.lat, this.assignedTruck.lng]);
                        this.truckMarker.setPopupContent(this.buildTruckPopupHtml());
                    }
                    if (this.truckPulseCircle) {
                        this.truckPulseCircle.setLatLng([this.assignedTruck.lat, this.assignedTruck.lng]);
                    }
                }
            } catch (e) {}
        },

        showToast(msg) {
            this.toastMessage = msg;
            if (this.toastTimer) clearTimeout(this.toastTimer);
            this.toastTimer = setTimeout(() => { this.toastMessage = ''; }, 3200);
        },

        get puroksCompletedCount() {
            return this.purokList.filter(p => p.collected).length;
        },

        get currentComplianceRate() {
            if (this.purokList.length === 0) return 90;
            const sum = this.purokList.reduce((acc, p) => acc + p.compliance, 0);
            return Math.round(sum / this.purokList.length);
        },

        syncLocalComplaints() {
            try {
                const stored = JSON.parse(localStorage.getItem('valencia_citizen_tickets') || '[]');
                const matched = stored
                    .filter(c => c.barangay && c.barangay.toLowerCase() === this.currentBarangay.name.toLowerCase())
                    .map(c => ({
                        id: c.id || c.code,
                        ticket: c.code || c.id,
                        type: c.type || c.title || 'Uncollected Garbage',
                        barangay: c.barangay,
                        purok: c.purok || c.address || '',
                        details: c.details || c.notes || '',
                        name: c.reporter || c.name || 'Citizen Reporter',
                        phone: c.phone || 'No phone',
                        photoPreview: c.photo || c.photoPreview || null,
                        status: (c.status === 'Received (Under Review)' || !c.status) ? 'Pending' : c.status
                    }));

                if (matched.length > 0) {
                    this.localComplaints = matched;
                } else {
                    this.localComplaints = [
                        { id: 'VAL-7821', ticket: 'VAL-7821', type: 'Uncollected Garbage', barangay: this.currentBarangay.name, purok: 'Purok 2', details: 'Household segregated sacks not yet picked up by Eco-Aide.', name: 'Maria C.', phone: '0917-555-1201', status: 'Pending' }
                    ];
                }
            } catch (e) {
                this.localComplaints = [];
            }
        },

        get filteredComplaints() {
            if (this.complaintFilter === 'all') return this.localComplaints;
            return this.localComplaints.filter(c => c.status === this.complaintFilter);
        },

        updateComplaintStatus(item, newStatus) {
            item.status = newStatus;
            try {
                const stored = JSON.parse(localStorage.getItem('valencia_citizen_tickets') || '[]');
                const found = stored.find(c => (c.code === item.ticket || c.id === item.id));
                if (found) {
                    found.status = newStatus;
                    found.action = `Updated by Brgy. ${this.currentBarangay.name} LGU (${newStatus})`;
                    localStorage.setItem('valencia_citizen_tickets', JSON.stringify(stored));
                }
            } catch (e) {}

            // Persist status update directly to Laravel DB
            fetch('/api/complaints/' + encodeURIComponent(item.ticket || item.id), {
                method: 'PATCH',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify({
                    status: newStatus,
                    action_note: `Updated by Brgy. ${this.currentBarangay.name} LGU (${newStatus})`
                })
            }).catch(() => {});

            this.showToast(`Ticket ${item.ticket || item.id} updated to: ${newStatus}`);
        },

        escalateToCenro(item) {
            this.updateComplaintStatus(item, 'Investigating');
            this.showToast(`Ticket ${item.ticket || item.id} escalated to Valencia CENRO Enforcement.`);
        },

        togglePurokCollected(purok) {
            purok.collected = !purok.collected;
            if (purok.collected) {
                purok.biodegradable = true;
                purok.recyclable = true;
                const now = new Date();
                purok.collectedTime = now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
            } else {
                purok.collectedTime = null;
            }
            if (purok.dbId) {
                fetch('/api/puroks/' + purok.dbId, {
                    method: 'PATCH',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify({
                        collected: !!purok.collected,
                        collected_at: purok.collectedTime
                    })
                }).catch(() => {});
            }
            this.savePuroks();
            if (this.radarMap) this.plotPurokMarkers(this.currentBarangay.lat || 7.9073, this.currentBarangay.lng || 125.0920);
        },

        markAllPuroksCollected() {
            const now = new Date();
            const timeStr = now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
            this.purokList.forEach(p => {
                p.collected = true;
                p.biodegradable = true;
                p.recyclable = true;
                p.collectedTime = timeStr;
            });
            this.savePuroks();
            if (this.radarMap) this.plotPurokMarkers(this.currentBarangay.lat || 7.9073, this.currentBarangay.lng || 125.0920);
            this.showToast(`All ${this.purokList.length} puroks marked collected!`);
        },

        recalcPurokCompliance(purok) {
            if (purok.biodegradable && purok.recyclable) {
                purok.compliance = Math.min(98, purok.compliance + 5);
            } else if (!purok.biodegradable && !purok.recyclable) {
                purok.compliance = Math.max(60, purok.compliance - 10);
            }
            this.savePuroks();
        },

        submitDispatchHaulingRequest() {
            const newReq = {
                id: 'DSP-' + Math.floor(1000 + Math.random() * 9000),
                wasteType: this.dispatchForm.wasteType,
                estTons: parseFloat(this.dispatchForm.estTons) || 2.5,
                urgency: this.dispatchForm.urgency,
                requestedBy: this.dispatchForm.requestedBy,
                location: this.dispatchForm.pickupLocation,
                barangay: this.currentBarangay.name,
                date: new Date().toISOString().split('T')[0],
                status: 'Pending',
                assignedUnit: this.assignedTruck.name || 'Compactor-01'
            };

            this.dispatchRequests.unshift(newReq);
            
            try {
                let existing = JSON.parse(localStorage.getItem('cleanTrack_dispatchRequests') || '[]');
                existing.unshift(newReq);
                localStorage.setItem('cleanTrack_dispatchRequests', JSON.stringify(existing));
            } catch(e) {}

            // Persist hauling request directly to Laravel DB (awaiting CENRO Admin approval & truck dispatch)
            fetch('/api/haul-requests', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify({
                    code: newReq.id,
                    barangay: newReq.barangay,
                    waste_type: newReq.wasteType,
                    est_tons: newReq.estTons,
                    urgency: newReq.urgency,
                    pickup_location: newReq.location,
                    requested_by: newReq.requestedBy,
                    assigned_unit: newReq.assignedUnit,
                    status: 'Pending'
                })
            }).catch(() => {});

            this.openRequestDispatchModal = false;
            this.showToast(`Hauling request (${newReq.id}) sent to CENRO for approval & truck dispatch.`);
            this.$nextTick(() => { if (window.lucide) lucide.createIcons(); });
        },

        submitViolationNotice() {
            const payload = {
                barangay: this.currentBarangay.name,
                purok: this.violationForm.purok || 'Purok 1',
                subject: this.violationForm.subject,
                description: this.violationForm.description
            };

            fetch('/api/violations', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify(payload)
            }).catch(() => {});

            try {
                const list = JSON.parse(localStorage.getItem('cleanTrack_violations') || '[]');
                list.unshift({
                    id: 'VIO-' + Date.now(),
                    ...payload,
                    date: new Date().toISOString().split('T')[0]
                });
                localStorage.setItem('cleanTrack_violations', JSON.stringify(list));
            } catch (e) {}
            this.showToast(`RA 9003 citation saved & synced to CENRO for ${this.violationForm.subject}.`);
            this.openViolationModal = false;
            this.violationForm.subject = '';
            this.violationForm.description = '';
        },

        toggleAideDuty(aide) {
            aide.onDuty = !aide.onDuty;
            this.saveEcoAides();
            this.showToast(`${aide.name} set to ${aide.onDuty ? 'On Duty' : 'Off Duty'}.`);
        },

        copyDriverPhone() {
            const num = this.assignedTruck.phone || '0917-882-4001';
            if (navigator.clipboard) {
                navigator.clipboard.writeText(num).catch(() => {});
            }
            this.showToast(`Copied ${this.assignedTruck.driver}'s number: ${num}`);
        },

        sendBarangayRadioAlert(text) {
            const msg = (text || '').trim();
            if (!msg) return;
            this.driverRadioInput = '';

            fetch('/api/radio', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify({
                    truck_code: (this.assignedTruck.name || 'compactor-01').toLowerCase(),
                    truck_name: this.assignedTruck.name || 'Compactor-01',
                    barangay: this.currentBarangay.name,
                    message: msg
                })
            })
            .then(r => r.ok ? r.json() : null)
            .then(data => {
                if (data && data.radio_message) {
                    this.driverRadioThread.unshift(data.radio_message);
                }
            })
            .catch(() => {});

            this.showToast(`📻 Radio alert sent live to ${this.assignedTruck.name} (${this.assignedTruck.driver})!`);
        },

        notifyTruckArrivalReady() {
            this.sendBarangayRadioAlert(`Brgy. ${this.currentBarangay.name} MRF is open and segregated sacks are ready for pickup!`);
        },

        buildBarangayPopupHtml(bLat, bLng) {
            return `
                <div style="font-family: inherit; font-size: 12px; color: #0f172a; min-width: 185px;">
                    <strong style="color: #0284c7; font-size: 13px;">Brgy. ${this.currentBarangay.name} Hall & MRF</strong><br>
                    <span style="font-size: 11px; color: #64748b;">Valencia City &bull; ${this.currentBarangay.cluster}</span><br>
                    <span style="font-size: 10px; color: #475569; font-family: monospace;">${Number(bLat).toFixed(4)}° N, ${Number(bLng).toFixed(4)}° E</span>
                    <div style="margin-top: 4px; padding-top: 4px; border-top: 1px solid #e2e8f0; font-size: 10px; color: #059669; font-weight: bold;">
                        MRF Storage: ${this.currentBarangay.mrf_cap}% Capacity
                    </div>
                </div>
            `;
        },

        buildTruckPopupHtml() {
            return `
                <div style="font-family: inherit; font-size: 12px; color: #0f172a; min-width: 180px;">
                    <strong style="color: #059669; font-size: 13px;">${this.assignedTruck.name}</strong><br>
                    <span style="font-size: 11px; color: #64748b;">Driver: ${this.assignedTruck.driver}</span><br>
                    <span style="font-size: 11px; color: #64748b;">Plate: ${this.assignedTruck.plate} &bull; Load: ${this.assignedTruck.load}%</span><br>
                    <span style="font-size: 10px; color: #475569;">Road: ${this.assignedTruck.currentRoad}</span>
                    <div style="margin-top: 4px; padding-top: 4px; border-top: 1px solid #e2e8f0; font-size: 10px; color: #0284c7; font-weight: bold;">
                        ETA to Brgy. ${this.currentBarangay.name}: ${this.assignedTruck.eta} mins
                    </div>
                </div>
            `;
        },

        // ====================================================
        // LEAFLET RADAR MAP ENGINE (OPTIMIZED & ROBUST)
        // ====================================================
        initRadarMap() {
            const mapContainer = document.getElementById('barangay-radar-map');
            if (!mapContainer) return;

            if (this.radarMap) {
                try {
                    this.radarMap.remove();
                } catch(e) {}
                this.radarMap = null;
            }

            const bLat = this.currentBarangay.lat || 7.9073;
            const bLng = this.currentBarangay.lng || 125.0920;

            this.radarMap = L.map('barangay-radar-map', {
                zoomControl: true,
                attributionControl: false
            }).setView([bLat, bLng], 15);

            // Layer 1: OpenStreetMap standard (universal, stable, zero CORS issues)
            this.tileLayer = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap | Valencia CleanTrack'
            }).addTo(this.radarMap);

            // Invalidate size on multiple micro-ticks to ensure tiles NEVER turn gray on layout render
            setTimeout(() => { if (this.radarMap) this.radarMap.invalidateSize(); }, 100);
            setTimeout(() => { if (this.radarMap) this.radarMap.invalidateSize(); }, 300);
            setTimeout(() => { if (this.radarMap) this.radarMap.invalidateSize(); }, 800);

            // 1. Plot Barangay Hall & MRF Marker
            const bIcon = L.divIcon({
                className: 'custom-div-icon',
                html: `<div style="background-color: #0284c7; width: 34px; height: 34px; border-radius: 10px; display: flex; align-items: center; justify-content: center; color: white; border: 2.5px solid white; box-shadow: 0 4px 10px rgba(0,0,0,0.3); font-weight: bold; font-size: 16px;">🏛️</div>`,
                iconSize: [34, 34],
                iconAnchor: [17, 17]
            });

            this.barangayMarker = L.marker([bLat, bLng], { icon: bIcon })
                .addTo(this.radarMap)
                .bindPopup(this.buildBarangayPopupHtml(bLat, bLng));

            // 2. Plot Dynamic Purok Waypoint Markers
            this.plotPurokMarkers(bLat, bLng);

            // 3. Plot Compactor Truck Marker & Pulse Circle (~600m approaching the barangay)
            const truckLat = bLat - 0.0045;
            const truckLng = bLng - 0.0040;
            this.assignedTruck.lat = truckLat;
            this.assignedTruck.lng = truckLng;

            const tIcon = L.divIcon({
                className: 'custom-div-icon',
                html: `<div style="background-color: #059669; width: 34px; height: 34px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; border: 2.5px solid white; box-shadow: 0 4px 10px rgba(0,0,0,0.3); font-size: 16px;">🚛</div>`,
                iconSize: [34, 34],
                iconAnchor: [17, 17]
            });

            this.truckMarker = L.marker([truckLat, truckLng], { icon: tIcon })
                .addTo(this.radarMap)
                .bindPopup(this.buildTruckPopupHtml());

            // Pulse radar circle
            this.truckPulseCircle = L.circle([truckLat, truckLng], {
                radius: 250,
                color: '#10b981',
                fillColor: '#10b981',
                fillOpacity: 0.12,
                weight: 1.5,
                dashArray: '4, 4'
            }).addTo(this.radarMap);

            // 4. Draw Collection Route Line
            this.drawRouteLine(truckLat, truckLng, bLat, bLng);

            // 5. Plot Citizen Hazard Reports (if any)
            this.plotComplaintHazardMarkers();

            // Start live radar movement
            this.startTruckRadarSimulation();
        },

        plotPurokMarkers(bLat, bLng) {
            // Clear previous
            if (this.purokMarkers && this.purokMarkers.length) {
                this.purokMarkers.forEach(m => {
                    try { this.radarMap.removeLayer(m); } catch(e) {}
                });
            }
            this.purokMarkers = [];

            if (!this.showPurokPins || !this.radarMap) return;

            const count = this.purokList.length;
            this.purokList.forEach((p, index) => {
                const angle = (index / count) * 2 * Math.PI;
                // Keep Purok pins tightly clustered within ~200m-380m of the true barangay center
                const dist = 0.0018 + (index % 3) * 0.0007;
                const pLat = bLat + Math.sin(angle) * dist;
                const pLng = bLng + Math.cos(angle) * dist * 1.15;
                p.lat = pLat;
                p.lng = pLng;

                const bgCol = p.collected ? '#10b981' : '#f59e0b';
                const pIcon = L.divIcon({
                    className: 'custom-purok-icon',
                    html: `<div style="background-color: ${bgCol}; color: white; width: 22px; height: 22px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 10px; font-weight: bold; border: 2px solid white; box-shadow: 0 2px 6px rgba(0,0,0,0.25);">${index + 1}</div>`,
                    iconSize: [22, 22],
                    iconAnchor: [11, 11]
                });

                const marker = L.marker([pLat, pLng], { icon: pIcon }).addTo(this.radarMap);
                marker.bindPopup(`
                    <div style="font-family: inherit; font-size: 12px; color: #0f172a; min-width: 160px;">
                        <strong style="font-size: 13px;">${p.name} — Brgy. ${this.currentBarangay.name}</strong><br>
                        <span style="font-size: 11px; color: #64748b;">Leader: ${p.leader}</span><br>
                        <span style="font-size: 11px; color: #64748b;">Compliance: <strong>${p.compliance}%</strong></span><br>
                        <div style="margin-top: 4px; padding-top: 4px; border-top: 1px solid #e2e8f0; font-size: 11px;">
                            Status: <strong style="color: ${p.collected ? '#16a34a' : '#d97706'};">${p.collected ? 'Collected (' + (p.collectedTime || 'Done') + ')' : 'In Progress'}</strong>
                        </div>
                    </div>
                `);
                this.purokMarkers.push(marker);
            });
        },

        drawRouteLine(truckLat, truckLng, bLat, bLng) {
            if (this.routePolyline && this.radarMap) {
                try { this.radarMap.removeLayer(this.routePolyline); } catch(e) {}
                this.routePolyline = null;
            }

            if (!this.radarMap) return;

            const waypoints = [[truckLat, truckLng]];
            if (this.purokList.length > 0) {
                this.purokList.slice(0, 3).forEach(p => {
                    if (p.lat && p.lng) waypoints.push([p.lat, p.lng]);
                });
            }
            waypoints.push([bLat, bLng]);

            this.routePolyline = L.polyline(waypoints, {
                color: '#059669',
                weight: 3,
                opacity: 0.75,
                dashArray: '6, 8'
            }).addTo(this.radarMap);
        },

        plotComplaintHazardMarkers() {
            if (this.hazardMarkers && this.hazardMarkers.length && this.radarMap) {
                this.hazardMarkers.forEach(m => {
                    try { this.radarMap.removeLayer(m); } catch(e) {}
                });
            }
            this.hazardMarkers = [];

            if (this.localComplaints.length === 0 || !this.radarMap) return;

            const bLat = this.currentBarangay.lat || 7.9073;
            const bLng = this.currentBarangay.lng || 125.0920;

            this.localComplaints.forEach((comp, idx) => {
                const cLat = bLat + (idx % 2 === 0 ? 0.0014 : -0.0012) + (idx * 0.0004);
                const cLng = bLng + (idx % 2 === 0 ? -0.0016 : 0.0015);

                const hIcon = L.divIcon({
                    className: 'custom-hazard-icon',
                    html: `<div style="background-color: #e11d48; color: white; width: 22px; height: 22px; border-radius: 6px; display: flex; align-items: center; justify-content: center; font-size: 11px; font-weight: bold; border: 2px solid white; box-shadow: 0 2px 6px rgba(0,0,0,0.3);">⚠️</div>`,
                    iconSize: [22, 22],
                    iconAnchor: [11, 11]
                });

                const marker = L.marker([cLat, cLng], { icon: hIcon }).addTo(this.radarMap);
                let photoHtml = comp.photoPreview ? `<img src="${comp.photoPreview}" style="width: 100%; height: 75px; object-fit: cover; border-radius: 6px; margin-top: 5px;" />` : '';
                marker.bindPopup(`
                    <div style="font-family: inherit; font-size: 12px; color: #0f172a; min-width: 170px;">
                        <strong style="color: #e11d48;">Report: ${comp.ticket || comp.id}</strong><br>
                        <span style="font-size: 11px; font-weight: 600;">${comp.type}</span><br>
                        <span style="font-size: 10px; color: #64748b;">${comp.purok || ''} &bull; Status: <strong>${comp.status}</strong></span><br>
                        <p style="font-size: 10px; margin-top: 3px; font-style: italic; color: #475569;">"${comp.details || ''}"</p>
                        ${photoHtml}
                    </div>
                `);
                this.hazardMarkers.push(marker);
            });
        },

        startTruckRadarSimulation() {
            if (this.radarInterval) clearInterval(this.radarInterval);

            this.radarInterval = setInterval(() => {
                if (!this.truckMarker || !this.currentBarangay.lat) return;

                const bLat = this.currentBarangay.lat;
                const bLng = this.currentBarangay.lng;

                let curLat = this.assignedTruck.lat;
                let curLng = this.assignedTruck.lng;

                const stepLat = (bLat - curLat) * 0.05;
                const stepLng = (bLng - curLng) * 0.05;

                curLat += stepLat;
                curLng += stepLng;

                this.assignedTruck.lat = curLat;
                this.assignedTruck.lng = curLng;

                if (Number(this.assignedTruck.eta) > 2) {
                    this.assignedTruck.eta = Math.max(2, Number(this.assignedTruck.eta) - 0.1).toFixed(1);
                }

                this.truckMarker.setLatLng([curLat, curLng]);
                this.truckMarker.setPopupContent(this.buildTruckPopupHtml());
                if (this.truckPulseCircle) {
                    this.truckPulseCircle.setLatLng([curLat, curLng]);
                }
            }, 2500);
        },

        updateMapPosition() {
            if (!this.radarMap || !this.currentBarangay.lat) return;
            const bLat = this.currentBarangay.lat;
            const bLng = this.currentBarangay.lng;

            this.radarMap.setView([bLat, bLng], this.isMapExpanded ? 15 : 15);

            if (this.barangayMarker) {
                this.barangayMarker.setLatLng([bLat, bLng]);
                this.barangayMarker.setPopupContent(this.buildBarangayPopupHtml(bLat, bLng));
            }

            const truckLat = bLat - 0.0045;
            const truckLng = bLng - 0.0040;
            this.assignedTruck.lat = truckLat;
            this.assignedTruck.lng = truckLng;

            if (this.truckMarker) {
                this.truckMarker.setLatLng([truckLat, truckLng]);
                this.truckMarker.setPopupContent(this.buildTruckPopupHtml());
            }
            if (this.truckPulseCircle) {
                this.truckPulseCircle.setLatLng([truckLat, truckLng]);
            }

            // Redraw Purok markers & route for this new barangay
            this.plotPurokMarkers(bLat, bLng);
            this.drawRouteLine(truckLat, truckLng, bLat, bLng);
            this.plotComplaintHazardMarkers();

            setTimeout(() => {
                if (this.radarMap) this.radarMap.invalidateSize();
            }, 150);
        },

        recenterRadarMap() {
            if (this.radarMap && this.currentBarangay.lat) {
                this.radarMap.setView([this.currentBarangay.lat, this.currentBarangay.lng], 15);
            }
        },

        toggleMapTile() {
            this.isSatellite = !this.isSatellite;
            if (this.tileLayer && this.radarMap) {
                this.radarMap.removeLayer(this.tileLayer);
            }
            if (this.isSatellite) {
                this.tileLayer = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                    maxZoom: 19,
                    attribution: '&copy; Esri World Imagery | Valencia CleanTrack'
                }).addTo(this.radarMap);
            } else {
                this.tileLayer = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; OpenStreetMap | Valencia CleanTrack'
                }).addTo(this.radarMap);
            }
            setTimeout(() => { if (this.radarMap) this.radarMap.invalidateSize(); }, 100);
        },

        toggleMapExpand() {
            this.isMapExpanded = !this.isMapExpanded;
            setTimeout(() => {
                if (this.radarMap) {
                    this.radarMap.invalidateSize();
                    if (this.currentBarangay.lat) {
                        this.radarMap.setView([this.currentBarangay.lat, this.currentBarangay.lng], 15);
                    }
                }
                if (window.lucide) lucide.createIcons();
            }, 250);
        },

        togglePurokOverlay() {
            this.showPurokPins = !this.showPurokPins;
            const bLat = this.currentBarangay.lat || 7.9073;
            const bLng = this.currentBarangay.lng || 125.0920;
            this.plotPurokMarkers(bLat, bLng);
        },

        triggerSimulatedPing() {
            this.isRefreshingRadar = true;
            setTimeout(() => {
                this.isRefreshingRadar = false;
                if (this.radarMap) this.radarMap.invalidateSize();
                this.showToast(`GPS Telemetry synced: ${this.assignedTruck.name} strong along ${this.assignedTruck.currentRoad}.`);
            }, 600);
        }
    }
}
</script>

</body>
</html>
