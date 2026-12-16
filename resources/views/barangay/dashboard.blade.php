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

        <!-- Compact Barangay Jurisdiction Summary -->
        <div class="px-5 py-3.5 border-b border-slate-100">
            <div class="flex items-center justify-between gap-2">
                <span class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">Jurisdiction</span>
                <span class="inline-flex items-center gap-1 text-[10px] font-semibold text-emerald-700">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                    <span>Active</span>
                </span>
            </div>
            <div class="font-heading font-bold text-sm text-slate-900 mt-0.5 truncate" x-text="'Barangay ' + currentBarangay.name"></div>
            <div class="text-[11px] text-slate-500 truncate mt-0.5" x-text="currentBarangay.captain"></div>
            <div class="text-[10px] text-slate-400 truncate" x-text="currentBarangay.cluster"></div>
        </div>

        <!-- Navigation Links (4 Clean Operational Tabs) -->
        <nav class="p-3 space-y-1 flex-1 custom-scrollbar overflow-y-auto text-xs">
            
            <!-- Nav 1: Live Truck Radar -->
            <button @click="switchTab('radar')" 
                    :class="activeTab === 'radar' ? 'bg-slate-100 text-slate-900 font-bold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50 font-medium'" 
                    class="w-full flex items-center justify-between py-2 px-3 rounded-xl transition-colors">
                <div class="flex items-center gap-2.5">
                    <i data-lucide="radar" class="w-4 h-4" :class="activeTab === 'radar' ? 'text-emerald-600' : 'text-slate-400'"></i>
                    <span>Live Truck Radar</span>
                </div>
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
            </button>

            <!-- Nav 2: Purok Schedule -->
            <button @click="switchTab('purok')" 
                    :class="activeTab === 'purok' ? 'bg-slate-100 text-slate-900 font-bold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50 font-medium'" 
                    class="w-full flex items-center justify-between py-2 px-3 rounded-xl transition-colors">
                <div class="flex items-center gap-2.5">
                    <i data-lucide="calendar-check" class="w-4 h-4" :class="activeTab === 'purok' ? 'text-emerald-600' : 'text-slate-400'"></i>
                    <span>Purok Schedule</span>
                </div>
                <span class="px-1.5 py-0.5 rounded-md bg-emerald-50 text-emerald-700 text-[10px] font-bold" x-text="todayScheduledPuroks.length"></span>
            </button>

            <!-- Nav 3: Reports & Notices -->
            <button @click="switchTab('complaints')" 
                    :class="activeTab === 'complaints' ? 'bg-slate-100 text-slate-900 font-bold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50 font-medium'" 
                    class="w-full flex items-center justify-between py-2 px-3 rounded-xl transition-colors">
                <div class="flex items-center gap-2.5">
                    <i data-lucide="inbox" class="w-4 h-4" :class="activeTab === 'complaints' ? 'text-emerald-600' : 'text-slate-400'"></i>
                    <span>Reports &amp; Notices</span>
                </div>
                <span x-show="openComplaintsCount > 0" class="px-1.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800" x-text="openComplaintsCount"></span>
            </button>

            <!-- Nav 4: Drivers & Crew -->
            <button @click="switchTab('team')" 
                    :class="activeTab === 'team' ? 'bg-slate-100 text-slate-900 font-bold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50 font-medium'" 
                    class="w-full flex items-center justify-between py-2 px-3 rounded-xl transition-colors">
                <div class="flex items-center gap-2.5">
                    <i data-lucide="users" class="w-4 h-4" :class="activeTab === 'team' ? 'text-emerald-600' : 'text-slate-400'"></i>
                    <span>Drivers &amp; Crew</span>
                </div>
                <span class="text-[10px] font-semibold text-slate-400" x-text="barangayDrivers.length + ecoAidesList.length"></span>
            </button>

        </nav>

        <!-- Sidebar Footer: Clean Utility Links -->
        <div class="p-3 border-t border-slate-100 space-y-1 text-xs">
            <button @click="openHotlineModal = true" class="w-full flex items-center gap-2 py-1.5 px-3 rounded-lg text-slate-600 hover:text-slate-900 hover:bg-slate-50 transition-colors">
                <i data-lucide="phone-call" class="w-3.5 h-3.5 text-emerald-600"></i>
                <span>CENRO Hotline</span>
            </button>
            <button @click="openPasswordModal = true" class="w-full flex items-center gap-2 py-1.5 px-3 rounded-lg text-slate-600 hover:text-slate-900 hover:bg-slate-50 transition-colors">
                <i data-lucide="key-round" class="w-3.5 h-3.5 text-slate-400"></i>
                <span>Change Password</span>
            </button>
            <button @click="openAuditModal = true" class="w-full flex items-center gap-2 py-1.5 px-3 rounded-lg text-slate-600 hover:text-slate-900 hover:bg-slate-50 transition-colors">
                <i data-lucide="printer" class="w-3.5 h-3.5 text-slate-400"></i>
                <span>Print Daily Log</span>
            </button>
            <a href="{{ route('landing') }}" class="w-full flex items-center gap-2 py-1.5 px-3 rounded-lg text-slate-500 hover:text-slate-900 hover:bg-slate-50 transition-colors">
                <i data-lucide="external-link" class="w-3.5 h-3.5 text-slate-400"></i>
                <span>Public Citizen Portal</span>
            </a>
            <div class="pt-2 px-3 flex items-center justify-between gap-2 text-[11px] text-slate-500 border-t border-slate-100 mt-1">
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
        
        @if(!empty($isAdminView))
        <div class="bg-slate-900 text-white px-6 py-2 flex flex-wrap items-center justify-between gap-2 text-xs no-print">
            <div class="flex items-center gap-2.5 flex-wrap">
                <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-white/10 hover:bg-white/20 text-white font-bold transition">
                    <span>&larr;</span>
                    <span>Back to CENRO Admin</span>
                </a>
                <span class="text-slate-400 hidden sm:inline">CENRO Drill-Down View:</span>
                <span class="font-bold text-emerald-400">Brgy. {{ $defaultBarangay['name'] ?? '' }} Dashboard</span>
            </div>
            <div class="flex items-center gap-2">
                <span class="text-[11px] text-slate-400 hidden md:inline">Switch Barangay:</span>
                <select onchange="if(this.value) window.location.href='/admin/barangay/' + this.value"
                        class="px-2.5 py-1 rounded-lg bg-slate-800 border border-slate-700 text-white text-xs font-semibold focus:outline-none focus:border-emerald-400">
                    @foreach(($allBarangayLinks ?? []) as $bLink)
                        <option value="{{ $bLink['slug'] }}" {{ ($bLink['slug'] === ($defaultBarangay['id'] ?? '')) ? 'selected' : '' }}>
                            Brgy. {{ $bLink['name'] }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
        @endif

        <!-- Top Minimal Header (~45px height) -->
        <header data-scroll-header class="bg-white border-b border-slate-200/90 px-6 py-3 flex items-center justify-between sticky top-0 z-20 shadow-2xs no-print">
            
            <!-- Left: Mobile Menu Button + Current Module Title & Active Barangay -->
            <div class="flex items-center gap-2.5 min-w-0">
                <button @click="mobileSidebarOpen = !mobileSidebarOpen" class="lg:hidden p-1.5 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50" title="Toggle Menu">
                    <i data-lucide="menu" class="w-4 h-4"></i>
                </button>
                <h2 class="text-sm font-bold text-slate-900 truncate" x-text="tabTitles[activeTab]">Live Truck Radar</h2>
                <span class="text-slate-300">|</span>
                <span class="text-xs text-slate-500 truncate">Brgy. <strong class="text-slate-700" x-text="currentBarangay.name"></strong></span>
            </div>

            <!-- Right: Clock & Calm Secondary Action -->
            <div class="flex items-center gap-3 shrink-0">
                <span class="hidden sm:inline font-mono text-xs text-slate-500" x-text="currentTime">--:--:--</span>
                <button @click="openRequestDispatchModal = true" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 transition">
                    <i data-lucide="truck" class="w-3.5 h-3.5 text-emerald-600"></i>
                    <span>Special Pickup</span>
                </button>
            </div>

        </header>

        <!-- LIVE CENRO ADVISORY BANNER -->
        <div x-show="activeAdvisories.length > 0 && !dismissedAdvisory" x-cloak x-transition
             class="mx-6 mt-4 max-w-[1440px] p-3 rounded-xl bg-amber-50 border border-amber-200/90 text-amber-950 flex items-center justify-between gap-3 no-print">
            <div class="flex items-start sm:items-center gap-2.5 min-w-0">
                <span class="px-2 py-0.5 rounded-md bg-amber-600 text-white text-[10px] font-bold uppercase shrink-0">CENRO Notice</span>
                <div class="text-xs min-w-0">
                    <strong class="font-bold" x-text="activeAdvisories[0]?.title"></strong>
                    <span class="text-amber-800 ml-1" x-text="'— ' + (activeAdvisories[0]?.message || '')"></span>
                </div>
            </div>
            <button @click="dismissedAdvisory = true" class="text-amber-700 hover:text-amber-950 p-1 rounded hover:bg-amber-100 shrink-0">&times;</button>
        </div>

        <!-- LIVE DRIVER ROAD HAZARD ALERTS (Synced live from Barangay Driver Console) -->
        <div x-show="driverHazards.length > 0" x-cloak x-transition
             class="mx-6 mt-3 max-w-[1440px] p-3 rounded-xl bg-rose-50 border border-rose-200/90 text-rose-950 space-y-2 no-print">
            <div class="flex items-center justify-between gap-2">
                <div class="flex items-center gap-2 text-xs font-bold text-rose-800">
                    <span class="w-2 h-2 rounded-full bg-rose-500 animate-ping"></span>
                    <span>Driver Road Hazard Alert (<span x-text="driverHazards.length"></span>)</span>
                </div>
                <button @click="clearBarangayHazards()" class="text-[11px] font-semibold text-rose-700 hover:underline">Clear All</button>
            </div>
            <div class="space-y-1.5">
                <template x-for="hz in driverHazards.slice(0, 3)" :key="hz.code">
                    <div class="px-3 py-2 rounded-lg bg-white border border-rose-100 flex flex-wrap items-center justify-between gap-2 text-xs">
                        <div class="min-w-0">
                            <span class="font-bold text-rose-800" x-text="(hz.icon || '⚠️') + ' ' + hz.type"></span>
                            <span class="text-slate-500 text-[11px]" x-text="' • ' + hz.driver_name + ' (' + hz.time + ')'"></span>
                            <div x-show="hz.note" class="text-[11px] text-slate-600 italic mt-0.5" x-text="hz.note"></div>
                        </div>
                        <button @click="dismissDriverHazard(hz)" class="px-2 py-1 rounded-md text-[10px] font-semibold bg-rose-50 hover:bg-rose-100 text-rose-700 shrink-0 transition">
                            Mark Cleared
                        </button>
                    </div>
                </template>
            </div>
        </div>

        <!-- Calm 1-Row Executive Stat Strip (Matches CENRO Admin Minimal Style) -->
        <div class="px-6 pt-5 pb-1 max-w-[1440px] w-full mx-auto no-print">
            <div data-morph="stagger" data-morph-once class="grid grid-cols-2 lg:grid-cols-4 gap-3">
                
                <!-- Stat 1: Today's Puroks -->
                <div @click="switchTab('purok'); purokDayFilter = effectiveTodayDay" 
                     class="morph-card px-4 py-2.5 rounded-xl bg-white border border-slate-200/80 shadow-2xs hover:border-emerald-300 cursor-pointer flex items-center justify-between">
                    <div class="min-w-0">
                        <div class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider truncate" x-text="effectiveTodayDay + ' Puroks'">Today's Puroks</div>
                        <div class="text-sm font-bold text-slate-900 mt-0.5"><span x-text="todayCollectedCount"></span> / <span x-text="todayScheduledPuroks.length"></span> Collected</div>
                    </div>
                    <span class="text-[10px] font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-md shrink-0">Today</span>
                </div>

                <!-- Stat 2: Assigned Truck -->
                <div @click="switchTab('radar')" 
                     class="morph-card px-4 py-2.5 rounded-xl bg-white border border-slate-200/80 shadow-2xs hover:border-slate-300 cursor-pointer flex items-center justify-between">
                    <div class="min-w-0">
                        <div class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider truncate">Barangay Truck</div>
                        <div class="text-sm font-bold text-slate-900 mt-0.5 truncate" x-text="assignedTruck.plate || 'Assigned'"></div>
                    </div>
                    <span class="text-[10px] font-semibold text-slate-600 bg-slate-100 px-2 py-0.5 rounded-md shrink-0" x-text="assignedTruck.status || 'Online'"></span>
                </div>

                <!-- Stat 3: Final Disposal -->
                <div @click="switchTab('radar')" 
                     class="morph-card px-4 py-2.5 rounded-xl bg-white border border-slate-200/80 shadow-2xs hover:border-slate-300 cursor-pointer flex items-center justify-between">
                    <div class="min-w-0">
                        <div class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider truncate">Disposal Site</div>
                        <div class="text-sm font-bold text-slate-900 mt-0.5 truncate">Barobo SLF</div>
                    </div>
                    <span class="text-[10px] font-medium text-slate-500 shrink-0">Purok 4</span>
                </div>

                <!-- Stat 4: Local Reports -->
                <div @click="switchTab('complaints')" 
                     class="morph-card px-4 py-2.5 rounded-xl bg-white border border-slate-200/80 shadow-2xs hover:border-slate-300 cursor-pointer flex items-center justify-between">
                    <div class="min-w-0">
                        <div class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider truncate">Citizen Reports</div>
                        <div class="text-sm font-bold text-slate-900 mt-0.5" x-text="openComplaintsCount + ' Open'">0 Open</div>
                    </div>
                    <span class="text-[10px] font-semibold px-2 py-0.5 rounded-md shrink-0"
                          :class="openComplaintsCount > 0 ? 'bg-amber-50 text-amber-800' : 'bg-emerald-50 text-emerald-700'"
                          x-text="openComplaintsCount > 0 ? 'Pending' : 'Clear'"></span>
                </div>

            </div>
        </div>

        <!-- Scrollable Main Workspace -->
        <main data-scroll-container class="flex-1 px-6 py-4 space-y-5 overflow-y-auto custom-scrollbar max-w-[1440px] w-full mx-auto">

            <!-- ==================================================== -->
            <!-- TAB 1: TRUCK ARRIVAL RADAR                           -->
            <!-- ==================================================== -->
            <section x-show="activeTab === 'radar'" class="panel-morph-enter space-y-4">

                <!-- CLEAN TODAY'S SCHEDULED PUROKS BAR -->
                <div class="px-4 py-3 rounded-xl bg-white border border-slate-200/80 shadow-2xs flex flex-col md:flex-row md:items-center justify-between gap-3">
                    <div class="flex items-center gap-2.5 flex-wrap">
                        <span class="px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-bold uppercase tracking-wider shrink-0" x-text="effectiveTodayDay + ' Schedule'">Today</span>
                        <template x-for="p in todayScheduledPuroks" :key="p.id">
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[11px] font-semibold border"
                                  :class="p.collected ? 'bg-emerald-600 text-white border-emerald-600' : 'bg-slate-50 text-slate-800 border-slate-200'">
                                <span x-text="p.name"></span>
                                <span x-show="p.collected">✓</span>
                            </span>
                        </template>
                        <span x-show="todayScheduledPuroks.length === 0" class="text-xs text-slate-400 italic">No puroks scheduled today.</span>
                    </div>
                    <div class="text-[11px] text-slate-500 shrink-0">
                        Disposal: <strong class="text-slate-800">Barobo SLF (Purok 4)</strong>
                    </div>
                </div>
                
                <!-- 2-Column Grid: Radar Mini Map + Assigned Truck Profile -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
                    
                    <!-- Live Radar Map Card (Flexible 8 or 12 cols — no transition-all to keep Leaflet zoom pixel-locked) -->
                    <div :class="isMapExpanded ? 'lg:col-span-12' : 'lg:col-span-8'" class="bg-white rounded-xl border border-slate-200/90 shadow-2xs overflow-hidden flex flex-col">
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

                                <!-- Today Only vs All Puroks Filter -->
                                <div class="flex items-center p-0.5 rounded-md bg-slate-100 border border-slate-200 text-[10px] font-semibold">
                                    <button @click="setPurokPinMode('today')"
                                            :class="purokPinMode === 'today' ? 'bg-emerald-600 text-white shadow-2xs' : 'text-slate-600 hover:text-slate-900'"
                                            class="px-2 py-0.5 rounded transition">
                                        Today Only
                                    </button>
                                    <button @click="setPurokPinMode('all')"
                                            :class="purokPinMode === 'all' ? 'bg-slate-800 text-white shadow-2xs' : 'text-slate-600 hover:text-slate-900'"
                                            class="px-2 py-0.5 rounded transition">
                                        All
                                    </button>
                                </div>

                                <!-- Pin Exact Purok on Map (Option 2) -->
                                <button @click="togglePinEditor()" class="px-2 py-1 rounded-md text-[11px] font-semibold border transition flex items-center gap-1"
                                        :class="pinEditorOpen ? 'bg-amber-600 text-white border-amber-600' : 'bg-amber-50 text-amber-800 border-amber-200 hover:bg-amber-100'">
                                    <span>📍 Pin Purok</span>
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

                        <!-- Click-to-Pin Exact Purok Bar -->
                        <div x-show="pinEditorOpen" x-cloak class="px-4 py-2.5 bg-amber-50 border-b border-amber-200 flex flex-wrap items-center justify-between gap-2 text-xs">
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="font-bold text-amber-900">📍 Set Exact Purok Pin:</span>
                                <select x-model="pinningPurokId" class="px-2.5 py-1 rounded-lg bg-white border border-amber-300 text-xs font-semibold text-slate-800 focus:outline-none">
                                    <option value="">Select a Purok...</option>
                                    <template x-for="p in purokList" :key="p.id">
                                        <option :value="p.id" x-text="p.name + ' (' + p.collection_day.slice(0,3) + ')'"></option>
                                    </template>
                                </select>
                                <span x-show="pinningPurokId" class="text-[11px] font-semibold text-amber-800 animate-pulse">Now click the exact real location on the map below!</span>
                            </div>
                            <button @click="togglePinEditor()" class="text-[11px] font-bold text-amber-900 hover:underline">Done</button>
                        </div>

                        <!-- Map Canvas -->
                        <div id="barangay-radar-map" class="w-full z-10" :class="[isMapExpanded ? 'h-[540px]' : 'h-[460px]', pinningPurokId ? 'cursor-crosshair' : '']"></div>

                        <!-- Map Footer Status & Legend -->
                        <div class="p-3 bg-white border-t border-slate-100 flex flex-wrap items-center justify-between gap-3 text-xs">
                            <div class="flex flex-wrap items-center gap-4 text-[11px]">
                                <div class="flex items-center gap-1.5">
                                    <span class="w-3 h-3 rounded-md bg-sky-600 inline-flex items-center justify-center text-[8px] text-white font-bold">🏛</span>
                                    <span class="text-slate-600 font-medium">Barangay Hall</span>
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
                                <div class="flex items-center gap-1.5" x-show="openComplaintsCount > 0">
                                    <span class="w-2.5 h-2.5 rounded-full bg-rose-500 inline-block border border-white"></span>
                                    <span class="text-slate-500">Citizen Report (<span x-text="openComplaintsCount"></span>)</span>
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

                            <!-- Route Details & Today's Driver Shift -->
                            <div class="bg-slate-50 rounded-lg p-2.5 text-xs text-slate-600 border border-slate-100 space-y-1.5">
                                <div class="flex items-center justify-between text-[11px]">
                                    <span class="text-slate-400">Position:</span>
                                    <span class="font-semibold text-slate-700 truncate ml-2" x-text="assignedTruck.currentRoad">Sayre Highway</span>
                                </div>
                                <div class="flex items-center justify-between text-[11px]">
                                    <span class="text-slate-400">Disposal Site:</span>
                                    <span class="font-semibold text-sky-700 truncate ml-2">Barobo SLF (Purok 4)</span>
                                </div>
                                <div class="flex items-center justify-between text-[11px] pt-1.5 border-t border-slate-200/70">
                                    <span class="text-slate-400">Today's Shift:</span>
                                    <template x-if="!todayDriverShift">
                                        <span class="px-1.5 py-0.5 rounded bg-slate-200/70 text-slate-600 font-semibold text-[10px]">Not Started Yet</span>
                                    </template>
                                    <template x-if="todayDriverShift && todayDriverShift.status === 'Ongoing'">
                                        <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded bg-emerald-100 text-emerald-800 font-bold text-[10px]">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                            <span x-text="'Started ' + todayDriverShift.start_time + ' • Ongoing'"></span>
                                        </span>
                                    </template>
                                    <template x-if="todayDriverShift && todayDriverShift.status === 'Completed'">
                                        <span class="px-1.5 py-0.5 rounded bg-emerald-50 text-emerald-700 border border-emerald-200/80 font-bold text-[10px]"
                                              x-text="'✓ ' + todayDriverShift.start_time + ' – ' + (todayDriverShift.end_time || '') + (todayDriverShift.duration_label ? ' (' + todayDriverShift.duration_label + ')' : '')"></span>
                                    </template>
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
                                        <div class="font-bold text-sky-900 text-xs">Tue &amp; Thursday</div>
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

                <!-- Day Filter Pills (Mon–Fri Split) -->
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
                                    <th class="py-3 px-3">Status</th>
                                    <th class="py-3 px-3">Collected At</th>
                                    <th class="py-3 px-4 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <template x-for="purok in filteredPurokList" :key="purok.id">
                                    <tr class="transition-colors"
                                        :class="purok.collection_day === effectiveTodayDay ? 'bg-emerald-50/70 hover:bg-emerald-50 border-l-4 border-l-emerald-500' : 'hover:bg-slate-50/80'">
                                        <!-- Purok Name -->
                                        <td class="py-3 px-4">
                                            <div class="flex items-center gap-1.5 flex-wrap">
                                                <span class="font-bold text-slate-900" x-text="purok.name">Purok 1</span>
                                                <span x-show="purok.collection_day === effectiveTodayDay" class="px-1.5 py-0.5 rounded bg-emerald-600 text-white text-[9px] font-bold uppercase">TODAY</span>
                                            </div>
                                            <div class="text-[10px] text-slate-400" x-text="purok.time_window || '06:00 AM – 10:00 AM'"></div>
                                        </td>

                                        <!-- Editable Collection Day -->
                                        <td class="py-3 px-3">
                                            <select x-model="purok.collection_day" @change="updatePurokDay(purok)"
                                                    class="text-[11px] font-bold rounded-lg border px-2 py-1 focus:outline-none focus:border-emerald-500"
                                                    :class="purok.collection_day === effectiveTodayDay ? 'bg-emerald-50 border-emerald-300 text-emerald-800' : 'bg-slate-50 border-slate-200 text-slate-700'">
                                                <template x-for="d in weekDays" :key="d">
                                                    <option :value="d" x-text="d"></option>
                                                </template>
                                            </select>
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
                                            <button @click="jumpToPinPurok(purok)" title="Set exact Purok pin on Map"
                                                    class="px-2 py-1 rounded-md text-[11px] font-semibold bg-slate-100 hover:bg-amber-50 hover:text-amber-800 text-slate-600 transition">
                                                📍 Pin
                                            </button>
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
                            <p class="text-xs text-slate-500 mt-1">Non-recyclable wrappers, sanitary waste for final disposal at Valencia City Sanitary Landfill (Purok 4, Brgy. Barobo).</p>
                            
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
                                        <div class="font-bold text-slate-900" x-text="req.wasteType + ' Pickup'"></div>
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
            <!-- TAB 3: CITIZEN REPORTS & BARANGAY NOTICES            -->
            <!-- ==================================================== -->
            <section x-show="activeTab === 'complaints'" class="panel-morph-enter">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">

                    <!-- Left (8 cols): Citizen Waste Reports Queue -->
                    <div class="lg:col-span-8 space-y-4">
                        <div class="bg-white rounded-xl border border-slate-200/80 p-4 shadow-2xs flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <h2 class="text-sm font-bold text-slate-900" x-text="'Citizen Reports — Brgy. ' + currentBarangay.name"></h2>
                                <p class="text-[11px] text-slate-500">Submitted by residents via the Public Portal.</p>
                            </div>
                            <div class="flex items-center gap-1 text-xs">
                                <button @click="complaintFilter = 'all'" :class="complaintFilter === 'all' ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'" class="px-2.5 py-1 rounded-lg font-semibold transition">All</button>
                                <button @click="complaintFilter = 'Pending'" :class="complaintFilter === 'Pending' ? 'bg-amber-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'" class="px-2.5 py-1 rounded-lg font-semibold transition">Pending</button>
                                <button @click="complaintFilter = 'Resolved'" :class="complaintFilter === 'Resolved' ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'" class="px-2.5 py-1 rounded-lg font-semibold transition">Resolved</button>
                            </div>
                        </div>

                        <!-- Empty State -->
                        <div x-show="filteredComplaints.length === 0" class="bg-white rounded-xl border border-slate-200/80 p-8 text-center space-y-2">
                            <div class="w-10 h-10 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center mx-auto">
                                <i data-lucide="check-circle" class="w-5 h-5"></i>
                            </div>
                            <h3 class="text-xs font-bold text-slate-800">All Clear in Brgy. <span x-text="currentBarangay.name"></span></h3>
                            <p class="text-xs text-slate-500 max-w-sm mx-auto">No matching citizen reports right now.</p>
                        </div>

                        <!-- List of Complaints -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5" x-show="filteredComplaints.length > 0">
                            <template x-for="item in filteredComplaints" :key="item.id || item.ticket">
                                <div class="morph-card bg-white rounded-xl border border-slate-200/80 p-4 shadow-2xs space-y-3 flex flex-col justify-between">
                                    <div>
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

                                        <div class="mt-2">
                                            <h4 class="font-bold text-slate-900 text-xs" x-text="item.type">Uncollected Waste</h4>
                                            <p class="text-[11px] text-slate-600 font-medium mt-0.5">
                                                <i data-lucide="map-pin" class="w-3 h-3 inline text-slate-400"></i>
                                                <span x-text="(item.purok ? item.purok + ', ' : '') + 'Brgy. ' + item.barangay"></span>
                                            </p>
                                            <p class="text-xs text-slate-500 mt-1.5 bg-slate-50 p-2 rounded-lg border border-slate-100" x-text="item.details || 'No additional details provided.'"></p>
                                        </div>

                                        <template x-if="item.photoPreview">
                                            <div class="mt-2 relative group cursor-pointer" @click="inspectedPhoto = item">
                                                <img :src="item.photoPreview" alt="Report Proof" class="w-full h-28 object-cover rounded-lg border border-slate-200 group-hover:opacity-90 transition">
                                                <span class="absolute bottom-2 right-2 px-2 py-0.5 rounded-md bg-slate-900/75 text-white text-[10px] font-semibold">Inspect Photo</span>
                                            </div>
                                        </template>

                                        <div class="mt-2 pt-2 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-500">
                                            <span class="truncate"><strong class="text-slate-700" x-text="item.name || 'Resident'"></strong></span>
                                            <span class="font-mono shrink-0" x-text="item.phone || ''"></span>
                                        </div>
                                    </div>

                                    <div class="pt-2.5 border-t border-slate-100 flex items-center gap-1.5">
                                        <button @click="updateComplaintStatus(item, 'Investigating')" 
                                                x-show="item.status === 'Pending'" 
                                                class="flex-1 py-1.5 rounded-lg text-[11px] font-semibold bg-slate-100 hover:bg-slate-200 text-slate-700 transition">
                                            Deploy Crew
                                        </button>
                                        <button @click="updateComplaintStatus(item, 'Resolved')" 
                                                x-show="item.status !== 'Resolved'" 
                                                class="flex-1 py-1.5 rounded-lg text-[11px] font-bold bg-emerald-600 hover:bg-emerald-700 text-white transition">
                                            Resolve
                                        </button>
                                        <button @click="escalateToCenro(item)" 
                                                class="px-2.5 py-1.5 rounded-lg text-[11px] font-semibold text-rose-600 hover:bg-rose-50 transition" 
                                                title="Escalate to CENRO Enforcement">
                                            Escalate
                                        </button>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>

                    <!-- Right (4 cols): Post & Manage Barangay Notices to Residents -->
                    <div class="lg:col-span-4 space-y-4">
                        <div class="bg-white rounded-xl border border-slate-200/80 p-4 shadow-2xs space-y-3.5">
                            <div class="border-b border-slate-100 pb-2.5">
                                <h3 class="text-sm font-bold text-slate-900">Barangay Notices</h3>
                                <p class="text-[11px] text-slate-500 mt-0.5">Shown live to Brgy. <span x-text="currentBarangay.name"></span> residents on the public portal.</p>
                            </div>

                            <form @submit.prevent="postLocalNotice()" class="space-y-2.5 text-xs">
                                <div>
                                    <label class="block text-[11px] font-semibold text-slate-600 mb-1">Notice Title</label>
                                    <input type="text" x-model="localNoticeForm.title" required placeholder="e.g. Rain Delay in Purok 4" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-200 focus:outline-none focus:border-emerald-500">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-semibold text-slate-600 mb-1">Message to Residents</label>
                                    <textarea x-model="localNoticeForm.message" required rows="2" placeholder="e.g. Truck will arrive 30 mins later than usual..." class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-200 focus:outline-none focus:border-emerald-500"></textarea>
                                </div>
                                <button type="submit" class="w-full py-2 px-3 rounded-lg bg-slate-900 hover:bg-slate-800 text-white font-bold transition">
                                    Publish Barangay Notice
                                </button>
                            </form>

                            <div class="pt-2 border-t border-slate-100 space-y-2">
                                <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Active Notices (<span x-text="ownBarangayNotices.length"></span>)</div>
                                <div x-show="ownBarangayNotices.length === 0" class="text-[11px] text-slate-400 italic py-2">No active local notices posted.</div>
                                <template x-for="n in ownBarangayNotices" :key="n.id">
                                    <div class="p-2.5 rounded-lg bg-slate-50 border border-slate-200/80 space-y-1 text-xs">
                                        <div class="flex items-start justify-between gap-2">
                                            <strong class="text-slate-900 leading-snug" x-text="n.title"></strong>
                                            <button @click="endLocalNotice(n.id)" class="text-[10px] font-semibold text-rose-600 hover:underline shrink-0">End</button>
                                        </div>
                                        <p class="text-[11px] text-slate-600 leading-relaxed" x-text="n.message"></p>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>

                </div>
            </section>

            <!-- ==================================================== -->
            <!-- TAB 4: DRIVERS & COLLECTION CREW (CLEAN 2-COL SPLIT) -->
            <!-- ==================================================== -->
            <section x-show="activeTab === 'team'" class="panel-morph-enter space-y-5">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">

                    <!-- Left (6 cols): Assigned Barangay Truck Drivers -->
                    <div class="lg:col-span-6 bg-white rounded-xl border border-slate-200/80 p-5 shadow-2xs space-y-4">
                        <div class="flex items-center justify-between gap-3 border-b border-slate-100 pb-3">
                            <div>
                                <h2 class="text-sm font-bold text-slate-900">Assigned Truck Drivers</h2>
                                <p class="text-[11px] text-slate-500 mt-0.5">Bound to <strong class="text-slate-700" x-text="assignedTruck.name"></strong></p>
                            </div>
                            <button @click="showAddDriverForm = !showAddDriverForm" class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition flex items-center gap-1.5 shrink-0">
                                <i data-lucide="user-plus" class="w-3.5 h-3.5"></i>
                                <span x-text="showAddDriverForm ? 'Close' : 'Register Driver'"></span>
                            </button>
                        </div>

                        <!-- Register New Barangay Driver Form -->
                        <form x-show="showAddDriverForm" x-cloak @submit.prevent="registerBarangayDriver()" class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-xs">
                            <div>
                                <label class="block text-[11px] font-semibold text-slate-600 mb-1">Full Name *</label>
                                <input type="text" x-model="newDriverForm.name" required placeholder="e.g. Noel Cabanilla" class="w-full px-3 py-1.5 rounded-lg bg-white border border-slate-200">
                            </div>
                            <div>
                                <label class="block text-[11px] font-semibold text-slate-600 mb-1">Login Email *</label>
                                <input type="email" x-model="newDriverForm.email" required placeholder="driver2@valencia.gov.ph" class="w-full px-3 py-1.5 rounded-lg bg-white border border-slate-200">
                            </div>
                            <div>
                                <label class="block text-[11px] font-semibold text-slate-600 mb-1">Mobile No. *</label>
                                <input type="text" x-model="newDriverForm.phone" required placeholder="0917-xxx-xxxx" class="w-full px-3 py-1.5 rounded-lg bg-white border border-slate-200">
                            </div>
                            <div>
                                <label class="block text-[11px] font-semibold text-slate-600 mb-1">Password *</label>
                                <input type="password" x-model="newDriverForm.password" required minlength="6" placeholder="Min. 6 chars" class="w-full px-3 py-1.5 rounded-lg bg-white border border-slate-200">
                            </div>
                            <div class="sm:col-span-2 space-y-1.5">
                                <div class="flex items-center justify-between">
                                    <label class="text-[11px] font-semibold text-slate-600">Assigned Driving Days *</label>
                                    <div class="flex items-center gap-1 text-[10px]">
                                        <button type="button" @click="newDriverForm.duty_days = ['Monday','Tuesday','Wednesday','Thursday','Friday']" class="px-1.5 py-0.5 rounded bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 font-semibold">Mon–Fri</button>
                                        <button type="button" @click="newDriverForm.duty_days = ['Monday','Wednesday','Friday']" class="px-1.5 py-0.5 rounded bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 font-semibold">M/W/F</button>
                                        <button type="button" @click="newDriverForm.duty_days = ['Tuesday','Thursday']" class="px-1.5 py-0.5 rounded bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 font-semibold">Tue/Thu</button>
                                    </div>
                                </div>
                                <div class="flex flex-wrap gap-1.5">
                                    <template x-for="day in driverWeekDays" :key="day">
                                        <button type="button" @click="toggleFormDutyDay(newDriverForm, day)"
                                                :class="newDriverForm.duty_days.includes(day) ? 'bg-emerald-600 text-white border-emerald-600 font-bold' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-100 font-medium'"
                                                class="px-2.5 py-1 rounded-lg border text-[11px] transition" x-text="day.slice(0,3)"></button>
                                    </template>
                                </div>
                            </div>
                            <div class="sm:col-span-2 flex justify-end gap-2 pt-1">
                                <button type="button" @click="showAddDriverForm = false" class="px-3 py-1.5 rounded-lg bg-white border border-slate-200 text-slate-600 font-semibold">Cancel</button>
                                <button type="submit" class="px-3.5 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold">Save Driver</button>
                            </div>
                        </form>

                        <!-- Clean Driver Rows -->
                        <div class="divide-y divide-slate-100">
                            <template x-for="drv in barangayDrivers" :key="drv.id">
                                <div class="py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 text-xs">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <div class="w-9 h-9 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 flex items-center justify-center font-bold text-xs shrink-0 uppercase"
                                             x-text="(drv.name || 'DR').substring(0, 2)"></div>
                                        <div class="min-w-0">
                                            <div class="flex items-center gap-1.5 flex-wrap">
                                                <span class="font-bold text-slate-900 truncate" x-text="drv.name"></span>
                                                <span class="px-1.5 py-0.5 rounded text-[10px] font-bold"
                                                      :class="drv.is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700'"
                                                      x-text="drv.is_active ? 'Active' : 'Blocked'"></span>
                                            </div>
                                            <div class="text-[11px] text-slate-500 font-mono truncate mt-0.5" x-text="drv.email + (drv.phone ? ' • ' + drv.phone : '')"></div>
                                            <div class="flex items-center gap-1 flex-wrap mt-1.5">
                                                <span class="text-[10px] font-semibold text-slate-400 mr-0.5">Duty:</span>
                                                <template x-for="day in (drv.duty_days_list && drv.duty_days_list.length ? drv.duty_days_list : driverWeekDays)" :key="day">
                                                    <span class="px-1.5 py-0.5 rounded text-[9px] font-bold"
                                                          :class="day === effectiveTodayDay ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-600'"
                                                          x-text="day.slice(0,3)"></span>
                                                </template>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-1 shrink-0 pl-12 sm:pl-0">
                                        <button x-show="!isAdminView" @click="openEditDriverModal(drv)" class="px-2.5 py-1 rounded-md bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200/80 font-semibold text-[11px] transition">
                                            Set Duty Days
                                        </button>
                                        <template x-if="isAdminView">
                                            <div class="flex items-center gap-1">
                                                <button @click="openEditDriverModal(drv)" class="px-2 py-1 rounded-md bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-[11px] transition">Edit</button>
                                                <button @click="toggleDriverBlock(drv)" class="px-2 py-1 rounded-md font-semibold text-[11px] transition"
                                                        :class="drv.is_active ? 'bg-amber-50 hover:bg-amber-100 text-amber-800' : 'bg-emerald-50 hover:bg-emerald-100 text-emerald-700'"
                                                        x-text="drv.is_active ? 'Block' : 'Unblock'"></button>
                                                <button @click="removeBarangayDriver(drv)" class="px-2 py-1 rounded-md text-rose-600 hover:bg-rose-50 font-semibold text-[11px] transition">Remove</button>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            </template>
                            <div x-show="barangayDrivers.length === 0" class="py-8 text-center text-xs text-slate-400">No drivers registered yet.</div>
                        </div>
                        <p x-show="!isAdminView" class="text-[10px] text-slate-400 pt-2 border-t border-slate-100">
                            Account edits, password resets, blocking, and removal are managed strictly by Valencia CENRO Admin.
                        </p>
                    </div>

                    <!-- Right (6 cols): Collection Crew & Palero Roster (Compact Rows) -->
                    <div class="lg:col-span-6 bg-white rounded-xl border border-slate-200/80 p-5 shadow-2xs space-y-4">
                        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 pb-3">
                            <div>
                                <h3 class="text-sm font-bold text-slate-900">Collection Crew &amp; Palero</h3>
                                <p class="text-[11px] text-slate-500 mt-0.5">Helpers &amp; SWMO staff assigned to Brgy. <span x-text="currentBarangay.name"></span></p>
                            </div>
                            <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 text-[10px] font-bold" x-text="ecoAidesList.filter(a => a.on_duty).length + ' / ' + ecoAidesList.length + ' On Duty'"></span>
                        </div>

                        <!-- Compact Inline Add Crew -->
                        <form @submit.prevent="addCrewMember()" class="flex items-center gap-2 text-xs">
                            <input type="text" x-model="newCrewName" required placeholder="Add helper or SWMO name..." class="flex-1 px-3 py-1.5 rounded-lg bg-slate-50 border border-slate-200 text-xs focus:outline-none focus:border-emerald-500">
                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs shrink-0 transition">+ Add</button>
                        </form>

                        <!-- Clean Compact Crew List Rows -->
                        <div class="divide-y divide-slate-100">
                            <template x-for="aide in ecoAidesList" :key="aide.id">
                                <div class="py-2.5 flex items-center justify-between gap-3 text-xs">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <div class="w-8 h-8 rounded-full bg-slate-100 border border-slate-200 text-slate-600 flex items-center justify-center font-bold text-[11px] shrink-0 uppercase"
                                             x-text="(aide.name || 'CR').substring(0, 2)"></div>
                                        <div class="min-w-0">
                                            <div class="font-bold text-slate-900 truncate" x-text="aide.name"></div>
                                            <div class="text-[11px] text-slate-500 truncate" x-text="aide.role + ' • ' + (aide.contact || currentBarangay.contact)"></div>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-1.5 shrink-0">
                                        <button @click="toggleAideDuty(aide)"
                                                class="px-2.5 py-1 rounded-full text-[10px] font-bold transition"
                                                :class="aide.on_duty ? 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100' : 'bg-slate-100 text-slate-500 hover:bg-slate-200'"
                                                x-text="aide.on_duty ? 'On Duty' : 'Off Duty'"></button>
                                        <button @click="removeCrewMember(aide)" class="px-2 py-1 rounded-md text-[11px] font-semibold text-rose-600 hover:bg-rose-50 transition">Remove</button>
                                    </div>
                                </div>
                            </template>
                            <div x-show="ecoAidesList.length === 0" class="py-8 text-center text-xs text-slate-400">No crew members added yet.</div>
                        </div>
                    </div>

                </div>

                <!-- Full-Width Daily Driver Shift & Attendance Log -->
                <div class="bg-white rounded-xl border border-slate-200/80 shadow-2xs overflow-hidden">
                    <div class="px-5 py-3.5 border-b border-slate-100 flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <h3 class="text-sm font-bold text-slate-900">Daily Driver Shift &amp; Attendance Log</h3>
                            <p class="text-[11px] text-slate-500 mt-0.5">Automatic Time-In when Driver taps Go Live and Time-Out on Barobo SLF dumping or End Shift.</p>
                        </div>
                        <span class="px-2.5 py-1 rounded-md bg-slate-100 text-slate-600 text-[10px] font-bold"
                              x-text="driverShifts.length + ' Logged Shifts'"></span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-slate-50/90 text-slate-500 uppercase tracking-wider text-[10px] border-b border-slate-200/80">
                                <tr>
                                    <th class="py-3 px-4 font-bold">Date</th>
                                    <th class="py-3 px-4 font-bold">Driver</th>
                                    <th class="py-3 px-4 font-bold">Time Started</th>
                                    <th class="py-3 px-4 font-bold">Time Finished</th>
                                    <th class="py-3 px-4 font-bold">Duration</th>
                                    <th class="py-3 px-4 font-bold">Puroks Cleared</th>
                                    <th class="py-3 px-4 font-bold text-right">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-slate-700">
                                <template x-for="shift in driverShifts" :key="shift.id">
                                    <tr class="hover:bg-slate-50/70 transition-colors">
                                        <td class="py-3 px-4 font-mono text-[11px] font-semibold text-slate-700" x-text="shift.shift_date"></td>
                                        <td class="py-3 px-4">
                                            <div class="font-bold text-slate-900" x-text="shift.driver_name"></div>
                                            <div class="text-[10px] text-slate-400" x-text="shift.truck_name"></div>
                                        </td>
                                        <td class="py-3 px-4 font-mono text-[11px] font-bold text-emerald-700" x-text="shift.start_time || '—'"></td>
                                        <td class="py-3 px-4 font-mono text-[11px] font-semibold text-slate-700" x-text="shift.end_time || 'In Progress'"></td>
                                        <td class="py-3 px-4 text-[11px] text-slate-600 font-semibold" x-text="shift.duration_label || '—'"></td>
                                        <td class="py-3 px-4 text-[11px] font-semibold text-slate-700" x-text="(shift.puroks_cleared || 0) + ' Puroks'"></td>
                                        <td class="py-3 px-4 text-right">
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold"
                                                  :class="shift.status === 'Ongoing' ? 'bg-amber-50 text-amber-800 border border-amber-200/80' : 'bg-emerald-50 text-emerald-700 border border-emerald-200/80'">
                                                <span x-show="shift.status === 'Ongoing'" class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                                <span x-text="shift.status"></span>
                                            </span>
                                        </td>
                                    </tr>
                                </template>
                                <tr x-show="driverShifts.length === 0">
                                    <td colspan="7" class="py-8 text-center text-xs text-slate-400">
                                        No driver shifts logged yet. Once your Barangay Driver taps <strong>Go Live</strong>, their Time-In and Time-Out will appear here automatically.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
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
                    <option value="Residual Waste (Barobo SLF)">Residual Waste (For Barobo Sanitary Landfill)</option>
                    <option value="Special / Bulky Waste">Special / Bulky Waste (Old furniture, e-waste)</option>
                    <option value="Overfilled Recyclables">Bulk Recyclables (Baled plastic/carton transport)</option>
                </select>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Estimated Truck Load</label>
                    <select x-model="dispatchForm.estTons" class="w-full bg-slate-50 border border-slate-200 rounded-lg p-2 font-medium">
                        <option value="1.5">Half Truck Load</option>
                        <option value="2.5">3/4 Truck Load</option>
                        <option value="4.0">Full Truck Load</option>
                    </select>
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
                    &bull; Final Disposal Site: <strong>Valencia City Sanitary Landfill (Purok 4, Brgy. Barobo)</strong>
                </div>
            </div>
            <div class="space-y-1 text-[11px]">
                <div class="font-bold text-slate-700">2. Collection Summary:</div>
                <div class="pl-3 text-slate-600">
                    &bull; Puroks Completed Today: <strong x-text="puroksCompletedCount + ' / ' + purokList.length"></strong><br>
                    &bull; Assigned Barangay Hauler: <strong x-text="assignedTruck.name"></strong> (<span x-text="assignedTruck.driver"></span>)<br>
                    &bull; Today's Driver Shift: <strong x-text="todayDriverShift ? (todayDriverShift.start_time + ' – ' + (todayDriverShift.end_time || 'Ongoing') + (todayDriverShift.duration_label ? ' (' + todayDriverShift.duration_label + ')' : '')) : 'Not Started Yet'"></strong><br>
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

<!-- MODAL 6: CHANGE OWN PASSWORD -->
<div x-show="openPasswordModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs" x-cloak @click.self="openPasswordModal = false">
    <div class="bg-white rounded-2xl max-w-sm w-full p-6 shadow-2xl border border-slate-200 space-y-4">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <div>
                <h3 class="text-sm font-bold text-slate-900">Change Account Password</h3>
                <p class="text-[11px] text-slate-500">Update your Barangay LGU login credentials</p>
            </div>
            <button @click="openPasswordModal = false" class="text-slate-400 hover:text-slate-600 p-1">&times;</button>
        </div>
        <form @submit.prevent="submitPasswordChange()" class="space-y-3 text-xs">
            <div>
                <label class="block text-[11px] font-semibold text-slate-700 mb-1">Current Password</label>
                <input type="password" x-model="passwordForm.current_password" required class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200">
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-slate-700 mb-1">New Password (min 6 chars)</label>
                <input type="password" x-model="passwordForm.new_password" required minlength="6" class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200">
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-slate-700 mb-1">Confirm New Password</label>
                <input type="password" x-model="passwordForm.new_password_confirmation" required minlength="6" class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200">
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" @click="openPasswordModal = false" class="px-3 py-2 rounded-xl bg-slate-100 text-slate-600 font-semibold">Cancel</button>
                <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold">Update Password</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL 7: SET DRIVER DUTY DAYS (BARANGAY LGU) / FULL EDIT (CENRO ADMIN ONLY) -->
<div x-show="editingDriver" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs" x-cloak @click.self="editingDriver = null">
    <div class="bg-white rounded-2xl max-w-sm w-full p-6 shadow-2xl border border-slate-200 space-y-4" x-show="editingDriver">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <div>
                <h3 class="text-sm font-bold text-slate-900" x-text="isAdminView ? 'Edit Barangay Driver Account' : 'Set Driver Duty Days'"></h3>
                <p class="text-[11px] text-slate-500" x-text="'Assigned to ' + assignedTruck.name"></p>
            </div>
            <button @click="editingDriver = null" class="text-slate-400 hover:text-slate-600 p-1">&times;</button>
        </div>
        <form @submit.prevent="saveEditedDriver()" class="space-y-3 text-xs">
            <!-- Read-only Driver Info for Barangay LGU -->
            <div x-show="!isAdminView" class="p-3 rounded-xl bg-slate-50 border border-slate-200/80 space-y-0.5">
                <div class="font-bold text-slate-900" x-text="editDriverForm.name"></div>
                <div class="text-[11px] text-slate-500 font-mono" x-text="editDriverForm.email + (editDriverForm.phone ? ' • ' + editDriverForm.phone : '')"></div>
            </div>

            <!-- Full Account Fields (Strictly CENRO Admin Drill-Down Only) -->
            <template x-if="isAdminView">
                <div class="space-y-3">
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-700 mb-1">Full Name</label>
                        <input type="text" x-model="editDriverForm.name" required class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-700 mb-1">Email</label>
                        <input type="email" x-model="editDriverForm.email" required class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-700 mb-1">Mobile Contact No.</label>
                        <input type="text" x-model="editDriverForm.phone" class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200">
                    </div>
                </div>
            </template>

            <div class="space-y-1.5">
                <div class="flex items-center justify-between">
                    <label class="text-[11px] font-semibold text-slate-700">Assigned Driving Days (Mon–Fri)</label>
                    <div class="flex items-center gap-1 text-[10px]">
                        <button type="button" @click="editDriverForm.duty_days = ['Monday','Tuesday','Wednesday','Thursday','Friday']" class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-600 hover:bg-slate-200 font-semibold">Mon–Fri</button>
                        <button type="button" @click="editDriverForm.duty_days = ['Monday','Wednesday','Friday']" class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-600 hover:bg-slate-200 font-semibold">M/W/F</button>
                        <button type="button" @click="editDriverForm.duty_days = ['Tuesday','Thursday']" class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-600 hover:bg-slate-200 font-semibold">Tue/Thu</button>
                    </div>
                </div>
                <div class="grid grid-cols-5 gap-1.5">
                    <template x-for="day in driverWeekDays" :key="day">
                        <button type="button" @click="toggleFormDutyDay(editDriverForm, day)"
                                :class="editDriverForm.duty_days.includes(day) ? 'bg-emerald-600 text-white border-emerald-600 font-bold' : 'bg-slate-50 text-slate-600 border-slate-200 hover:bg-slate-100 font-medium'"
                                class="py-1.5 rounded-lg border text-[11px] text-center transition" x-text="day.slice(0,3)"></button>
                    </template>
                </div>
            </div>

            <div x-show="isAdminView">
                <label class="block text-[11px] font-semibold text-slate-700 mb-1">Reset Password (leave blank to keep current)</label>
                <input type="password" x-model="editDriverForm.password" minlength="6" placeholder="Optional new password..." class="w-full px-3 py-2 rounded-xl bg-slate-50 border border-slate-200">
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" @click="editingDriver = null" class="px-3 py-2 rounded-xl bg-slate-100 text-slate-600 font-semibold">Cancel</button>
                <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold" x-text="isAdminView ? 'Save Changes' : 'Save Duty Days'"></button>
            </div>
        </form>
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
    // Non-proxied Leaflet registry (keeps all Leaflet objects outside Alpine.js 3 Proxy so zoom stays 100% pixel-locked)
    const _bm = {
        map: null,
        tileLayer: null,
        truckMarker: null,
        truckPulseCircle: null,
        barangayMarker: null,
        purokGroup: null,
        hazardGroup: null,
        routeGroup: null,
        lastPurokSig: null,
        lastComplaintPinSig: null,
    };

    return {
        activeTab: 'radar',
        isAdminView: @json(!empty($isAdminView)),
        currentTime: '',
        selectedBarangayId: @json($defaultBarangay['id'] ?? 'poblacion'),
        currentBarangay: {},
        isSatellite: false,
        isRefreshingRadar: false,
        openRequestDispatchModal: false,
        openViolationModal: false,
        openAuditModal: false,
        openHotlineModal: false,
        openCallDriverModal: false,
        openPasswordModal: false,
        passwordForm: { current_password: '', new_password: '', new_password_confirmation: '' },
        showAddDriverForm: false,
        barangayDrivers: [],
        newDriverForm: { name: '', email: '', phone: '', password: '', duty_days: ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'] },
        editingDriver: null,
        editDriverForm: { id: null, name: '', email: '', phone: '', password: '', duty_days: ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'] },
        localNoticeForm: { title: '', message: '' },
        newCrewName: '',
        driverRadioInput: '',
        driverRadioThread: [],
        mobileSidebarOpen: false,
        inspectedPhoto: null,
        toastMessage: '',
        toastTimer: null,
        complaintFilter: 'all',
        // Leaflet map objects live in non-reactive `_bm` above to prevent Alpine Proxy zoom-drift
        radarInterval: null,
        isMapExpanded: false,
        showPurokPins: true,
        purokPinMode: 'today',
        pinEditorOpen: false,
        pinningPurokId: '',

        tabTitles: {
            'radar': 'Live Truck Radar',
            'purok': 'Purok Collection Schedule',
            'complaints': 'Reports & Local Notices',
            'team': 'Drivers & Collection Crew'
        },

        // Official 31 Barangays & DB Purok Schedules from server
        barangaysList: @json($barangays),
        allPurokSchedules: @json($purokSchedules ?? []),
        driverShifts: @json($driverShifts ?? []),
        todayDate: @json($todayDate ?? now('Asia/Manila')->format('Y-m-d')),
        todayDay: @json($todayDay ?? 'Monday'),
        weekDays: ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
        driverWeekDays: ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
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

        // Local Citizen Complaints & Live Driver Hazards
        localComplaints: [],
        driverHazards: [],
        lastDriverHazardCount: 0,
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

        // Eco-Aides / Collection Crew Directory (Loaded live from DB)
        ecoAidesList: @json($crewList ?? []),

        get effectiveTodayDay() {
            return this.weekDays.includes(this.todayDay) ? this.todayDay : 'Monday';
        },

        get todayScheduledPuroks() {
            return this.purokList.filter(p => p.collection_day === this.effectiveTodayDay);
        },

        get todayCollectedCount() {
            return this.todayScheduledPuroks.filter(p => p.collected).length;
        },

        get ownBarangayNotices() {
            return (this.activeAdvisories || []).filter(a => a.barangay_slug === this.currentBarangay.id);
        },

        get todayDriverShift() {
            return (this.driverShifts || []).find(s => s.shift_date === this.todayDate) || null;
        },

        get openComplaintsCount() {
            return (this.localComplaints || []).filter(c => {
                const st = (c.status || '').trim().toLowerCase();
                return st !== 'resolved' && st !== 'closed' && st !== 'cleared';
            }).length;
        },

        initApp() {
            this.updateClock();
            setInterval(() => this.updateClock(), 1000);

            // Strictly locked to authenticated Barangay
            this.currentBarangay = this.barangaysList[0] || {};
            this.selectedBarangayId = this.currentBarangay.id;
            this.dispatchForm.requestedBy = this.currentBarangay.officer;
            this.dispatchForm.pickupLocation = 'Brgy. ' + this.currentBarangay.name + ' Pickup Point';
            this.syncAssignedTruck();

            this.generatePuroks();
            this.syncLocalComplaints();
            this.syncHaulingRequests();
            this.syncServerState();
            this.loadBarangayDrivers();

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
                if (document.hidden) return;
                this.syncServerState();
                this.syncLiveDriverPosition();
            }, 5000);
            document.addEventListener('visibilitychange', () => {
                if (!document.hidden) this.syncServerState();
            });

            // Initialize Map on next tick
            this.$nextTick(() => {
                this.initRadarMap();
                if (window.lucide) lucide.createIcons();
            });
        },

        syncAssignedTruck() {
            const b = this.currentBarangay || {};
            this.assignedTruck.code = b.truck_code || ('truck-' + (b.id || 'poblacion'));
            this.assignedTruck.name = b.truck_unit || ('Brgy. ' + (b.name || 'Poblacion') + ' Truck');
            this.assignedTruck.plate = b.truck_plate || 'SAB-1001';
            this.assignedTruck.driver = b.driver || 'Assigned Driver';
            this.assignedTruck.phone = b.driver_phone || '0917-882-4001';
            this.assignedTruck.currentRoad = b.approach_road || ('Brgy. ' + (b.name || 'Poblacion'));
            this.assignedTruck.lat = Number(b.truck_lat || b.lat || 7.9068);
            this.assignedTruck.lng = Number(b.truck_lng || b.lng || 125.0894);
            this.assignedTruck.speed = Number(b.truck_speed || 0);
            this.assignedTruck.status = b.truck_status || 'En Route';
            this.assignedTruck.load = Number(b.truck_fill || 0);
            this.assignedTruck.eta = this.assignedTruck.speed > 0 ? 6 : 0;
        },

        switchTab(tab) {
            this.activeTab = tab;
            this.mobileSidebarOpen = false;
            if (tab === 'radar') {
                this.$nextTick(() => {
                    if (_bm.map) {
                        setTimeout(() => { _bm.map.invalidateSize(); }, 150);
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
                        if (_bm.map) this.plotPurokMarkers(this.currentBarangay.lat || 7.9073, this.currentBarangay.lng || 125.0920, true);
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
                        this.localComplaints = matched;
                        this.plotComplaintHazardMarkers();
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

                    // 3. Live Assigned Barangay Truck GPS from Database (Exact Driver Telemetry)
                    if (Array.isArray(data.trucks)) {
                        const slug = (this.currentBarangay.id || '').toLowerCase();
                        const expectedCode = (this.assignedTruck.code || ('truck-' + slug)).toLowerCase();
                        const srvTruck = data.trucks.find(t =>
                            (t.code || '').toLowerCase() === expectedCode ||
                            (t.barangay_slug || '').toLowerCase() === slug ||
                            (t.name || '').toLowerCase() === (this.assignedTruck.name || '').toLowerCase()
                        );
                        if (srvTruck && srvTruck.lat && srvTruck.lng) {
                            const newLat = Number(srvTruck.lat);
                            const newLng = Number(srvTruck.lng);
                            const moved = Math.abs(Number(this.assignedTruck.lat || 0) - newLat) > 0.00001 || Math.abs(Number(this.assignedTruck.lng || 0) - newLng) > 0.00001;
                            this.assignedTruck.lat = newLat;
                            this.assignedTruck.lng = newLng;
                            if (typeof srvTruck.speed === 'number') this.assignedTruck.speed = srvTruck.speed;
                            if (srvTruck.status) this.assignedTruck.status = srvTruck.status;
                            if (typeof srvTruck.fill_percent === 'number') this.assignedTruck.load = srvTruck.fill_percent;
                            if (srvTruck.driver_name) this.assignedTruck.driver = srvTruck.driver_name;
                            if (srvTruck.driver_phone) this.assignedTruck.phone = srvTruck.driver_phone;
                            if (srvTruck.current_location) this.assignedTruck.currentRoad = srvTruck.current_location;
                            if (_bm.truckMarker && _bm.map && !_bm.map._animatingZoom) {
                                if (moved) _bm.truckMarker.setLatLng([newLat, newLng]);
                                _bm.truckMarker.setPopupContent(this.buildTruckPopupHtml());
                            }
                            if (_bm.truckPulseCircle && _bm.map && !_bm.map._animatingZoom && moved) {
                                _bm.truckPulseCircle.setLatLng([newLat, newLng]);
                            }
                            if (moved && _bm.map) {
                                this.drawRouteLine(newLat, newLng, this.currentBarangay.lat || newLat, this.currentBarangay.lng || newLng);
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

                    // 6. Live Driver Shift Attendance Log for this Barangay
                    if (Array.isArray(data.driver_shifts)) {
                        const slug = (this.currentBarangay.id || '').toLowerCase();
                        this.driverShifts = data.driver_shifts.filter(s => (s.barangay_slug || '').toLowerCase() === slug);
                    }

                    // 7. Live Driver Road Hazard Alerts for this Barangay
                    if (Array.isArray(data.hazards)) {
                        const myBrgy = (this.currentBarangay.name || '').trim().toLowerCase();
                        const myUnit = (this.assignedTruck.name || '').trim().toLowerCase();
                        const matchedHz = data.hazards.filter(h =>
                            (h.barangay || '').trim().toLowerCase() === myBrgy ||
                            (h.unit_name || '').trim().toLowerCase() === myUnit
                        );
                        if (this.lastDriverHazardCount > 0 && matchedHz.length > this.lastDriverHazardCount && matchedHz[0]) {
                            this.showToast(`⚠️ Driver Hazard: ${matchedHz[0].type} (${matchedHz[0].driver_name})`);
                        } else if (this.lastDriverHazardCount > 0 && matchedHz.length < this.lastDriverHazardCount && !this._localClearedHazard) {
                            this.showToast(`✅ Road hazard resolved — ${this.assignedTruck.name} resuming collection route!`);
                        }
                        this._localClearedHazard = false;
                        this.lastDriverHazardCount = matchedHz.length;
                        this.driverHazards = matchedHz;
                    }
                })
                .catch(() => {});
        },

        syncLiveDriverPosition() {
            try {
                const rawTel = localStorage.getItem('cleanTrack_driverTelemetry');
                if (!rawTel) return;
                const tel = JSON.parse(rawTel);
                const slug = (this.currentBarangay.id || '').toLowerCase();
                const expectedCode = (this.assignedTruck.code || ('truck-' + slug)).toLowerCase();
                const matches = (tel.unitId && tel.unitId.toLowerCase() === expectedCode) ||
                    (tel.unitName && tel.unitName.toLowerCase() === (this.assignedTruck.name || '').toLowerCase());
                if (matches && tel.lat && tel.lng) {
                    const newLat = Number(tel.lat);
                    const newLng = Number(tel.lng);
                    if (this.assignedTruck.lat !== newLat || this.assignedTruck.lng !== newLng) {
                        this.assignedTruck.lat = newLat;
                        this.assignedTruck.lng = newLng;
                        if (_bm.truckMarker && _bm.map && !_bm.map._animatingZoom) {
                            _bm.truckMarker.setLatLng([newLat, newLng]);
                            _bm.truckMarker.setPopupContent(this.buildTruckPopupHtml());
                        }
                        if (_bm.truckPulseCircle && _bm.map && !_bm.map._animatingZoom) {
                            _bm.truckPulseCircle.setLatLng([newLat, newLng]);
                        }
                        if (_bm.map) {
                            this.drawRouteLine(newLat, newLng, this.currentBarangay.lat || newLat, this.currentBarangay.lng || newLng);
                        }
                    }
                    if (typeof tel.speed === 'number') this.assignedTruck.speed = tel.speed;
                    if (typeof tel.loadPercent === 'number') this.assignedTruck.load = tel.loadPercent;
                }
            } catch (e) {}
        },

        showToast(msg) {
            this.toastMessage = msg;
            if (this.toastTimer) clearTimeout(this.toastTimer);
            this.toastTimer = setTimeout(() => { this.toastMessage = ''; }, 3200);
        },

        dismissDriverHazard(hz) {
            if (!hz?.code) return;
            this._localClearedHazard = true;
            this.driverHazards = this.driverHazards.filter(h => h.code !== hz.code);
            this.lastDriverHazardCount = this.driverHazards.length;
            fetch('/api/hazards?code=' + encodeURIComponent(hz.code), {
                method: 'DELETE',
                headers: { 'Accept': 'application/json' }
            }).catch(() => {});
            this.showToast(`Cleared driver hazard alert (${hz.type}) — notified driver!`);
        },

        clearBarangayHazards() {
            this._localClearedHazard = true;
            this.driverHazards = [];
            this.lastDriverHazardCount = 0;
            fetch('/api/hazards', {
                method: 'DELETE',
                headers: { 'Accept': 'application/json' }
            }).catch(() => {});
            this.showToast('All driver road hazard alerts cleared — notified driver!');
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

                this.localComplaints = matched;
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

            // Immediately refresh map report markers (removes pin instantly when Resolved)
            this.plotComplaintHazardMarkers(true);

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
            if (_bm.map) this.plotPurokMarkers(this.currentBarangay.lat || 7.9073, this.currentBarangay.lng || 125.0920, true);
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
            if (_bm.map) this.plotPurokMarkers(this.currentBarangay.lat || 7.9073, this.currentBarangay.lng || 125.0920, true);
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

        async loadBarangayDrivers() {
            const slug = this.currentBarangay?.id || this.selectedBarangayId || '';
            try {
                const url = slug
                    ? `/api/users?role=driver&barangay_slug=${encodeURIComponent(slug)}`
                    : '/api/users?role=driver';
                const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
                if (res.ok) {
                    const data = await res.json();
                    if (Array.isArray(data.users)) {
                        this.barangayDrivers = data.users.filter(u =>
                            u.role === 'driver' &&
                            (!slug || u.barangay_slug === slug || u.truck_code === 'truck-' + slug)
                        );
                    }
                }
            } catch (e) {}
        },

        toggleFormDutyDay(formObj, day) {
            if (!Array.isArray(formObj.duty_days)) formObj.duty_days = [];
            if (formObj.duty_days.includes(day)) {
                if (formObj.duty_days.length <= 1) {
                    this.showToast('Driver must have at least 1 assigned driving day.');
                    return;
                }
                formObj.duty_days = formObj.duty_days.filter(d => d !== day);
            } else {
                formObj.duty_days = this.driverWeekDays.filter(d => formObj.duty_days.includes(d) || d === day);
            }
        },

        async registerBarangayDriver() {
            const slug = this.currentBarangay?.id || this.selectedBarangayId || 'poblacion';
            try {
                const res = await fetch('/api/users', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify({
                        name: this.newDriverForm.name,
                        email: this.newDriverForm.email,
                        phone: this.newDriverForm.phone,
                        password: this.newDriverForm.password,
                        role: 'driver',
                        barangay_slug: slug,
                        truck_code: 'truck-' + slug,
                        duty_days: this.newDriverForm.duty_days
                    })
                });
                const data = await res.json();
                if (!res.ok) { this.showToast(data.message || 'Could not register driver.'); return; }
                this.barangayDrivers.unshift(data.user);
                if (data.user.duty_days_list?.includes(this.effectiveTodayDay)) {
                    this.assignedTruck.driver = data.user.name;
                    if (data.user.phone) this.assignedTruck.phone = data.user.phone;
                }
                this.newDriverForm = { name: '', email: '', phone: '', password: '', duty_days: ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'] };
                this.showAddDriverForm = false;
                this.showToast(`Driver ${data.user.name} registered & bound to ${this.assignedTruck.name}!`);
            } catch (e) { this.showToast('Network error.'); }
        },

        openEditDriverModal(drv) {
            this.editingDriver = drv;
            const days = (Array.isArray(drv.duty_days_list) && drv.duty_days_list.length)
                ? drv.duty_days_list.filter(d => this.driverWeekDays.includes(d))
                : (drv.duty_days ? drv.duty_days.split(',').map(s => s.trim()).filter(d => this.driverWeekDays.includes(d)) : [...this.driverWeekDays]);
            this.editDriverForm = {
                id: drv.id,
                name: drv.name,
                email: drv.email,
                phone: drv.phone || '',
                password: '',
                duty_days: days
            };
        },

        async saveEditedDriver() {
            const payload = this.isAdminView
                ? {
                    name: this.editDriverForm.name,
                    email: this.editDriverForm.email,
                    phone: this.editDriverForm.phone,
                    duty_days: this.editDriverForm.duty_days
                }
                : {
                    duty_days: this.editDriverForm.duty_days
                };
            if (this.isAdminView && this.editDriverForm.password) {
                payload.password = this.editDriverForm.password;
            }
            try {
                const res = await fetch('/api/users/' + this.editDriverForm.id, {
                    method: 'PATCH',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify(payload)
                });
                const data = await res.json();
                if (!res.ok) { this.showToast(data.message || 'Update failed.'); return; }
                const idx = this.barangayDrivers.findIndex(d => d.id === data.user.id);
                if (idx >= 0) this.barangayDrivers.splice(idx, 1, data.user);
                if (data.user.duty_days_list?.includes(this.effectiveTodayDay)) {
                    this.assignedTruck.driver = data.user.name;
                    if (data.user.phone) this.assignedTruck.phone = data.user.phone;
                }
                this.editingDriver = null;
                this.showToast(`Updated ${data.user.name} — Driving Days: ${(data.user.duty_days_list || []).map(d => d.slice(0,3)).join(', ')}.`);
            } catch (e) {}
        },

        async toggleDriverBlock(drv) {
            const nextState = !drv.is_active;
            try {
                const res = await fetch('/api/users/' + drv.id, {
                    method: 'PATCH',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify({ is_active: nextState })
                });
                const data = await res.json();
                if (res.ok && data.user) {
                    drv.is_active = data.user.is_active;
                    this.showToast(`Driver ${drv.name} is now ${drv.is_active ? 'Active' : 'Blocked'}.`);
                }
            } catch (e) {}
        },

        async removeBarangayDriver(drv) {
            try {
                const res = await fetch('/api/users/' + drv.id, { method: 'DELETE', headers: { 'Accept': 'application/json' } });
                if (res.ok) {
                    this.barangayDrivers = this.barangayDrivers.filter(d => d.id !== drv.id);
                    this.showToast(`Removed driver ${drv.email}.`);
                }
            } catch (e) {}
        },

        async postLocalNotice() {
            if (!this.localNoticeForm.title || !this.localNoticeForm.message) return;
            try {
                const res = await fetch('/api/advisories', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify({
                        title: this.localNoticeForm.title.trim(),
                        message: this.localNoticeForm.message.trim(),
                        severity: 'info',
                        barangay_slug: this.currentBarangay.id
                    })
                });
                const data = await res.json();
                if (res.ok && data.advisory) {
                    this.activeAdvisories.unshift(data.advisory);
                    this.localNoticeForm = { title: '', message: '' };
                    this.showToast(`Local notice posted live for Brgy. ${this.currentBarangay.name} residents!`);
                }
            } catch (e) {}
        },

        async endLocalNotice(id) {
            this.activeAdvisories = this.activeAdvisories.filter(a => a.id !== id);
            fetch('/api/advisories/' + id, { method: 'DELETE', headers: { 'Accept': 'application/json' } }).catch(() => {});
            this.showToast('Barangay notice ended.');
        },

        async addCrewMember() {
            const name = (this.newCrewName || '').trim();
            if (!name) return;
            try {
                const res = await fetch('/api/crew', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify({ name, barangay_slug: this.currentBarangay.id, contact: this.currentBarangay.contact })
                });
                const data = await res.json();
                if (res.ok && data.member) {
                    this.ecoAidesList.push(data.member);
                    this.newCrewName = '';
                    this.showToast(`Added ${data.member.name} to collection crew.`);
                }
            } catch (e) {}
        },

        async toggleAideDuty(aide) {
            aide.on_duty = !aide.on_duty;
            fetch('/api/crew/' + aide.id, {
                method: 'PATCH',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify({ on_duty: !!aide.on_duty })
            }).catch(() => {});
            this.showToast(`${aide.name} set to ${aide.on_duty ? 'On Duty' : 'Off Duty'}.`);
        },

        async removeCrewMember(aide) {
            fetch('/api/crew/' + aide.id, { method: 'DELETE', headers: { 'Accept': 'application/json' } }).catch(() => {});
            this.ecoAidesList = this.ecoAidesList.filter(a => a.id !== aide.id);
            this.showToast(`Removed ${aide.name}.`);
        },

        async submitPasswordChange() {
            try {
                const res = await fetch('/api/account/password', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify(this.passwordForm)
                });
                const data = await res.json();
                if (!res.ok) { this.showToast(data.message || 'Password update failed.'); return; }
                this.passwordForm = { current_password: '', new_password: '', new_password_confirmation: '' };
                this.openPasswordModal = false;
                this.showToast(data.message || 'Password updated!');
            } catch (e) { this.showToast('Network error.'); }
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

            if (_bm.map) {
                try {
                    _bm.map.remove();
                } catch(e) {}
                _bm.map = null;
            }
            _bm.purokGroup = null;
            _bm.hazardGroup = null;
            _bm.routeGroup = null;
            _bm.lastPurokSig = null;
            _bm.lastComplaintPinSig = '';

            const bLat = this.currentBarangay.lat || 7.9073;
            const bLng = this.currentBarangay.lng || 125.0920;

            _bm.map = L.map('barangay-radar-map', {
                zoomControl: true,
                attributionControl: false
            }).setView([bLat, bLng], 15);

            const syncZoomClass = () => {
                const el = document.getElementById('barangay-radar-map');
                if (!el || !_bm.map) return;
                el.classList.toggle('map-zoom-far', _bm.map.getZoom() <= 12);
            };
            _bm.map.on('zoomend', syncZoomClass);
            syncZoomClass();

            // Layer 1: OpenStreetMap standard (universal, stable, zero CORS issues)
            _bm.tileLayer = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap | Valencia CleanTrack'
            }).addTo(_bm.map);

            _bm.routeGroup = L.layerGroup().addTo(_bm.map);
            _bm.purokGroup = L.layerGroup().addTo(_bm.map);
            _bm.hazardGroup = L.layerGroup().addTo(_bm.map);

            // Invalidate size on multiple micro-ticks to ensure tiles NEVER turn gray on layout render
            setTimeout(() => { if (_bm.map) _bm.map.invalidateSize(); }, 100);
            setTimeout(() => { if (_bm.map) _bm.map.invalidateSize(); }, 300);
            setTimeout(() => { if (_bm.map) _bm.map.invalidateSize(); }, 800);

            // 1. Plot Barangay Hall Marker
            const bIcon = L.divIcon({
                className: 'custom-div-icon',
                html: `<div style="background-color: #0284c7; width: 34px; height: 34px; border-radius: 10px; display: flex; align-items: center; justify-content: center; color: white; border: 2.5px solid white; box-shadow: 0 4px 10px rgba(0,0,0,0.3); font-weight: bold; font-size: 16px;">🏛️</div>`,
                iconSize: [34, 34],
                iconAnchor: [17, 17]
            });

            _bm.barangayMarker = L.marker([bLat, bLng], { icon: bIcon })
                .addTo(_bm.map)
                .bindPopup(this.buildBarangayPopupHtml(bLat, bLng));

            // 2. Plot Dynamic Purok Waypoint Markers
            this.plotPurokMarkers(bLat, bLng, true);

            // 3. Plot Barangay Truck Marker at its REAL Driver GPS position from Database
            const truckLat = Number(this.assignedTruck.lat || this.currentBarangay.truck_lat || bLat);
            const truckLng = Number(this.assignedTruck.lng || this.currentBarangay.truck_lng || bLng);
            this.assignedTruck.lat = truckLat;
            this.assignedTruck.lng = truckLng;

            const tIcon = L.divIcon({
                className: 'custom-div-icon',
                html: `<div style="background-color: #059669; width: 34px; height: 34px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; border: 2.5px solid white; box-shadow: 0 4px 10px rgba(0,0,0,0.3); font-size: 16px;">🚛</div>`,
                iconSize: [34, 34],
                iconAnchor: [17, 17]
            });

            _bm.truckMarker = L.marker([truckLat, truckLng], { icon: tIcon })
                .addTo(_bm.map)
                .bindPopup(this.buildTruckPopupHtml());

            // Subtle GPS radius ring (stays strictly locked to real truck lat/lng)
            _bm.truckPulseCircle = L.circle([truckLat, truckLng], {
                radius: 120,
                color: '#10b981',
                fillColor: '#10b981',
                fillOpacity: 0.10,
                weight: 1.5,
                dashArray: '4, 4'
            }).addTo(_bm.map);

            // 4. Draw Collection Route Line
            this.drawRouteLine(truckLat, truckLng, bLat, bLng);

            // 5. Plot Active (Unresolved) Citizen Report Pins (locked to matching Purok coordinates)
            this.plotComplaintHazardMarkers(true);

            // 6. Click-to-Pin exact Purok coordinates handler
            _bm.map.on('click', (e) => {
                if (!this.pinEditorOpen || !this.pinningPurokId) return;
                this.saveBarangayPurokPin(Number(this.pinningPurokId), e.latlng.lat, e.latlng.lng);
            });
        },

        setPurokPinMode(mode) {
            this.purokPinMode = mode;
            const bLat = this.currentBarangay.lat || 7.9068;
            const bLng = this.currentBarangay.lng || 125.0894;
            this.plotPurokMarkers(bLat, bLng, true);
        },

        jumpToPinPurok(purok) {
            this.switchTab('radar');
            this.purokPinMode = 'all';
            this.pinEditorOpen = true;
            this.pinningPurokId = String(purok.id);
            setTimeout(() => {
                const bLat = this.currentBarangay.lat || 7.9068;
                const bLng = this.currentBarangay.lng || 125.0894;
                this.plotPurokMarkers(bLat, bLng, true);
                if (_bm.map && purok.lat && purok.lng) {
                    _bm.map.flyTo([Number(purok.lat), Number(purok.lng)], 16, { duration: 0.7 });
                }
                this.showToast(`Click the exact real location of ${purok.name} on the map to update its pin.`);
            }, 250);
        },

        togglePinEditor() {
            this.pinEditorOpen = !this.pinEditorOpen;
            if (!this.pinEditorOpen) {
                this.pinningPurokId = '';
            } else if (this.todayPuroks.length > 0 && !this.pinningPurokId) {
                this.pinningPurokId = String(this.todayPuroks[0].id);
            }
        },

        async saveBarangayPurokPin(purokId, lat, lng) {
            const p = this.purokList.find(item => Number(item.id) === Number(purokId));
            if (!p) return;
            const newLat = Number(lat.toFixed(6));
            const newLng = Number(lng.toFixed(6));
            try {
                const res = await fetch('/api/puroks/' + p.id, {
                    method: 'PATCH',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify({ lat: newLat, lng: newLng })
                });
                const data = await res.json();
                if (!res.ok) {
                    this.showToast(data.message || 'Could not save Purok pin.');
                    return;
                }
                p.lat = newLat;
                p.lng = newLng;
                const bLat = this.currentBarangay.lat || 7.9068;
                const bLng = this.currentBarangay.lng || 125.0894;
                this.plotPurokMarkers(bLat, bLng, true);
                this.drawRouteLine(this.assignedTruck.lat || bLat, this.assignedTruck.lng || bLng, bLat, bLng);
                this.showToast(`📍 Saved exact pin for ${p.name} (${newLat}, ${newLng}) — synced to Residents & CENRO!`);
            } catch (e) {
                this.showToast('Network error saving Purok coordinates.');
            }
        },

        plotPurokMarkers(bLat, bLng, force = false) {
            if (!_bm.map) return;
            if (_bm.map._animatingZoom) {
                _bm.map.once('zoomend', () => this.plotPurokMarkers(bLat, bLng, true));
                return;
            }

            if (!this.showPurokPins) {
                if (_bm.purokGroup) _bm.purokGroup.clearLayers();
                _bm.lastPurokSig = 'HIDDEN';
                return;
            }

            const visible = this.purokPinMode === 'today'
                ? this.purokList.filter(p => p.collection_day === this.effectiveTodayDay)
                : this.purokList;

            const sig = this.purokPinMode + '::' + visible.map(p => `${p.id}|${p.collected ? 1 : 0}|${p.lat}|${p.lng}|${p.collection_day}`).join(';;');
            if (!force && _bm.lastPurokSig === sig) return;
            _bm.lastPurokSig = sig;

            if (!_bm.purokGroup) {
                _bm.purokGroup = L.layerGroup().addTo(_bm.map);
            } else {
                _bm.purokGroup.clearLayers();
            }

            visible.forEach((p, index) => {
                const order = p.sort_order || (index + 1);
                const pLat = p.lat || (bLat + Math.cos(order * 2.399963) * (0.0022 + Math.sqrt(order) * 0.0018));
                const pLng = p.lng || (bLng + Math.sin(order * 2.399963) * (0.0022 + Math.sqrt(order) * 0.0018));
                const isToday = p.collection_day === this.effectiveTodayDay;

                const bgCol = isToday ? (p.collected ? '#059669' : '#d97706') : '#475569';
                const size = isToday ? 28 : 20;
                const ring = isToday && !p.collected
                    ? 'box-shadow: 0 0 0 5px rgba(217,119,6,0.25), 0 2px 8px rgba(0,0,0,0.3);'
                    : 'box-shadow: 0 2px 6px rgba(0,0,0,0.25);';
                const label = isToday ? (p.collected ? '✓' : ('P' + order)) : order;

                const pIcon = L.divIcon({
                    className: 'custom-purok-icon',
                    html: `<div class="purok-pin-dot" style="background-color: ${bgCol}; color: white; width: ${size}px; height: ${size}px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: ${isToday ? 10 : 9}px; font-weight: 800; border: 2px solid white; ${ring} opacity: ${isToday ? 1 : 0.85};">${label}</div>`,
                    iconSize: [size, size],
                    iconAnchor: [size / 2, size / 2]
                });

                const marker = L.marker([pLat, pLng], { icon: pIcon }).addTo(_bm.purokGroup);
                marker.bindTooltip(`${p.name}${isToday ? (p.collected ? ' ✓' : ' • TODAY') : ' (' + p.collection_day.slice(0,3) + ')'}`, {
                    direction: 'top',
                    offset: [0, -12],
                    opacity: 0.95
                });
                marker.bindPopup(`
                    <div style="font-family: inherit; font-size: 12px; color: #0f172a; min-width: 175px;">
                        ${isToday ? '<span style="background:#059669;color:white;padding:1px 6px;border-radius:4px;font-size:9px;font-weight:700;">SCHEDULED TODAY</span><br>' : ''}
                        <strong style="font-size: 13px;">${p.name}</strong><br>
                        <span style="font-size: 11px; color: #64748b;">Day: <strong>${p.collection_day}</strong> • ${p.time_window || '06:00–10:00 AM'}</span><br>
                        <div style="margin-top: 4px; padding-top: 4px; border-top: 1px solid #e2e8f0; font-size: 11px;">
                            Status: <strong style="color: ${p.collected ? '#059669' : '#d97706'};">${p.collected ? 'Collected (' + (p.collectedTime || 'Done') + ')' : (isToday ? 'Pending Today' : 'Other Day')}</strong>
                        </div>
                        <div style="margin-top: 2px; font-size: 10px; color: #94a3b8; font-family: monospace;">${Number(pLat).toFixed(5)}, ${Number(pLng).toFixed(5)}</div>
                    </div>
                `);
            });
        },

        drawRouteLine(truckLat, truckLng, bLat, bLng) {
            if (!_bm.map) return;
            if (_bm.map._animatingZoom) {
                _bm.map.once('zoomend', () => this.drawRouteLine(truckLat, truckLng, bLat, bLng));
                return;
            }
            if (!_bm.routeGroup) {
                _bm.routeGroup = L.layerGroup().addTo(_bm.map);
            } else {
                _bm.routeGroup.clearLayers();
            }

            const waypoints = [[truckLat, truckLng]];
            const todayStops = this.purokList.filter(p => p.collection_day === this.effectiveTodayDay && p.lat && p.lng);
            if (todayStops.length > 0) {
                todayStops.forEach(p => waypoints.push([Number(p.lat), Number(p.lng)]));
            } else {
                waypoints.push([bLat, bLng]);
            }

            L.polyline(waypoints, {
                color: '#059669',
                weight: 3,
                opacity: 0.75,
                dashArray: '6, 8'
            }).addTo(_bm.routeGroup);
        },

        plotComplaintHazardMarkers(force = false) {
            if (!_bm.map) return;

            // Never mutate Leaflet markers mid-zoom animation (prevents zoom drift/glitching)
            if (_bm.map._animatingZoom) {
                _bm.map.once('zoomend', () => this.plotComplaintHazardMarkers(true));
                return;
            }

            // ONLY plot unresolved / active reports — resolved reports disappear cleanly from the map
            const activeComplaints = (this.localComplaints || []).filter(c => {
                const st = (c.status || '').trim().toLowerCase();
                return st !== 'resolved' && st !== 'closed' && st !== 'cleared';
            });

            // Skip unnecessary 5-second redraws when active reports have not changed
            const sig = activeComplaints.map(c => `${c.ticket || c.id}|${c.status}|${c.purok || ''}|${c.type || ''}`).join(';;');
            if (!force && _bm.lastComplaintPinSig === sig) {
                return;
            }
            _bm.lastComplaintPinSig = sig;

            if (!_bm.hazardGroup) {
                _bm.hazardGroup = L.layerGroup().addTo(_bm.map);
            } else {
                _bm.hazardGroup.clearLayers();
            }

            if (activeComplaints.length === 0) return;

            const bLat = Number(this.currentBarangay.lat || 7.9068);
            const bLng = Number(this.currentBarangay.lng || 125.0894);

            activeComplaints.forEach((comp) => {
                // Lock report pin to its exact matching Purok coordinates (never jumps on zoom/refresh!)
                const purokText = (comp.purok || comp.address || '').toLowerCase();
                let matchedPurok = this.purokList.find(p =>
                    p.name && purokText.includes(p.name.toLowerCase())
                );
                if (!matchedPurok) {
                    const numMatch = purokText.match(/purok\s*(\d+)/i);
                    if (numMatch) {
                        const targetNum = Number(numMatch[1]);
                        matchedPurok = this.purokList.find(p => Number(p.sort_order) === targetNum || (p.name || '').toLowerCase().startsWith('purok ' + targetNum));
                    }
                }

                // Deterministic micro-offset from ticket code so multiple reports never shift or stack
                const keyStr = String(comp.ticket || comp.id || '0');
                let hash = 0;
                for (let i = 0; i < keyStr.length; i++) hash = ((hash << 5) - hash) + keyStr.charCodeAt(i);
                const jitterLat = ((Math.abs(hash) % 9) - 4) * 0.00007;
                const jitterLng = ((Math.abs(hash >> 4) % 9) - 4) * 0.00007;

                const cLat = matchedPurok && matchedPurok.lat ? Number(matchedPurok.lat) + jitterLat : bLat + 0.0006 + jitterLat;
                const cLng = matchedPurok && matchedPurok.lng ? Number(matchedPurok.lng) + jitterLng : bLng - 0.0006 + jitterLng;

                const hIcon = L.divIcon({
                    className: 'leaflet-div-icon clean-report-pin',
                    html: `<div style="width:26px;height:26px;border-radius:8px;background:#e11d48;border:2px solid #ffffff;box-shadow:0 2px 8px rgba(225,29,72,0.45);display:flex;align-items:center;justify-content:center;"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg></div>`,
                    iconSize: [26, 26],
                    iconAnchor: [13, 13]
                });

                const marker = L.marker([cLat, cLng], { icon: hIcon }).addTo(_bm.hazardGroup);
                let photoHtml = comp.photoPreview ? `<img src="${comp.photoPreview}" style="width: 100%; height: 75px; object-fit: cover; border-radius: 6px; margin-top: 5px;" />` : '';
                marker.bindPopup(`
                    <div style="font-family: inherit; font-size: 12px; color: #0f172a; min-width: 170px;">
                        <strong style="color: #e11d48;">Report: ${comp.ticket || comp.id}</strong><br>
                        <span style="font-size: 11px; font-weight: 600;">${comp.type}</span><br>
                        <span style="font-size: 10px; color: #64748b;">${comp.purok || (matchedPurok ? matchedPurok.name : 'Brgy. ' + comp.barangay)} &bull; Status: <strong>${comp.status}</strong></span><br>
                        <p style="font-size: 10px; margin-top: 3px; font-style: italic; color: #475569;">"${comp.details || ''}"</p>
                        ${photoHtml}
                    </div>
                `);
            });
        },

        startTruckRadarSimulation() {
            // Disabled fake truck drifting: truck moves strictly from real Driver GPS telemetry.
            if (this.radarInterval) {
                clearInterval(this.radarInterval);
                this.radarInterval = null;
            }
        },

        updateMapPosition() {
            if (!_bm.map || !this.currentBarangay.lat) return;
            const bLat = Number(this.currentBarangay.lat);
            const bLng = Number(this.currentBarangay.lng);

            _bm.map.setView([bLat, bLng], 15);

            if (_bm.barangayMarker) {
                _bm.barangayMarker.setLatLng([bLat, bLng]);
                _bm.barangayMarker.setPopupContent(this.buildBarangayPopupHtml(bLat, bLng));
            }

            const truckLat = Number(this.assignedTruck.lat || this.currentBarangay.truck_lat || bLat);
            const truckLng = Number(this.assignedTruck.lng || this.currentBarangay.truck_lng || bLng);
            this.assignedTruck.lat = truckLat;
            this.assignedTruck.lng = truckLng;

            if (_bm.truckMarker) {
                _bm.truckMarker.setLatLng([truckLat, truckLng]);
                _bm.truckMarker.setPopupContent(this.buildTruckPopupHtml());
            }
            if (_bm.truckPulseCircle) {
                _bm.truckPulseCircle.setLatLng([truckLat, truckLng]);
            }

            // Redraw Purok markers & route for this new barangay
            this.plotPurokMarkers(bLat, bLng, true);
            this.drawRouteLine(truckLat, truckLng, bLat, bLng);
            this.plotComplaintHazardMarkers(true);

            setTimeout(() => {
                if (_bm.map) _bm.map.invalidateSize();
            }, 150);
        },

        recenterRadarMap() {
            if (_bm.map && this.currentBarangay.lat) {
                _bm.map.setView([this.currentBarangay.lat, this.currentBarangay.lng], 15);
            }
        },

        toggleMapTile() {
            this.isSatellite = !this.isSatellite;
            if (_bm.tileLayer && _bm.map) {
                _bm.map.removeLayer(_bm.tileLayer);
            }
            if (this.isSatellite) {
                _bm.tileLayer = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                    maxZoom: 19,
                    attribution: '&copy; Esri World Imagery | Valencia CleanTrack'
                }).addTo(_bm.map);
            } else {
                _bm.tileLayer = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; OpenStreetMap | Valencia CleanTrack'
                }).addTo(_bm.map);
            }
            setTimeout(() => { if (_bm.map) _bm.map.invalidateSize(); }, 100);
        },

        toggleMapExpand() {
            this.isMapExpanded = !this.isMapExpanded;
            setTimeout(() => {
                if (_bm.map) {
                    _bm.map.invalidateSize();
                    if (this.currentBarangay.lat) {
                        _bm.map.setView([this.currentBarangay.lat, this.currentBarangay.lng], 15);
                    }
                }
                if (window.lucide) lucide.createIcons();
            }, 250);
        },

        togglePurokOverlay() {
            this.showPurokPins = !this.showPurokPins;
            const bLat = this.currentBarangay.lat || 7.9073;
            const bLng = this.currentBarangay.lng || 125.0920;
            this.plotPurokMarkers(bLat, bLng, true);
        },

        triggerSimulatedPing() {
            this.isRefreshingRadar = true;
            setTimeout(() => {
                this.isRefreshingRadar = false;
                if (_bm.map) _bm.map.invalidateSize();
                this.showToast(`GPS Telemetry synced: ${this.assignedTruck.name} strong along ${this.assignedTruck.currentRoad}.`);
            }, 600);
        }
    }
}
</script>

</body>
</html>
