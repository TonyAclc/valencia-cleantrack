<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Driver Mobile Console — Valencia CleanTrack</title>

    <!-- Tailwind CSS (CDN) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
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

    <!-- Shared Scroll-Morph & Motion Engine -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script defer src="{{ asset('js/motion.js') }}"></script>

    <style>
        [x-cloak] { display: none !important; }
        body { -webkit-tap-highlight-color: transparent; }
    </style>
</head>
<body class="min-h-screen antialiased font-sans transition-colors duration-300"
      :class="darkMode ? 'dark bg-slate-950 text-slate-100' : 'bg-slate-200/70 text-slate-800'"
      x-data="driverConsole()" x-init="initConsole()" x-cloak>

<!-- Outer Desktop Centering Frame (Full-Bleed in Desktop Mode or Mobile Android) -->
<div class="min-h-screen mx-auto flex flex-col transition-all duration-300 relative"
     :class="[
         wideMode ? 'w-full max-w-none' : 'max-w-md',
         darkMode
             ? (wideMode ? 'bg-slate-900' : 'bg-slate-900 sm:border-x sm:border-slate-800 sm:shadow-2xl')
             : (wideMode ? 'bg-slate-50' : 'bg-slate-50 sm:border-x sm:border-slate-200/90 sm:shadow-xl')
     ]">

    <!-- ======================================================== -->
    <!-- TOP STICKY DRIVER HEADER (ADAPTIVE PHONE / DESKTOP)      -->
    <!-- ======================================================== -->
    <header data-scroll-header class="sticky top-0 z-30 border-b transition-colors"
            :class="[
                wideMode ? 'px-5 lg:px-8 py-2.5' : 'px-4 py-3',
                darkMode ? 'bg-slate-900/95 border-slate-800' : 'bg-white/95 border-slate-200/90'
            ]">
        <div :class="wideMode ? 'max-w-[1440px] mx-auto' : ''">
            <div class="flex items-center justify-between gap-3">
                <!-- Left: Clickable Driver Profile Identity & Inline Truck Pill (Desktop) -->
                <div class="flex items-center gap-2.5 min-w-0">
                    <button type="button" @click="openDriverProfile()" class="flex items-center gap-2.5 min-w-0 text-left group rounded-xl pr-1.5 transition" title="View Driver Profile">
                        <div class="relative shrink-0">
                            <div class="w-9 h-9 rounded-xl bg-emerald-600 group-hover:bg-emerald-700 text-white flex items-center justify-center font-heading font-extrabold text-xs shadow-xs transition"
                                 x-text="driverProfile.initials || 'DR'">DR</div>
                            <span class="w-2.5 h-2.5 rounded-full border-2 absolute -bottom-0.5 -right-0.5"
                                  :class="[isBroadcasting ? 'bg-emerald-400 animate-pulse' : 'bg-emerald-500', darkMode ? 'border-slate-900' : 'border-white']"></span>
                        </div>
                        <div class="min-w-0">
                            <div class="flex items-center gap-1.5">
                                <h1 class="font-heading font-bold text-xs tracking-tight truncate group-hover:text-emerald-600 dark:group-hover:text-emerald-400 transition" :class="darkMode ? 'text-white' : 'text-slate-900'" x-text="driverProfile.name || activeUnit.driver">CleanTrack Driver</h1>
                                <span class="px-1.5 py-0.2 rounded text-[9px] font-bold uppercase tracking-wider shrink-0"
                                      :class="isBroadcasting ? 'bg-emerald-500/15 text-emerald-600 dark:text-emerald-400 border border-emerald-500/30' : 'bg-slate-200/80 text-slate-500 dark:bg-slate-800 dark:text-slate-400'"
                                      x-text="isBroadcasting ? 'LIVE GPS' : 'STANDBY'"></span>
                            </div>
                            <p class="text-[10px] truncate" :class="darkMode ? 'text-slate-400' : 'text-slate-500'" x-text="driverProfile.driver_id + ' • ' + activeUnit.plate + ' • View Profile'"></p>
                        </div>
                    </button>

                    <!-- Desktop Inline Truck & Day Pill -->
                    <div x-show="wideMode" class="hidden xl:flex items-center gap-2 ml-2 pl-3 border-l"
                         :class="darkMode ? 'border-slate-700' : 'border-slate-200'">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg border text-[11px] font-bold"
                              :class="darkMode ? 'bg-slate-800 border-slate-700 text-slate-100' : 'bg-emerald-50/70 border-emerald-200/80 text-slate-800'">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            <span x-text="activeUnit.name"></span>
                        </span>
                        <span class="text-[10px] font-bold px-2 py-1 rounded-lg bg-emerald-600 text-white" x-text="scheduleDay"></span>
                    </div>
                </div>

                <!-- Center: Desktop Top Tab Navigation (Replaces Bottom Phone Bar) -->
                <div x-show="wideMode" class="hidden sm:flex items-center gap-1 p-1 rounded-xl border"
                     :class="darkMode ? 'bg-slate-800/90 border-slate-700' : 'bg-slate-100/90 border-slate-200/80'">
                    <button @click="switchTab('route')"
                            class="px-3 py-1.5 rounded-lg text-xs font-semibold flex items-center gap-1.5 transition"
                            :class="activeTab === 'route'
                                ? (darkMode ? 'bg-slate-900 text-emerald-400 shadow-2xs font-bold' : 'bg-white text-emerald-700 shadow-2xs font-bold')
                                : (darkMode ? 'text-slate-400 hover:text-white' : 'text-slate-600 hover:text-slate-900')">
                        <i data-lucide="list-checks" class="w-3.5 h-3.5"></i>
                        <span>Route</span>
                    </button>
                    <button @click="switchTab('map')"
                            class="px-3 py-1.5 rounded-lg text-xs font-semibold flex items-center gap-1.5 transition"
                            :class="activeTab === 'map'
                                ? (darkMode ? 'bg-slate-900 text-emerald-400 shadow-2xs font-bold' : 'bg-white text-emerald-700 shadow-2xs font-bold')
                                : (darkMode ? 'text-slate-400 hover:text-white' : 'text-slate-600 hover:text-slate-900')">
                        <i data-lucide="map" class="w-3.5 h-3.5"></i>
                        <span>Live Map</span>
                    </button>
                    <button @click="switchTab('hazard')"
                            class="px-3 py-1.5 rounded-lg text-xs font-semibold flex items-center gap-1.5 transition"
                            :class="activeTab === 'hazard'
                                ? (darkMode ? 'bg-slate-900 text-rose-400 shadow-2xs font-bold' : 'bg-white text-rose-600 shadow-2xs font-bold')
                                : (darkMode ? 'text-slate-400 hover:text-white' : 'text-slate-600 hover:text-slate-900')">
                        <i data-lucide="alert-triangle" class="w-3.5 h-3.5"></i>
                        <span>Hazards</span>
                    </button>
                    <button @click="switchTab('dispatch')"
                            class="px-3 py-1.5 rounded-lg text-xs font-semibold flex items-center gap-1.5 transition relative"
                            :class="activeTab === 'dispatch'
                                ? (darkMode ? 'bg-slate-900 text-emerald-400 shadow-2xs font-bold' : 'bg-white text-emerald-700 shadow-2xs font-bold')
                                : (darkMode ? 'text-slate-400 hover:text-white' : 'text-slate-600 hover:text-slate-900')">
                        <i data-lucide="radio" class="w-3.5 h-3.5"></i>
                        <span>Dispatch</span>
                        <span x-show="(openReportsCount + barangayHaulRequests.length) > 0"
                              class="min-w-[16px] h-4 px-1 rounded-full bg-rose-600 text-white text-[9px] font-bold flex items-center justify-center"
                              x-text="openReportsCount + barangayHaulRequests.length"></span>
                    </button>
                </div>

                <!-- Right: Clock (Desktop), Notifications, Profile, Theme & Mode Toggles -->
                <div class="flex items-center shrink-0" :class="wideMode ? 'gap-1.5' : 'gap-1'">
                    <div x-show="wideMode" class="hidden lg:block px-2.5 py-1.5 rounded-lg border text-[11px] font-mono font-semibold"
                         :class="darkMode ? 'bg-slate-800 border-slate-700 text-slate-300' : 'bg-slate-50 border-slate-200 text-slate-600'"
                         x-text="currentTime">--:--</div>

                    <!-- Incoming Resident Reports Notification Bell -->
                    <button @click="incomingReportAlert = null; switchTab('dispatch')" class="relative w-8 h-8 rounded-lg flex items-center justify-center border transition"
                            :class="openReportsCount > 0
                                ? (darkMode ? 'bg-amber-950/60 border-amber-700 text-amber-400 hover:bg-amber-900/60' : 'bg-amber-50 border-amber-300 text-amber-700 hover:bg-amber-100')
                                : (darkMode ? 'bg-slate-800 border-slate-700 text-slate-300 hover:bg-slate-700' : 'bg-slate-50 border-slate-200 text-slate-600 hover:bg-slate-100')"
                            :title="openReportsCount > 0 ? (openReportsCount + ' Open Resident Report(s)') : 'No New Resident Reports'">
                        <i data-lucide="bell" class="w-3.5 h-3.5" :class="openReportsCount > 0 ? 'animate-bounce' : ''"></i>
                        <span x-show="openReportsCount > 0"
                              class="min-w-[15px] h-[15px] px-1 rounded-full bg-rose-600 text-white text-[9px] font-bold flex items-center justify-center absolute -top-1.5 -right-1.5 shadow-xs"
                              x-text="openReportsCount"></span>
                    </button>

                    <!-- Driver Profile Button (Desktop Only — in Phone Mode tap Avatar on left) -->
                    <button x-show="wideMode" @click="openDriverProfile()" class="w-8 h-8 rounded-lg flex items-center justify-center border transition"
                            :class="openProfileModal
                                ? 'bg-emerald-600 border-emerald-600 text-white'
                                : (darkMode ? 'bg-slate-800 border-slate-700 text-slate-300 hover:bg-slate-700' : 'bg-slate-50 border-slate-200 text-slate-600 hover:bg-slate-100')"
                            title="Driver Profile & Shift History">
                        <i data-lucide="user-circle-2" class="w-4 h-4"></i>
                    </button>

                    <!-- Day / Night Shift Toggle -->
                    <button @click="toggleDarkMode()" class="w-8 h-8 rounded-lg flex items-center justify-center border transition"
                            :class="darkMode ? 'bg-slate-800 border-slate-700 text-amber-400 hover:bg-slate-700' : 'bg-slate-50 border-slate-200 text-slate-600 hover:bg-slate-100'"
                            :title="darkMode ? 'Switch to Daylight Mode' : 'Switch to Night Shift Mode'">
                        <i data-lucide="sun" class="w-3.5 h-3.5" x-show="darkMode"></i>
                        <i data-lucide="moon" class="w-3.5 h-3.5" x-show="!darkMode"></i>
                    </button>

                    <!-- Desktop Fullscreen / Phone Mode Toggle (Icon-only in Phone Mode so header stays spacious) -->
                    <button @click="toggleWideMode()" class="hidden sm:flex h-8 rounded-lg items-center justify-center border text-[11px] font-semibold transition"
                            :class="[
                                wideMode ? 'px-2.5 gap-1.5 bg-emerald-600 border-emerald-600 text-white hover:bg-emerald-700' : 'w-8',
                                !wideMode ? (darkMode ? 'bg-slate-800 border-slate-700 text-slate-300 hover:bg-slate-700' : 'bg-slate-50 border-slate-200 text-slate-600 hover:bg-slate-100') : ''
                            ]"
                            :title="wideMode ? 'Switch to Phone Mode' : 'Switch to Desktop Fullscreen Mode'">
                        <i data-lucide="smartphone" class="w-3.5 h-3.5" x-show="wideMode"></i>
                        <i data-lucide="monitor" class="w-3.5 h-3.5" x-show="!wideMode"></i>
                        <span x-show="wideMode" class="hidden md:inline">Phone</span>
                    </button>

                    <!-- Change Password (Desktop Only — in Phone Mode accessible inside Driver Profile) -->
                    <button x-show="wideMode" @click="openPasswordModal = true" class="w-8 h-8 rounded-lg flex items-center justify-center border transition"
                            :class="darkMode ? 'bg-slate-800 border-slate-700 text-slate-300 hover:bg-slate-700' : 'bg-slate-50 border-slate-200 text-slate-600 hover:bg-slate-100'"
                            title="Change Password">
                        <i data-lucide="key-round" class="w-3.5 h-3.5"></i>
                    </button>

                    <!-- Exit / Portal Switcher (Desktop Only — in Phone Mode accessible inside Driver Profile) -->
                    <a x-show="wideMode" href="{{ route('landing') }}" class="w-8 h-8 rounded-lg flex items-center justify-center border transition"
                       :class="darkMode ? 'bg-slate-800 border-slate-700 text-slate-300 hover:bg-slate-700' : 'bg-slate-50 border-slate-200 text-slate-600 hover:bg-slate-100'"
                       title="Back to Public Portal">
                        <i data-lucide="home" class="w-3.5 h-3.5"></i>
                    </a>

                    <!-- Sign Out -->
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-8 h-8 rounded-lg flex items-center justify-center border transition"
                                :class="darkMode ? 'bg-slate-800 border-slate-700 text-rose-400 hover:bg-slate-700' : 'bg-rose-50 border-rose-200 text-rose-600 hover:bg-rose-100'"
                                title="Sign Out ({{ auth()->user()->name ?? 'Driver' }})">
                            <i data-lucide="log-out" class="w-3.5 h-3.5"></i>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Phone-Mode / Compact Truck Identity Strip -->
            <div class="mt-2.5 flex items-center gap-2" :class="wideMode ? 'xl:hidden' : ''">
                <div class="flex-1 px-3 py-1.5 rounded-lg border flex items-center justify-between gap-2 min-w-0"
                     :class="darkMode ? 'bg-slate-800 border-slate-700 text-slate-100' : 'bg-emerald-50/70 border-emerald-200 text-slate-900'">
                    <div class="flex items-center gap-1.5 min-w-0">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 shrink-0"></span>
                        <span class="text-xs font-extrabold truncate" x-text="activeUnit.name + ' (' + (activeUnit.plate || '') + ')'"></span>
                    </div>
                    <span class="text-[10px] font-bold px-1.5 py-0.5 rounded bg-emerald-600 text-white shrink-0" x-text="scheduleDay"></span>
                </div>
                <div class="px-2.5 py-1.5 rounded-lg border text-[11px] font-mono font-semibold shrink-0"
                     :class="darkMode ? 'bg-slate-800 border-slate-700 text-slate-300' : 'bg-slate-50 border-slate-200 text-slate-600'"
                     x-text="currentTime">--:--</div>
            </div>

            @php
                $validWeekdays = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
                $rawMyDutyDays = array_values(array_filter(array_map('trim', explode(',', auth()->user()->duty_days ?: 'Monday,Tuesday,Wednesday,Thursday,Friday'))));
                $myDutyDays = array_values(array_intersect($validWeekdays, $rawMyDutyDays));
                if (count($myDutyDays) === 0) $myDutyDays = $validWeekdays;
                $todayFull = now('Asia/Manila')->format('l');
                $isOnDutyToday = in_array($todayFull, $myDutyDays, true);
            @endphp
            <div class="mt-2 pt-2 border-t flex items-center justify-between gap-2 text-[10px]"
                 :class="darkMode ? 'border-slate-800' : 'border-slate-100'">
                <div class="flex items-center gap-1 flex-wrap">
                    <span :class="darkMode ? 'text-slate-400' : 'text-slate-500'" class="font-semibold">Driving Days:</span>
                    @foreach($myDutyDays as $d)
                        <span class="px-1.5 py-0.5 rounded font-bold {{ $d === $todayFull ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300' }}">{{ substr($d, 0, 3) }}</span>
                    @endforeach
                </div>
                <span class="font-bold shrink-0 {{ $isOnDutyToday ? 'text-emerald-600' : 'text-amber-600' }}">
                    {{ $isOnDutyToday ? '● On Duty Today' : 'Rest Day' }}
                </span>
            </div>
        </div>
    </header>

    <!-- ======================================================== -->
    <!-- MAIN WORKSPACE (2-COL DESKTOP / 1-COL PHONE)             -->
    <!-- ======================================================== -->
    <main data-scroll-container class="flex-1 overflow-y-auto custom-scrollbar"
          :class="wideMode ? 'px-5 lg:px-8 py-5 pb-10' : 'p-4 pb-24'">
        <div :class="wideMode ? 'max-w-[1440px] mx-auto grid grid-cols-1 lg:grid-cols-12 gap-5 items-start' : 'space-y-4'">

        <!-- LEFT COLUMN IN DESKTOP MODE: Sticky GPS, Shift Clock & Barobo SLF Controls -->
        <div :class="wideMode ? 'lg:col-span-4 space-y-4 lg:sticky lg:top-4' : 'space-y-4'">

        <!-- LIVE INCOMING REPORT ALERT BANNER (Shows whenever active citizen reports exist) -->
        <div x-show="openReportsCount > 0 && activeTab !== 'dispatch'" x-transition
             @click="switchTab('dispatch')"
             class="rounded-2xl p-3 border cursor-pointer flex items-center justify-between gap-3 shadow-xs transition active:scale-[0.99]"
             :class="darkMode ? 'bg-amber-950/50 border-amber-700/70 text-amber-200' : 'bg-amber-50 border-amber-300 text-amber-950'">
            <div class="flex items-center gap-2.5 min-w-0">
                <div class="w-8 h-8 rounded-xl bg-amber-500 text-white flex items-center justify-center shrink-0 animate-pulse">
                    <i data-lucide="bell-ring" class="w-4 h-4"></i>
                </div>
                <div class="min-w-0">
                    <div class="text-xs font-bold truncate">
                        <span x-text="openReportsCount"></span> Active Citizen Report<span x-show="openReportsCount > 1">s</span> Incoming
                    </div>
                    <div class="text-[10px] truncate opacity-80"
                         x-text="latestOpenReport ? ('Brgy. ' + latestOpenReport.barangay + ' — ' + latestOpenReport.type) : 'Tap to view & accept job'"></div>
                </div>
            </div>
            <span class="px-2.5 py-1 rounded-lg bg-amber-600 text-white text-[10px] font-bold shrink-0">View &rarr;</span>
        </div>

        <!-- ==================================================== -->
        <!-- ALWAYS-ON GPS BROADCASTER & COMPACTOR LOAD BAR       -->
        <!-- ==================================================== -->
        <div class="rounded-2xl p-4 border shadow-2xs space-y-3 transition-colors"
             :class="darkMode ? 'bg-slate-800/80 border-slate-700/80' : 'bg-white border-slate-200/90'">
            
            <!-- Top Row: GPS Broadcast Big Toggle -->
            <div class="flex items-center justify-between gap-3">
                <div class="flex items-center gap-2.5 min-w-0">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 transition-colors"
                         :class="isBroadcasting ? 'bg-emerald-500/15 text-emerald-500 border border-emerald-500/30' : (darkMode ? 'bg-slate-700 text-slate-400' : 'bg-slate-100 text-slate-400')">
                        <i data-lucide="satellite" class="w-5 h-5" :class="isBroadcasting ? 'animate-pulse' : ''"></i>
                    </div>
                    <div class="min-w-0">
                        <div class="text-xs font-bold flex items-center gap-1.5" :class="darkMode ? 'text-white' : 'text-slate-900'">
                            <span x-text="isBroadcasting ? 'Broadcasting GPS to CENRO' : 'GPS Broadcast Paused'"></span>
                        </div>
                        <div class="text-[11px] font-mono truncate" :class="darkMode ? 'text-slate-400' : 'text-slate-500'"
                             x-text="gpsStatusText"></div>
                    </div>
                </div>

                <!-- Toggle Button -->
                <button @click="toggleGpsBroadcast()"
                        class="px-3.5 py-2 rounded-xl text-xs font-bold shadow-xs transition active:scale-95 shrink-0 flex items-center gap-1.5"
                        :class="isBroadcasting ? 'bg-rose-600 hover:bg-rose-700 text-white' : 'bg-emerald-600 hover:bg-emerald-700 text-white'">
                    <i data-lucide="radio" class="w-3.5 h-3.5"></i>
                    <span x-text="isBroadcasting ? 'Stop' : 'Go Live'"></span>
                </button>
            </div>

            <!-- GPS Mode Switcher (Real Android GPS vs Route Demo Simulator) -->
            <div class="flex items-center justify-between gap-2 pt-2 border-t text-[11px]"
                 :class="darkMode ? 'border-slate-700/70' : 'border-slate-100'">
                <div class="flex items-center gap-1.5">
                    <button @click="setGpsMode('device')"
                            class="px-2 py-1 rounded-md font-semibold transition"
                            :class="gpsMode === 'device' ? 'bg-emerald-600 text-white' : (darkMode ? 'bg-slate-700/70 text-slate-300' : 'bg-slate-100 text-slate-600')">
                        Android GPS
                    </button>
                    <button @click="setGpsMode('sim')"
                            class="px-2 py-1 rounded-md font-semibold transition"
                            :class="gpsMode === 'sim' ? 'bg-emerald-600 text-white' : (darkMode ? 'bg-slate-700/70 text-slate-300' : 'bg-slate-100 text-slate-600')">
                        Simulate Drive
                    </button>
                </div>
                <div class="font-mono text-[10px]" :class="darkMode ? 'text-slate-400' : 'text-slate-500'">
                    <span x-text="gpsCoords.speed + ' km/h'">0 km/h</span> &bull;
                    <span x-text="'±' + gpsCoords.accuracy + 'm'">±12m</span>
                </div>
            </div>

            <!-- Telemetry Mini Strip: Load Meter & Stops Done -->
            <div class="pt-2 border-t space-y-1.5" :class="darkMode ? 'border-slate-700/70' : 'border-slate-100'">
                <div class="flex items-center justify-between text-[11px]">
                    <span :class="darkMode ? 'text-slate-400' : 'text-slate-500'">
                        Truck Load: <strong :class="loadPercent >= 85 ? 'text-rose-500' : (darkMode ? 'text-white' : 'text-slate-900')" x-text="loadPercent + '% (' + (loadPercent >= 85 ? 'Full Load' : (loadPercent >= 50 ? 'Half–3/4 Load' : 'Light Load')) + ')'"></strong>
                    </span>
                    <div class="flex items-center gap-2">
                        <span class="font-semibold text-emerald-600 dark:text-emerald-400" x-text="completedStopsCount + '/' + activeStops.length + ' Stops'"></span>
                        <button @click="resetShiftRoute()" type="button"
                                class="text-[10px] font-semibold px-2 py-0.5 rounded-md border transition"
                                :class="darkMode ? 'border-slate-700 text-slate-300 hover:bg-slate-700' : 'border-slate-200 text-slate-500 hover:bg-slate-100'"
                                title="Reset checkpoints for a new shift">Reset Shift</button>
                    </div>
                </div>
                <div class="w-full h-2 rounded-full overflow-hidden" :class="darkMode ? 'bg-slate-700' : 'bg-slate-100'">
                    <div class="h-2 rounded-full transition-all duration-500"
                         :class="loadPercent >= 85 ? 'bg-rose-500' : (loadPercent >= 65 ? 'bg-amber-500' : 'bg-emerald-500')"
                         :style="'width: ' + Math.min(100, loadPercent) + '%'"></div>
                </div>
                <!-- Over-85% Barobo Sanitary Landfill Alert -->
                <div x-show="loadPercent >= 85" class="mt-1.5 px-2.5 py-1.5 rounded-lg bg-rose-500/15 border border-rose-500/30 text-rose-600 dark:text-rose-300 text-[11px] font-semibold flex items-center gap-1.5">
                    <i data-lucide="alert-circle" class="w-3.5 h-3.5 shrink-0"></i>
                    <span>Truck near full! Proceed to Valencia City Sanitary Landfill (Purok 4, Brgy. Barobo).</span>
                </div>
            </div>

            <!-- 4-STAGE DAILY SHIFT PROGRESS STRIP -->
            <div class="pt-2.5 border-t grid grid-cols-4 gap-1.5 text-center text-[10px] font-bold"
                 :class="darkMode ? 'border-slate-700/80' : 'border-slate-100'">
                <div class="py-1.5 px-1 rounded-lg border" :class="isBroadcasting ? 'bg-emerald-500/15 border-emerald-500/40 text-emerald-600 dark:text-emerald-400' : (darkMode ? 'bg-slate-900/50 border-slate-700 text-slate-400' : 'bg-slate-50 border-slate-200 text-slate-500')">
                    1. Go Live
                </div>
                <div class="py-1.5 px-1 rounded-lg border" :class="purokStopsCompleted > 0 ? 'bg-emerald-500/15 border-emerald-500/40 text-emerald-600 dark:text-emerald-400' : (darkMode ? 'bg-slate-900/50 border-slate-700 text-slate-400' : 'bg-slate-50 border-slate-200 text-slate-500')">
                    2. Puroks (<span x-text="purokStopsCompleted"></span>/<span x-text="purokStopsTotal"></span>)
                </div>
                <div class="py-1.5 px-1 rounded-lg border" :class="allPuroksDone ? 'bg-sky-500/15 border-sky-500/40 text-sky-600 dark:text-sky-400' : (darkMode ? 'bg-slate-900/50 border-slate-700 text-slate-400' : 'bg-slate-50 border-slate-200 text-slate-500')">
                    3. Barobo SLF
                </div>
                <div class="py-1.5 px-1 rounded-lg border" :class="shiftDumpedAtBarobo ? 'bg-emerald-600 border-emerald-600 text-white' : (darkMode ? 'bg-slate-900/50 border-slate-700 text-slate-400' : 'bg-slate-50 border-slate-200 text-slate-500')">
                    4. Dumped
                </div>
            </div>

            <!-- DAILY SHIFT TIME-IN / TIME-OUT BAR (Auto-Synced to Barangay & CENRO) -->
            <div class="pt-2.5 border-t flex items-center justify-between gap-2 text-[11px]"
                 :class="darkMode ? 'border-slate-700/80' : 'border-slate-100'">
                <div class="flex items-center gap-1.5 min-w-0">
                    <span class="w-2 h-2 rounded-full shrink-0"
                          :class="!todayShift ? 'bg-slate-300' : (todayShift.status === 'Ongoing' ? 'bg-emerald-500 animate-pulse' : 'bg-emerald-600')"></span>
                    <template x-if="!todayShift">
                        <span class="truncate" :class="darkMode ? 'text-slate-400' : 'text-slate-500'">Shift Clock: Tap <strong>Go Live</strong> to record Time-In</span>
                    </template>
                    <template x-if="todayShift && todayShift.status === 'Ongoing'">
                        <span class="font-semibold text-emerald-700 dark:text-emerald-400 truncate"
                              x-text="'Started ' + todayShift.start_time + ' • Ongoing'"></span>
                    </template>
                    <template x-if="todayShift && todayShift.status === 'Completed'">
                        <span class="font-semibold text-emerald-700 dark:text-emerald-400 truncate"
                              x-text="'Shift Done: ' + todayShift.start_time + ' – ' + (todayShift.end_time || '') + (todayShift.duration_label ? ' (' + todayShift.duration_label + ')' : '')"></span>
                    </template>
                </div>
                <button x-show="todayShift && todayShift.status === 'Ongoing'"
                        @click="endDriverShiftNow()"
                        :disabled="isEndingShift"
                        type="button"
                        class="px-2.5 py-1 rounded-lg text-[10px] font-bold bg-slate-900 hover:bg-slate-800 dark:bg-emerald-600 dark:hover:bg-emerald-500 disabled:opacity-50 text-white shrink-0 transition">
                    <span x-text="isEndingShift ? 'Ending...' : 'End Shift'"></span>
                </button>
            </div>
        </div>

        <!-- DIRECT BAROBO SANITARY LANDFILL DUMPING CARD -->
        <div x-show="wideMode || activeTab === 'route'" class="rounded-2xl p-4 border shadow-2xs space-y-2.5"
             :class="shiftDumpedAtBarobo
                ? (darkMode ? 'bg-emerald-950/40 border-emerald-700' : 'bg-emerald-50 border-emerald-300')
                : (darkMode ? 'bg-slate-800/80 border-slate-700' : 'bg-white border-slate-200')">
            <div class="flex items-center justify-between gap-2">
                <div>
                    <div class="text-[10px] font-bold uppercase tracking-wider text-rose-600 dark:text-rose-400">Final Disposal Facility</div>
                    <div class="text-xs font-extrabold" :class="darkMode ? 'text-white' : 'text-slate-900'">Valencia City Sanitary Landfill</div>
                    <div class="text-[11px]" :class="darkMode ? 'text-slate-400' : 'text-slate-500'">Purok 4, Brgy. Barobo (7.9061°N, 125.0325°E)</div>
                </div>
                <span x-show="shiftDumpedAtBarobo" class="px-2 py-0.5 rounded-full bg-emerald-600 text-white text-[10px] font-bold">Logged ✓</span>
            </div>
            <div class="grid grid-cols-2 gap-2">
                <button type="button" @click="navigateToBarobo()"
                        class="py-2 px-3 rounded-xl text-[11px] font-bold bg-sky-600 hover:bg-sky-700 text-white text-center transition flex items-center justify-center gap-1.5"
                        :class="!isBroadcasting ? 'opacity-80' : ''">
                    <i data-lucide="navigation" class="w-3.5 h-3.5"></i>
                    <span>Route to Barobo SLF</span>
                </button>
                <button @click="logBaroboDumping()" :disabled="isLoggingDump"
                        class="py-2 px-3 rounded-xl text-[11px] font-bold disabled:opacity-60 transition flex items-center justify-center gap-1.5"
                        :class="canConfirmDump
                            ? 'bg-emerald-600 hover:bg-emerald-700 text-white'
                            : (darkMode ? 'bg-slate-700 text-slate-300 border border-slate-600' : 'bg-slate-200 text-slate-600 border border-slate-300')">
                    <i data-lucide="lock" class="w-3 h-3" x-show="!canConfirmDump"></i>
                    <i data-lucide="check-circle-2" class="w-3.5 h-3.5" x-show="canConfirmDump"></i>
                    <span x-text="!isBroadcasting ? 'Confirm Dumping' : (purokStopsCompleted === 0 ? 'Collect 1+ Purok First' : (shiftDumpedAtBarobo ? 'Log Another Trip' : 'Confirm Dumping'))"></span>
                </button>
            </div>
        </div>

        </div><!-- End Left Operations Column -->

        <!-- RIGHT WORKSPACE COLUMN IN DESKTOP MODE -->
        <div :class="wideMode ? 'lg:col-span-8 space-y-4 min-w-0' : 'space-y-4'">

        <!-- ==================================================== -->
        <!-- TAB 1: ROUTE STOP WAYPOINT CHECKLIST                 -->
        <!-- ==================================================== -->
        <section x-show="activeTab === 'route'" class="panel-morph-enter space-y-4">

            <!-- Smart Shift Gate Reminder Banner (Visible while STANDBY) -->
            <div x-show="!isBroadcasting && (!todayShift || todayShift.status !== 'Completed')" x-transition
                 class="rounded-2xl px-4 py-3 border flex items-center justify-between gap-3"
                 :class="darkMode ? 'bg-slate-800/90 border-emerald-700/60 text-slate-200' : 'bg-emerald-50/70 border-emerald-200/90 text-slate-800'">
                <div class="flex items-center gap-2.5 min-w-0">
                    <div class="w-8 h-8 rounded-xl bg-emerald-600 text-white flex items-center justify-center shrink-0">
                        <i data-lucide="lock" class="w-4 h-4"></i>
                    </div>
                    <div class="min-w-0 text-xs">
                        <div class="font-bold truncate" :class="darkMode ? 'text-white' : 'text-slate-900'">Tap Go Live first to start your shift</div>
                        <div class="text-[11px] truncate" :class="darkMode ? 'text-slate-400' : 'text-slate-600'">Records Shift Time-In &amp; unlocks Navigate and Done checkpoints.</div>
                    </div>
                </div>
                <button type="button" @click="startGpsBroadcast()"
                        class="px-3 py-1.5 rounded-xl text-[11px] font-bold bg-emerald-600 hover:bg-emerald-700 text-white shrink-0 shadow-xs transition active:scale-95">
                    Go Live Now
                </button>
            </div>

            <!-- Active Road Hazard Resume Banner (Shows on Route tab until Driver marks Solved) -->
            <div x-show="hazardLogs.length > 0" x-cloak x-transition
                 class="rounded-2xl px-4 py-3 border flex flex-wrap items-center justify-between gap-3"
                 :class="darkMode ? 'bg-rose-950/40 border-rose-700/70 text-rose-200' : 'bg-rose-50 border-rose-200/90 text-rose-950'">
                <div class="flex items-center gap-2.5 min-w-0 text-xs">
                    <span class="w-2.5 h-2.5 rounded-full bg-rose-500 animate-ping shrink-0"></span>
                    <div class="min-w-0">
                        <div class="font-bold truncate">
                            Active Hazard: <span x-text="hazardLogs[0]?.type"></span>
                        </div>
                        <div class="text-[11px] opacity-80 truncate"
                             x-text="(hazardLogs[0]?.note || ('Brgy. ' + (hazardLogs[0]?.barangay || activeUnit.barangay_name))) + ' • Tap once road/issue is clear'"></div>
                    </div>
                </div>
                <button type="button" @click="resolveDriverHazard(hazardLogs[0])"
                        class="px-3 py-1.5 rounded-xl text-[11px] font-bold bg-emerald-600 hover:bg-emerald-700 text-white shrink-0 shadow-xs transition active:scale-95 flex items-center gap-1">
                    <i data-lucide="check-circle-2" class="w-3.5 h-3.5"></i>
                    <span>Problem Solved — Resume</span>
                </button>
            </div>

            <!-- Next Stop Spotlight Card -->
            <template x-if="nextStop">
                <div class="morph-card rounded-2xl p-4 border-2 shadow-sm space-y-3"
                     :class="nextStop.is_dispatch
                         ? (darkMode ? 'border-amber-500/80 bg-amber-950/35' : 'border-amber-400 bg-amber-50/70')
                         : (darkMode ? 'border-emerald-500/70 bg-emerald-950/30' : 'border-emerald-500/70 bg-emerald-50/60')">
                    <div class="flex items-center justify-between">
                        <span class="inline-flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-full text-white"
                              :class="nextStop.is_dispatch ? 'bg-amber-600' : 'bg-emerald-600'">
                            <span class="w-1.5 h-1.5 rounded-full bg-white animate-pulse"></span>
                            <span x-text="nextStop.is_dispatch ? ('Dispatched Priority • ' + (nextStop.ticket_code || 'Job')) : (nextStop.is_landfill ? 'Final Tipping Stop' : 'Next Waypoint')"></span>
                        </span>
                        <span class="text-xs font-mono font-bold"
                              :class="nextStop.is_dispatch ? 'text-amber-700 dark:text-amber-400' : 'text-emerald-700 dark:text-emerald-400'"
                              x-text="nextStop.is_dispatch ? 'PRIORITY' : ('Target: ' + nextStop.eta)"></span>
                    </div>

                    <div>
                        <h2 class="font-heading font-bold text-base" :class="darkMode ? 'text-white' : 'text-slate-900'" x-text="'Brgy. ' + nextStop.barangay"></h2>
                        <p class="text-xs mt-0.5" :class="darkMode ? 'text-slate-300' : 'text-slate-600'" x-text="nextStop.checkpoint"></p>
                        <p class="text-[11px] font-mono mt-1" :class="darkMode ? 'text-slate-400' : 'text-slate-500'">
                            <span x-text="Number(nextStop.lat).toFixed(4) + '° N, ' + Number(nextStop.lng).toFixed(4) + '° E'"></span>
                        </p>
                    </div>

                    <!-- Big Thumb-Friendly Actions (Compact Right-Aligned on Desktop) -->
                    <div class="pt-1" :class="wideMode ? 'flex flex-wrap items-center gap-2' : 'grid grid-cols-3 gap-2'">
                        <button @click="focusStopOnMap(nextStop)"
                                class="py-2 px-3.5 rounded-xl text-[11px] font-bold border flex items-center justify-center gap-1.5 transition active:scale-95"
                                :class="darkMode ? 'bg-slate-800 border-slate-700 text-emerald-400 hover:bg-slate-700' : 'bg-white border-slate-200 text-emerald-700 hover:bg-slate-50'">
                            <i data-lucide="map-pin" class="w-3.5 h-3.5"></i>
                            <span>Live Map</span>
                        </button>
                        <button type="button" @click="navigateToStop(nextStop)"
                                class="py-2 px-3.5 rounded-xl text-[11px] font-bold border flex items-center justify-center gap-1.5 transition active:scale-95"
                                :class="[
                                    darkMode ? 'bg-slate-800 border-slate-700 text-sky-400 hover:bg-slate-700' : 'bg-white border-slate-200 text-sky-700 hover:bg-slate-50',
                                    !isBroadcasting ? 'opacity-75' : ''
                                ]">
                            <i data-lucide="lock" class="w-3 h-3" x-show="!isBroadcasting"></i>
                            <i data-lucide="navigation" class="w-3.5 h-3.5" x-show="isBroadcasting"></i>
                            <span>Navigate</span>
                        </button>
                        <button @click="toggleStopDone(nextStop)"
                                class="py-2 px-4 rounded-xl text-[11px] font-bold bg-emerald-600 hover:bg-emerald-700 text-white shadow-xs flex items-center justify-center gap-1.5 transition active:scale-95"
                                :class="!isBroadcasting ? 'opacity-75' : ''">
                            <i data-lucide="lock" class="w-3 h-3" x-show="!isBroadcasting"></i>
                            <i data-lucide="check-circle-2" class="w-3.5 h-3.5" x-show="isBroadcasting"></i>
                            <span x-text="nextStop.is_dispatch ? 'Cleared' : (nextStop.is_landfill ? 'Tipped' : 'Done')"></span>
                        </button>
                    </div>
                </div>
            </template>

            <!-- Shift Complete Banner -->
            <template x-if="!nextStop">
                <div class="rounded-2xl p-5 border text-center space-y-2"
                     :class="darkMode ? 'bg-emerald-950/30 border-emerald-800' : 'bg-emerald-50 border-emerald-200'">
                    <div class="w-10 h-10 rounded-full bg-emerald-600 text-white flex items-center justify-center mx-auto">
                        <i data-lucide="award" class="w-5 h-5"></i>
                    </div>
                    <h3 class="font-heading font-bold text-sm" :class="darkMode ? 'text-white' : 'text-emerald-900'">All Route Stops Completed!</h3>
                    <p class="text-xs" :class="darkMode ? 'text-slate-300' : 'text-emerald-800'">Completed <strong x-text="doneStopsCount + ' Purok stops'"></strong> &amp; dumped at Barobo Sanitary Landfill. Great job keeping Valencia City clean!</p>
                </div>
            </template>

            <!-- Full Route Waypoint List -->
            <div class="space-y-2">
                <div class="flex items-center justify-between px-1">
                    <h3 class="text-[11px] font-bold uppercase tracking-wider" :class="darkMode ? 'text-slate-400' : 'text-slate-500'">
                        Today's Waypoints (<span x-text="activeUnit.waste_stream"></span>)
                    </h3>
                    <button @click="resetRouteStops()" class="text-[11px] font-semibold text-emerald-600 hover:underline">Reset Shift</button>
                </div>

                <div class="space-y-2">
                    <template x-for="(stop, idx) in activeStops" :key="stop.id">
                        <div class="morph-card rounded-xl p-3 border flex items-center justify-between gap-3 transition-colors"
                             :class="[
                                 stop.done
                                     ? (darkMode ? 'bg-slate-800/50 border-slate-800 opacity-75' : 'bg-white/70 border-slate-200/70 opacity-85')
                                     : (nextStop && nextStop.id === stop.id
                                         ? (darkMode ? 'bg-slate-800 border-emerald-500/60' : 'bg-white border-emerald-400')
                                         : (darkMode ? 'bg-slate-800/80 border-slate-700/80' : 'bg-white border-slate-200/90'))
                             ]">
                            <!-- Left: Stop Number & Details -->
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-xs shrink-0"
                                     :class="stop.done ? 'bg-emerald-600 text-white' : (stop.is_dispatch ? 'bg-amber-500 text-white' : (stop.is_landfill ? 'bg-rose-500/15 text-rose-500 border border-rose-500/30' : (darkMode ? 'bg-slate-700 text-slate-300' : 'bg-slate-100 text-slate-600')))">
                                    <i data-lucide="check" class="w-4 h-4" x-show="stop.done"></i>
                                    <span x-show="!stop.done && stop.is_dispatch">🚨</span>
                                    <span x-show="!stop.done && !stop.is_dispatch" x-text="idx + 1"></span>
                                </div>
                                <div class="min-w-0">
                                    <div class="flex items-center gap-1.5">
                                        <span class="text-xs font-bold truncate" :class="[stop.done ? 'line-through' : '', darkMode ? 'text-white' : 'text-slate-900']" x-text="'Brgy. ' + stop.barangay"></span>
                                        <span x-show="stop.is_dispatch" class="px-1.5 py-0.2 rounded text-[9px] font-bold bg-amber-100 text-amber-800 dark:bg-amber-900/60 dark:text-amber-300">DISPATCH</span>
                                        <span x-show="stop.is_landfill" class="px-1.5 py-0.2 rounded text-[9px] font-bold bg-rose-100 text-rose-700 dark:bg-rose-900/50 dark:text-rose-300">SLF</span>
                                    </div>
                                    <div class="text-[11px] truncate" :class="darkMode ? 'text-slate-400' : 'text-slate-500'" x-text="stop.checkpoint"></div>
                                    <div class="text-[10px] font-mono mt-0.5" :class="stop.done ? 'text-emerald-600 dark:text-emerald-400' : (darkMode ? 'text-slate-500' : 'text-slate-400')"
                                         x-text="stop.done ? ('Completed at ' + stop.done_at) : ('ETA ' + stop.eta)"></div>
                                </div>
                            </div>

                            <!-- Right: Map Pin + 1-Tap Action -->
                            <div class="flex items-center gap-1.5 shrink-0">
                                <button @click="focusStopOnMap(stop)"
                                        class="w-8 h-8 rounded-lg border flex items-center justify-center transition active:scale-95"
                                        :class="darkMode ? 'bg-slate-700/80 border-slate-600 text-sky-400 hover:bg-slate-700' : 'bg-slate-50 border-slate-200 text-sky-600 hover:bg-slate-100'"
                                        title="View & Navigate on Live Map">
                                    <i data-lucide="map-pin" class="w-3.5 h-3.5"></i>
                                </button>
                                <button @click="toggleStopDone(stop)"
                                        class="px-3 py-1.5 rounded-lg text-xs font-bold transition active:scale-95 inline-flex items-center gap-1"
                                        :class="[
                                            stop.done
                                                ? (darkMode ? 'bg-slate-700 text-slate-300 hover:bg-slate-600' : 'bg-slate-100 text-slate-600 hover:bg-slate-200')
                                                : 'bg-emerald-600 hover:bg-emerald-700 text-white',
                                            (!stop.done && !isBroadcasting) ? 'opacity-75' : ''
                                        ]">
                                    <i data-lucide="lock" class="w-3 h-3" x-show="!stop.done && !isBroadcasting"></i>
                                    <span x-text="stop.done ? 'Undo' : 'Done'"></span>
                                </button>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </section>

        <!-- ==================================================== -->
        <!-- TAB 2: LIVE ROUTE & GPS MAP                          -->
        <!-- ==================================================== -->
        <section x-show="activeTab === 'map'" class="panel-morph-enter space-y-3">
            <div class="rounded-2xl overflow-hidden border shadow-2xs"
                 :class="darkMode ? 'bg-slate-800 border-slate-700' : 'bg-white border-slate-200/90'">
                <!-- Map Controls -->
                <div class="p-3 border-b flex items-center justify-between gap-2 text-xs"
                     :class="darkMode ? 'border-slate-700 bg-slate-800/80' : 'border-slate-100 bg-slate-50/70'">
                    <div class="flex items-center gap-1.5 font-bold" :class="darkMode ? 'text-white' : 'text-slate-800'">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-ping"></span>
                        <span x-text="activeUnit.name + ' Route'"></span>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <button @click="toggleMapTile()" class="px-2 py-1 rounded-md text-[11px] font-semibold border transition"
                                :class="darkMode ? 'bg-slate-700 border-slate-600 text-slate-200' : 'bg-white border-slate-200 text-slate-700'"
                                x-text="isSatellite ? 'Street' : 'Satellite'"></button>
                        <button @click="fitRouteBounds()" class="px-2 py-1 rounded-md text-[11px] font-semibold border transition"
                                :class="darkMode ? 'bg-slate-700 border-slate-600 text-slate-200' : 'bg-white border-slate-200 text-slate-700'">
                            Fit Route
                        </button>
                    </div>
                </div>

                <!-- Leaflet Canvas -->
                <div id="driver-route-map" class="w-full z-10"
                     :class="wideMode ? 'h-[68vh] min-h-[520px]' : 'h-[380px]'"></div>

                <!-- Legend -->
                <div class="p-2.5 border-t flex flex-wrap items-center justify-between gap-2 text-[10px]"
                     :class="darkMode ? 'border-slate-700 text-slate-400' : 'border-slate-100 text-slate-500'">
                    <div class="flex items-center gap-3">
                        <span class="flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-full bg-amber-500 inline-block"></span> Dispatched</span>
                        <span class="flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-full bg-emerald-500 inline-block"></span> Done</span>
                        <span class="flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-full bg-sky-500 inline-block"></span> Next</span>
                        <span class="flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-full bg-rose-500 inline-block"></span> Landfill</span>
                    </div>
                    <span class="font-mono" x-text="gpsCoords.lat.toFixed(4) + '°N, ' + gpsCoords.lng.toFixed(4) + '°E'"></span>
                </div>
            </div>
        </section>

        <!-- ==================================================== -->
        <!-- TAB 3: 1-TAP ROAD HAZARD & INCIDENT REPORTER         -->
        <!-- ==================================================== -->
        <section x-show="activeTab === 'hazard'" class="panel-morph-enter"
                 :class="wideMode ? 'grid grid-cols-1 xl:grid-cols-2 gap-4 items-start' : 'space-y-4'">
            <div class="rounded-2xl p-4 border shadow-2xs space-y-3"
                 :class="darkMode ? 'bg-slate-800/80 border-slate-700' : 'bg-white border-slate-200/90'">
                <div>
                    <h2 class="font-heading font-bold text-sm" :class="darkMode ? 'text-white' : 'text-slate-900'">1-Tap Road Hazard Reporter</h2>
                    <p class="text-[11px] mt-0.5" :class="darkMode ? 'text-slate-400' : 'text-slate-500'">
                        Tap any hazard below to alert Valencia CENRO Dispatch with your live GPS coordinates.
                    </p>
                </div>

                <!-- 6 Big Thumb-Friendly Quick Hazard Buttons -->
                <div class="grid grid-cols-2 gap-2.5">
                    <template x-for="h in hazardPresets" :key="h.id">
                        <button @click="selectHazardPreset(h)"
                                class="morph-card p-3 rounded-xl border text-left transition active:scale-95 flex flex-col justify-between gap-2"
                                :class="selectedHazard && selectedHazard.id === h.id
                                    ? 'border-rose-500 bg-rose-500/10 ring-1 ring-rose-500'
                                    : (darkMode ? 'bg-slate-900/70 border-slate-700 hover:border-slate-500' : 'bg-slate-50 border-slate-200 hover:border-slate-300')">
                            <div class="flex items-center justify-between">
                                <span class="text-xl" x-text="h.icon"></span>
                                <span class="text-[9px] font-bold uppercase px-1.5 py-0.2 rounded"
                                      :class="h.severity === 'High' ? 'bg-rose-500/15 text-rose-500' : 'bg-amber-500/15 text-amber-600'"
                                      x-text="h.severity"></span>
                            </div>
                            <div class="text-xs font-bold leading-snug" :class="darkMode ? 'text-slate-100' : 'text-slate-800'" x-text="h.label"></div>
                        </button>
                    </template>
                </div>

                <!-- Optional Note & Instant Send -->
                <div class="space-y-2 pt-2 border-t" :class="darkMode ? 'border-slate-700' : 'border-slate-100'">
                    <input type="text" x-model="hazardNote" placeholder="Optional landmark note (e.g. Near Purok 3 wooden bridge)..."
                           class="w-full rounded-xl px-3 py-2 text-xs border focus:outline-hidden focus:ring-1 focus:ring-rose-500"
                           :class="darkMode ? 'bg-slate-900 border-slate-700 text-white placeholder:text-slate-500' : 'bg-slate-50 border-slate-200 text-slate-800'">

                    <button @click="submitHazardReport()"
                            :disabled="!selectedHazard || isSendingHazard"
                            class="w-full py-2.5 rounded-xl text-xs font-bold text-white transition active:scale-95 flex items-center justify-center gap-1.5 shadow-xs"
                            :class="selectedHazard && !isSendingHazard ? 'bg-rose-600 hover:bg-rose-700' : 'bg-slate-400 cursor-not-allowed opacity-60'">
                        <i data-lucide="send" class="w-3.5 h-3.5"></i>
                        <span x-text="isSendingHazard ? 'Sending Alert...' : (selectedHazard ? ('Send Alert: ' + selectedHazard.label) : 'Select a Hazard Above')"></span>
                    </button>
                </div>
            </div>

            <!-- Logged Hazards Feed -->
            <div class="space-y-2">
                <h3 class="text-[11px] font-bold uppercase tracking-wider px-1" :class="darkMode ? 'text-slate-400' : 'text-slate-500'">
                    Submitted Hazard Alerts (<span x-text="hazardLogs.length"></span>)
                </h3>
                <template x-if="hazardLogs.length === 0">
                    <div class="rounded-xl p-5 border text-center text-xs"
                         :class="darkMode ? 'bg-slate-800/50 border-slate-800 text-slate-400' : 'bg-white border-slate-200 text-slate-400'">
                        No road hazards reported on this shift. All roads clear.
                    </div>
                </template>
                <div class="space-y-2" x-show="hazardLogs.length > 0">
                    <template x-for="log in hazardLogs" :key="log.id">
                        <div class="rounded-xl p-3 border text-xs flex items-start justify-between gap-2"
                             :class="darkMode ? 'bg-slate-800 border-slate-700' : 'bg-white border-slate-200'">
                            <div class="space-y-0.5 min-w-0">
                                <div class="font-bold flex items-center gap-1.5" :class="darkMode ? 'text-white' : 'text-slate-900'">
                                    <span x-text="log.icon"></span>
                                    <span x-text="log.type"></span>
                                </div>
                                <div class="text-[11px]" :class="darkMode ? 'text-slate-400' : 'text-slate-500'" x-text="'Brgy. ' + log.barangay + (log.note ? ' — ' + log.note : '')"></div>
                                <div class="text-[10px] font-mono text-slate-400" x-text="log.time + ' • ' + log.coords"></div>
                            </div>
                            <button type="button" @click="resolveDriverHazard(log)"
                                    class="px-2.5 py-1.5 rounded-lg text-[10px] font-bold bg-emerald-600 hover:bg-emerald-700 text-white shrink-0 transition active:scale-95 flex items-center gap-1">
                                <i data-lucide="check-circle-2" class="w-3 h-3"></i>
                                <span>Solved — Resume</span>
                            </button>
                        </div>
                    </template>
                </div>
            </div>
        </section>

        <!-- ==================================================== -->
        <!-- TAB 4: 2-WAY CENRO DISPATCH & BARANGAY REQUESTS      -->
        <!-- ==================================================== -->
        <section x-show="activeTab === 'dispatch'" class="panel-morph-enter"
                 :class="wideMode ? 'grid grid-cols-1 xl:grid-cols-12 gap-4 items-start' : 'space-y-4'">

            <div :class="wideMode ? 'xl:col-span-5 space-y-4' : 'space-y-4'">
            <!-- Direct Radio / Call Card -->
            <div class="rounded-2xl p-4 border shadow-2xs space-y-3"
                 :class="darkMode ? 'bg-slate-800/80 border-slate-700' : 'bg-white border-slate-200/90'">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="font-heading font-bold text-sm" :class="darkMode ? 'text-white' : 'text-slate-900'">CENRO Dispatch Link</h2>
                        <p class="text-[11px] font-mono text-emerald-600 dark:text-emerald-400">VHF Ch 4 • 148.650 MHz Online</p>
                    </div>
                    <a href="tel:09178822367" class="px-3 py-2 rounded-xl text-xs font-bold bg-emerald-600 hover:bg-emerald-700 text-white flex items-center gap-1.5 shadow-xs active:scale-95 transition">
                        <i data-lucide="phone-call" class="w-3.5 h-3.5"></i>
                        <span>Call Base</span>
                    </a>
                </div>

                <!-- 1-Tap Quick Status Replies -->
                <div class="pt-2 border-t space-y-2" :class="darkMode ? 'border-slate-700' : 'border-slate-100'">
                    <div class="text-[10px] font-bold uppercase tracking-wider" :class="darkMode ? 'text-slate-400' : 'text-slate-400'">1-Tap Status Reply</div>
                    <div class="grid grid-cols-2 gap-2">
                        <button @click="sendQuickDispatch('Copy, En Route to next Barangay MRF')" class="py-2 px-2.5 rounded-xl text-[11px] font-semibold border transition active:scale-95 text-left"
                                :class="darkMode ? 'bg-slate-900 border-slate-700 text-slate-200 hover:bg-slate-700' : 'bg-slate-50 border-slate-200 text-slate-700 hover:bg-slate-100'">
                            ✅ Copy, En Route
                        </button>
                        <button @click="sendQuickDispatch('Arrived at Barangay MRF — Loading now')" class="py-2 px-2.5 rounded-xl text-[11px] font-semibold border transition active:scale-95 text-left"
                                :class="darkMode ? 'bg-slate-900 border-slate-700 text-slate-200 hover:bg-slate-700' : 'bg-slate-50 border-slate-200 text-slate-700 hover:bg-slate-100'">
                            📍 Arrived at MRF
                        </button>
                        <button @click="sendQuickDispatch('Truck full — Heading to Barobo Sanitary Landfill (Purok 4, Brgy. Barobo)')" class="py-2 px-2.5 rounded-xl text-[11px] font-semibold border transition active:scale-95 text-left"
                                :class="darkMode ? 'bg-slate-900 border-slate-700 text-slate-200 hover:bg-slate-700' : 'bg-slate-50 border-slate-200 text-slate-700 hover:bg-slate-100'">
                            🏔️ Heading to Landfill
                        </button>
                        <button @click="sendQuickDispatch('Requesting backup compactor unit for heavy volume')" class="py-2 px-2.5 rounded-xl text-[11px] font-semibold border transition active:scale-95 text-left"
                                :class="darkMode ? 'bg-slate-900 border-slate-700 text-amber-400 hover:bg-slate-700' : 'bg-amber-50 border-amber-200 text-amber-800 hover:bg-amber-100'">
                            🆘 Need Backup Unit
                        </button>
                    </div>
                </div>
            </div>
            </div><!-- End Dispatch Left Sub-Col -->

            <div :class="wideMode ? 'xl:col-span-7 space-y-4' : 'space-y-4'">
            <!-- Incoming Citizen Reports & Dispatched Jobs (Live synced from / and /admin) -->
            <div class="space-y-2.5">
                <div class="flex items-center justify-between px-1">
                    <h3 class="text-[11px] font-bold uppercase tracking-wider flex items-center gap-1.5"
                        :class="darkMode ? 'text-amber-400' : 'text-amber-700'">
                        <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse" x-show="openReportsCount > 0"></span>
                        <span x-text="'Brgy. ' + (activeUnit.barangay_name || '') + ' Reports (' + filteredCitizenReports.length + ')'"></span>
                    </h3>
                    <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-emerald-600/15 text-emerald-600">Barangay Only</span>
                </div>

                <template x-if="filteredCitizenReports.length === 0">
                    <div class="rounded-xl p-4 border text-center text-xs"
                         :class="darkMode ? 'bg-slate-800/50 border-slate-800 text-slate-400' : 'bg-white border-slate-200 text-slate-500'">
                        No citizen reports for Brgy. <strong x-text="activeUnit.barangay_name || 'your barangay'"></strong> right now.
                    </div>
                </template>

                <div class="space-y-2.5" x-show="filteredCitizenReports.length > 0">
                    <template x-for="rep in filteredCitizenReports" :key="rep.code">
                        <div class="rounded-2xl p-3.5 border text-xs space-y-2.5 shadow-2xs transition"
                             :class="rep.status === 'Resolved'
                                 ? (darkMode ? 'bg-slate-800/40 border-slate-800 opacity-75' : 'bg-slate-50 border-slate-200 opacity-80')
                                 : (darkMode ? 'bg-amber-950/25 border-amber-700/60' : 'bg-white border-amber-300/90')">
                            <!-- Header -->
                            <div class="flex items-center justify-between gap-2">
                                <div class="flex items-center gap-1.5 min-w-0">
                                    <span class="font-mono font-bold text-[11px]" :class="darkMode ? 'text-amber-300' : 'text-amber-800'" x-text="rep.code"></span>
                                    <span x-show="isReportForMyUnit(rep)" class="px-1.5 py-0.2 rounded text-[9px] font-bold bg-emerald-600 text-white">YOUR ROUTE</span>
                                </div>
                                <span class="px-2 py-0.5 rounded-full text-[9px] font-bold shrink-0"
                                      :class="{
                                          'bg-amber-500/15 text-amber-700 dark:text-amber-300 border border-amber-500/30': rep.status === 'Pending',
                                          'bg-sky-500/15 text-sky-700 dark:text-sky-300 border border-sky-500/30': rep.status === 'Dispatched',
                                          'bg-emerald-500/15 text-emerald-700 dark:text-emerald-300 border border-emerald-500/30': rep.status === 'Resolved'
                                      }"
                                      x-text="rep.status"></span>
                            </div>

                            <!-- Details -->
                            <div>
                                <div class="font-bold text-xs" :class="darkMode ? 'text-white' : 'text-slate-900'" x-text="rep.type"></div>
                                <div class="text-[11px] mt-0.5 flex items-center gap-1" :class="darkMode ? 'text-slate-300' : 'text-slate-600'">
                                    <i data-lucide="map-pin" class="w-3 h-3 text-rose-500 shrink-0"></i>
                                    <span x-text="rep.address || ('Brgy. ' + rep.barangay)"></span>
                                </div>
                                <p x-show="rep.notes" class="text-[11px] mt-1.5 p-2 rounded-lg italic"
                                   :class="darkMode ? 'bg-slate-900/70 text-slate-300' : 'bg-slate-50 text-slate-600'"
                                   x-text="rep.notes"></p>
                            </div>

                            <!-- Photo Proof -->
                            <template x-if="rep.photo">
                                <img :src="rep.photo" alt="Incident Photo" class="w-full h-28 object-cover rounded-xl border border-slate-200/80">
                            </template>

                            <!-- Meta & Assigned Truck -->
                            <div class="flex items-center justify-between text-[10px]" :class="darkMode ? 'text-slate-400' : 'text-slate-500'">
                                <span x-text="(rep.reporter || 'Citizen') + ' • ' + (rep.timestamp || 'Just now')"></span>
                                <span x-show="rep.assignedTruck" class="font-bold text-emerald-600 dark:text-emerald-400" x-text="rep.assignedTruck"></span>
                            </div>

                            <!-- Driver 1-Tap Actions -->
                            <div class="grid grid-cols-2 gap-2 pt-1 border-t" :class="darkMode ? 'border-slate-700/70' : 'border-slate-100'" x-show="rep.status !== 'Resolved'">
                                <button @click="acceptAndRouteReport(rep, false)"
                                        x-show="rep.status === 'Pending'"
                                        class="py-2 rounded-xl text-[11px] font-bold bg-sky-600 hover:bg-sky-700 text-white transition active:scale-95 flex items-center justify-center gap-1">
                                    <i data-lucide="route" class="w-3.5 h-3.5"></i>
                                    <span>Accept &amp; Route</span>
                                </button>
                                <button @click="acceptAndRouteReport(rep, true)"
                                        x-show="rep.status === 'Dispatched'"
                                        class="py-2 rounded-xl text-[11px] font-bold bg-sky-600 hover:bg-sky-700 text-white transition active:scale-95 flex items-center justify-center gap-1">
                                    <i data-lucide="navigation" class="w-3.5 h-3.5"></i>
                                    <span>Navigate Map</span>
                                </button>
                                <button @click="updateCitizenReportStatus(rep, 'Resolved')"
                                        class="py-2 rounded-xl text-[11px] font-bold bg-emerald-600 hover:bg-emerald-700 text-white transition active:scale-95 flex items-center justify-center gap-1">
                                    <i data-lucide="check-circle-2" class="w-3.5 h-3.5"></i>
                                    <span>Mark Cleared</span>
                                </button>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Incoming Barangay LGU Hauling Requests (Live synced from /barangay) -->
            <div class="space-y-2" x-show="barangayHaulRequests.length > 0">
                <h3 class="text-[11px] font-bold uppercase tracking-wider px-1 text-sky-600 dark:text-sky-400">
                    Incoming Barangay & CENRO Orders (<span x-text="barangayHaulRequests.length"></span>)
                </h3>
                <template x-for="req in barangayHaulRequests" :key="req.id">
                    <div class="rounded-xl p-3 border text-xs space-y-2"
                         :class="darkMode ? 'bg-sky-950/30 border-sky-800/70' : 'bg-sky-50/70 border-sky-200'">
                        <div class="flex items-center justify-between">
                            <span class="font-bold" :class="darkMode ? 'text-sky-300' : 'text-sky-900'" x-text="'Brgy. ' + (req.barangay || 'Poblacion') + ' • Special Pickup'"></span>
                            <span class="text-[10px] font-mono px-1.5 py-0.2 rounded bg-sky-600 text-white" x-text="req.urgency || 'Normal'"></span>
                        </div>
                        <div class="text-[11px]" :class="darkMode ? 'text-slate-300' : 'text-slate-600'" x-text="req.wasteType + ' — ' + (req.location || 'Barangay MRF')"></div>
                        <div class="text-[10px] flex items-center justify-between" :class="darkMode ? 'text-slate-400' : 'text-slate-500'">
                            <span x-text="'Requested by ' + req.requestedBy"></span>
                            <span class="font-bold text-sky-600 dark:text-sky-400" x-text="req.assignedUnit || ''"></span>
                        </div>
                        <div class="pt-1 border-t grid grid-cols-2 gap-2" :class="darkMode ? 'border-sky-900/60' : 'border-sky-200/80'">
                            <button @click="addHaulOrderToRoute(req, false)"
                                    class="py-1.5 rounded-lg text-[11px] font-bold bg-sky-600 hover:bg-sky-700 text-white transition active:scale-95">
                                Add to Route
                            </button>
                            <button @click="addHaulOrderToRoute(req, true)"
                                    class="py-1.5 rounded-lg text-[11px] font-bold border transition active:scale-95"
                                    :class="darkMode ? 'bg-slate-800 border-slate-700 text-sky-300' : 'bg-white border-sky-300 text-sky-700'">
                                Navigate Map
                            </button>
                        </div>
                    </div>
                </template>
            </div>

            <!-- 2-Way Message Log -->
            <div class="space-y-2.5">
                <h3 class="text-[11px] font-bold uppercase tracking-wider px-1" :class="darkMode ? 'text-slate-400' : 'text-slate-500'">2-Way Radio Dispatch (Live)</h3>
                <form @submit.prevent="sendCustomRadio()" class="flex gap-2">
                    <input type="text" x-model="driverRadioInput" placeholder="Reply to CENRO Dispatch..."
                           class="flex-1 text-xs rounded-xl px-3 py-2 border focus:outline-hidden focus:ring-1 focus:ring-emerald-500"
                           :class="darkMode ? 'bg-slate-800 border-slate-700 text-white placeholder-slate-400' : 'bg-white border-slate-200 text-slate-800 placeholder-slate-400'">
                    <button type="submit" class="px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shrink-0 active:scale-95 transition">Send</button>
                </form>
                <div class="space-y-2">
                    <template x-for="msg in dispatchFeed" :key="msg.id">
                        <div class="rounded-xl p-3 border text-xs space-y-1"
                             :class="msg.from === 'driver'
                                 ? (darkMode ? 'bg-emerald-950/40 border-emerald-800/60 ml-6' : 'bg-emerald-50 border-emerald-200 ml-6')
                                 : (darkMode ? 'bg-slate-800 border-slate-700 mr-6' : 'bg-white border-slate-200 mr-6')">
                            <div class="flex items-center justify-between text-[10px]">
                                <span class="font-bold" :class="msg.from === 'driver' ? 'text-emerald-600 dark:text-emerald-400' : 'text-sky-600 dark:text-sky-400'"
                                      x-text="msg.from === 'driver' ? activeUnit.name : 'CENRO Base Dispatch'"></span>
                                <span class="font-mono text-slate-400" x-text="msg.time"></span>
                            </div>
                            <p :class="darkMode ? 'text-slate-200' : 'text-slate-700'" x-text="msg.text"></p>
                        </div>
                    </template>
                </div>
            </div>
            </div><!-- End Dispatch Right Sub-Col -->
        </section>

        </div><!-- End Right Workspace Column -->

        </div><!-- End Adaptive Grid Wrapper -->
    </main>

    <!-- ======================================================== -->
    <!-- TOAST NOTIFICATION                                       -->
    <!-- ======================================================== -->
    <div x-show="toastMessage" x-transition
         class="fixed bottom-20 left-1/2 -translate-x-1/2 z-50 px-4 py-2 rounded-full bg-slate-900 text-white text-xs font-semibold shadow-lg border border-slate-700 whitespace-nowrap">
        <span x-text="toastMessage"></span>
    </div>

    <!-- ======================================================== -->
    <!-- BOTTOM ANDROID NAVIGATION BAR (Phone Mode Only)          -->
    <!-- ======================================================== -->
    <nav x-show="!wideMode" class="fixed bottom-0 left-1/2 -translate-x-1/2 max-w-md w-full z-40 border-t px-2 py-1.5 transition-all duration-300"
         :class="darkMode ? 'bg-slate-900/95 border-slate-800 backdrop-blur-md' : 'bg-white/95 border-slate-200 backdrop-blur-md'">
        <div class="grid grid-cols-4 gap-1">
            <button @click="switchTab('route')"
                    class="py-1.5 rounded-xl flex flex-col items-center justify-center gap-0.5 text-[10px] font-bold transition"
                    :class="activeTab === 'route' ? 'text-emerald-600 dark:text-emerald-400 bg-emerald-500/10' : (darkMode ? 'text-slate-400' : 'text-slate-500')">
                <i data-lucide="list-checks" class="w-4.5 h-4.5"></i>
                <span>Route</span>
            </button>

            <button @click="switchTab('map')"
                    class="py-1.5 rounded-xl flex flex-col items-center justify-center gap-0.5 text-[10px] font-bold transition"
                    :class="activeTab === 'map' ? 'text-emerald-600 dark:text-emerald-400 bg-emerald-500/10' : (darkMode ? 'text-slate-400' : 'text-slate-500')">
                <i data-lucide="map" class="w-4.5 h-4.5"></i>
                <span>Live Map</span>
            </button>

            <button @click="switchTab('hazard')"
                    class="py-1.5 rounded-xl flex flex-col items-center justify-center gap-0.5 text-[10px] font-bold transition relative"
                    :class="activeTab === 'hazard' ? 'text-rose-600 dark:text-rose-400 bg-rose-500/10' : (darkMode ? 'text-slate-400' : 'text-slate-500')">
                <i data-lucide="alert-triangle" class="w-4.5 h-4.5"></i>
                <span>Hazards</span>
            </button>

            <button @click="switchTab('dispatch')"
                    class="py-1.5 rounded-xl flex flex-col items-center justify-center gap-0.5 text-[10px] font-bold transition relative"
                    :class="activeTab === 'dispatch' ? 'text-emerald-600 dark:text-emerald-400 bg-emerald-500/10' : (darkMode ? 'text-slate-400' : 'text-slate-500')">
                <div class="relative">
                    <i data-lucide="radio" class="w-4.5 h-4.5"></i>
                    <span x-show="(openReportsCount + barangayHaulRequests.length) > 0"
                          class="min-w-[16px] h-4 px-1 rounded-full bg-rose-600 text-white text-[9px] font-bold flex items-center justify-center absolute -top-1.5 -right-2.5 shadow-xs"
                          x-text="openReportsCount + barangayHaulRequests.length"></span>
                </div>
                <span>Dispatch</span>
            </button>
        </div>
    </nav>

    <!-- ======================================================== -->
    <!-- LIVE INCOMING RESIDENT REPORT NOTIFICATION POPUP         -->
    <!-- ======================================================== -->
    <div x-show="incomingReportAlert" x-cloak x-transition
         class="fixed top-16 z-50 w-[calc(100%-2rem)] max-w-sm rounded-2xl border-2 shadow-2xl p-4 space-y-3"
         :class="[
             wideMode ? 'right-6' : 'left-1/2 -translate-x-1/2',
             darkMode ? 'bg-slate-900 border-amber-500 text-slate-100' : 'bg-white border-amber-400 text-slate-900'
         ]">
        <template x-if="incomingReportAlert">
            <div class="space-y-3">
                <div class="flex items-start justify-between gap-2">
                    <div class="flex items-center gap-2 min-w-0">
                        <div class="w-8 h-8 rounded-xl bg-amber-500 text-white flex items-center justify-center shrink-0 animate-pulse">
                            <i data-lucide="bell-ring" class="w-4 h-4"></i>
                        </div>
                        <div class="min-w-0">
                            <div class="text-[10px] font-extrabold uppercase tracking-wider text-amber-600 dark:text-amber-400">New Resident Report</div>
                            <div class="text-xs font-bold truncate" x-text="incomingReportAlert.type + ' (' + incomingReportAlert.code + ')'"></div>
                        </div>
                    </div>
                    <button @click="incomingReportAlert = null" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 text-base leading-none px-1">&times;</button>
                </div>

                <div class="text-[11px] space-y-1 rounded-xl p-2.5 border"
                     :class="darkMode ? 'bg-slate-800/80 border-slate-700 text-slate-300' : 'bg-amber-50/60 border-amber-200/70 text-slate-700'">
                    <div class="font-semibold flex items-center gap-1">
                        <span>📍</span>
                        <span x-text="incomingReportAlert.address || ('Brgy. ' + incomingReportAlert.barangay)"></span>
                    </div>
                    <div class="text-[10px] opacity-80" x-text="'Reported by ' + (incomingReportAlert.reporter || 'Resident') + ' • ' + (incomingReportAlert.timestamp || 'Just now')"></div>
                    <p x-show="incomingReportAlert.notes" class="italic text-[11px] pt-0.5 line-clamp-2" x-text="incomingReportAlert.notes"></p>
                    <template x-if="incomingReportAlert.photo">
                        <img :src="incomingReportAlert.photo" alt="Report photo" class="w-full h-24 object-cover rounded-lg mt-1.5 border border-slate-200/70">
                    </template>
                </div>

                <div class="grid grid-cols-2 gap-2">
                    <button @click="acceptAndRouteReport(incomingReportAlert, true); incomingReportAlert = null;"
                            class="py-2 px-3 rounded-xl text-[11px] font-bold bg-emerald-600 hover:bg-emerald-700 text-white transition flex items-center justify-center gap-1">
                        <i data-lucide="navigation" class="w-3.5 h-3.5"></i>
                        <span>Accept &amp; Map</span>
                    </button>
                    <button @click="incomingReportAlert = null; switchTab('dispatch')"
                            class="py-2 px-3 rounded-xl text-[11px] font-bold border transition"
                            :class="darkMode ? 'bg-slate-800 border-slate-700 text-slate-200 hover:bg-slate-700' : 'bg-slate-100 border-slate-200 text-slate-700 hover:bg-slate-200'">
                        Open Dispatch
                    </button>
                </div>
            </div>
        </template>
    </div>

    <!-- ======================================================== -->
    <!-- DRIVER PROFILE & SHIFT ATTENDANCE MODAL                  -->
    <!-- ======================================================== -->
    <div x-show="openProfileModal" x-cloak @click.self="openProfileModal = false"
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/65 backdrop-blur-xs">
        <div class="rounded-2xl max-w-lg w-full max-h-[90vh] overflow-y-auto custom-scrollbar shadow-2xl border"
             :class="darkMode ? 'bg-slate-900 border-slate-700 text-slate-100' : 'bg-white border-slate-200 text-slate-900'">

            <!-- Top Profile Banner -->
            <div class="bg-gradient-to-r from-emerald-700 to-emerald-600 p-5 text-white relative">
                <button @click="openProfileModal = false" class="absolute top-3.5 right-3.5 w-7 h-7 rounded-lg bg-white/15 hover:bg-white/25 text-white flex items-center justify-center text-base transition">&times;</button>
                <div class="flex items-center gap-3.5">
                    <div class="w-14 h-14 rounded-2xl bg-white/20 border-2 border-white/40 flex items-center justify-center font-heading font-extrabold text-xl tracking-tight shrink-0"
                         x-text="driverProfile.initials || 'DR'">DR</div>
                    <div class="min-w-0">
                        <div class="flex items-center gap-2 flex-wrap">
                            <h3 class="font-heading font-bold text-base truncate" x-text="driverProfile.name"></h3>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-white/20 text-white"
                                  x-text="driverProfile.is_active ? 'Active Driver' : 'Inactive'"></span>
                        </div>
                        <p class="text-xs text-emerald-100 font-medium mt-0.5" x-text="driverProfile.role_label"></p>
                        <div class="text-[11px] font-mono text-emerald-100/90 mt-1 flex flex-wrap items-center gap-x-2">
                            <span x-text="driverProfile.driver_id"></span>
                            <span>&bull;</span>
                            <span x-text="driverProfile.email"></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Profile Content -->
            <div class="p-5 space-y-4 text-xs">
                <!-- Live KPI Mini Strip -->
                <div class="grid grid-cols-3 gap-2.5 text-center">
                    <div class="p-2.5 rounded-xl border" :class="darkMode ? 'bg-slate-800/80 border-slate-700' : 'bg-slate-50 border-slate-200/80'">
                        <div class="text-[10px] font-semibold uppercase" :class="darkMode ? 'text-slate-400' : 'text-slate-400'">Today's Shift</div>
                        <div class="font-bold text-xs mt-1 truncate"
                             :class="todayShift ? 'text-emerald-600 dark:text-emerald-400' : (darkMode ? 'text-slate-300' : 'text-slate-600')"
                             x-text="!todayShift ? 'Not Started' : (todayShift.status === 'Ongoing' ? ('In ' + todayShift.start_time) : (todayShift.duration_label || 'Completed'))"></div>
                    </div>
                    <div class="p-2.5 rounded-xl border" :class="darkMode ? 'bg-slate-800/80 border-slate-700' : 'bg-slate-50 border-slate-200/80'">
                        <div class="text-[10px] font-semibold uppercase" :class="darkMode ? 'text-slate-400' : 'text-slate-400'">Today Puroks</div>
                        <div class="font-bold text-xs mt-1 text-emerald-600 dark:text-emerald-400" x-text="purokStopsCompleted + ' / ' + purokStopsTotal + ' Done'"></div>
                    </div>
                    <div class="p-2.5 rounded-xl border" :class="darkMode ? 'bg-slate-800/80 border-slate-700' : 'bg-slate-50 border-slate-200/80'">
                        <div class="text-[10px] font-semibold uppercase" :class="darkMode ? 'text-slate-400' : 'text-slate-400'">Barobo Trips</div>
                        <div class="font-bold text-xs mt-1" x-text="(driverProfile.total_barobo_trips || 0) + ' Logged'"></div>
                    </div>
                </div>

                <!-- Assigned Vehicle & Barangay Info -->
                <div class="rounded-xl border p-3.5 space-y-2" :class="darkMode ? 'bg-slate-800/60 border-slate-700' : 'bg-slate-50/70 border-slate-200/80'">
                    <div class="text-[10px] font-bold uppercase tracking-wider" :class="darkMode ? 'text-slate-400' : 'text-slate-400'">Assigned Vehicle &amp; Jurisdiction</div>
                    <div class="grid grid-cols-2 gap-y-2 gap-x-3 text-[11px]">
                        <div>
                            <div class="text-[10px]" :class="darkMode ? 'text-slate-400' : 'text-slate-400'">Dedicated Truck</div>
                            <div class="font-bold" x-text="driverProfile.truck_name"></div>
                        </div>
                        <div>
                            <div class="text-[10px]" :class="darkMode ? 'text-slate-400' : 'text-slate-400'">Plate Number</div>
                            <div class="font-mono font-bold" x-text="driverProfile.truck_plate"></div>
                        </div>
                        <div>
                            <div class="text-[10px]" :class="darkMode ? 'text-slate-400' : 'text-slate-400'">Assigned Barangay</div>
                            <div class="font-bold" x-text="'Brgy. ' + driverProfile.barangay_name"></div>
                        </div>
                        <div>
                            <div class="text-[10px]" :class="darkMode ? 'text-slate-400' : 'text-slate-400'">Driver Mobile No.</div>
                            <div class="font-mono font-bold" x-text="driverProfile.phone"></div>
                        </div>
                        <div>
                            <div class="text-[10px]" :class="darkMode ? 'text-slate-400' : 'text-slate-400'">Barangay Coordinator</div>
                            <div class="font-semibold truncate" x-text="driverProfile.swmo_officer"></div>
                        </div>
                        <div>
                            <div class="text-[10px]" :class="darkMode ? 'text-slate-400' : 'text-slate-400'">Disposal Facility</div>
                            <div class="font-semibold text-emerald-600 dark:text-emerald-400">Barobo SLF (Purok 4)</div>
                        </div>
                    </div>
                </div>

                <!-- Assigned Driving Days -->
                <div class="rounded-xl border p-3.5 space-y-2" :class="darkMode ? 'bg-slate-800/60 border-slate-700' : 'bg-white border-slate-200/80'">
                    <div class="flex items-center justify-between">
                        <span class="text-[10px] font-bold uppercase tracking-wider" :class="darkMode ? 'text-slate-400' : 'text-slate-400'">Assigned Driving Days</span>
                        <span class="text-[10px] font-bold" :class="driverProfile.is_on_duty_today ? 'text-emerald-600 dark:text-emerald-400' : 'text-amber-600'"
                              x-text="driverProfile.is_on_duty_today ? '● On Duty Today' : 'Rest Day'"></span>
                    </div>
                    <div class="flex flex-wrap gap-1.5">
                        <template x-for="day in ['Monday','Tuesday','Wednesday','Thursday','Friday']" :key="day">
                            <span class="px-2.5 py-1 rounded-lg text-[11px] font-bold border"
                                  :class="(driverProfile.duty_days || []).includes(day)
                                      ? (day === scheduleDay ? 'bg-emerald-600 text-white border-emerald-600' : (darkMode ? 'bg-emerald-950/60 text-emerald-300 border-emerald-800' : 'bg-emerald-50 text-emerald-700 border-emerald-200'))
                                      : (darkMode ? 'bg-slate-800 text-slate-500 border-slate-700 line-through opacity-50' : 'bg-slate-50 text-slate-400 border-slate-200 line-through opacity-60')"
                                  x-text="day.slice(0, 3)"></span>
                        </template>
                    </div>
                    <p class="text-[10px]" :class="darkMode ? 'text-slate-400' : 'text-slate-400'">Duty schedule is set by your Barangay LGU. Account edits &amp; resets are handled by Valencia CENRO Admin.</p>
                </div>

                <!-- Recent Shift Attendance History -->
                <div class="space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-[10px] font-bold uppercase tracking-wider" :class="darkMode ? 'text-slate-400' : 'text-slate-400'">Recent Shift Attendance Log</span>
                        <span class="text-[10px] font-semibold" :class="darkMode ? 'text-slate-400' : 'text-slate-500'" x-text="driverShifts.length + ' Record(s)'"></span>
                    </div>
                    <div class="rounded-xl border overflow-hidden" :class="darkMode ? 'border-slate-700' : 'border-slate-200/80'">
                        <div class="divide-y max-h-40 overflow-y-auto custom-scrollbar" :class="darkMode ? 'divide-slate-800' : 'divide-slate-100'">
                            <template x-for="sh in driverShifts" :key="sh.id">
                                <div class="px-3 py-2 flex items-center justify-between gap-2 text-[11px]"
                                     :class="darkMode ? 'bg-slate-800/40' : 'bg-white'">
                                    <div>
                                        <span class="font-mono font-bold" x-text="sh.shift_date"></span>
                                        <span class="mx-1 opacity-40">&bull;</span>
                                        <span class="font-semibold text-emerald-600 dark:text-emerald-400" x-text="(sh.start_time || '—') + ' – ' + (sh.end_time || 'Ongoing')"></span>
                                    </div>
                                    <div class="flex items-center gap-1.5 shrink-0">
                                        <span x-show="sh.duration_label" class="text-[10px] font-mono opacity-75" x-text="sh.duration_label"></span>
                                        <span class="px-1.5 py-0.5 rounded-full text-[9px] font-bold"
                                              :class="sh.status === 'Ongoing' ? 'bg-amber-500/15 text-amber-600 dark:text-amber-300' : 'bg-emerald-500/15 text-emerald-600 dark:text-emerald-400'"
                                              x-text="sh.status"></span>
                                    </div>
                                </div>
                            </template>
                            <div x-show="driverShifts.length === 0" class="px-3 py-5 text-center text-[11px]" :class="darkMode ? 'text-slate-400' : 'text-slate-400'">
                                No shift records yet. Tap <strong>Go Live</strong> to start today's shift log.
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer Actions -->
                <div class="flex flex-wrap items-center justify-between gap-2 pt-2 border-t" :class="darkMode ? 'border-slate-800' : 'border-slate-100'">
                    <div class="flex items-center gap-1.5">
                        <button type="button" @click="openProfileModal = false; openPasswordModal = true"
                                class="px-3 py-2 rounded-xl text-xs font-semibold border transition flex items-center gap-1.5"
                                :class="darkMode ? 'bg-slate-800 border-slate-700 text-slate-200 hover:bg-slate-700' : 'bg-slate-50 border-slate-200 text-slate-700 hover:bg-slate-100'">
                            <i data-lucide="key-round" class="w-3.5 h-3.5"></i>
                            <span>Password</span>
                        </button>
                        <a href="{{ route('landing') }}"
                           class="px-3 py-2 rounded-xl text-xs font-semibold border transition flex items-center gap-1.5"
                           :class="darkMode ? 'bg-slate-800 border-slate-700 text-slate-200 hover:bg-slate-700' : 'bg-slate-50 border-slate-200 text-slate-700 hover:bg-slate-100'">
                            <i data-lucide="home" class="w-3.5 h-3.5"></i>
                            <span>Home</span>
                        </a>
                    </div>
                    <button type="button" @click="openProfileModal = false"
                            class="px-4 py-2 rounded-xl text-xs font-bold bg-emerald-600 hover:bg-emerald-700 text-white transition">
                        Done
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- ======================================================== -->
    <!-- 1-TAP START SHIFT & GO LIVE PROMPT MODAL                 -->
    <!-- ======================================================== -->
    <div x-show="goLivePrompt" x-cloak @click.self="goLivePrompt = null"
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/65 backdrop-blur-xs">
        <div class="rounded-2xl max-w-sm w-full p-5 shadow-2xl border space-y-4"
             :class="darkMode ? 'bg-slate-900 border-slate-700 text-slate-100' : 'bg-white border-slate-200 text-slate-900'">
            <div class="flex items-start gap-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-600 text-white flex items-center justify-center shrink-0 shadow-xs">
                    <i data-lucide="radio" class="w-5 h-5"></i>
                </div>
                <div class="min-w-0">
                    <h3 class="font-heading font-bold text-sm">Start Shift &amp; Go Live First</h3>
                    <p class="text-xs mt-1 leading-relaxed" :class="darkMode ? 'text-slate-300' : 'text-slate-600'">
                        You haven't tapped <strong>Go Live</strong> yet. Turn on Live GPS &amp; record your Shift Time-In to proceed with
                        <strong class="text-emerald-600 dark:text-emerald-400" x-text="goLivePrompt?.actionLabel || 'this action'"></strong>.
                    </p>
                </div>
            </div>
            <div class="flex items-center justify-end gap-2 pt-2 border-t" :class="darkMode ? 'border-slate-800' : 'border-slate-100'">
                <button type="button" @click="goLivePrompt = null"
                        class="px-3.5 py-2 rounded-xl text-xs font-semibold transition"
                        :class="darkMode ? 'bg-slate-800 text-slate-300 hover:bg-slate-700' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'">
                    Cancel
                </button>
                <button type="button" @click="confirmGoLiveAndProceed()"
                        class="px-4 py-2 rounded-xl text-xs font-bold bg-emerald-600 hover:bg-emerald-700 text-white shadow-xs transition flex items-center gap-1.5">
                    <i data-lucide="radio" class="w-3.5 h-3.5"></i>
                    <span>Go Live &amp; Continue</span>
                </button>
            </div>
        </div>
    </div>

    <!-- ======================================================== -->
    <!-- SMART BAROBO SLF DUMPING CONFIRMATION MODAL (OPTION 1)   -->
    <!-- ======================================================== -->
    <div x-show="dumpConfirmModal" x-cloak @click.self="dumpConfirmModal = false"
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/65 backdrop-blur-xs">
        <div class="rounded-2xl max-w-md w-full p-5 shadow-2xl border space-y-4"
             :class="darkMode ? 'bg-slate-900 border-slate-700 text-slate-100' : 'bg-white border-slate-200 text-slate-900'">

            <div class="flex items-start gap-3">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 text-white shadow-xs"
                     :class="allPuroksDone ? 'bg-emerald-600' : 'bg-amber-500'">
                    <i data-lucide="alert-triangle" class="w-5 h-5" x-show="!allPuroksDone"></i>
                    <i data-lucide="check-circle-2" class="w-5 h-5" x-show="allPuroksDone"></i>
                </div>
                <div class="min-w-0">
                    <h3 class="font-heading font-bold text-sm"
                        x-text="allPuroksDone ? 'Confirm Final Dumping at Barobo SLF' : 'Incomplete Route — Confirm Early Dumping?'"></h3>
                    <p class="text-xs mt-1 leading-relaxed" :class="darkMode ? 'text-slate-300' : 'text-slate-600'">
                        <template x-if="!allPuroksDone">
                            <span>
                                You have only completed <strong class="text-amber-600 dark:text-amber-400" x-text="purokStopsCompleted + ' of ' + purokStopsTotal"></strong> scheduled Puroks today.
                                Are you already at <strong>Valencia City Sanitary Landfill (Purok 4, Brgy. Barobo)</strong>?
                            </span>
                        </template>
                        <template x-if="allPuroksDone">
                            <span>
                                All <strong class="text-emerald-600 dark:text-emerald-400" x-text="purokStopsCompleted + ' of ' + purokStopsTotal"></strong> scheduled Puroks are completed.
                                Confirm tipping at <strong>Barobo Sanitary Landfill</strong> to log your trip and record your <strong>Shift Time-Out</strong>.
                            </span>
                        </template>
                    </p>
                </div>
            </div>

            <div class="p-3 rounded-xl border text-[11px] space-y-1"
                 :class="darkMode ? 'bg-slate-800/70 border-slate-700 text-slate-300' : 'bg-slate-50 border-slate-200/80 text-slate-600'">
                <div class="flex items-center justify-between">
                    <span>Puroks Completed:</span>
                    <strong :class="allPuroksDone ? 'text-emerald-600 dark:text-emerald-400' : 'text-amber-600 dark:text-amber-400'"
                            x-text="purokStopsCompleted + ' / ' + purokStopsTotal + ' Puroks'"></strong>
                </div>
                <div class="flex items-center justify-between">
                    <span>Current Truck Load:</span>
                    <strong x-text="loadPercent + '% (' + (loadPercent >= 85 ? 'Full Load' : (loadPercent >= 50 ? 'Half–3/4 Load' : 'Light Load')) + ')'"></strong>
                </div>
                <div class="flex items-center justify-between">
                    <span>Disposal Facility:</span>
                    <strong class="text-emerald-600 dark:text-emerald-400">Barobo SLF (Purok 4)</strong>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="space-y-2 pt-1">
                <!-- Early Mid-Shift Truck-Full Option (Only when Puroks remain) -->
                <button x-show="!allPuroksDone" type="button" @click="executeBaroboDumping(false)" :disabled="isLoggingDump"
                        class="w-full py-2.5 px-4 rounded-xl text-xs font-bold bg-sky-600 hover:bg-sky-700 disabled:opacity-60 text-white transition flex items-center justify-center gap-1.5 shadow-xs">
                    <i data-lucide="refresh-cw" class="w-3.5 h-3.5"></i>
                    <span>Truck Full — Dump &amp; Continue Remaining Puroks</span>
                </button>

                <!-- Final Dump & End Shift -->
                <button type="button" @click="executeBaroboDumping(true)" :disabled="isLoggingDump"
                        class="w-full py-2.5 px-4 rounded-xl text-xs font-bold transition flex items-center justify-center gap-1.5"
                        :class="allPuroksDone
                            ? 'bg-emerald-600 hover:bg-emerald-700 text-white shadow-xs'
                            : (darkMode ? 'bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700' : 'bg-slate-100 hover:bg-slate-200 text-slate-800 border border-slate-200')">
                    <i data-lucide="check-circle-2" class="w-3.5 h-3.5"></i>
                    <span x-text="isLoggingDump ? 'Logging Trip...' : 'Final Dump & End Shift'"></span>
                </button>

                <button type="button" @click="dumpConfirmModal = false"
                        class="w-full py-2 rounded-xl text-xs font-semibold transition"
                        :class="darkMode ? 'text-slate-400 hover:text-slate-200 hover:bg-slate-800' : 'text-slate-500 hover:text-slate-700 hover:bg-slate-100'">
                    Cancel
                </button>
            </div>
        </div>
    </div>

    <!-- CHANGE PASSWORD MODAL -->
    <div x-show="openPasswordModal" x-cloak @click.self="openPasswordModal = false"
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-xs">
        <div class="bg-white rounded-2xl max-w-sm w-full p-5 shadow-2xl border border-slate-200 space-y-4 text-slate-900">
            <div class="flex items-center justify-between border-b border-slate-100 pb-2.5">
                <div>
                    <h3 class="text-sm font-bold">Change Driver Password</h3>
                    <p class="text-[11px] text-slate-500">Update your Driver Console login password</p>
                </div>
                <button @click="openPasswordModal = false" class="text-slate-400 hover:text-slate-700 p-1">&times;</button>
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

