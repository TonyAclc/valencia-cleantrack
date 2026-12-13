<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Valencia CleanTrack | Smart Waste Management & Garbage Tracking System</title>
    <meta name="description" content="Official Smart Waste Management & Real-Time Garbage Tracking System for all 31 Barangays of Valencia City, Bukidnon.">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        heading: ['"Outfit"', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#f0fdf4',
                            100: '#dcfce7',
                            200: '#bbf7d0',
                            300: '#86efac',
                            400: '#4ade80',
                            500: '#22c55e',
                            600: '#16a34a',
                            700: '#15803d',
                            800: '#166534',
                            900: '#14532d',
                            950: '#052e16',
                        },
                        valencia: {
                            gold: '#f59e0b',
                            darkGold: '#d97706',
                            earth: '#78350f',
                            sky: '#0284c7',
                        }
                    }
                }
            }
        }
    </script>
    
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
    
    <!-- Leaflet CSS & JS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <!-- Custom Stylesheet & Scroll-Morph Motion Engine -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script defer src="{{ asset('js/motion.js') }}"></script>
</head>
<body class="bg-slate-50 text-slate-800 font-sans antialiased selection:bg-brand-500 selection:text-white" x-data="valenciaApp()">

    <!-- Top Notice Bar -->
    <div class="bg-gradient-to-r from-brand-900 via-brand-800 to-emerald-900 text-white text-xs py-2 px-4 border-b border-brand-700/50">
        <div class="max-w-7xl mx-auto flex flex-col sm:flex-row justify-between items-center gap-2">
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-amber-400 text-amber-950">
                    City of Golden Harvest
                </span>
                <span class="text-emerald-100">Portal: City Environment & Natural Resources Office (CENRO) - Valencia City, Bukidnon</span>
            </div>
            <div class="flex items-center gap-4 text-emerald-200">
                <span class="flex items-center gap-1.5"><i data-lucide="phone" class="w-3 h-3"></i> CENRO Hotline: (088) 828-2124</span>
                <span class="hidden md:inline">|</span>
                <span class="hidden md:flex items-center gap-1.5"><i data-lucide="map-pin" class="w-3 h-3"></i> 31 Barangays Active</span>
            </div>
        </div>
    </div>

    <!-- Main Navigation Header -->
    <header data-scroll-header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-slate-200 shadow-sm">
        <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="header-inner flex justify-between items-center h-20 gap-4 xl:gap-8">
                
                <!-- Logo & Branding -->
                <a href="#" class="flex items-center gap-3.5 group shrink-0">
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-brand-700 to-brand-500 flex items-center justify-center text-white shadow-lg shadow-brand-600/30 group-hover:scale-105 transition-transform">
                        <i data-lucide="truck" class="w-6 h-6"></i>
                    </div>
                    <div class="flex flex-col justify-center">
                        <span class="font-heading font-extrabold text-2xl tracking-tight text-slate-900 leading-tight">Valencia <span class="text-brand-600">Clean Track</span></span>
                        <p class="text-[11px] font-semibold text-slate-500 tracking-wider uppercase mt-0.5">Valencia City Waste Management</p>
                    </div>
                </a>

                <!-- Desktop Navigation Links -->
                <nav class="hidden lg:flex items-center gap-4 xl:gap-6 2xl:gap-8 text-xs xl:text-sm font-semibold text-slate-600">
                    <a href="#live-tracker" class="hover:text-brand-600 transition-colors flex items-center gap-1.5 whitespace-nowrap shrink-0 group">
                        <i data-lucide="map" class="w-4 h-4 text-brand-600 group-hover:scale-110 transition-transform"></i>
                        <span>Live Truck Map</span>
                    </a>
                    <a href="#schedules" class="hover:text-brand-600 transition-colors flex items-center gap-1.5 whitespace-nowrap shrink-0 group">
                        <i data-lucide="calendar-days" class="w-4 h-4 text-brand-600 group-hover:scale-110 transition-transform"></i>
                        <span>Barangay Schedules</span>
                    </a>
                    <a href="#report" class="hover:text-brand-600 transition-colors flex items-center gap-1.5 whitespace-nowrap shrink-0 group">
                        <i data-lucide="alert-circle" class="w-4 h-4 text-brand-600 group-hover:scale-110 transition-transform"></i>
                        <span>Citizen Reports</span>
                    </a>
                    <a href="#segregation" class="hover:text-brand-600 transition-colors flex items-center gap-1.5 whitespace-nowrap shrink-0 group">
                        <i data-lucide="recycle" class="w-4 h-4 text-brand-600 group-hover:scale-110 transition-transform"></i>
                        <span>Segregation Guide</span>
                    </a>
                    <a href="#directory" class="hover:text-brand-600 transition-colors flex items-center gap-1.5 whitespace-nowrap shrink-0 group">
                        <i data-lucide="building-2" class="w-4 h-4 text-brand-600 group-hover:scale-110 transition-transform"></i>
                        <span>31 Barangays</span>
                    </a>
                </nav>

                <!-- Action Buttons & Quick Portals -->
                <div class="flex items-center gap-3 shrink-0">
                    <button @click="openReportModal = true" class="hidden sm:inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs xl:text-sm font-semibold bg-rose-50 text-rose-600 hover:bg-rose-100 border border-rose-200 transition-all shadow-sm whitespace-nowrap shrink-0">
                        <i data-lucide="camera" class="w-4 h-4 shrink-0"></i>
                        <span>Report Waste</span>
                    </button>
                    
                    <button @click="openPortalModal = true" class="inline-flex items-center gap-2 px-4 xl:px-5 py-2.5 rounded-xl text-xs xl:text-sm font-bold bg-gradient-to-r from-brand-600 to-emerald-600 hover:from-brand-700 hover:to-emerald-700 text-white shadow-md shadow-brand-600/25 hover:shadow-lg transition-all active:scale-95 whitespace-nowrap shrink-0">
                        <i data-lucide="shield-check" class="w-4 h-4 shrink-0"></i>
                        <span>LGU Portals</span>
                    </button>
                    
                    <!-- Mobile Hamburger -->
                    <button @click="mobileMenuOpen = !mobileMenuOpen" class="lg:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100 shrink-0">
                        <i data-lucide="menu" class="w-6 h-6"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu Dropdown -->
        <div x-show="mobileMenuOpen" x-transition class="lg:hidden border-t border-slate-200 bg-white px-4 pt-3 pb-6 space-y-3 shadow-xl">
            <a @click="mobileMenuOpen = false" href="#live-tracker" class="flex items-center gap-2 py-2 text-slate-700 font-semibold">
                <i data-lucide="map" class="w-4 h-4 text-brand-600"></i> Live Truck Map
            </a>
            <a @click="mobileMenuOpen = false" href="#schedules" class="flex items-center gap-2 py-2 text-slate-700 font-semibold">
                <i data-lucide="calendar" class="w-4 h-4 text-brand-600"></i> Barangay Schedules
            </a>
            <a @click="mobileMenuOpen = false" href="#report" class="flex items-center gap-2 py-2 text-slate-700 font-semibold">
                <i data-lucide="alert-circle" class="w-4 h-4 text-rose-600"></i> Citizen Reports
            </a>
            <a @click="mobileMenuOpen = false" href="#segregation" class="flex items-center gap-2 py-2 text-slate-700 font-semibold">
                <i data-lucide="recycle" class="w-4 h-4 text-brand-600"></i> Segregation Guide
            </a>
            <a @click="mobileMenuOpen = false" href="#directory" class="flex items-center gap-2 py-2 text-slate-700 font-semibold">
                <i data-lucide="list" class="w-4 h-4 text-brand-600"></i> 31 Barangays Directory
            </a>
            <div class="pt-2">
                <button @click="openReportModal = true; mobileMenuOpen = false" class="w-full py-2.5 rounded-xl text-sm font-semibold bg-rose-600 text-white flex items-center justify-center gap-2">
                    <i data-lucide="camera" class="w-4 h-4"></i> Report Uncollected Garbage
                </button>
            </div>
        </div>
    </header>

    <!-- LIVE CENRO PUBLIC ADVISORY BANNER (Broadcasted from /admin) -->
    <div x-show="activeAdvisories.length > 0 && !dismissedAdvisoryBanner" x-cloak x-transition
         class="bg-amber-50 border-b border-amber-200 text-amber-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-2.5 flex items-center justify-between gap-3">
            <div class="flex items-start sm:items-center gap-2.5 min-w-0">
                <span class="px-2 py-0.5 rounded-md bg-amber-600 text-white text-[10px] font-bold uppercase tracking-wider shrink-0">CENRO Advisory</span>
                <div class="text-xs leading-snug min-w-0">
                    <strong class="font-bold" x-text="activeAdvisories[0]?.title"></strong>
                    <span class="text-amber-800 ml-1" x-text="'— ' + (activeAdvisories[0]?.message || '')"></span>
                    <span class="text-[10px] text-amber-600 font-mono ml-1.5" x-text="activeAdvisories[0]?.time || ''"></span>
                </div>
            </div>
            <button @click="dismissedAdvisoryBanner = true" class="text-amber-700 hover:text-amber-950 p-1 rounded-lg hover:bg-amber-100 shrink-0" title="Dismiss advisory">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
    </div>

    <!-- Hero Section with Professional Waste Management Truck Background -->
    <section class="relative overflow-hidden pt-12 pb-20 lg:pt-20 lg:pb-28 bg-slate-950 bg-cover bg-center bg-no-repeat" style="background-image: url('{{ asset('images/hero-truck-bg.jpg') }}');">
        <!-- High-Contrast Dark Gradient Overlay for Maximum Legibility -->
        <div class="absolute inset-0 bg-gradient-to-r from-slate-950/95 via-slate-900/85 to-brand-950/70 sm:to-slate-950/60 lg:to-slate-900/40"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent to-black/40 pointer-events-none"></div>
        
        <!-- Ambient Glow Accents -->
        <div class="absolute top-1/4 left-10 w-96 h-96 bg-brand-500/15 rounded-full blur-3xl pointer-events-none"></div>
        <div data-parallax="0.16" class="blob-morph absolute bottom-10 right-10 w-96 h-96 bg-emerald-400/15 rounded-full blur-3xl pointer-events-none"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                
                <!-- Hero Left Content -->
                <div data-morph="left" data-morph-once class="lg:col-span-7 space-y-6 text-center lg:text-left">
                    
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-brand-950/80 backdrop-blur-md shadow-inner border border-brand-500/40 text-xs font-semibold text-brand-300">
                        <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                        <span>Live GPS & Schedule Dispatch Engine • Valencia City</span>
                    </div>

                    <h1 class="font-heading text-4xl sm:text-5xl lg:text-6xl font-extrabold text-white tracking-tight leading-[1.15] drop-shadow-md">
                        Cleaner, Greener, Smarter <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-400 via-teal-300 to-green-300">Valencia City</span>
                    </h1>

                    <p class="text-base sm:text-lg text-slate-200 max-w-2xl mx-auto lg:mx-0 font-normal leading-relaxed drop-shadow-sm">
                        Track CENRO garbage trucks in real-time, search weekly collection schedules for all <strong>31 Barangays</strong>, and submit instant photo reports for uncollected waste or illegal dump sites.
                    </p>

                    <!-- CTAs -->
                    <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4 pt-2">
                        <a href="#live-tracker" class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 px-6 py-3.5 rounded-xl font-bold text-white bg-gradient-to-r from-brand-600 to-emerald-600 hover:from-brand-500 hover:to-emerald-500 shadow-lg shadow-brand-600/40 hover:shadow-xl hover:scale-[1.02] transition-all group">
                            <i data-lucide="navigation" class="w-5 h-5 group-hover:rotate-45 transition-transform"></i>
                            <span>View Live Truck Tracker</span>
                        </a>

                        <a href="#schedules" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl font-semibold text-white bg-white/15 hover:bg-white/25 border border-white/30 backdrop-blur-md shadow-sm hover:scale-[1.02] transition-all">
                            <i data-lucide="search" class="w-4 h-4 text-emerald-300"></i>
                            <span>Check Barangay Schedule</span>
                        </a>
                    </div>

                    <!-- Trust Stats Bar (Glassmorphic Dark) -->
                    <div data-morph="stagger" data-morph-once class="grid grid-cols-2 sm:grid-cols-4 gap-3.5 pt-6 border-t border-white/15 max-w-xl mx-auto lg:mx-0">
                        <div class="morph-card p-3 bg-slate-900/75 backdrop-blur-md rounded-xl border border-white/10 shadow-lg">
                            <p class="font-heading text-2xl font-bold text-white">31</p>
                            <p class="text-xs font-medium text-slate-300">Barangays Covered</p>
                        </div>
                        <div class="morph-card p-3 bg-slate-900/75 backdrop-blur-md rounded-xl border border-white/10 shadow-lg">
                            <p class="font-heading text-2xl font-bold text-emerald-400">6</p>
                            <p class="text-xs font-medium text-slate-300">CENRO Trucks</p>
                        </div>
                        <div class="morph-card p-3 bg-slate-900/75 backdrop-blur-md rounded-xl border border-white/10 shadow-lg">
                            <p class="font-heading text-2xl font-bold text-white">98.4%</p>
                            <p class="text-xs font-medium text-slate-300">Route Efficiency</p>
                        </div>
                        <div class="morph-card p-3 bg-slate-900/75 backdrop-blur-md rounded-xl border border-white/10 shadow-lg">
                            <p class="font-heading text-2xl font-bold text-amber-400">RA 9003</p>
                            <p class="text-xs font-medium text-slate-300">Zero Waste Goal</p>
                        </div>
                    </div>

                </div>

                <!-- Hero Right Interactive Card Preview -->
                <div data-morph="right" data-morph-once data-morph-delay="120" class="lg:col-span-5">
                    <div class="morph-card relative mx-auto max-w-md bg-white/95 backdrop-blur-lg rounded-3xl p-6 shadow-2xl shadow-black/40 border border-white/60">
                        
                        <!-- Floating Interactive Simulation Toggle Badge -->
                        <button type="button" @click="startSimulationAndNavigate()" class="absolute -top-3 -right-3 text-xs font-bold px-3 py-1 rounded-full shadow-md flex items-center gap-1.5 transition-all cursor-pointer active:scale-95"
                            :class="isSimulating ? 'bg-emerald-500 text-white animate-pulse' : 'bg-amber-400 hover:bg-amber-300 text-amber-950'"
                            title="Click to start real-time GPS simulation and view on Live Truck Map">
                            <i data-lucide="zap" class="w-3.5 h-3.5"></i>
                            <span x-text="isSimulating ? 'GPS Live • View Map' : 'Live Simulation'"></span>
                        </button>

                        <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-brand-50 text-brand-600 flex items-center justify-center">
                                    <i data-lucide="radio" class="w-5 h-5"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-slate-900 text-sm" x-text="activeHeroTruck.name"></h4>
                                    <p class="text-xs text-slate-500 flex items-center gap-1 mt-0.5">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        <span x-text="'Plate: ' + activeHeroTruck.plate"></span>
                                    </p>
                                </div>
                            </div>
                            <span class="px-2.5 py-1 text-xs font-bold rounded-lg"
                                :class="activeHeroTruck.status === 'In Route' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800'"
                                x-text="activeHeroTruck.status">
                            </span>
                        </div>

                        <!-- Mini Visual Status -->
                        <div class="my-5 p-4 rounded-2xl bg-slate-50/90 border border-slate-200/80 space-y-3">
                            <div class="flex justify-between items-center text-xs">
                                <span class="text-slate-500">Selected Sector:</span>
                                <span class="font-bold text-slate-800" x-text="'Brgy. ' + activeHeroBarangay.name"></span>
                            </div>
                            <div class="flex justify-between items-center text-xs">
                                <span class="text-slate-500">Current Checkpoint:</span>
                                <span class="font-bold text-slate-800" x-text="activeHeroTruck.currentArea"></span>
                            </div>
                            <div class="flex justify-between items-center text-xs">
                                <span class="text-slate-500">Today's Waste Type:</span>
                                <span class="px-2 py-0.5 bg-green-100 text-green-800 font-semibold rounded text-[11px]" x-text="'🌱 ' + activeHeroTruck.wasteType"></span>
                            </div>
                            <div class="flex justify-between items-center text-xs">
                                <span class="text-slate-500">Estimated Arrival (ETA):</span>
                                <span class="font-bold text-brand-700 bg-brand-50 px-2 py-0.5 rounded">~ 8 Minutes</span>
                            </div>
                            
                            <!-- Progress Bar -->
                            <div class="pt-2">
                                <div class="flex justify-between text-[11px] font-semibold text-slate-500 mb-1">
                                    <span>Route Progress</span>
                                    <span>65% Completed</span>
                                </div>
                                <div class="w-full h-2 bg-slate-200 rounded-full overflow-hidden">
                                    <div class="h-full bg-gradient-to-r from-brand-500 to-emerald-500 rounded-full" style="width: 65%"></div>
                                </div>
                            </div>
                        </div>

                        <!-- Quick Barangay Schedule Search in Hero -->
                        <div class="space-y-3">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Quick Barangay Lookup</label>
                                <div class="relative">
                                    <select x-model="selectedBarangay" @change="updateBarangaySchedule()" class="w-full bg-white border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm font-semibold text-slate-800 focus:ring-2 focus:ring-brand-500 focus:outline-none shadow-xs">
                                        <template x-for="b in barangayList" :key="b.name">
                                            <option :value="b.name" x-text="b.name"></option>
                                        </template>
                                    </select>
                                </div>
                            </div>

                            <!-- Interactive Action Buttons -->
                            <div class="grid grid-cols-2 gap-2 pt-1">
                                <button type="button" @click="locateBarangayOnMap(selectedBarangay)" class="w-full py-2.5 px-3 rounded-xl text-xs font-bold bg-brand-600 hover:bg-brand-700 text-white flex items-center justify-center gap-1.5 shadow-sm transition-all active:scale-95 cursor-pointer">
                                    <i data-lucide="map-pin" class="w-3.5 h-3.5"></i>
                                    <span>Track on Map</span>
                                </button>
                                <a href="#schedules" class="w-full py-2.5 px-3 rounded-xl text-xs font-bold bg-slate-100 hover:bg-slate-200 text-slate-700 flex items-center justify-center gap-1.5 border border-slate-200 transition-all active:scale-95 text-center">
                                    <i data-lucide="calendar" class="w-3.5 h-3.5 text-brand-600"></i>
                                    <span>View Schedule</span>
                                </a>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- SECTION: LIVE INTERACTIVE TRUCK TRACKING MAP -->
    <section id="live-tracker" class="py-16 bg-white border-t border-slate-200/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div data-morph="up" class="flex flex-col md:flex-row md:items-end justify-between mb-8 gap-4">
                <div>
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-lg bg-brand-50 text-brand-700 text-xs font-bold mb-2">
                        <i data-lucide="map-pin" class="w-3.5 h-3.5"></i>
                        <span>VALENCIA CITY GIS FLEET</span>
                    </div>
                    <h2 class="font-heading text-3xl font-extrabold text-slate-900">
                        Live Garbage Truck Tracking Map
                    </h2>
                    <p class="text-sm text-slate-600 mt-1">
                        Real-time GPS positioning of CENRO collection vehicles across all 31 barangays.
                    </p>
                </div>

                <!-- Controls & Simulator Toggles -->
                <div class="flex flex-wrap items-center gap-3">
                    <button @click="toggleSimulation()" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold transition-all shadow-sm"
                        :class="isSimulating ? 'bg-amber-500 text-white shadow-amber-500/30' : 'bg-slate-100 hover:bg-slate-200 text-slate-700'">
                        <i data-lucide="play" class="w-3.5 h-3.5" x-show="!isSimulating"></i>
                        <i data-lucide="pause" class="w-3.5 h-3.5" x-show="isSimulating"></i>
                        <span x-text="isSimulating ? 'Simulation Running...' : 'Start GPS Simulation'"></span>
                    </button>

                    <button @click="resetMapView()" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50 shadow-xs">
                        <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                        <span>Center Valencia</span>
                    </button>
                </div>
            </div>

            <!-- Map Container & Active Fleet List -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                
                <!-- Map Left: The Leaflet Canvas -->
                <div data-morph="depth" data-morph-once class="lg:col-span-8 rounded-3xl overflow-hidden border border-slate-200 shadow-xl relative bg-slate-100">
                    <div id="valenciaMap" class="w-full h-[520px] z-10"></div>
                    
                    <!-- Map Floating Legend -->
                    <div class="absolute bottom-4 left-4 z-20 bg-white/95 backdrop-blur-md px-3.5 py-2.5 rounded-xl shadow-lg border border-slate-200 text-xs flex flex-wrap gap-4 items-center">
                        <div class="flex items-center gap-1.5">
                            <span class="w-3 h-3 rounded-full bg-emerald-500"></span>
                            <span class="font-semibold text-slate-700">Active Truck (In Route)</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <span class="w-3 h-3 rounded-full bg-sky-500"></span>
                            <span class="font-semibold text-slate-700">Barangay Center</span>
                        </div>
                    </div>
                </div>

                <!-- Map Right: Active Trucks & Quick Focus Cards -->
                <div data-morph="right" data-morph-delay="100" class="lg:col-span-4 space-y-4">
                    <div class="bg-slate-50 rounded-3xl p-5 border border-slate-200 shadow-sm">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="font-heading font-bold text-slate-900 text-sm">Active Fleet (<span x-text="trucks.length"></span> Trucks)</h3>
                            <span class="text-xs text-brand-600 font-semibold">Live Feed</span>
                        </div>

                        <div class="space-y-3 max-h-[420px] overflow-y-auto custom-scrollbar pr-1">
                            <template x-for="truck in trucks" :key="truck.id">
                                <div @click="focusTruck(truck)" class="morph-card p-3.5 bg-white rounded-2xl border border-slate-200/80 hover:border-brand-500 cursor-pointer group">
                                    <div class="flex items-start justify-between">
                                        <div class="flex items-center gap-2.5">
                                            <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold text-xs group-hover:bg-brand-600 group-hover:text-white transition-colors">
                                                <i data-lucide="truck" class="w-4 h-4"></i>
                                            </div>
                                            <div>
                                                <h4 class="font-bold text-slate-800 text-xs" x-text="truck.name"></h4>
                                                <p class="text-[11px] text-slate-500" x-text="'Plate: ' + truck.plate"></p>
                                            </div>
                                        </div>
                                        <span class="text-[10px] font-bold px-2 py-0.5 rounded-full" 
                                            :class="truck.status === 'In Route' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800'"
                                            x-text="truck.status">
                                        </span>
                                    </div>
                                    <div class="mt-2.5 pt-2 border-t border-slate-100 flex items-center justify-between text-[11px]">
                                        <span class="text-slate-500 flex items-center gap-1">
                                            <i data-lucide="map-pin" class="w-3 h-3 text-brand-500"></i>
                                            <span x-text="truck.currentArea"></span>
                                        </span>
                                        <span class="font-semibold text-brand-700" x-text="truck.wasteType"></span>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </section>

    <!-- SECTION: BARANGAY SCHEDULES & WASTE CALENDAR -->
    <section id="schedules" class="py-16 bg-slate-50 border-t border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div data-morph="up" class="text-center max-w-3xl mx-auto mb-12">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-lg bg-brand-100 text-brand-800 text-xs font-bold mb-2">
                    <i data-lucide="calendar-days" class="w-3.5 h-3.5"></i>
                    <span>ECOLOGICAL SOLID WASTE CALENDAR</span>
                </div>
                <h2 class="font-heading text-3xl sm:text-4xl font-extrabold text-slate-900">
                    Collection Schedules by Barangay
                </h2>
                <p class="text-slate-600 mt-2 text-sm sm:text-base">
                    Strict "No Segregation, No Collection" policy pursuant to City Ordinance and RA 9003.
                </p>
            </div>

            <!-- Barangay Selector & Schedule Card Display -->
            <div data-morph="scale" class="bg-white rounded-3xl p-6 sm:p-8 shadow-xl border border-slate-200/80 mb-10">
                <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-center">
                    
                    <div class="md:col-span-5 space-y-2">
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Select Your Barangay (31 Barangays)</label>
                        <select x-model="selectedBarangay" @change="updateBarangaySchedule()" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-base font-bold text-slate-800 focus:ring-2 focus:ring-brand-500 focus:outline-none">
                            <template x-for="b in barangayList" :key="b.name">
                                <option :value="b.name" x-text="b.name"></option>
                            </template>
                        </select>
                        <p class="text-xs text-slate-500">Currently showing: <span class="font-bold text-brand-600" x-text="selectedBarangay"></span></p>
                    </div>

                    <div class="md:col-span-7 bg-brand-50/70 rounded-2xl p-4 sm:p-5 border border-brand-100 flex flex-wrap items-center justify-between gap-4">
                        <div>
                            <span class="text-xs font-semibold text-brand-800 uppercase tracking-wider">Barangay Zone</span>
                            <h4 class="font-heading font-extrabold text-xl text-slate-900" x-text="'Brgy. ' + currentScheduleData.name"></h4>
                            <p class="text-xs text-slate-600" x-text="'Cluster: ' + currentScheduleData.cluster + ' • Assigned: ' + currentScheduleData.truck"></p>
                        </div>
                        <div class="flex gap-2">
                            <button @click="locateBarangayOnMap(currentScheduleData.name)" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold bg-gradient-to-r from-brand-600 to-emerald-600 hover:from-brand-700 hover:to-emerald-700 text-white shadow-md shadow-brand-600/20 hover:shadow-lg hover:scale-105 transition-all">
                                <i data-lucide="map" class="w-4 h-4"></i>
                                <span>Live Truck Map</span>
                            </button>
                        </div>
                    </div>

                </div>

                <!-- Schedule Grid Days -->
                <div data-morph="stagger" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mt-8">
                    
                    <!-- Mon/Thu Biodegradable -->
                    <div class="p-4 rounded-2xl border border-emerald-200 bg-emerald-50/50 space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-emerald-800 uppercase">Mon & Thu</span>
                            <span class="text-lg">🍏</span>
                        </div>
                        <h4 class="font-bold text-slate-900 text-sm">Biodegradable (Malata)</h4>
                        <p class="text-xs text-slate-600">Kitchen waste, fruit peelings, garden leaves, leftover food.</p>
                        <div class="pt-2 text-[11px] font-semibold text-emerald-700 flex items-center gap-1">
                            <i data-lucide="clock" class="w-3 h-3"></i> 6:00 AM - 11:00 AM
                        </div>
                    </div>

                    <!-- Tue/Fri Non-Biodegradable -->
                    <div class="p-4 rounded-2xl border border-sky-200 bg-sky-50/50 space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-sky-800 uppercase">Tue & Fri</span>
                            <span class="text-lg">🥫</span>
                        </div>
                        <h4 class="font-bold text-slate-900 text-sm">Residuals (Di-Malata)</h4>
                        <p class="text-xs text-slate-600">Non-recyclable wrappers, soiled packaging, styrofoam, rubber.</p>
                        <div class="pt-2 text-[11px] font-semibold text-sky-700 flex items-center gap-1">
                            <i data-lucide="clock" class="w-3 h-3"></i> 6:00 AM - 11:00 AM
                        </div>
                    </div>

                    <!-- Wednesday Recyclable -->
                    <div class="p-4 rounded-2xl border border-amber-200 bg-amber-50/50 space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-amber-800 uppercase">Wednesday</span>
                            <span class="text-lg">📦</span>
                        </div>
                        <h4 class="font-bold text-slate-900 text-sm">Recyclables (Mabaligya)</h4>
                        <p class="text-xs text-slate-600">Cardboard boxes, PET plastic bottles, tin cans, glass containers.</p>
                        <div class="pt-2 text-[11px] font-semibold text-amber-700 flex items-center gap-1">
                            <i data-lucide="clock" class="w-3 h-3"></i> 8:00 AM - 3:00 PM
                        </div>
                    </div>

                    <!-- Saturday Special/Commercial -->
                    <div class="p-4 rounded-2xl border border-rose-200 bg-rose-50/50 space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-rose-800 uppercase">Saturday</span>
                            <span class="text-lg">⚠️</span>
                        </div>
                        <h4 class="font-bold text-slate-900 text-sm">Special & Bulky Waste</h4>
                        <p class="text-xs text-slate-600">Electronic waste, broken appliances, light bulbs, commercial bins.</p>
                        <div class="pt-2 text-[11px] font-semibold text-rose-700 flex items-center gap-1">
                            <i data-lucide="clock" class="w-3 h-3"></i> 7:00 AM - 12:00 PM
                        </div>
                    </div>

                </div>

            </div>

        </div>
    </section>

    <!-- SECTION: CITIZEN REPORTING & COMPLAINT DESK -->
    <section id="report" class="py-16 bg-white border-t border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                
                <!-- Left: Why Report -->
                <div data-morph="left" class="lg:col-span-6 space-y-6">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-lg bg-rose-50 text-rose-700 text-xs font-bold">
                        <i data-lucide="alert-triangle" class="w-3.5 h-3.5"></i>
                        <span>CITIZEN COMPLAINT & INCIDENT DESK</span>
                    </div>

                    <h2 class="font-heading text-3xl sm:text-4xl font-extrabold text-slate-900">
                        Help Keep Valencia Clean. Report Missed Collections & Illegal Dumps.
                    </h2>

                    <p class="text-slate-600 text-base leading-relaxed">
                        Notice overflowing communal bins, missed purok collection schedules, or illegal dumping along roads and creeks in your barangay? Snap a photo and submit a report. CENRO dispatchers will review and assign cleanup teams.
                    </p>

                    <div data-morph="stagger" class="space-y-3">
                        <div class="morph-card flex items-start gap-3 p-3 bg-slate-50 rounded-xl border border-slate-100">
                            <div class="w-8 h-8 rounded-lg bg-brand-100 text-brand-700 flex items-center justify-center shrink-0 font-bold">1</div>
                            <div>
                                <h4 class="font-bold text-slate-800 text-xs">Snap & Pin Location</h4>
                                <p class="text-xs text-slate-500">Take a photo and select your barangay and purok landmark.</p>
                            </div>
                        </div>
                        <div class="morph-card flex items-start gap-3 p-3 bg-slate-50 rounded-xl border border-slate-100">
                            <div class="w-8 h-8 rounded-lg bg-brand-100 text-brand-700 flex items-center justify-center shrink-0 font-bold">2</div>
                            <div>
                                <h4 class="font-bold text-slate-800 text-xs">Instant Ticket ID</h4>
                                <p class="text-xs text-slate-500">Receive a reference number (e.g. VAL-2026-042) to track progress.</p>
                            </div>
                        </div>
                        <div class="morph-card flex items-start gap-3 p-3 bg-slate-50 rounded-xl border border-slate-100">
                            <div class="w-8 h-8 rounded-lg bg-brand-100 text-brand-700 flex items-center justify-center shrink-0 font-bold">3</div>
                            <div>
                                <h4 class="font-bold text-slate-800 text-xs">CENRO Action & Resolution</h4>
                                <p class="text-xs text-slate-500">CENRO sends a collection crew and updates resolution status with proof.</p>
                            </div>
                        </div>
                    </div>

                    <div class="pt-2">
                        <button @click="openReportModal = true" class="inline-flex items-center gap-2 px-6 py-3.5 rounded-xl font-bold bg-rose-600 hover:bg-rose-700 text-white shadow-lg shadow-rose-600/30 hover:scale-[1.02] transition-all">
                            <i data-lucide="plus-circle" class="w-5 h-5"></i>
                            <span>Submit a Waste Incident Report</span>
                        </button>
                    </div>
                </div>

                <!-- Right: Ticket Lookup Widget -->
                <div data-morph="right" data-morph-delay="120" class="lg:col-span-6">
                    <div class="morph-card bg-gradient-to-br from-slate-900 to-slate-800 rounded-3xl p-6 sm:p-8 text-white shadow-2xl">
                        
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-10 h-10 rounded-xl bg-brand-500/20 text-brand-400 flex items-center justify-center">
                                <i data-lucide="search-check" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <h3 class="font-heading font-bold text-lg">Track Existing Ticket</h3>
                                <p class="text-xs text-slate-400">Check the real-time status of your submitted complaint</p>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <div>
                                <label class="block text-xs font-semibold text-slate-300 mb-1.5">Enter Ticket Reference Number</label>
                                <div class="flex gap-2">
                                    <input type="text" 
                                           x-model="ticketSearchQuery" 
                                           @input="ticketError = ''"
                                           @keydown.enter="searchTicket()"
                                           placeholder="e.g. VC-2026-8841" 
                                           :class="ticketError ? 'border-rose-500 focus:ring-rose-500 ring-1 ring-rose-500/50' : 'border-slate-700 focus:ring-brand-500'"
                                           class="flex-1 bg-slate-800/90 border rounded-xl px-4 py-3 text-sm text-white placeholder:text-slate-500 focus:outline-none focus:ring-2 uppercase transition-all">
                                    <button @click="searchTicket()" class="px-5 py-3 rounded-xl font-bold bg-brand-600 hover:bg-brand-500 text-white text-sm transition-all shadow-md active:scale-95 cursor-pointer">
                                        Check
                                    </button>
                                </div>

                                <!-- Inline UI Notification (When Empty or Not Found) -->
                                <div x-show="ticketError" x-transition class="mt-2.5 p-3 rounded-xl bg-rose-500/15 border border-rose-500/30 text-rose-300 text-xs flex items-center justify-between gap-2">
                                    <div class="flex items-center gap-2">
                                        <i data-lucide="alert-circle" class="w-4 h-4 text-rose-400 shrink-0"></i>
                                        <span x-text="ticketError"></span>
                                    </div>
                                    <button type="button" @click="ticketError = ''" class="text-rose-400 hover:text-rose-200 p-0.5 cursor-pointer" title="Dismiss">
                                        <i data-lucide="x" class="w-3.5 h-3.5"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Sample Demo Quick Fill Buttons -->
                            <div class="flex flex-wrap items-center gap-2 pt-1 text-xs text-slate-400">
                                <span>Try live tickets:</span>
                                <button @click="ticketSearchQuery = 'VC-2026-8841'; ticketError = ''; searchTicket()" class="underline hover:text-brand-400 cursor-pointer">VC-2026-8841</button>
                                <span>•</span>
                                <button @click="ticketSearchQuery = 'VC-2026-8842'; ticketError = ''; searchTicket()" class="underline hover:text-brand-400 cursor-pointer">VC-2026-8842</button>
                                <span>•</span>
                                <button @click="ticketSearchQuery = 'VAL-2026-001'; ticketError = ''; searchTicket()" class="underline hover:text-brand-400 cursor-pointer">VAL-2026-001</button>
                            </div>

                            <!-- Ticket Result Box -->
                            <div x-show="ticketResult" x-transition class="mt-6 p-4 rounded-2xl bg-slate-800/80 border border-slate-700 space-y-3">
                                <div class="flex justify-between items-center">
                                    <span class="font-mono text-xs text-brand-400 font-bold" x-text="ticketResult ? ticketResult.id : ''"></span>
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold"
                                        :class="ticketResult && ticketResult.status === 'Resolved' ? 'bg-emerald-500/20 text-emerald-300' : 'bg-amber-500/20 text-amber-300'"
                                        x-text="ticketResult ? ticketResult.status : ''">
                                    </span>
                                </div>
                                <h4 class="font-bold text-sm text-white" x-text="ticketResult ? ticketResult.title : ''"></h4>
                                <p class="text-xs text-slate-300" x-text="ticketResult ? ticketResult.location : ''"></p>
                                
                                <!-- Attached Incident Photo Proof -->
                                <template x-if="ticketResult && ticketResult.photo">
                                    <div class="pt-2">
                                        <div class="flex items-center gap-1.5 text-[11px] text-slate-400 font-semibold mb-1.5">
                                            <i data-lucide="image" class="w-3.5 h-3.5 text-brand-400"></i>
                                            <span>Attached Incident Photo Proof:</span>
                                        </div>
                                        <div class="w-full h-40 rounded-xl overflow-hidden bg-slate-900 border border-slate-700">
                                            <img :src="ticketResult.photo" alt="Incident Photo Proof" class="w-full h-full object-cover">
                                        </div>
                                    </div>
                                </template>

                                <div class="text-[11px] text-slate-400 pt-2 border-t border-slate-700 flex justify-between">
                                    <span x-text="'Reported: ' + (ticketResult ? ticketResult.date : '')"></span>
                                    <span class="text-emerald-400 font-semibold" x-text="ticketResult ? ticketResult.action : ''"></span>
                                </div>
                            </div>

                        </div>

                    </div>
                </div>

            </div>

        </div>
    </section>

    <!-- SECTION: WASTE SEGREGATION GUIDE (RA 9003) -->
    <section id="segregation" class="py-16 bg-slate-50 border-t border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div data-morph="up" class="text-center max-w-3xl mx-auto mb-12">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-lg bg-emerald-100 text-emerald-800 text-xs font-bold mb-2">
                    <i data-lucide="sparkles" class="w-3.5 h-3.5"></i>
                    <span>RA 9003 SEGREGATION COMPLIANCE</span>
                </div>
                <h2 class="font-heading text-3xl font-extrabold text-slate-900">
                    Valencia Waste Segregation Standards
                </h2>
                <p class="text-slate-600 mt-2 text-sm">
                    Properly sorting at the household level ensures fast collection and protects our city landfill.
                </p>
            </div>

            <div data-morph="stagger" data-stagger-step="85" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                
                <!-- 1. Biodegradable -->
                <div class="morph-card bg-white rounded-3xl p-6 border-2 border-emerald-500 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold text-2xl mb-4">
                            🌱
                        </div>
                        <span class="text-xs font-bold text-emerald-700 uppercase tracking-wider">Green Bin / Container</span>
                        <h3 class="font-heading font-extrabold text-xl text-slate-900 mt-1">Biodegradable (Malata)</h3>
                        <ul class="mt-4 space-y-2 text-xs text-slate-600">
                            <li class="flex items-center gap-2"><i data-lucide="check" class="w-3.5 h-3.5 text-emerald-600"></i> Fruit & vegetable peelings</li>
                            <li class="flex items-center gap-2"><i data-lucide="check" class="w-3.5 h-3.5 text-emerald-600"></i> Leftover food & fish bones</li>
                            <li class="flex items-center gap-2"><i data-lucide="check" class="w-3.5 h-3.5 text-emerald-600"></i> Garden trimmings & dry leaves</li>
                            <li class="flex items-center gap-2"><i data-lucide="check" class="w-3.5 h-3.5 text-emerald-600"></i> Coffee grounds & eggshells</li>
                        </ul>
                    </div>
                    <div class="mt-6 pt-4 border-t border-slate-100 text-xs font-semibold text-emerald-800">
                        Collection: Every Mon & Thu
                    </div>
                </div>

                <!-- 2. Residual -->
                <div class="bg-white rounded-3xl p-6 border-2 border-sky-500 shadow-sm hover:shadow-md transition-all flex flex-col justify-between">
                    <div>
                        <div class="w-12 h-12 rounded-2xl bg-sky-100 text-sky-700 flex items-center justify-center font-bold text-2xl mb-4">
                            🥫
                        </div>
                        <span class="text-xs font-bold text-sky-700 uppercase tracking-wider">Blue/Black Bin</span>
                        <h3 class="font-heading font-extrabold text-xl text-slate-900 mt-1">Residuals (Di-Malata)</h3>
                        <ul class="mt-4 space-y-2 text-xs text-slate-600">
                            <li class="flex items-center gap-2"><i data-lucide="check" class="w-3.5 h-3.5 text-sky-600"></i> Candy wrappers & sachets</li>
                            <li class="flex items-center gap-2"><i data-lucide="check" class="w-3.5 h-3.5 text-sky-600"></i> Soiled plastic bags</li>
                            <li class="flex items-center gap-2"><i data-lucide="check" class="w-3.5 h-3.5 text-sky-600"></i> Worn-out clothes & rags</li>
                            <li class="flex items-center gap-2"><i data-lucide="check" class="w-3.5 h-3.5 text-sky-600"></i> Diapers & sanitary napkins</li>
                        </ul>
                    </div>
                    <div class="mt-6 pt-4 border-t border-slate-100 text-xs font-semibold text-sky-800">
                        Collection: Every Tue & Fri
                    </div>
                </div>

                <!-- 3. Recyclable -->
                <div class="bg-white rounded-3xl p-6 border-2 border-amber-500 shadow-sm hover:shadow-md transition-all flex flex-col justify-between">
                    <div>
                        <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-700 flex items-center justify-center font-bold text-2xl mb-4">
                            📦
                        </div>
                        <span class="text-xs font-bold text-amber-700 uppercase tracking-wider">Yellow Bin</span>
                        <h3 class="font-heading font-extrabold text-xl text-slate-900 mt-1">Recyclables (Mabaligya)</h3>
                        <ul class="mt-4 space-y-2 text-xs text-slate-600">
                            <li class="flex items-center gap-2"><i data-lucide="check" class="w-3.5 h-3.5 text-amber-600"></i> Clean PET bottles</li>
                            <li class="flex items-center gap-2"><i data-lucide="check" class="w-3.5 h-3.5 text-amber-600"></i> Cardboard boxes & cartons</li>
                            <li class="flex items-center gap-2"><i data-lucide="check" class="w-3.5 h-3.5 text-amber-600"></i> Aluminum & tin cans</li>
                            <li class="flex items-center gap-2"><i data-lucide="check" class="w-3.5 h-3.5 text-amber-600"></i> Clean glass bottles</li>
                        </ul>
                    </div>
                    <div class="mt-6 pt-4 border-t border-slate-100 text-xs font-semibold text-amber-800">
                        Collection: Every Wednesday
                    </div>
                </div>

                <!-- 4. Special / Hazardous -->
                <div class="bg-white rounded-3xl p-6 border-2 border-rose-500 shadow-sm hover:shadow-md transition-all flex flex-col justify-between">
                    <div>
                        <div class="w-12 h-12 rounded-2xl bg-rose-100 text-rose-700 flex items-center justify-center font-bold text-2xl mb-4">
                            ⚠️
                        </div>
                        <span class="text-xs font-bold text-rose-700 uppercase tracking-wider">Red Bin</span>
                        <h3 class="font-heading font-extrabold text-xl text-slate-900 mt-1">Special / Hazardous</h3>
                        <ul class="mt-4 space-y-2 text-xs text-slate-600">
                            <li class="flex items-center gap-2"><i data-lucide="check" class="w-3.5 h-3.5 text-rose-600"></i> Used batteries & cellphones</li>
                            <li class="flex items-center gap-2"><i data-lucide="check" class="w-3.5 h-3.5 text-rose-600"></i> Fluorescent lamps / bulbs</li>
                            <li class="flex items-center gap-2"><i data-lucide="check" class="w-3.5 h-3.5 text-rose-600"></i> Paint & chemical containers</li>
                            <li class="flex items-center gap-2"><i data-lucide="check" class="w-3.5 h-3.5 text-rose-600"></i> Medical sharps (properly capped)</li>
                        </ul>
                    </div>
                    <div class="mt-6 pt-4 border-t border-slate-100 text-xs font-semibold text-rose-800">
                        Collection: Every Saturday
                    </div>
                </div>

            </div>

        </div>
    </section>

    <!-- SECTION: ALL 31 BARANGAYS DIRECTORY -->
    <section id="directory" class="py-16 bg-white border-t border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div data-morph="up" class="flex flex-col md:flex-row md:items-end justify-between mb-8 gap-4">
                <div>
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-lg bg-brand-50 text-brand-700 text-xs font-bold mb-2">
                        <i data-lucide="building-2" class="w-3.5 h-3.5"></i>
                        <span>COMPLETE CITY DIRECTORY</span>
                    </div>
                    <h2 class="font-heading text-3xl font-extrabold text-slate-900">
                        All 31 Barangays of Valencia City
                    </h2>
                    <p class="text-sm text-slate-600 mt-1">
                        Click on any barangay to inspect schedule, assigned truck, and collection route checkpoints.
                    </p>
                </div>

                <!-- Search Input for Barangays -->
                <div class="w-full md:w-72">
                    <div class="relative">
                        <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                        <input type="text" x-model="directorySearch" placeholder="Search barangay..." class="w-full bg-slate-50 border border-slate-200 rounded-xl pl-10 pr-4 py-2.5 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-brand-500">
                    </div>
                </div>
            </div>

            <!-- 31 Barangays Grid -->
            <div data-morph="scale" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-3">
                <template x-for="b in filteredBarangays" :key="b.name">
                    <button @click="selectBarangayFromDirectory(b.name)" class="morph-card p-3 bg-slate-50 hover:bg-brand-50 hover:border-brand-300 border border-slate-200/80 rounded-2xl text-left group flex flex-col justify-between">
                        <div>
                            <span class="text-[10px] font-bold text-slate-400 group-hover:text-brand-600" x-text="b.cluster"></span>
                            <h4 class="font-bold text-slate-900 text-xs group-hover:text-brand-800 truncate" x-text="b.name"></h4>
                        </div>
                        <div class="mt-2 text-[10px] text-slate-500 flex items-center gap-1">
                            <i data-lucide="truck" class="w-3 h-3 text-emerald-600"></i>
                            <span x-text="b.truck"></span>
                        </div>
                    </button>
                </template>
            </div>

        </div>
    </section>

    <!-- FOOTER -->
    <footer class="bg-slate-900 text-slate-300 py-12 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div data-morph="stagger" class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
                
                <div class="space-y-3">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-lg bg-brand-600 flex items-center justify-center text-white font-bold">
                            <i data-lucide="truck" class="w-4 h-4"></i>
                        </div>
                        <span class="font-heading font-extrabold text-xl text-white">Valencia CleanTrack</span>
                    </div>
                    <p class="text-xs text-slate-400 leading-relaxed">
                        City Environment and Natural Resources Office (CENRO), City Government of Valencia, Province of Bukidnon, Philippines.
                    </p>
                </div>

                <div>
                    <h4 class="font-heading font-bold text-white text-sm mb-3">Quick Navigation</h4>
                    <ul class="space-y-2 text-xs">
                        <li><a href="#live-tracker" class="hover:text-brand-400">Live GPS Truck Map</a></li>
                        <li><a href="#schedules" class="hover:text-brand-400">31 Barangay Schedules</a></li>
                        <li><a href="#report" class="hover:text-brand-400">Report Waste / Missed Collection</a></li>
                        <li><a href="#segregation" class="hover:text-brand-400">RA 9003 Segregation Guide</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-heading font-bold text-white text-sm mb-3">Key Hotlines</h4>
                    <ul class="space-y-2 text-xs">
                        <li class="flex items-center gap-2"><i data-lucide="phone" class="w-3 h-3 text-brand-400"></i> CENRO: (088) 828-2124</li>
                        <li class="flex items-center gap-2"><i data-lucide="phone" class="w-3 h-3 text-brand-400"></i> CDRRMO Rescue: 0917-888-8888</li>
                        <li class="flex items-center gap-2"><i data-lucide="phone" class="w-3 h-3 text-brand-400"></i> City Hall Trunkline: (088) 828-2000</li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-heading font-bold text-white text-sm mb-3">LGU Portal Access</h4>
                    <p class="text-xs text-slate-400 mb-3">Authorized access for CENRO Staff, Barangay Captains, and Collection Drivers.</p>
                    <button @click="openPortalModal = true" class="w-full py-2.5 rounded-xl font-bold bg-slate-800 hover:bg-slate-700 border border-slate-700 text-white text-xs transition-all">
                        Launch Management Portals
                    </button>
                </div>

            </div>

            <div class="pt-8 border-t border-slate-800 text-center text-xs text-slate-500 flex flex-col sm:flex-row justify-between items-center gap-2">
                <span>© 2026 City Government of Valencia, Bukidnon. All rights reserved.</span>
                <span>Smart Waste Management & Tracking System</span>
            </div>
        </div>
    </footer>

    <!-- MODAL: REPORT WASTE / ILLEGAL DUMPING -->
    <div x-show="openReportModal" x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/70 backdrop-blur-xs">
        <div @click.away="openReportModal = false" class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl border border-slate-100 max-h-[90vh] overflow-y-auto custom-scrollbar">
            
            <div class="flex justify-between items-center pb-4 border-b border-slate-100">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center font-bold">
                        <i data-lucide="camera" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="font-heading font-bold text-slate-900 text-base">Submit Waste Report</h3>
                        <p class="text-xs text-slate-500">CENRO Valencia Dispatch Desk</p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" @click="fillDemoReport()" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200 shadow-xs transition-all active:scale-95" title="Auto-fill with sample incident data for demonstration">
                        <i data-lucide="sparkles" class="w-3.5 h-3.5 text-amber-600"></i>
                        <span>Auto-Fill Demo</span>
                    </button>
                    <button @click="openReportModal = false" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-100">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>
            </div>

            <form @submit.prevent="submitComplaintReport()" class="space-y-4 mt-4">
                
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Issue Category *</label>
                    <select x-model="reportForm.type" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-semibold text-slate-800 focus:ring-2 focus:ring-brand-500 focus:outline-none">
                        <option value="Uncollected Waste">Uncollected Waste (Missed Schedule)</option>
                        <option value="Illegal Dumping">Illegal Dump Site / Open Burning</option>
                        <option value="Overflowing Bin">Overflowing Communal / MRF Bin</option>
                        <option value="Road Inaccessible">Blocked / Inaccessible Garbage Truck Path</option>
                    </select>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Barangay *</label>
                        <select x-model="reportForm.barangay" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-semibold text-slate-800 focus:ring-2 focus:ring-brand-500 focus:outline-none">
                            <template x-for="b in barangayList" :key="b.name">
                                <option :value="b.name" x-text="b.name"></option>
                            </template>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Purok / Landmark *</label>
                        <input type="text" x-model="reportForm.purok" required placeholder="e.g. Purok 3 Near Chapel" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-slate-800 focus:ring-2 focus:ring-brand-500 focus:outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Description / Details *</label>
                    <textarea x-model="reportForm.details" required rows="3" placeholder="Describe the volume of waste, exact location landmarks..." class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-slate-800 focus:ring-2 focus:ring-brand-500 focus:outline-none"></textarea>
                </div>

                <!-- Interactive Photo Upload & Preview -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Attach Photo Proof (Optional)</label>
                    <input type="file" accept="image/*" @change="handlePhotoUpload($event)" x-ref="photoInput" class="hidden">
                    
                    <!-- Upload Error Notice -->
                    <div x-show="reportForm.photoError" x-cloak class="mb-2 p-2.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-medium flex items-center justify-between gap-2">
                        <span x-text="reportForm.photoError"></span>
                        <button type="button" @click="reportForm.photoError = ''" class="text-rose-500 hover:text-rose-700 font-bold">&times;</button>
                    </div>

                    <!-- Upload Dropzone (When No Photo Selected) -->
                    <div x-show="!reportForm.photoPreview" 
                         @click="$refs.photoInput.click()" 
                         class="border-2 border-dashed border-slate-200 hover:border-brand-500 rounded-2xl p-4 text-center bg-slate-50 hover:bg-brand-50/50 transition-all cursor-pointer group">
                        <div class="w-10 h-10 rounded-xl bg-slate-100 group-hover:bg-brand-100 text-slate-400 group-hover:text-brand-600 flex items-center justify-center mx-auto mb-1.5 transition-colors">
                            <i data-lucide="camera" class="w-5 h-5"></i>
                        </div>
                        <p class="text-xs text-slate-700 font-bold group-hover:text-brand-700 transition-colors">Click to capture or upload photo proof</p>
                        <p class="text-[10px] text-slate-400 mt-0.5">Supports JPG, PNG, WEBP up to 5MB</p>
                    </div>

                    <!-- Image Preview Card (When Photo is Attached) -->
                    <div x-show="reportForm.photoPreview" x-cloak class="rounded-2xl border border-emerald-200 bg-emerald-50/50 p-3 flex items-center gap-3">
                        <div class="relative w-14 h-14 rounded-xl overflow-hidden bg-slate-100 border border-slate-200 shrink-0 shadow-xs">
                            <img :src="reportForm.photoPreview" alt="Upload preview" class="w-full h-full object-cover">
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-1 text-emerald-700 text-xs font-bold">
                                <i data-lucide="check" class="w-3.5 h-3.5"></i>
                                <span>Photo Attached</span>
                            </div>
                            <p class="text-xs font-semibold text-slate-800 truncate" x-text="reportForm.photoName"></p>
                            <p class="text-[10px] text-slate-500" x-text="reportForm.photoSize"></p>
                        </div>
                        <button type="button" @click="removePhoto()" class="p-2 rounded-xl text-rose-500 hover:text-rose-700 hover:bg-rose-100/70 transition-colors shrink-0" title="Remove Photo">
                            <i data-lucide="x" class="w-4 h-4"></i>
                        </button>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Your Name (Optional)</label>
                        <input type="text" x-model="reportForm.name" placeholder="Resident Name" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-slate-800">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Phone Number (Optional)</label>
                        <input type="text" x-model="reportForm.phone" placeholder="09xxxxxxxxx" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-slate-800">
                    </div>
                </div>

                <div class="pt-3 flex gap-3">
                    <button type="button" @click="openReportModal = false" class="w-1/3 py-2.5 rounded-xl font-bold bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs">
                        Cancel
                    </button>
                    <button type="submit" class="w-2/3 py-2.5 rounded-xl font-bold bg-rose-600 hover:bg-rose-700 text-white text-xs shadow-md shadow-rose-600/30">
                        Submit Report & Get Ticket ID
                    </button>
                </div>

            </form>

        </div>
    </div>

    <!-- MODAL: REPORT SUBMISSION SUCCESS -->
    <div x-show="showSuccessModal" x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/70 backdrop-blur-xs">
        <div @click.away="showSuccessModal = false" class="bg-white rounded-3xl max-w-md w-full p-6 sm:p-8 shadow-2xl border border-slate-100 text-center relative overflow-hidden">
            
            <!-- Top Celebratory Accent Bar -->
            <div class="absolute top-0 left-0 right-0 h-2 bg-gradient-to-r from-emerald-500 via-brand-500 to-teal-500"></div>

            <!-- Icon -->
            <div class="w-16 h-16 rounded-3xl bg-emerald-100 text-emerald-600 flex items-center justify-center mx-auto mb-4 shadow-lg shadow-emerald-500/20">
                <i data-lucide="check-circle-2" class="w-8 h-8"></i>
            </div>

            <h3 class="font-heading font-extrabold text-slate-900 text-2xl">Report Submitted!</h3>
            <p class="text-xs text-slate-500 mt-1">CENRO Valencia City Dispatch Desk has received your incident report.</p>

            <!-- Ticket ID Copy Box -->
            <div class="mt-5 p-4 rounded-2xl bg-slate-50 border border-slate-200">
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block mb-1">Your Tracking Ticket Reference</span>
                <div class="flex items-center justify-center gap-2">
                    <span class="font-heading font-black text-2xl text-brand-700 tracking-wider font-mono select-all" x-text="lastSubmittedTicket ? lastSubmittedTicket.id : ''"></span>
                    <button type="button" @click="copyTicketId()" class="p-2 rounded-xl bg-white hover:bg-slate-100 border border-slate-200 text-slate-600 transition-colors shadow-xs cursor-pointer" title="Copy Ticket Reference">
                        <i data-lucide="copy" class="w-4 h-4" x-show="!copiedToast"></i>
                        <i data-lucide="check" class="w-4 h-4 text-emerald-600" x-show="copiedToast"></i>
                    </button>
                </div>
                <p x-show="copiedToast" x-transition class="text-[11px] text-emerald-600 font-bold mt-1">Copied to clipboard!</p>
            </div>

            <!-- Details Summary Chip -->
            <div class="mt-4 p-3 rounded-xl bg-emerald-50/70 border border-emerald-100 text-left text-xs space-y-1">
                <div class="flex justify-between items-center text-slate-600">
                    <span class="font-medium">Incident:</span>
                    <span class="font-bold text-slate-900" x-text="lastSubmittedTicket ? lastSubmittedTicket.title : ''"></span>
                </div>
                <div class="flex justify-between items-center text-slate-600">
                    <span class="font-medium">Location:</span>
                    <span class="font-bold text-slate-900 truncate max-w-[200px]" x-text="lastSubmittedTicket ? lastSubmittedTicket.location : ''"></span>
                </div>
                <div class="flex justify-between items-center text-slate-600" x-show="lastSubmittedTicket && lastSubmittedTicket.photo">
                    <span class="font-medium">Photo Proof:</span>
                    <span class="font-bold text-emerald-700 flex items-center gap-1">
                        <i data-lucide="image" class="w-3.5 h-3.5"></i> Attached
                    </span>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="mt-6 flex flex-col gap-2.5">
                <button type="button" @click="goToTrackTicket()" class="w-full py-3 rounded-xl font-bold bg-gradient-to-r from-brand-600 to-emerald-600 hover:from-brand-700 hover:to-emerald-700 text-white text-xs sm:text-sm shadow-md shadow-brand-600/30 transition-all flex items-center justify-center gap-2 cursor-pointer">
                    <i data-lucide="search" class="w-4 h-4"></i>
                    <span>Track Ticket Status Now</span>
                </button>
                <button type="button" @click="showSuccessModal = false" class="w-full py-2.5 rounded-xl font-semibold text-slate-500 hover:bg-slate-100 text-xs transition-colors cursor-pointer">
                    Close Window
                </button>
            </div>

        </div>
    </div>

    <!-- MODAL: LGU PORTALS / ROLE SELECTOR -->
    <div x-show="openPortalModal" x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/70 backdrop-blur-xs">
        <div @click.away="openPortalModal = false" class="bg-white rounded-3xl max-w-xl w-full p-6 sm:p-8 shadow-2xl border border-slate-100">
            
            <div class="flex justify-between items-center pb-4 border-b border-slate-100">
                <div>
                    <h3 class="font-heading font-bold text-slate-900 text-lg">Valencia LGU Management Portals</h3>
                    <p class="text-xs text-slate-500">Select your role to access management consoles</p>
                </div>
                <button @click="openPortalModal = false" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-100">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-6">
                
                <!-- CENRO Admin -->
                <div class="p-4 rounded-2xl bg-emerald-50/70 border border-emerald-200 hover:shadow-md transition-all flex flex-col justify-between text-center">
                    <div>
                        <div class="w-12 h-12 rounded-2xl bg-brand-600 text-white flex items-center justify-center mx-auto mb-3 font-bold">
                            <i data-lucide="shield-check" class="w-6 h-6"></i>
                        </div>
                        <h4 class="font-bold text-slate-900 text-sm">CENRO Admin</h4>
                        <p class="text-[11px] text-slate-600 mt-1">Fleet control, schedule matrix, citizen complaints triage & waste metrics.</p>
                    </div>
                    <a href="{{ route('admin.dashboard') }}" class="mt-4 block w-full py-2 text-center rounded-xl text-xs font-bold bg-brand-600 hover:bg-brand-700 text-white shadow-xs transition-all">
                        {{ auth()->check() && auth()->user()->role === 'cenro_admin' ? 'Open Admin Console →' : 'Sign In as Admin →' }}
                    </a>
                </div>

                <!-- Barangay Portal -->
                <div class="p-4 rounded-2xl bg-sky-50/70 border border-sky-200 hover:shadow-md transition-all flex flex-col justify-between text-center">
                    <div>
                        <div class="w-12 h-12 rounded-2xl bg-sky-600 text-white flex items-center justify-center mx-auto mb-3 font-bold">
                            <i data-lucide="building" class="w-6 h-6"></i>
                        </div>
                        <h4 class="font-bold text-slate-900 text-sm">Barangay LGU</h4>
                        <p class="text-[11px] text-slate-600 mt-1">Barangay Captain / Kagawad view for 31 Barangays & local collection points.</p>
                    </div>
                    <a href="{{ route('barangay.portal') }}" class="mt-4 block w-full py-2 text-center rounded-xl text-xs font-bold bg-sky-600 hover:bg-sky-700 text-white shadow-xs transition-all">
                        {{ auth()->check() && auth()->user()->role === 'barangay_lgu' ? 'Open Barangay LGU →' : 'Sign In as Barangay →' }}
                    </a>
                </div>

                <!-- Driver Console -->
                <div class="p-4 rounded-2xl bg-amber-50/70 border border-amber-200 hover:shadow-md transition-all flex flex-col justify-between text-center">
                    <div>
                        <div class="w-12 h-12 rounded-2xl bg-amber-600 text-white flex items-center justify-center mx-auto mb-3 font-bold">
                            <i data-lucide="truck" class="w-6 h-6"></i>
                        </div>
                        <h4 class="font-bold text-slate-900 text-sm">Driver Console</h4>
                        <p class="text-[11px] text-slate-600 mt-1">Mobile dispatch GPS broadcaster & route checkpoint progress logger.</p>
                    </div>
                    <a href="{{ route('driver.console') }}" class="mt-4 block w-full py-2 text-center rounded-xl text-xs font-bold bg-amber-600 hover:bg-amber-700 text-white shadow-xs transition-all">
                        {{ auth()->check() && auth()->user()->role === 'driver' ? 'Open Driver Console →' : 'Sign In as Driver →' }}
                    </a>
                </div>

            </div>

        </div>
    </div>

    <!-- APP JAVASCRIPT & LEAFLET ENGINE -->
    <script>
        function valenciaApp() {
            return {
                mobileMenuOpen: false,
                openReportModal: false,
                openPortalModal: false,
                showSuccessModal: false,
                lastSubmittedTicket: null,
                copiedToast: false,
                showEtaBanner: true,
                isSimulating: false,
                simInterval: null,
                selectedBarangay: 'Poblacion',
                directorySearch: '',
                ticketSearchQuery: '',
                ticketError: '',
                ticketResult: null,
                submittedTickets: [],
                activeAdvisories: [],
                dismissedAdvisoryBanner: false,

                reportForm: {
                    type: 'Uncollected Waste',
                    barangay: 'Poblacion',
                    purok: '',
                    details: '',
                    name: '',
                    phone: '',
                    photoPreview: null,
                    photoName: '',
                    photoSize: '',
                    photoError: '',
                },

                // All official 31 Barangays of Valencia City, Bukidnon with exact OpenStreetMap coordinates
                barangayList: [
                    { name: 'Bagontaas', lat: 7.94937, lng: 125.10761, cluster: 'North Cluster', truck: 'Truck 02' },
                    { name: 'Banlag', lat: 7.83301, lng: 125.16981, cluster: 'South Cluster', truck: 'Truck 04' },
                    { name: 'Barobo', lat: 7.90477, lng: 125.03364, cluster: 'West Cluster', truck: 'Truck 06' },
                    { name: 'Batangan', lat: 7.90455, lng: 125.11988, cluster: 'South-Central', truck: 'Truck 03' },
                    { name: 'Catumbalon', lat: 7.84838, lng: 125.10247, cluster: 'South Cluster', truck: 'Truck 04' },
                    { name: 'Colonia', lat: 7.98529, lng: 125.13627, cluster: 'North Cluster', truck: 'Truck 02' },
                    { name: 'Concepcion', lat: 7.88262, lng: 125.22158, cluster: 'East Cluster', truck: 'Truck 05' },
                    { name: 'Dagat-Kidavao', lat: 7.82581, lng: 125.13209, cluster: 'South Cluster', truck: 'Truck 04' },
                    { name: 'Guinoyoran', lat: 7.89540, lng: 124.99964, cluster: 'West Highland', truck: 'Truck 06' },
                    { name: 'Kahaponan', lat: 7.93945, lng: 125.15908, cluster: 'East Cluster', truck: 'Truck 05' },
                    { name: 'Laligan', lat: 7.88326, lng: 125.18457, cluster: 'East Cluster', truck: 'Truck 05' },
                    { name: 'Lilingayon', lat: 7.99284, lng: 124.97141, cluster: 'North-West Highland', truck: 'Truck 06' },
                    { name: 'Lourdes', lat: 7.89568, lng: 124.95150, cluster: 'West Highland', truck: 'Truck 06' },
                    { name: 'Lumbayao', lat: 7.94638, lng: 125.24503, cluster: 'East Cluster', truck: 'Truck 05' },
                    { name: 'Lumbo', lat: 7.89378, lng: 125.07525, cluster: 'Central-South', truck: 'Truck 01' },
                    { name: 'Lurogan', lat: 7.96679, lng: 125.04710, cluster: 'North-West', truck: 'Truck 06' },
                    { name: 'Maapag', lat: 7.86230, lng: 125.11005, cluster: 'South Sector', truck: 'Truck 04' },
                    { name: 'Mabuhay', lat: 7.84282, lng: 125.13683, cluster: 'South Sector', truck: 'Truck 04' },
                    { name: 'Mailag', lat: 7.97148, lng: 125.13817, cluster: 'North Cluster', truck: 'Truck 02' },
                    { name: 'Mt. Nebo', lat: 7.97186, lng: 124.98750, cluster: 'Highland Ridge', truck: 'Truck 06' },
                    { name: 'Nabag-o', lat: 7.96326, lng: 125.15771, cluster: 'North-East', truck: 'Truck 05' },
                    { name: 'Pinatilan', lat: 7.88362, lng: 125.11140, cluster: 'South-Central', truck: 'Truck 03' },
                    { name: 'Poblacion', lat: 7.91112, lng: 125.09337, cluster: 'Urban Core', truck: 'Truck 01' },
                    { name: 'San Carlos', lat: 7.96035, lng: 125.07347, cluster: 'North Cluster', truck: 'Truck 02' },
                    { name: 'San Isidro', lat: 7.96528, lng: 125.19158, cluster: 'East Cluster', truck: 'Truck 05' },
                    { name: 'Sinabuagan', lat: 7.94339, lng: 125.21759, cluster: 'East Cluster', truck: 'Truck 05' },
                    { name: 'Sinayawan', lat: 7.87019, lng: 125.14372, cluster: 'South Sector', truck: 'Truck 04' },
                    { name: 'Sugod', lat: 7.94170, lng: 125.12081, cluster: 'North-Central', truck: 'Truck 02' },
                    { name: 'Tongantongan', lat: 7.90892, lng: 125.16536, cluster: 'East Cluster', truck: 'Truck 03' },
                    { name: 'Tugaya', lat: 7.91458, lng: 125.01741, cluster: 'West-Central', truck: 'Truck 03' },
                    { name: 'Vintar', lat: 7.94426, lng: 125.17598, cluster: 'North-East', truck: 'Truck 05' },
                ],

                // Active CENRO Trucks
                trucks: [
                    { id: 1, name: 'Truck 01 (Poblacion / Central)', plate: 'VAL-701', status: 'In Route', currentArea: 'Poblacion Purok 4', wasteType: 'Biodegradable', lat: 7.91112, lng: 125.09337, angle: 0 },
                    { id: 2, name: 'Truck 02 (North Loop)', plate: 'VAL-702', status: 'In Route', currentArea: 'Bagontaas Highway', wasteType: 'Biodegradable', lat: 7.94937, lng: 125.10761, angle: 45 },
                    { id: 3, name: 'Truck 03 (South-Central)', plate: 'VAL-703', status: 'In Route', currentArea: 'Batangan Main', wasteType: 'Residuals', lat: 7.90455, lng: 125.11988, angle: 90 },
                    { id: 4, name: 'Truck 04 (South Sector)', plate: 'VAL-704', status: 'Standby MRF', currentArea: 'Dagat-Kidavao', wasteType: 'Recyclables', lat: 7.82581, lng: 125.13209, angle: 180 },
                    { id: 5, name: 'Truck 05 (East Agro Loop)', plate: 'VAL-705', status: 'In Route', currentArea: 'Kahaponan Junction', wasteType: 'Residuals', lat: 7.93945, lng: 125.15908, angle: 270 },
                    { id: 6, name: 'Truck 06 (Highland Ridge)', plate: 'VAL-706', status: 'Standby Landfill', currentArea: 'Lurogan MRF', wasteType: 'Biodegradable', lat: 7.96679, lng: 125.04710, angle: 120 },
                ],

                currentScheduleData: {
                    name: 'Poblacion',
                    cluster: 'Urban Core',
                    truck: 'Truck 01',
                },

                map: null,
                truckMarkers: {},
                barangayMarkers: {},

                get activeHeroBarangay() {
                    return this.barangayList.find(b => b.name === this.selectedBarangay) || this.barangayList[0];
                },

                get activeHeroTruck() {
                    const b = this.activeHeroBarangay;
                    const match = b && b.truck ? b.truck.match(/\d+/) : null;
                    const tId = match ? parseInt(match[0]) : 1;
                    return this.trucks.find(t => t.id === tId) || this.trucks[0];
                },

                get filteredBarangays() {
                    if (!this.directorySearch) return this.barangayList;
                    return this.barangayList.filter(b => b.name.toLowerCase().includes(this.directorySearch.toLowerCase()));
                },

                init() {
                    this.updateBarangaySchedule();
                    this.syncLiveStorage();

                    window.addEventListener('storage', () => this.syncLiveStorage());
                    setInterval(() => this.syncLiveStorage(), 3000);

                    this.$nextTick(() => {
                        this.initMap();
                        this.syncLiveStorage();
                        lucide.createIcons();
                    });
                },

                syncLiveStorage() {
                    // Fetch live database state (works across separate phones & computers)
                    fetch('/api/state', { headers: { 'Accept': 'application/json' } })
                        .then(r => r.ok ? r.json() : null)
                        .then(data => {
                            if (!data) return;

                            if (Array.isArray(data.advisories)) {
                                const prevId = this.activeAdvisories[0]?.id;
                                const newId = data.advisories[0]?.id;
                                if (newId && newId !== prevId) {
                                    this.dismissedAdvisoryBanner = false;
                                }
                                this.activeAdvisories = data.advisories;
                            }

                            if (Array.isArray(data.complaints) && data.complaints.length > 0) {
                                const mapped = data.complaints.map(c => ({
                                    id: c.code,
                                    code: c.code,
                                    reporter: c.reporter_name || 'Valencia Resident',
                                    phone: c.phone || '',
                                    barangay: c.barangay,
                                    address: c.address || c.purok || ('Brgy. ' + c.barangay),
                                    location: (c.purok ? c.purok + ', ' : '') + 'Brgy. ' + c.barangay,
                                    title: c.type,
                                    type: c.type,
                                    status: c.status || 'Pending',
                                    date: c.time || 'Today',
                                    action: c.action_note || ('Assigned unit: ' + (c.assigned_truck || 'Pending Dispatch')),
                                    photo: c.photo_url || null,
                                    details: c.details || '',
                                    assignedTruck: c.assigned_truck || null
                                }));
                                this.submittedTickets = mapped;
                                try { localStorage.setItem('valencia_citizen_tickets', JSON.stringify(mapped)); } catch (e) {}

                                if (this.ticketResult) {
                                    const updated = mapped.find(t => (t.id || t.code) === (this.ticketResult.id || this.ticketResult.code));
                                    if (updated) this.ticketResult = updated;
                                }
                            }

                            if (Array.isArray(data.trucks)) {
                                data.trucks.forEach(srvTruck => {
                                    const matchNum = (srvTruck.name || srvTruck.code || '').match(/\d+/);
                                    const tId = matchNum ? parseInt(matchNum[0], 10) : null;
                                    const localTruck = tId ? this.trucks.find(t => t.id === tId) : null;
                                    if (localTruck && srvTruck.lat && srvTruck.lng) {
                                        localTruck.lat = Number(srvTruck.lat);
                                        localTruck.lng = Number(srvTruck.lng);
                                        if (srvTruck.status) localTruck.status = srvTruck.status;
                                        if (srvTruck.next_barangay) localTruck.currentArea = 'Brgy. ' + srvTruck.next_barangay;
                                        if (this.truckMarkers && this.truckMarkers[localTruck.id]) {
                                            this.truckMarkers[localTruck.id].setLatLng([localTruck.lat, localTruck.lng]);
                                        }
                                    }
                                });
                            }
                        })
                        .catch(() => {
                            // Offline / localStorage fallback
                            try {
                                const stored = JSON.parse(localStorage.getItem('valencia_citizen_tickets') || '[]');
                                if (Array.isArray(stored) && stored.length > 0) {
                                    this.submittedTickets = stored;
                                    if (this.ticketResult) {
                                        const updated = stored.find(t => (t.id || t.code) === (this.ticketResult.id || this.ticketResult.code));
                                        if (updated) this.ticketResult = updated;
                                    }
                                }
                                const rawTel = localStorage.getItem('cleanTrack_driverTelemetry');
                                if (rawTel) {
                                    const tel = JSON.parse(rawTel);
                                    const matchNum = (tel.unitName || '').match(/\d+/);
                                    const tId = matchNum ? parseInt(matchNum[0], 10) : null;
                                    const truck = tId ? this.trucks.find(t => t.id === tId) : null;
                                    if (truck && tel.lat && tel.lng) {
                                        truck.lat = Number(tel.lat);
                                        truck.lng = Number(tel.lng);
                                        truck.status = 'In Route';
                                        if (tel.nextBarangay) truck.currentArea = 'Brgy. ' + tel.nextBarangay;
                                        if (this.truckMarkers && this.truckMarkers[truck.id]) {
                                            this.truckMarkers[truck.id].setLatLng([truck.lat, truck.lng]);
                                        }
                                    }
                                }
                            } catch (e) {}
                        });
                },

                initMap() {
                    // Center on Valencia City Hall / Poblacion (7.9111, 125.0934)
                    this.map = L.map('valenciaMap', {
                        center: [7.9111, 125.0934],
                        zoom: 13,
                        zoomControl: true,
                    });

                    // Base Tile Layers (100% Free - No API Key Required)
                    const streetLayer = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors | Valencia City CENRO',
                        maxZoom: 19
                    }).addTo(this.map);

                    const satelliteLayer = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                        attribution: '&copy; Esri, Maxar, Earthstar Geographics | Valencia City GIS',
                        maxZoom: 18
                    });

                    const topoLayer = L.tileLayer('https://{s}.tile.opentopomap.org/{z}/{x}/{y}.png', {
                        attribution: 'Map data: &copy; OpenStreetMap contributors, SRTM | OpenTopoMap',
                        maxZoom: 17
                    });

                    // Layer Control
                    const baseMaps = {
                        "🗺️ Street Map": streetLayer,
                        "🛰️ Satellite Imagery": satelliteLayer,
                        "⛰️ Terrain / Topo": topoLayer
                    };
                    L.control.layers(baseMaps, null, { position: 'topright' }).addTo(this.map);

                    // Add Barangay Centers
                    this.barangayList.forEach(b => {
                        const circle = L.circleMarker([b.lat, b.lng], {
                            radius: 6,
                            fillColor: '#0284c7',
                            color: '#ffffff',
                            weight: 2,
                            opacity: 1,
                            fillOpacity: 0.8
                        }).addTo(this.map);

                        circle.bindPopup(`
                            <div class="text-xs p-1 font-sans">
                                <span class="text-[10px] font-bold text-sky-600 uppercase">${b.cluster}</span>
                                <h4 class="font-bold text-slate-900 text-sm">Brgy. ${b.name}</h4>
                                <p class="text-slate-500 mt-1">Assigned Vehicle: <span class="font-semibold text-slate-800">${b.truck}</span></p>
                                <div class="mt-2 pt-1 border-t border-slate-200">
                                    <span class="text-[10px] bg-emerald-100 text-emerald-800 font-bold px-1.5 py-0.5 rounded">Schedule: Mon/Thu/Wed/Fri</span>
                                </div>
                            </div>
                        `);

                        this.barangayMarkers[b.name] = circle;
                    });

                    // Add Trucks with Custom Pulse HTML Markers
                    this.trucks.forEach(t => {
                        const truckIcon = L.divIcon({
                            className: 'custom-truck-marker',
                            html: `
                                <div class="relative flex items-center justify-center">
                                    <div class="pulse-ring bg-emerald-500"></div>
                                    <div class="w-9 h-9 rounded-2xl bg-emerald-600 border-2 border-white shadow-xl flex items-center justify-center text-white text-xs font-bold">
                                        🚛
                                    </div>
                                </div>
                            `,
                            iconSize: [36, 36],
                            iconAnchor: [18, 18],
                        });

                        const marker = L.marker([t.lat, t.lng], { icon: truckIcon }).addTo(this.map);

                        marker.bindPopup(`
                            <div class="text-xs p-1 font-sans">
                                <span class="px-2 py-0.5 bg-emerald-100 text-emerald-800 text-[10px] font-bold rounded-full">${t.status}</span>
                                <h4 class="font-bold text-slate-900 text-sm mt-1">${t.name}</h4>
                                <p class="text-slate-500">Plate: <span class="font-mono font-bold">${t.plate}</span></p>
                                <p class="text-slate-500">Current Area: <span class="font-semibold text-slate-800">${t.currentArea}</span></p>
                                <div class="mt-2 pt-1 border-t border-slate-100 flex justify-between items-center text-[10px]">
                                    <span class="text-emerald-700 font-bold">Waste: ${t.wasteType}</span>
                                    <span class="text-slate-400">ETA: ~8 mins</span>
                                </div>
                            </div>
                        `);

                        this.truckMarkers[t.id] = marker;
                    });
                },

                focusTruck(truck) {
                    if (this.map && this.truckMarkers[truck.id]) {
                        this.map.flyTo([truck.lat, truck.lng], 15, { duration: 1.2 });
                        this.truckMarkers[truck.id].openPopup();
                    }
                },

                locateBarangayOnMap(name) {
                    // Smoothly scroll to the Live Truck Map section
                    const trackerSection = document.getElementById('live-tracker');
                    if (trackerSection) {
                        trackerSection.scrollIntoView({ behavior: 'smooth' });
                    }

                    const b = this.barangayList.find(item => item.name === name);
                    if (b && this.map) {
                        setTimeout(() => {
                            this.map.invalidateSize();
                            this.map.flyTo([b.lat, b.lng], 15, { duration: 1.2 });
                            if (this.barangayMarkers[name]) {
                                this.barangayMarkers[name].openPopup();
                            }
                        }, 350);
                    }
                },

                updateBarangaySchedule() {
                    const b = this.barangayList.find(item => item.name === this.selectedBarangay);
                    if (b) {
                        this.currentScheduleData = {
                            name: b.name,
                            cluster: b.cluster,
                            truck: b.truck,
                        };
                    }
                    this.$nextTick(() => {
                        if (window.lucide) lucide.createIcons();
                    });
                },

                selectBarangayFromDirectory(name) {
                    this.selectedBarangay = name;
                    this.updateBarangaySchedule();
                    window.location.hash = '#schedules';
                },

                resetMapView() {
                    if (this.map) {
                        this.map.flyTo([7.9111, 125.0934], 13, { duration: 1 });
                    }
                },

                toggleSimulation() {
                    this.isSimulating = !this.isSimulating;
                    if (this.isSimulating) {
                        this.startGpsSimulation();
                    } else {
                        clearInterval(this.simInterval);
                    }
                },

                startSimulationAndNavigate() {
                    if (!this.isSimulating) {
                        this.isSimulating = true;
                        this.startGpsSimulation();
                    }
                    const trackerSection = document.getElementById('live-tracker');
                    if (trackerSection) {
                        trackerSection.scrollIntoView({ behavior: 'smooth' });
                    }
                    if (this.map) {
                        setTimeout(() => {
                            this.map.invalidateSize();
                        }, 350);
                    }
                    this.$nextTick(() => {
                        if (window.lucide) lucide.createIcons();
                    });
                },

                startGpsSimulation() {
                    this.simInterval = setInterval(() => {
                        this.trucks.forEach(t => {
                            // Slight simulated GPS drift along circular route
                            t.angle = (t.angle + 5) % 360;
                            const rad = t.angle * (Math.PI / 180);
                            const deltaLat = Math.sin(rad) * 0.0008;
                            const deltaLng = Math.cos(rad) * 0.0008;

                            const newLat = t.lat + deltaLat;
                            const newLng = t.lng + deltaLng;

                            if (this.truckMarkers[t.id]) {
                                this.truckMarkers[t.id].setLatLng([newLat, newLng]);
                            }
                        });
                    }, 1000);
                },

                handlePhotoUpload(event) {
                    this.reportForm.photoError = '';
                    const file = event.target.files ? event.target.files[0] : null;
                    if (!file) return;

                    // Validate file size: 5MB maximum
                    if (file.size > 5 * 1024 * 1024) {
                        this.reportForm.photoError = 'Image size exceeds 5MB limit. Please select a smaller photo.';
                        event.target.value = '';
                        return;
                    }

                    // Validate file type
                    if (!file.type.startsWith('image/')) {
                        this.reportForm.photoError = 'Please select a valid image file (JPG, PNG, WEBP, etc.).';
                        event.target.value = '';
                        return;
                    }

                    this.reportForm.photoFile = file;
                    this.reportForm.photoName = file.name;
                    const sizeInMB = (file.size / (1024 * 1024)).toFixed(2);
                    this.reportForm.photoSize = sizeInMB > 0.09 ? `${sizeInMB} MB` : `${Math.round(file.size / 1024)} KB`;

                    const reader = new FileReader();
                    reader.onload = (e) => {
                        const rawDataUrl = e.target.result;
                        // Compress image client-side (max 960px JPEG) for fast mobile uploads & persistent DB storage
                        const img = new Image();
                        img.onload = () => {
                            const maxDim = 960;
                            let w = img.width, h = img.height;
                            if (w > maxDim || h > maxDim) {
                                if (w > h) { h = Math.round((h * maxDim) / w); w = maxDim; }
                                else { w = Math.round((w * maxDim) / h); h = maxDim; }
                            }
                            const canvas = document.createElement('canvas');
                            canvas.width = w;
                            canvas.height = h;
                            const ctx = canvas.getContext('2d');
                            ctx.drawImage(img, 0, 0, w, h);
                            this.reportForm.photoPreview = canvas.toDataURL('image/jpeg', 0.72);
                            this.$nextTick(() => {
                                if (window.lucide) lucide.createIcons();
                            });
                        };
                        img.onerror = () => {
                            this.reportForm.photoPreview = rawDataUrl;
                            this.$nextTick(() => { if (window.lucide) lucide.createIcons(); });
                        };
                        img.src = rawDataUrl;
                    };
                    reader.readAsDataURL(file);
                },

                removePhoto() {
                    this.reportForm.photoFile = null;
                    this.reportForm.photoPreview = null;
                    this.reportForm.photoName = '';
                    this.reportForm.photoSize = '';
                    if (this.$refs.photoInput) {
                        this.$refs.photoInput.value = '';
                    }
                    this.$nextTick(() => {
                        if (window.lucide) lucide.createIcons();
                    });
                },

                async searchTicket() {
                    this.ticketError = '';
                    const q = this.ticketSearchQuery.trim().toUpperCase();

                    if (!q) {
                        this.ticketError = 'Please enter a ticket reference number (e.g. VC-2026-8841).';
                        this.ticketResult = null;
                        this.$nextTick(() => { if (window.lucide) lucide.createIcons(); });
                        return;
                    }

                    // 1. Live Database API lookup (real cross-device status tracking!)
                    try {
                        const res = await fetch('/api/complaints/' + encodeURIComponent(q), {
                            headers: { 'Accept': 'application/json' }
                        });
                        if (res.ok) {
                            const data = await res.json();
                            if (data && data.complaint) {
                                const c = data.complaint;
                                this.ticketResult = {
                                    id: c.code,
                                    code: c.code,
                                    title: c.type,
                                    location: (c.purok ? c.purok + ', ' : '') + 'Brgy. ' + c.barangay,
                                    status: c.status,
                                    date: c.time || 'Today',
                                    action: c.action_note || ('Assigned unit: ' + (c.assigned_truck || 'Pending Dispatch')),
                                    photo: c.photo_url || null,
                                };
                                this.ticketError = '';
                                this.$nextTick(() => { if (window.lucide) lucide.createIcons(); });
                                return;
                            }
                        }
                    } catch (e) {}

                    // 2. Fallback: localStorage or built-in sample codes
                    try {
                        const fresh = JSON.parse(localStorage.getItem('valencia_citizen_tickets') || '[]');
                        if (Array.isArray(fresh) && fresh.length > 0) {
                            this.submittedTickets = fresh;
                        }
                    } catch (e) {}

                    const localTicket = this.submittedTickets.find(t => (t.id || t.code) === q);
                    if (localTicket) {
                        this.ticketResult = localTicket;
                        this.ticketError = '';
                        this.$nextTick(() => { if (window.lucide) lucide.createIcons(); });
                        return;
                    }

                    if (q === 'VAL-2026-001') {
                        this.ticketResult = {
                            id: 'VAL-2026-001',
                            title: 'Missed Collection in Purok 2, Poblacion',
                            location: 'Near Central Elementary School, Poblacion',
                            status: 'In Progress',
                            date: 'August 28, 2026 • 8:30 AM',
                            action: 'Truck 01 dispatched for priority pickup',
                            photo: 'https://images.unsplash.com/photo-1530587191325-3db32d826c18?auto=format&fit=crop&w=600&q=80',
                        };
                        this.ticketError = '';
                    } else if (q === 'VAL-2026-002') {
                        this.ticketResult = {
                            id: 'VAL-2026-002',
                            title: 'Illegal Dumping / Plastic Waste on Creek',
                            location: 'Purok 5, Bagontaas Highway',
                            status: 'Resolved',
                            date: 'August 27, 2026 • 2:15 PM',
                            action: 'CENRO inspection completed & waste cleared',
                            photo: 'https://images.unsplash.com/photo-1605600659908-0ef719419d41?auto=format&fit=crop&w=600&q=80',
                        };
                        this.ticketError = '';
                    } else {
                        this.ticketError = 'Ticket reference not found. Try VC-2026-8841, VC-2026-8842, or your submitted reference ID.';
                        this.ticketResult = null;
                    }

                    this.$nextTick(() => {
                        if (window.lucide) lucide.createIcons();
                    });
                },

                async submitComplaintReport() {
                    const randomId = 'VC-2026-' + Math.floor(1000 + Math.random() * 9000);
                    let savedCode = randomId;
                    let savedPhotoUrl = this.reportForm.photoPreview || null;
                    let savedAssignedTruck = null;

                    // Persist directly to Laravel Database + real multipart photo upload
                    try {
                        const fd = new FormData();
                        fd.append('code', randomId);
                        fd.append('reporter_name', this.reportForm.name || ('Resident of ' + this.reportForm.barangay));
                        fd.append('phone', this.reportForm.phone || '');
                        fd.append('barangay', this.reportForm.barangay);
                        fd.append('purok', this.reportForm.purok || 'Barangay Proper');
                        fd.append('address', (this.reportForm.purok ? this.reportForm.purok + ', ' : '') + 'Brgy. ' + this.reportForm.barangay);
                        fd.append('type', this.reportForm.type);
                        fd.append('details', this.reportForm.details || 'Submitted via Citizen Public Portal');
                        if (this.reportForm.photoPreview) {
                            fd.append('photo_url', this.reportForm.photoPreview);
                        }
                        if (this.reportForm.photoFile) {
                            fd.append('photo', this.reportForm.photoFile);
                        }

                        const res = await fetch('/api/complaints', {
                            method: 'POST',
                            headers: { 'Accept': 'application/json' },
                            body: fd
                        });
                        if (res.ok) {
                            const data = await res.json();
                            if (data && data.complaint) {
                                savedCode = data.complaint.code;
                                savedPhotoUrl = data.complaint.photo_url || savedPhotoUrl;
                                savedAssignedTruck = data.complaint.assigned_truck || null;
                            }
                        }
                    } catch (e) {
                        console.error('Server complaint upload fallback:', e);
                    }

                    this.ticketSearchQuery = savedCode;

                    const newTicket = {
                        id: savedCode,
                        code: savedCode,
                        reporter: this.reportForm.name || 'Resident of ' + this.reportForm.barangay,
                        phone: this.reportForm.phone || '0917-xxx-xxxx',
                        barangay: this.reportForm.barangay,
                        address: (this.reportForm.purok ? this.reportForm.purok + ', ' : '') + 'Brgy. ' + this.reportForm.barangay,
                        location: (this.reportForm.purok ? this.reportForm.purok + ', ' : '') + 'Brgy. ' + this.reportForm.barangay,
                        title: this.reportForm.type,
                        type: this.reportForm.type,
                        status: 'Pending',
                        date: 'Today • Just now',
                        action: savedAssignedTruck ? `Logged to CENRO DB • Auto-routed to ${savedAssignedTruck}` : 'Awaiting CENRO inspection and truck dispatch',
                        photo: savedPhotoUrl || 'https://images.unsplash.com/photo-1605600659873-d808a13e4d2a?w=400&q=80',
                        details: this.reportForm.details,
                        notes: this.reportForm.details || 'Submitted via Citizen Public Portal',
                        timestamp: 'Today, Just now',
                        assignedTruck: savedAssignedTruck
                    };

                    this.ticketResult = newTicket;
                    this.submittedTickets.unshift(newTicket);
                    this.lastSubmittedTicket = newTicket;

                    try {
                        const existing = JSON.parse(localStorage.getItem('valencia_citizen_tickets') || '[]');
                        existing.unshift(newTicket);
                        localStorage.setItem('valencia_citizen_tickets', JSON.stringify(existing));
                    } catch (e) {}

                    this.openReportModal = false;
                    this.showSuccessModal = true;

                    this.reportForm.purok = '';
                    this.reportForm.details = '';
                    this.removePhoto();

                    this.$nextTick(() => {
                        if (window.lucide) lucide.createIcons();
                    });
                },

                copyTicketId() {
                    if (!this.lastSubmittedTicket) return;
                    navigator.clipboard.writeText(this.lastSubmittedTicket.id);
                    this.copiedToast = true;
                    setTimeout(() => { this.copiedToast = false; }, 2000);
                    this.$nextTick(() => { if (window.lucide) lucide.createIcons(); });
                },

                goToTrackTicket() {
                    this.showSuccessModal = false;
                    const reportSection = document.getElementById('report');
                    if (reportSection) {
                        reportSection.scrollIntoView({ behavior: 'smooth' });
                    }
                    this.$nextTick(() => {
                        if (window.lucide) lucide.createIcons();
                    });
                },

                fillDemoReport() {
                    this.reportForm.type = 'Uncollected Waste';
                    this.reportForm.barangay = 'Poblacion';
                    this.reportForm.purok = 'Purok 4 - Near Rizal St. Chapel';
                    this.reportForm.details = 'Biodegradable garbage bags left uncollected on the curb since 7:00 AM morning schedule. Stray dogs are beginning to rip the bags.';
                    this.reportForm.name = 'Juan Dela Cruz';
                    this.reportForm.phone = '0917-829-4102';
                    this.reportForm.photoPreview = 'https://images.unsplash.com/photo-1530587191325-3db32d826c18?auto=format&fit=crop&w=600&q=80';
                    this.reportForm.photoName = 'waste_purok4_corner.jpg';
                    this.reportForm.photoSize = '1.24 MB';

                    this.$nextTick(() => {
                        if (window.lucide) lucide.createIcons();
                    });
                },

                locateTruckFromBanner(truckId = 1) {
                    const trackerSection = document.getElementById('live-tracker');
                    if (trackerSection) {
                        trackerSection.scrollIntoView({ behavior: 'smooth' });
                    }
                    const truck = this.trucks.find(t => t.id === truckId) || this.trucks[0];
                    setTimeout(() => {
                        if (this.map) {
                            this.map.invalidateSize();
                            this.focusTruck(truck);
                        }
                    }, 400);
                }
            }
        }
    </script>
</body>
</html>