</div>

<script>
function driverConsole() {
    // Non-proxied Leaflet registry (keeps all Leaflet objects outside Alpine.js 3 Proxy so zoom stays 100% pixel-locked)
    const _dm = {
        map: null,
        tileLayer: null,
        driverMarker: null,
        stopGroup: null,
        routeGroup: null,
    };

    return {
        units: @json($units),
        selectedUnitId: @json($defaultUnitId ?? 'truck-poblacion'),
        scheduleDay: @json($scheduleDay ?? 'Monday'),
        activeUnit: {},
        activeStops: [],
        activeTab: 'route',
        darkMode: false,
        wideMode: (function () { try { return localStorage.getItem('cleanTrack_driverDesktopMode') === '1'; } catch (e) { return false; } })(),
        currentTime: '',
        toastMessage: '',
        toastTimer: null,
        driverRadioInput: '',
        lastRadioId: 0,
        openPasswordModal: false,
        openProfileModal: false,
        goLivePrompt: null,
        dumpConfirmModal: false,
        incomingReportAlert: null,
        driverProfile: @json($driverProfile ?? []),
        driverShifts: @json($driverShifts ?? []),
        passwordForm: { current_password: '', new_password: '', new_password_confirmation: '' },
        shiftDumpedAtBarobo: false,
        isLoggingDump: false,
        todayDate: @json($todayDate ?? now('Asia/Manila')->format('Y-m-d')),
        todayShift: @json($todayShift ?? null),
        isEndingShift: false,

        get purokStopsTotal() {
            return this.activeStops.filter(s => !s.is_landfill && !s.is_dispatch).length;
        },

        get purokStopsCompleted() {
            return this.activeStops.filter(s => !s.is_landfill && !s.is_dispatch && s.done).length;
        },

        get allPuroksDone() {
            return this.purokStopsTotal > 0 && this.purokStopsCompleted >= this.purokStopsTotal;
        },

        get canConfirmDump() {
            return this.isBroadcasting && this.purokStopsCompleted > 0;
        },

        get baroboNavUrl() {
            const origin = `${Number(this.gpsCoords.lat || 7.9073).toFixed(5)},${Number(this.gpsCoords.lng || 125.0920).toFixed(5)}`;
            return `https://www.google.com/maps/dir/?api=1&origin=${origin}&destination=7.9061,125.0325&travelmode=driving`;
        },

        requireGoLive(actionLabel, callback) {
            if (this.isBroadcasting) {
                if (typeof callback === 'function') callback();
                return;
            }
            this.goLivePrompt = { actionLabel, callback };
            this.$nextTick(() => { if (window.lucide) lucide.createIcons(); });
        },

        confirmGoLiveAndProceed() {
            const cb = this.goLivePrompt?.callback;
            this.goLivePrompt = null;
            this.startGpsBroadcast();
            if (typeof cb === 'function') cb();
        },

        navigateToStop(stop) {
            if (!stop) return;
            this.requireGoLive('Navigate to ' + (stop.checkpoint || ('Brgy. ' + stop.barangay)), () => {
                window.open(this.getNavigationUrl(stop), '_blank', 'noopener');
            });
        },

        navigateToBarobo() {
            this.requireGoLive('Route to Barobo Sanitary Landfill', () => {
                window.open(this.baroboNavUrl, '_blank', 'noopener');
            });
        },

        logBaroboDumping() {
            if (!this.isBroadcasting) {
                this.requireGoLive('Confirm Dumping at Barobo SLF', () => this.logBaroboDumping());
                return;
            }
            if (this.purokStopsCompleted === 0) {
                this.showToast('🔒 Collect & mark at least 1 Purok Done before confirming dumping.');
                return;
            }
            this.dumpConfirmModal = true;
            this.$nextTick(() => { if (window.lucide) lucide.createIcons(); });
        },

        async executeBaroboDumping(endShift = true) {
            this.dumpConfirmModal = false;
            this.isLoggingDump = true;
            const collectedNames = this.activeStops
                .filter(s => !s.is_landfill && s.done)
                .map(s => s.checkpoint.replace(/\s*\(.*\)$/, ''))
                .join(', ');
            const collectedCount = this.activeStops.filter(s => !s.is_landfill && s.done).length;
            const estTons = Math.max(1.2, Number(this.collectedTons || 2.2));

            try {
                const res = await fetch('/api/disposal-trips', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify({
                        truck_code: this.activeUnit.id,
                        puroks_collected: collectedNames || ('Scheduled Puroks — Brgy. ' + this.activeUnit.barangay_name),
                        puroks_count: collectedCount,
                        est_tons: estTons,
                        end_shift: !!endShift
                    })
                });
                const data = await res.json();
                if (res.ok) {
                    this.shiftDumpedAtBarobo = true;
                    if (this.driverProfile) {
                        this.driverProfile.total_barobo_trips = Number(this.driverProfile.total_barobo_trips || 0) + 1;
                    }
                    if (data.shift) {
                        this.todayShift = data.shift;
                        const sIdx = this.driverShifts.findIndex(s => s.id === data.shift.id);
                        if (sIdx >= 0) this.driverShifts.splice(sIdx, 1, data.shift);
                        else this.driverShifts.unshift(data.shift);
                    }
                    if (endShift) {
                        const slfStop = this.activeStops.find(s => s.is_landfill);
                        if (slfStop) {
                            slfStop.done = true;
                            slfStop.done_at = data.trip?.logged_time || new Date().toLocaleTimeString('en-US', { timeZone: 'Asia/Manila', hour: '2-digit', minute: '2-digit', hour12: true });
                        }
                        this.moveTruckToLocation(7.9061, 125.0325, 'Valencia City Sanitary Landfill (Purok 4, Brgy. Barobo)');
                        if (this.isBroadcasting) this.stopGpsBroadcast(true);
                        this.showToast(`Final dumping logged & shift ended (${data.shift?.end_time || data.trip?.code || 'OK'}) — synced to Barangay & CENRO!`);
                    } else {
                        this.moveTruckToLocation(7.9061, 125.0325, 'Barobo SLF (Mid-Shift Dump — Returning to Route)');
                        this.showToast(`Mid-shift trip logged (${data.trip?.code || 'OK'}) — Shift stays Ongoing for remaining Puroks!`);
                    }
                } else {
                    this.showToast(data.message || 'Failed to log dumping trip.');
                }
            } catch (e) {
                this.showToast('Network error logging trip.');
            } finally {
                this.isLoggingDump = false;
            }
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

        // GPS Broadcaster State
        isBroadcasting: false,
        gpsMode: 'sim', // 'device' (HTML5 Geolocation) or 'sim' (Simulated Route Drive)
        geoWatchId: null,
        simInterval: null,
        gpsStatusText: 'Tap "Go Live" to broadcast GPS to CENRO',
        gpsCoords: {
            lat: 7.9073,
            lng: 125.0920,
            speed: 0,
            accuracy: 10
        },

        // Map Engine (Leaflet objects live in non-reactive `_dm` above to prevent Alpine Proxy zoom-drift)
        isSatellite: false,

        // Hazard Reporter
        selectedHazard: null,
        hazardNote: '',
        isSendingHazard: false,
        hazardPresets: [
            { id: 'muddy', icon: '🌧️', label: 'Muddy / Slippery Road', severity: 'High' },
            { id: 'flood', icon: '🌊', label: 'Flooded Bridge / Creek', severity: 'High' },
            { id: 'blocked', icon: '🚧', label: 'Road Obstruction', severity: 'High' },
            { id: 'unsegregated', icon: '🗑️', label: 'Unsegregated Pile (RA 9003)', severity: 'Medium' },
            { id: 'mechanical', icon: '🔧', label: 'Truck Mechanical Issue', severity: 'High' },
            { id: 'locked', icon: '🔒', label: 'MRF Gate Locked', severity: 'Medium' },
        ],
        hazardLogs: [],

        // 2-Way Dispatch & Incoming Reports (Strictly Scoped to Driver's Own Barangay)
        reportScope: 'route',
        citizenReports: [],
        lastKnownReportIds: [],
        hasInitialSynced: false,
        barangayHaulRequests: [],
        focusedStopId: null,
        dispatchFeed: [
            { id: 1, from: 'base', time: '05:45 AM', text: 'Good morning! Please enforce RA 9003 "No Segregation, No Collection" and log your dumping at Valencia City Sanitary Landfill (Purok 4, Brgy. Barobo).' }
        ],

        // Verified PhilAtlas / OpenStreetMap GIS coordinates for all 31 Valencia City Barangays
        barangayCoords: {
            'poblacion': [7.9073, 125.0920],
            'bagontaas': [7.9477, 125.1009],
            'banlag': [7.8340, 125.1684],
            'barobo': [7.9061, 125.0325],
            'batangan': [7.9058, 125.1172],
            'catumbalon': [7.8494, 125.1013],
            'colonia': [7.9903, 125.1163],
            'concepcion': [7.8832, 125.2193],
            'dagat-kidavao': [7.8265, 125.1305],
            'guinoyoran': [7.8952, 125.0018],
            'guinoyuran': [7.8952, 125.0018],
            'kahaponan': [7.9410, 125.1571],
            'kahapunan': [7.9410, 125.1571],
            'laligan': [7.8864, 125.1806],
            'lilingayon': [7.9937, 124.9694],
            'lourdes': [7.8961, 124.9502],
            'lumbayao': [7.9464, 125.2458],
            'lumbo': [7.8971, 125.0818],
            'lurugan': [7.9670, 125.0460],
            'lurogan': [7.9670, 125.0460],
            'maapag': [7.8625, 125.1090],
            'mabuhay': [7.8440, 125.1354],
            'mailag': [7.9722, 125.1358],
            'mt. nebo': [7.9728, 124.9866],
            'mount nebo': [7.9728, 124.9866],
            'nabag-o': [7.9649, 125.1559],
            'nabago': [7.9649, 125.1559],
            'pinatilan': [7.8881, 125.1038],
            'san carlos': [7.9618, 125.0729],
            'san isidro': [7.9590, 125.1934],
            'sinabuagan': [7.9444, 125.2151],
            'sinayawan': [7.8717, 125.1419],
            'sugod': [7.9432, 125.1189],
            'tongantongan': [7.9100, 125.1635],
            'tugaya': [7.9159, 125.0163],
            'vintar': [7.9463, 125.1747]
        },

        initConsole() {
            this.updateClock();
            setInterval(() => this.updateClock(), 1000);

            this.loadUnit(this.selectedUnitId);
            this.syncExternalStorage(false);

            // Expose live navigation launcher for Leaflet popups so origin is always fresh & Go-Live gated
            window.openDriverStopNav = (stopId) => {
                const target = this.activeStops.find(s => s.id === stopId);
                if (target) {
                    this.navigateToStop(target);
                }
            };

            // Real-time cross-tab sync + 4s live heartbeat (paused automatically when tab is hidden)
            window.addEventListener('storage', () => this.syncExternalStorage(true));
            setInterval(() => {
                if (!document.hidden) this.syncExternalStorage(true);
            }, 4000);
            document.addEventListener('visibilitychange', () => {
                if (!document.hidden) this.syncExternalStorage(true);
            });

            this.$nextTick(() => {
                if (window.lucide) lucide.createIcons();
            });
        },

        updateClock() {
            this.currentTime = new Date().toLocaleTimeString('en-US', {
                timeZone: 'Asia/Manila',
                hour: '2-digit',
                minute: '2-digit',
                hour12: true
            });
        },

        loadUnit(unitId) {
            const found = this.units.find(u => u.id === unitId) || this.units[0];
            this.activeUnit = found;
            // Deep clone stops so driver can toggle freely
            this.activeStops = JSON.parse(JSON.stringify(found.stops));

            // Position truck realistically at the last completed stop (or Valencia CENRO Motorpool in Poblacion if none done yet)
            const completed = this.activeStops.filter(s => s.done);
            const anchor = completed.length > 0 ? completed[completed.length - 1] : null;
            if (anchor) {
                this.gpsCoords.lat = Number(anchor.lat.toFixed(5));
                this.gpsCoords.lng = Number(anchor.lng.toFixed(5));
                this.gpsStatusText = `At Brgy. ${anchor.barangay} • ${this.gpsCoords.lat.toFixed(4)}°N, ${this.gpsCoords.lng.toFixed(4)}°E`;
            } else {
                // Default to this Barangay's own Center coordinates
                const [bLat, bLng] = this.resolveBarangayCoords(found.barangay_name || found.barangay_slug || 'poblacion');
                this.gpsCoords.lat = Number(bLat.toFixed(5));
                this.gpsCoords.lng = Number(bLng.toFixed(5));
                this.gpsStatusText = `At Brgy. ${found.barangay_name || 'Poblacion'} Center • ${this.gpsCoords.lat.toFixed(4)}°N, ${this.gpsCoords.lng.toFixed(4)}°E`;
            }
        },

        getNavigationUrl(stop) {
            if (!stop) return 'https://www.google.com/maps';
            let origLat = Number(this.gpsCoords.lat);
            let origLng = Number(this.gpsCoords.lng);
            const destLat = Number(stop.lat);
            const destLng = Number(stop.lng);

            // Prevent Google Maps "could not calculate driving directions" when truck is already at this stop (~<150m)
            const tooClose = Math.abs(origLat - destLat) < 0.0015 && Math.abs(origLng - destLng) < 0.0015;
            if (tooClose) {
                const idx = this.activeStops.findIndex(s => s.id === stop.id);
                // Find the closest prior distinct waypoint in the route
                let fallback = null;
                for (let i = idx - 1; i >= 0; i--) {
                    const cand = this.activeStops[i];
                    if (Math.abs(Number(cand.lat) - destLat) >= 0.0015 || Math.abs(Number(cand.lng) - destLng) >= 0.0015) {
                        fallback = cand;
                        break;
                    }
                }
                if (fallback) {
                    origLat = Number(fallback.lat);
                    origLng = Number(fallback.lng);
                } else {
                    // Default Valencia City CENRO Motorpool (Poblacion) — offset slightly if destination is also Poblacion
                    origLat = Math.abs(7.9042 - destLat) >= 0.0015 ? 7.9042 : 7.8971;
                    origLng = Math.abs(125.0928 - destLng) >= 0.0015 ? 125.0928 : 125.0818;
                }
            }

            return `https://www.google.com/maps/dir/?api=1&origin=${origLat.toFixed(5)},${origLng.toFixed(5)}&destination=${destLat.toFixed(5)},${destLng.toFixed(5)}&travelmode=driving`;
        },

        moveTruckToLocation(lat, lng, label = '') {
            // Only override coordinates when not locked to a live physical Android GPS sensor
            if (this.gpsMode === 'device' && this.isBroadcasting) return;
            this.gpsCoords.lat = Number(Number(lat).toFixed(5));
            this.gpsCoords.lng = Number(Number(lng).toFixed(5));
            this.gpsStatusText = `${label ? 'At ' + label + ' • ' : ''}${this.gpsCoords.lat.toFixed(4)}°N, ${this.gpsCoords.lng.toFixed(4)}°E`;
            this.updateDriverMarker();
            this.publishTelemetry();
        },

        onUnitChange() {
            this.stopGpsBroadcast(true);
            this.loadUnit(this.selectedUnitId);
            this.syncDispatchedJobsIntoRoute();
            if (_dm.map) {
                this.renderMapObjects();
            }
            this.showToast('Switched to ' + this.activeUnit.name);
            this.$nextTick(() => { if (window.lucide) lucide.createIcons(); });
        },

        get nextStop() {
            return this.activeStops.find(s => !s.done) || null;
        },

        get completedStopsCount() {
            return this.activeStops.filter(s => s.done).length;
        },

        get collectedTons() {
            return this.activeStops
                .filter(s => s.done && !s.is_landfill)
                .reduce((sum, s) => sum + Number(s.est_tons || 0), 0);
        },

        get loadPercent() {
            const cap = Number(this.activeUnit.capacity_tons || 6.5);
            return Math.min(100, Math.round((this.collectedTons / cap) * 100));
        },

        toggleStopDone(stop) {
            if (!stop.done && stop.is_landfill) {
                this.logBaroboDumping();
                return;
            }
            if (!stop.done && !this.isBroadcasting) {
                this.requireGoLive('Mark "' + (stop.checkpoint || ('Brgy. ' + stop.barangay)) + '" as Done', () => this.toggleStopDone(stop));
                return;
            }
            stop.done = !stop.done;
            if (stop.done) {
                stop.done_at = new Date().toLocaleTimeString('en-US', {
                    timeZone: 'Asia/Manila',
                    hour: '2-digit',
                    minute: '2-digit',
                    hour12: true
                });
                // Advance truck's current GPS position to this just-completed stop so next navigation starts from here
                this.moveTruckToLocation(stop.lat, stop.lng, 'Brgy. ' + stop.barangay);

                this.showToast(stop.is_landfill ? 'Landfill tipping logged!' : `Brgy. ${stop.barangay} marked collected`);
                this.dispatchFeed.unshift({
                    id: Date.now(),
                    from: 'driver',
                    time: stop.done_at,
                    text: stop.is_landfill
                        ? `Dumped at Valencia City Sanitary Landfill — Purok 4, Brgy. Barobo (${this.doneStopsCount} Puroks cleared).`
                        : `Completed collection at Brgy. ${stop.barangay} — ${stop.checkpoint}.`
                });

                // If this route stop came from a dispatched citizen report or hauling order, mark it Completed/Resolved across all portals
                if (stop.is_dispatch && stop.ticket_code) {
                    const linked = this.citizenReports.find(r => r.code === stop.ticket_code);
                    if (linked && linked.status !== 'Resolved') {
                        this.updateCitizenReportStatus(linked, 'Resolved', true);
                    }
                    const linkedHaul = this.barangayHaulRequests.find(h => h.id === stop.ticket_code);
                    if (linkedHaul && linkedHaul.status !== 'Completed') {
                        linkedHaul.status = 'Completed';
                        fetch('/api/haul-requests/' + encodeURIComponent(linkedHaul.id), {
                            method: 'PATCH',
                            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                            body: JSON.stringify({ status: 'Completed', assigned_unit: this.activeUnit.name })
                        }).catch(() => {});
                    }
                }
            } else {
                stop.done_at = null;
            }

            // Persist Purok collection progress to Laravel DB (syncs live to Resident & Barangay maps!)
            if (stop.purok_id) {
                fetch('/api/puroks/' + encodeURIComponent(stop.purok_id), {
                    method: 'PATCH',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify({
                        collected: !!stop.done,
                        collected_at: stop.done_at
                    })
                }).catch(() => {});
            } else if (!stop.is_dispatch && stop.id) {
                fetch('/api/route-stops/' + encodeURIComponent(this.activeUnit.id) + '/' + encodeURIComponent(stop.id), {
                    method: 'PATCH',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify({
                        done: !!stop.done,
                        done_at: stop.done_at
                    })
                }).catch(() => {});
            }

            this.publishTelemetry();
            if (_dm.map) {
                this.renderMapObjects();
            }
            this.$nextTick(() => { if (window.lucide) lucide.createIcons(); });
        },

        async resetShiftRoute() {
            // Pause live GPS broadcast without re-posting old landfill coordinates
            if (this.isBroadcasting) {
                this.isBroadcasting = false;
                if (this.geoWatchId !== null && 'geolocation' in navigator) {
                    navigator.geolocation.clearWatch(this.geoWatchId);
                    this.geoWatchId = null;
                }
                if (this.simInterval) {
                    clearInterval(this.simInterval);
                    this.simInterval = null;
                }
            }

            this.shiftDumpedAtBarobo = false;
            this.activeStops.forEach(s => {
                if (!s.is_dispatch) {
                    s.done = false;
                    s.done_at = null;
                }
            });

            let [centerLat, centerLng] = this.resolveBarangayCoords(this.activeUnit.barangay_name || this.activeUnit.barangay_slug);

            if (this.activeUnit.barangay_slug) {
                try {
                    const res = await fetch('/api/puroks/' + encodeURIComponent(this.activeUnit.barangay_slug) + '/reset-today', {
                        method: 'POST',
                        headers: { 'Accept': 'application/json' }
                    });
                    if (res.ok) {
                        const data = await res.json();
                        if (data.barangay_lat && data.barangay_lng) {
                            centerLat = Number(data.barangay_lat);
                            centerLng = Number(data.barangay_lng);
                        }
                    }
                } catch (e) {}
            }

            // Return Driver's local GPS & map marker to Barangay Center
            this.gpsCoords.lat = Number(centerLat.toFixed(5));
            this.gpsCoords.lng = Number(centerLng.toFixed(5));
            this.gpsCoords.speed = 0;
            this.gpsStatusText = `At Brgy. ${this.activeUnit.barangay_name} Center • ${this.gpsCoords.lat.toFixed(4)}°N, ${this.gpsCoords.lng.toFixed(4)}°E`;

            try {
                localStorage.setItem('cleanTrack_driverTelemetry', JSON.stringify({
                    unitId: this.activeUnit.id,
                    unitName: this.activeUnit.name,
                    driver: this.activeUnit.driver,
                    lat: this.gpsCoords.lat,
                    lng: this.gpsCoords.lng,
                    speed: 0,
                    loadPercent: 0,
                    nextBarangay: 'Brgy. ' + (this.activeUnit.barangay_name || 'Barangay'),
                    updatedAt: new Date().toISOString()
                }));
            } catch (e) {}

            this.updateDriverMarker();
            if (_dm.map) {
                this.renderMapObjects();
                this.fitRouteBounds();
            }
            this.showToast(`Shift reset — ${this.activeUnit.name} returned to Brgy. ${this.activeUnit.barangay_name} Center!`);
        },

        resetRouteStops() {
            return this.resetShiftRoute();
        },

        // ====================================================
        // GPS BROADCASTER (REAL HTML5 ANDROID GPS + SIMULATOR)
        // ====================================================
        setGpsMode(mode) {
            this.gpsMode = mode;
            if (this.isBroadcasting) {
                this.stopGpsBroadcast(true);
                this.startGpsBroadcast();
            } else {
                this.gpsStatusText = mode === 'device'
                    ? 'Ready for Android device GPS'
                    : 'Ready for simulated route telemetry';
            }
        },

        toggleGpsBroadcast() {
            if (this.isBroadcasting) {
                this.stopGpsBroadcast();
            } else {
                this.startGpsBroadcast();
            }
        },

        startGpsBroadcast() {
            this.isBroadcasting = true;

            // Auto-record Shift Time-In to database (synced to Barangay & CENRO portals)
            if (this.activeUnit?.id) {
                fetch('/api/driver-shifts/start', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify({ truck_code: this.activeUnit.id })
                })
                .then(r => r.ok ? r.json() : null)
                .then(data => {
                    if (data && data.shift) {
                        this.todayShift = data.shift;
                        const sIdx = this.driverShifts.findIndex(s => s.id === data.shift.id);
                        if (sIdx >= 0) this.driverShifts.splice(sIdx, 1, data.shift);
                        else this.driverShifts.unshift(data.shift);
                    }
                })
                .catch(() => {});
            }

            if (this.gpsMode === 'device' && 'geolocation' in navigator) {
                this.gpsStatusText = 'Acquiring Android GPS satellite lock...';
                this.geoWatchId = navigator.geolocation.watchPosition(
                    (pos) => {
                        this.gpsCoords.lat = pos.coords.latitude;
                        this.gpsCoords.lng = pos.coords.longitude;
                        this.gpsCoords.accuracy = Math.round(pos.coords.accuracy || 10);
                        this.gpsCoords.speed = pos.coords.speed ? Math.round(pos.coords.speed * 3.6) : 18;
                        this.gpsStatusText = `${this.gpsCoords.lat.toFixed(5)}°N, ${this.gpsCoords.lng.toFixed(5)}°E`;
                        this.updateDriverMarker();
                        this.publishTelemetry(true);
                    },
                    (err) => {
                        // Graceful fallback to simulated drive if browser denies geolocation or no GPS chip
                        this.gpsMode = 'sim';
                        this.showToast('Device GPS unavailable — switched to Simulated Drive');
                        this.runSimulatedDrive();
                    },
                    { enableHighAccuracy: true, maximumAge: 3000, timeout: 8000 }
                );
            } else {
                this.runSimulatedDrive();
            }
        },

        runSimulatedDrive() {
            if (this.simInterval) clearInterval(this.simInterval);
            this.gpsCoords.speed = 24;
            this.gpsCoords.accuracy = 8;
            this.gpsStatusText = `Simulating route • ${this.gpsCoords.lat.toFixed(4)}°N, ${this.gpsCoords.lng.toFixed(4)}°E`;
            this.publishTelemetry(true);

            this.simInterval = setInterval(() => {
                const target = this.nextStop || this.activeStops[this.activeStops.length - 1];
                if (!target) return;

                const dLat = target.lat - this.gpsCoords.lat;
                const dLng = target.lng - this.gpsCoords.lng;

                if (Math.abs(dLat) > 0.0002 || Math.abs(dLng) > 0.0002) {
                    this.gpsCoords.lat += dLat * 0.12;
                    this.gpsCoords.lng += dLng * 0.12;
                    this.gpsCoords.speed = 18 + Math.floor(Math.random() * 14);
                } else {
                    this.gpsCoords.speed = 0;
                }

                this.gpsStatusText = `${this.gpsCoords.lat.toFixed(5)}°N, ${this.gpsCoords.lng.toFixed(5)}°E`;
                this.updateDriverMarker();
                this.publishTelemetry();
            }, 2000);
        },

        stopGpsBroadcast(silent = false) {
            this.isBroadcasting = false;
            if (this.geoWatchId !== null && 'geolocation' in navigator) {
                navigator.geolocation.clearWatch(this.geoWatchId);
                this.geoWatchId = null;
            }
            if (this.simInterval) {
                clearInterval(this.simInterval);
                this.simInterval = null;
            }
            this.gpsCoords.speed = 0;
            this.gpsStatusText = 'GPS broadcast paused';
            this.publishTelemetry(true);
            if (!silent) this.showToast('GPS broadcast paused');
        },

        async endDriverShiftNow() {
            if (!this.activeUnit?.id || this.isEndingShift) return;
            this.isEndingShift = true;
            try {
                const res = await fetch('/api/driver-shifts/end', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify({
                        truck_code: this.activeUnit.id,
                        puroks_cleared: this.purokStopsCompleted
                    })
                });
                const data = await res.json();
                if (res.ok && data.shift) {
                    this.todayShift = data.shift;
                    const sIdx = this.driverShifts.findIndex(s => s.id === data.shift.id);
                    if (sIdx >= 0) this.driverShifts.splice(sIdx, 1, data.shift);
                    else this.driverShifts.unshift(data.shift);
                    if (this.isBroadcasting) {
                        this.stopGpsBroadcast(true);
                    }
                    this.showToast(`Shift ended at ${data.shift.end_time}${data.shift.duration_label ? ' (' + data.shift.duration_label + ')' : ''} — synced to Barangay!`);
                } else {
                    this.showToast(data.message || 'Could not end shift.');
                }
            } catch (e) {
                this.showToast('Network error ending shift.');
            } finally {
                this.isEndingShift = false;
            }
        },

        publishTelemetry(force = false) {
            try {
                const payload = {
                    unitId: this.activeUnit.id,
                    unitName: this.activeUnit.name,
                    driver: this.activeUnit.driver,
                    lat: this.gpsCoords.lat,
                    lng: this.gpsCoords.lng,
                    speed: this.gpsCoords.speed,
                    loadPercent: this.loadPercent,
                    nextBarangay: this.nextStop ? this.nextStop.barangay : 'Shift Complete',
                    updatedAt: new Date().toISOString()
                };
                localStorage.setItem('cleanTrack_driverTelemetry', JSON.stringify(payload));

                // Persist live GPS telemetry to Laravel Database (immediate if forced, otherwise every 2s)
                const nowMs = Date.now();
                if (force || !this._lastApiTelemetryMs || nowMs - this._lastApiTelemetryMs >= 2000) {
                    this._lastApiTelemetryMs = nowMs;
                    fetch('/api/trucks/' + encodeURIComponent(this.activeUnit.id || this.activeUnit.name) + '/telemetry', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                        body: JSON.stringify({
                            lat: this.gpsCoords.lat,
                            lng: this.gpsCoords.lng,
                            speed: this.gpsCoords.speed,
                            fill_percent: this.loadPercent,
                            status: this.isBroadcasting ? 'En Route' : 'Standby',
                            current_location: this.nextStop ? (`En route: ${this.nextStop.checkpoint || 'Brgy. ' + this.nextStop.barangay}`) : 'Standby',
                            next_barangay: this.nextStop ? this.nextStop.barangay : 'Shift Complete'
                        })
                    }).catch(() => {});
                }
            } catch (e) {}
        },

        // ====================================================
        // LEAFLET ROUTE MAP
        // ====================================================
        switchTab(tab) {
            this.activeTab = tab;
            if (tab === 'map') {
                this.$nextTick(() => {
                    if (!_dm.map) {
                        this.initDriverMap();
                    } else {
                        setTimeout(() => {
                            _dm.map.invalidateSize();
                            this.fitRouteBounds();
                        }, 150);
                    }
                });
            }
            this.$nextTick(() => {
                if (window.lucide) lucide.createIcons();
                if (window.refreshScrollMorph) window.refreshScrollMorph();
            });
        },

        initDriverMap() {
            const container = document.getElementById('driver-route-map');
            if (!container || _dm.map) return;

            _dm.map = L.map('driver-route-map', {
                zoomControl: true,
                attributionControl: false
            }).setView([this.gpsCoords.lat, this.gpsCoords.lng], 13);

            const syncZoomClass = () => {
                const el = document.getElementById('driver-route-map');
                if (!el || !_dm.map) return;
                el.classList.toggle('map-zoom-far', _dm.map.getZoom() <= 12);
            };
            _dm.map.on('zoomend', syncZoomClass);
            syncZoomClass();

            _dm.tileLayer = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19
            }).addTo(_dm.map);

            _dm.routeGroup = L.layerGroup().addTo(_dm.map);
            _dm.stopGroup = L.layerGroup().addTo(_dm.map);

            this.renderMapObjects();
            setTimeout(() => { if (_dm.map) _dm.map.invalidateSize(); }, 200);
        },

        renderMapObjects() {
            if (!_dm.map) return;
            if (_dm.map._animatingZoom) {
                _dm.map.once('zoomend', () => this.renderMapObjects());
                return;
            }

            if (!_dm.stopGroup) _dm.stopGroup = L.layerGroup().addTo(_dm.map);
            else _dm.stopGroup.clearLayers();
            if (!_dm.routeGroup) _dm.routeGroup = L.layerGroup().addTo(_dm.map);
            else _dm.routeGroup.clearLayers();

            const coords = [];
            let focusedMarker = null;
            this.activeStops.forEach((s, idx) => {
                // Remove resolved/cleared dispatched citizen report pins from the Live Map
                if (s.is_dispatch && s.done) return;

                coords.push([s.lat, s.lng]);
                const isNext = this.nextStop && this.nextStop.id === s.id;
                const bg = s.done ? '#10b981' : (s.is_dispatch ? '#e11d48' : (s.is_landfill ? '#e11d48' : (isNext ? '#0284c7' : '#64748b')));
                const innerHtml = s.is_dispatch
                    ? `<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>`
                    : (s.done ? '✓' : (idx + 1));

                const icon = L.divIcon({
                    className: 'leaflet-div-icon clean-report-pin',
                    html: `<div class="${s.is_dispatch || s.is_landfill ? '' : 'purok-pin-dot'}" style="background:${bg};color:white;width:26px;height:26px;border-radius:${s.is_dispatch ? '8px' : '50%'};display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:bold;border:2px solid white;box-shadow:0 2px 6px rgba(0,0,0,0.35);">${innerHtml}</div>`,
                    iconSize: [26, 26],
                    iconAnchor: [13, 13]
                });

                const badgeHtml = s.is_dispatch
                    ? `<span style="display:inline-block;background:#fef3c7;color:#92400e;font-size:9px;font-weight:700;padding:1px 6px;border-radius:999px;margin-bottom:3px;">DISPATCHED PRIORITY</span><br>`
                    : '';

                const marker = L.marker([s.lat, s.lng], { icon })
                    .addTo(_dm.stopGroup)
                    .bindPopup(`
                        <div style="font-family:inherit;font-size:12px;min-width:170px;">
                            ${badgeHtml}
                            <strong>Brgy. ${s.barangay}</strong><br>
                            <span style="font-size:11px;color:#475569;">${s.checkpoint}</span><br>
                            <button type="button" onclick="window.openDriverStopNav('${s.id}')" style="display:inline-block;margin-top:6px;background:#0284c7;color:white;font-size:11px;font-weight:700;padding:5px 10px;border-radius:8px;border:none;cursor:pointer;">Navigate in Google Maps &rarr;</button>
                        </div>
                    `);
                if (this.focusedStopId && this.focusedStopId === s.id) {
                    focusedMarker = { marker, stop: s };
                }
            });

            if (coords.length > 1) {
                L.polyline(coords, {
                    color: '#059669',
                    weight: 3,
                    opacity: 0.75,
                    dashArray: '6, 8'
                }).addTo(_dm.routeGroup);
            }

            // Driver live marker
            this.updateDriverMarker();

            if (focusedMarker) {
                _dm.map.setView([focusedMarker.stop.lat, focusedMarker.stop.lng], 15);
                focusedMarker.marker.openPopup();
                this.focusedStopId = null;
            } else if (!this._driverMapFittedOnce) {
                this._driverMapFittedOnce = true;
                this.fitRouteBounds();
            }
        },

        updateDriverMarker() {
            if (!_dm.map || _dm.map._animatingZoom) return;
            if (!_dm.driverMarker) {
                const truckIcon = L.divIcon({
                    className: 'driver-truck-pin',
                    html: `<div style="background:#059669;color:white;width:32px;height:32px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:15px;border:2.5px solid white;box-shadow:0 4px 10px rgba(0,0,0,0.35);">🚛</div>`,
                    iconSize: [32, 32],
                    iconAnchor: [16, 16]
                });
                _dm.driverMarker = L.marker([this.gpsCoords.lat, this.gpsCoords.lng], { icon: truckIcon })
                    .addTo(_dm.map)
                    .bindPopup(`<strong>${this.activeUnit.name}</strong><br>${this.activeUnit.driver}`);
            } else {
                _dm.driverMarker.setLatLng([this.gpsCoords.lat, this.gpsCoords.lng]);
            }
        },

        fitRouteBounds() {
            if (!_dm.map || !this.activeStops.length) return;
            const pts = this.activeStops.map(s => [s.lat, s.lng]);
            pts.push([this.gpsCoords.lat, this.gpsCoords.lng]);
            _dm.map.fitBounds(pts, { padding: [30, 30] });
        },

        toggleMapTile() {
            this.isSatellite = !this.isSatellite;
            if (_dm.tileLayer && _dm.map) {
                _dm.map.removeLayer(_dm.tileLayer);
            }
            const url = this.isSatellite
                ? 'https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}'
                : 'https://tile.openstreetmap.org/{z}/{x}/{y}.png';
            _dm.tileLayer = L.tileLayer(url, { maxZoom: 19 }).addTo(_dm.map);
        },

        // ====================================================
        // HAZARD REPORTER & 2-WAY DISPATCH
        // ====================================================
        selectHazardPreset(preset) {
            this.selectedHazard = preset;
        },

        async submitHazardReport() {
            if (!this.selectedHazard || this.isSendingHazard) return;
            this.isSendingHazard = true;

            const preset = this.selectedHazard;
            const noteText = (this.hazardNote || '').trim();
            const bName = this.activeUnit.barangay_name || (this.nextStop ? this.nextStop.barangay : 'Poblacion');
            const timeStr = new Date().toLocaleTimeString('en-US', {
                timeZone: 'Asia/Manila',
                hour: '2-digit',
                minute: '2-digit',
                hour12: true
            });

            const clientCode = 'HZ-' + Date.now();
            const payload = {
                code: clientCode,
                unit_name: this.activeUnit.name || 'Barangay Truck',
                driver_name: this.activeUnit.driver || 'Assigned Driver',
                icon: preset.icon,
                type: preset.label,
                severity: preset.severity,
                barangay: bName,
                note: noteText,
                lat: Number(this.gpsCoords.lat || 7.9073),
                lng: Number(this.gpsCoords.lng || 125.0920)
            };

            try {
                const res = await fetch('/api/hazards', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify(payload)
                });
                const data = await res.json().catch(() => ({}));

                if (!res.ok) {
                    this.showToast(data.message || 'Could not send hazard alert. Please try again.');
                    return;
                }

                const h = data.hazard || {};
                const entry = {
                    id: h.code || clientCode,
                    unit: h.unit_name || payload.unit_name,
                    driver: h.driver_name || payload.driver_name,
                    icon: h.icon || payload.icon,
                    type: h.type || payload.type,
                    severity: h.severity || payload.severity,
                    barangay: h.barangay || bName,
                    note: h.note || noteText,
                    coords: `${Number(h.lat || payload.lat).toFixed(4)}°N, ${Number(h.lng || payload.lng).toFixed(4)}°E`,
                    time: h.time || timeStr
                };

                // Avoid duplicate if 4s poll already synced it
                this.hazardLogs = [entry, ...this.hazardLogs.filter(x => x.id !== entry.id)];
                try {
                    localStorage.setItem('cleanTrack_driverHazards', JSON.stringify(this.hazardLogs));
                } catch (e) {}

                this.dispatchFeed.unshift({
                    id: Date.now(),
                    from: 'driver',
                    time: entry.time,
                    text: `HAZARD ALERT (${entry.type}) in Brgy. ${entry.barangay}${entry.note ? ' — ' + entry.note : ''}`
                });

                this.selectedHazard = null;
                this.hazardNote = '';
                this.showToast(`⚠️ Hazard alert sent to Brgy. ${entry.barangay} & CENRO Dispatch!`);
            } catch (e) {
                this.showToast('Network error sending hazard alert. Check your connection.');
            } finally {
                this.isSendingHazard = false;
            }
        },

        async resolveDriverHazard(log) {
            if (!log?.id) return;
            try {
                const res = await fetch('/api/hazards?code=' + encodeURIComponent(log.id), {
                    method: 'DELETE',
                    headers: { 'Accept': 'application/json' }
                });
                if (!res.ok) {
                    const err = await res.json().catch(() => ({}));
                    this.showToast(err.message || 'Could not resolve hazard alert.');
                    return;
                }
                this.hazardLogs = this.hazardLogs.filter(h => h.id !== log.id);
                try {
                    localStorage.setItem('cleanTrack_driverHazards', JSON.stringify(this.hazardLogs));
                } catch (e) {}

                const timeStr = new Date().toLocaleTimeString('en-US', {
                    timeZone: 'Asia/Manila',
                    hour: '2-digit',
                    minute: '2-digit',
                    hour12: true
                });
                this.dispatchFeed.unshift({
                    id: Date.now(),
                    from: 'driver',
                    time: timeStr,
                    text: `✅ RESOLVED: ${log.type} is now cleared — ${this.activeUnit.name} is resuming collection route.`
                });
                this.showToast(`✅ ${log.type} resolved — Resuming collection route!`);
            } catch (e) {
                this.showToast('Network error resolving hazard alert.');
            }
        },

        sendQuickDispatch(text) {
            const timeStr = new Date().toLocaleTimeString('en-US', {
                timeZone: 'Asia/Manila',
                hour: '2-digit',
                minute: '2-digit',
                hour12: true
            });
            this.dispatchFeed.unshift({
                id: 'local-' + Date.now(),
                from: 'driver',
                time: timeStr,
                text
            });
            fetch('/api/radio', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify({
                    truck_code: this.activeUnit.id,
                    truck_name: this.activeUnit.name,
                    message: text
                })
            }).catch(() => {});
            this.showToast('Radio message sent to CENRO Dispatch');
        },

        sendCustomRadio() {
            const text = (this.driverRadioInput || '').trim();
            if (!text) return;
            this.driverRadioInput = '';
            this.sendQuickDispatch(text);
        },

        get openReportsCount() {
            return this.filteredCitizenReports.filter(r => r.status !== 'Resolved').length;
        },

        get latestOpenReport() {
            return this.filteredCitizenReports.find(r => r.status !== 'Resolved') || null;
        },

        isReportForMyUnit(rep) {
            if (!rep) return false;
            const clean = (s) => (s || '').toLowerCase().replace(/^brgy\.?\s*/i, '').replace(/[^a-z0-9]/g, '');
            const myBrgy = clean(this.activeUnit.barangay_name);
            const mySlug = clean(this.activeUnit.barangay_slug);
            const repBrgy = clean(rep.barangay);
            if (repBrgy && (repBrgy === myBrgy || repBrgy === mySlug)) {
                return true;
            }
            if (rep.assignedTruck && this.activeUnit.name && rep.assignedTruck.trim().toLowerCase() === this.activeUnit.name.trim().toLowerCase()) {
                return true;
            }
            return false;
        },

        openDriverProfile() {
            this.openProfileModal = true;
            this.$nextTick(() => { if (window.lucide) lucide.createIcons(); });
        },

        playNotificationChime() {
            try {
                if (navigator.vibrate) navigator.vibrate([180, 90, 180]);
                const AudioCtx = window.AudioContext || window.webkitAudioContext;
                if (!AudioCtx) return;
                const ctx = new AudioCtx();
                const now = ctx.currentTime;
                [880, 1174.66].forEach((freq, i) => {
                    const osc = ctx.createOscillator();
                    const gain = ctx.createGain();
                    osc.type = 'sine';
                    osc.frequency.setValueAtTime(freq, now + i * 0.14);
                    gain.gain.setValueAtTime(0.14, now + i * 0.14);
                    gain.gain.exponentialRampToValueAtTime(0.001, now + i * 0.14 + 0.22);
                    osc.connect(gain);
                    gain.connect(ctx.destination);
                    osc.start(now + i * 0.14);
                    osc.stop(now + i * 0.14 + 0.24);
                });
            } catch (e) {}
        },

        get filteredCitizenReports() {
            return this.citizenReports.filter(r => this.isReportForMyUnit(r));
        },

        resolveBarangayCoords(barangayName) {
            const key = (barangayName || 'poblacion').trim().toLowerCase();
            if (this.barangayCoords[key]) {
                return this.barangayCoords[key];
            }
            // Partial match fallback
            const matchKey = Object.keys(this.barangayCoords).find(k => key.includes(k) || k.includes(key));
            return matchKey ? this.barangayCoords[matchKey] : [7.9073, 125.0920];
        },

        addDispatchedStopToRoute(job) {
            const stopId = 'dispatch-' + job.id;
            let existing = this.activeStops.find(s => s.id === stopId);
            if (!existing) {
                const [lat, lng] = this.resolveBarangayCoords(job.barangay);
                // Slight offset so pin doesn't overlap exact MRF pin if same barangay
                const newStop = {
                    id: stopId,
                    ticket_code: job.ticket_code || null,
                    barangay: job.barangay || 'Poblacion',
                    checkpoint: job.checkpoint || 'Dispatched Cleanup Site',
                    lat: Number((lat + 0.0009).toFixed(5)),
                    lng: Number((lng + 0.0009).toFixed(5)),
                    est_tons: Number(job.est_tons || 0.8),
                    eta: 'PRIORITY',
                    done: job.done || false,
                    done_at: job.done ? 'Cleared' : null,
                    is_dispatch: true,
                    is_landfill: false
                };

                // Insert right before the first uncompleted stop (so it becomes Next Priority Waypoint)
                const insertIdx = this.activeStops.findIndex(s => !s.done);
                if (insertIdx >= 0) {
                    this.activeStops.splice(insertIdx, 0, newStop);
                } else {
                    const slfIdx = this.activeStops.findIndex(s => s.is_landfill);
                    if (slfIdx >= 0) {
                        this.activeStops.splice(slfIdx, 0, newStop);
                    } else {
                        this.activeStops.unshift(newStop);
                    }
                }
                existing = newStop;
            } else if (job.done && !existing.done) {
                existing.done = true;
                existing.done_at = new Date().toLocaleTimeString('en-US', { timeZone: 'Asia/Manila', hour: '2-digit', minute: '2-digit', hour12: true });
            }

            if (_dm.map) {
                this.renderMapObjects();
            }
            return existing;
        },

        focusStopOnMap(stop) {
            if (!stop) return;
            this.focusedStopId = stop.id;
            this.activeTab = 'map';
            this.$nextTick(() => {
                if (!_dm.map) {
                    this.initDriverMap();
                } else {
                    setTimeout(() => {
                        _dm.map.invalidateSize();
                        this.renderMapObjects();
                    }, 150);
                }
                if (window.lucide) lucide.createIcons();
            });
        },

        acceptAndRouteReport(rep, openMap = false) {
            if (!this.isBroadcasting) {
                this.requireGoLive('Accept & Route Report ' + rep.code, () => this.acceptAndRouteReport(rep, openMap));
                return;
            }
            if (rep.status === 'Pending') {
                this.updateCitizenReportStatus(rep, 'Dispatched', false);
            }
            const stop = this.addDispatchedStopToRoute({
                id: rep.code,
                ticket_code: rep.code,
                barangay: rep.barangay,
                checkpoint: `${rep.type} — ${rep.address || ('Brgy. ' + rep.barangay)}`,
                est_tons: 0.8,
                done: rep.status === 'Resolved'
            });

            if (openMap) {
                this.focusStopOnMap(stop);
            } else {
                this.switchTab('route');
                this.showToast(`Added ${rep.code} to Route! Tap Live Map or Navigate.`);
            }
        },

        addHaulOrderToRoute(req, openMap = false) {
            const stop = this.addDispatchedStopToRoute({
                id: req.id,
                ticket_code: req.id,
                barangay: req.barangay || 'Poblacion',
                checkpoint: `${req.wasteType} (${req.location || 'Barangay MRF'})`,
                est_tons: Number(req.estTons || 2.0),
                done: false
            });

            if (openMap) {
                this.focusStopOnMap(stop);
            } else {
                this.switchTab('route');
                this.showToast(`Added Brgy. ${req.barangay || 'Poblacion'} order to Route!`);
            }
        },

        syncDispatchedJobsIntoRoute() {
            // Auto-inject any citizen report already Dispatched by CENRO Admin to this active Compactor Unit
            this.citizenReports.forEach(rep => {
                if (rep.status === 'Dispatched' && rep.assignedTruck && this.activeUnit.name &&
                    rep.assignedTruck.toLowerCase() === this.activeUnit.name.toLowerCase()) {
                    this.addDispatchedStopToRoute({
                        id: rep.code,
                        ticket_code: rep.code,
                        barangay: rep.barangay,
                        checkpoint: `${rep.type} — ${rep.address || ('Brgy. ' + rep.barangay)}`,
                        est_tons: 0.8,
                        done: false
                    });
                } else if (rep.status === 'Resolved') {
                    const beforeLen = this.activeStops.length;
                    this.activeStops = this.activeStops.filter(s => s.id !== 'dispatch-' + rep.code);
                    if (this.activeStops.length !== beforeLen && _dm.map) {
                        this.renderMapObjects();
                    }
                }
            });

            // Auto-inject Barangay/CENRO hauling orders once CENRO Admin dispatches them to this unit
            this.barangayHaulRequests.forEach(req => {
                if (req.status === 'Dispatched' && req.assignedUnit && this.activeUnit.name &&
                    req.assignedUnit.toLowerCase() === this.activeUnit.name.toLowerCase()) {
                    this.addDispatchedStopToRoute({
                        id: req.id,
                        ticket_code: req.id,
                        barangay: req.barangay || 'Poblacion',
                        checkpoint: `${req.wasteType} (${req.location || 'Barangay MRF'})`,
                        est_tons: Number(req.estTons || 2.0),
                        done: false
                    });
                } else if (req.status === 'Completed') {
                    const existing = this.activeStops.find(s => s.id === 'dispatch-' + req.id);
                    if (existing && !existing.done) {
                        existing.done = true;
                        existing.done_at = existing.done_at || 'Hauled';
                    }
                }
            });
        },

        updateCitizenReportStatus(rep, newStatus, silent = false) {
            if (!silent && !this.isBroadcasting) {
                this.requireGoLive('Update Report ' + rep.code + ' to ' + newStatus, () => this.updateCitizenReportStatus(rep, newStatus, silent));
                return;
            }
            rep.status = newStatus;
            rep.assignedTruck = this.activeUnit.name;

            try {
                const stored = JSON.parse(localStorage.getItem('valencia_citizen_tickets') || '[]');
                const found = stored.find(c => (c.code || c.id) === rep.code);
                if (found) {
                    found.status = newStatus;
                    found.assignedTruck = this.activeUnit.name;
                    found.action = newStatus === 'Resolved'
                        ? `Cleared by ${this.activeUnit.name} (${this.activeUnit.driver})`
                        : `${this.activeUnit.name} (${this.activeUnit.driver}) en route to incident site`;
                    localStorage.setItem('valencia_citizen_tickets', JSON.stringify(stored));
                }
            } catch (e) {}

            // Persist accept/resolve update directly to Laravel DB
            fetch('/api/complaints/' + encodeURIComponent(rep.code), {
                method: 'PATCH',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify({
                    status: newStatus,
                    assigned_truck: this.activeUnit.name,
                    action_note: newStatus === 'Resolved'
                        ? `Cleared by ${this.activeUnit.name} (${this.activeUnit.driver})`
                        : `${this.activeUnit.name} (${this.activeUnit.driver}) en route to incident site`
                })
            }).catch(() => {});

            // Sync linked route stop state & advance truck position to the cleared incident site
            const linkedStop = this.activeStops.find(s => s.id === 'dispatch-' + rep.code);
            if (newStatus === 'Resolved') {
                if (linkedStop) {
                    this.moveTruckToLocation(linkedStop.lat, linkedStop.lng, 'Brgy. ' + linkedStop.barangay);
                    this.activeStops = this.activeStops.filter(s => s.id !== 'dispatch-' + rep.code);
                } else {
                    const [rLat, rLng] = this.resolveBarangayCoords(rep.barangay);
                    this.moveTruckToLocation(rLat, rLng, 'Brgy. ' + rep.barangay);
                }
                if (_dm.map) this.renderMapObjects();
            }

            if (!silent) {
                const timeStr = new Date().toLocaleTimeString('en-US', {
                    timeZone: 'Asia/Manila',
                    hour: '2-digit',
                    minute: '2-digit',
                    hour12: true
                });
                this.dispatchFeed.unshift({
                    id: Date.now(),
                    from: 'driver',
                    time: timeStr,
                    text: newStatus === 'Resolved'
                        ? `Cleared citizen report ${rep.code} in Brgy. ${rep.barangay}.`
                        : `Accepted report ${rep.code} in Brgy. ${rep.barangay} — Added to Route.`
                });
                this.showToast(newStatus === 'Resolved' ? `Report ${rep.code} marked cleared!` : `Accepted ${rep.code} — Added to Route!`);
            }
        },

        syncExternalStorage(notifyNew = false) {
            // Pull live cross-device updates from Laravel DB API first
            fetch('/api/state', { headers: { 'Accept': 'application/json' } })
                .then(r => r.ok ? r.json() : null)
                .then(data => {
                    if (!data) return;

                    if (Array.isArray(data.driver_shifts)) {
                        const myCode = (this.activeUnit.id || '').toLowerCase();
                        const mySlug = (this.activeUnit.barangay_slug || '').toLowerCase();
                        this.driverShifts = data.driver_shifts.filter(s =>
                            (s.truck_code || '').toLowerCase() === myCode ||
                            (s.barangay_slug || '').toLowerCase() === mySlug
                        );
                        const todayMatch = this.driverShifts.find(s => s.shift_date === this.todayDate);
                        if (todayMatch) {
                            this.todayShift = todayMatch;
                        }
                    }

                    if (Array.isArray(data.hazards)) {
                        this.hazardLogs = data.hazards.map(h => ({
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
                    }

                    if (Array.isArray(data.haul_requests)) {
                        this.barangayHaulRequests = data.haul_requests.map(r => ({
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
                    }

                    if (Array.isArray(data.radio_messages)) {
                        const myCode = (this.activeUnit.id || '').toLowerCase();
                        const myName = (this.activeUnit.name || '').toLowerCase();
                        const unitMsgs = data.radio_messages.filter(m =>
                            (m.truck_code || '').toLowerCase() === myCode ||
                            (m.truck_name || '').toLowerCase() === myName
                        );
                        if (unitMsgs.length > 0) {
                            const newest = unitMsgs[0];
                            if (notifyNew && this.lastRadioId && newest.id > this.lastRadioId && newest.sender_role !== 'driver') {
                                this.showToast(`📻 ${newest.sender}: ${newest.text}`);
                            }
                            this.lastRadioId = newest.id;
                            this.dispatchFeed = unitMsgs.map(m => ({
                                id: m.id,
                                from: m.sender_role === 'driver' ? 'driver' : 'base',
                                time: (m.sender_role === 'barangay_lgu' ? (m.sender + ' • ') : '') + (m.time || 'Just now'),
                                text: m.text
                            }));
                        }
                    }

                    if (Array.isArray(data.complaints)) {
                        const normalized = data.complaints.map(t => ({
                            code: t.code,
                            reporter: t.reporter_name || 'Citizen Reporter',
                            phone: t.phone || '',
                            barangay: t.barangay || '',
                            address: t.address || t.purok || ('Brgy. ' + (t.barangay || '')),
                            type: t.type || 'Uncollected Waste',
                            notes: t.details || '',
                            photo: t.photo_url || null,
                            assignedTruck: t.assigned_truck || null,
                            timestamp: t.time || 'Just now',
                            status: (t.status === 'Received (Under Review)' || !t.status) ? 'Pending' : t.status
                        })).filter(r => this.isReportForMyUnit(r));

                        if (notifyNew && this.hasInitialSynced) {
                            const brandNew = normalized.filter(r =>
                                !this.lastKnownReportIds.includes(r.code) &&
                                (r.status || '').toLowerCase() !== 'resolved'
                            );
                            if (brandNew.length > 0) {
                                const newest = brandNew[0];
                                this.incomingReportAlert = newest;
                                this.playNotificationChime();
                                this.showToast(`🚨 New Resident Report: ${newest.type} (${newest.code})`);
                                this.dispatchFeed.unshift({
                                    id: Date.now(),
                                    from: 'base',
                                    time: new Date().toLocaleTimeString('en-US', { timeZone: 'Asia/Manila', hour: '2-digit', minute: '2-digit', hour12: true }),
                                    text: `New citizen report ${newest.code} in Brgy. ${newest.barangay}: ${newest.type}.`
                                });
                                this.$nextTick(() => { if (window.lucide) lucide.createIcons(); });
                            }
                        }

                        this.lastKnownReportIds = normalized.map(r => r.code);
                        this.citizenReports = normalized;
                        this.hasInitialSynced = true;
                        this.syncDispatchedJobsIntoRoute();
                    }
                })
                .catch(() => {
                    // Fallback to localStorage if offline
                    try {
                        const hazards = JSON.parse(localStorage.getItem('cleanTrack_driverHazards') || '[]');
                        if (Array.isArray(hazards)) this.hazardLogs = hazards;

                        const reqs = JSON.parse(localStorage.getItem('cleanTrack_dispatchRequests') || '[]');
                        if (Array.isArray(reqs)) this.barangayHaulRequests = reqs;

                        const rawTickets = JSON.parse(localStorage.getItem('valencia_citizen_tickets') || '[]');
                        if (Array.isArray(rawTickets)) {
                            const normalized = rawTickets.map(t => ({
                                code: t.code || t.id,
                                reporter: t.reporter || t.name || 'Citizen Reporter',
                                phone: t.phone || '',
                                barangay: t.barangay || '',
                                address: t.address || ('Brgy. ' + (t.barangay || '')),
                                type: t.type || t.title || 'Uncollected Waste',
                                notes: t.notes || t.details || '',
                                photo: t.photo || t.photoPreview || null,
                                assignedTruck: t.assignedTruck || null,
                                timestamp: t.timestamp || t.date || 'Just now',
                                status: (t.status === 'Received (Under Review)' || !t.status) ? 'Pending' : t.status
                            })).filter(r => this.isReportForMyUnit(r));
                            this.lastKnownReportIds = normalized.map(r => r.code);
                            this.citizenReports = normalized;
                            this.hasInitialSynced = true;
                        }
                        this.syncDispatchedJobsIntoRoute();
                    } catch (e) {}
                });
        },

        // ====================================================
        // UI HELPERS
        // ====================================================
        toggleDarkMode() {
            this.darkMode = !this.darkMode;
            this.$nextTick(() => { if (window.lucide) lucide.createIcons(); });
        },

        toggleWideMode() {
            this.wideMode = !this.wideMode;
            try { localStorage.setItem('cleanTrack_driverDesktopMode', this.wideMode ? '1' : '0'); } catch (e) {}
            setTimeout(() => {
                if (_dm.map) {
                    _dm.map.invalidateSize();
                    this.fitRouteBounds();
                }
                if (window.lucide) lucide.createIcons();
            }, 320);
        },

        showToast(msg) {
            this.toastMessage = msg;
            if (this.toastTimer) clearTimeout(this.toastTimer);
            this.toastTimer = setTimeout(() => {
                this.toastMessage = '';
            }, 2600);
        }
    };
}
</script>
</body>
</html>
