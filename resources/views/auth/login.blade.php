<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In | Valencia CleanTrack</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 flex flex-col justify-center py-10 px-4 sm:px-6">

    @php
        $requestedPortal = $requestedPortal ?? request()->query('portal');
        $portalHeading = match($requestedPortal) {
            'admin' => 'CENRO Admin Sign In',
            'barangay' => 'Barangay LGU Portal Sign In',
            'driver' => 'Barangay Driver Console Sign In',
            default => 'Portal Access Sign In',
        };
    @endphp

    <div class="w-full max-w-md mx-auto">
        <!-- Brand Header -->
        <div class="text-center mb-6">
            <a href="{{ route('landing') }}" class="inline-flex items-center gap-2.5 group">
                <div class="w-11 h-11 rounded-2xl bg-emerald-600 text-white flex items-center justify-center shadow-md shadow-emerald-600/20 group-hover:scale-105 transition">
                    <i data-lucide="recycle" class="w-6 h-6"></i>
                </div>
                <div class="text-left">
                    <div class="text-xl font-extrabold tracking-tight text-slate-900 leading-none">
                        Valencia <span class="text-emerald-600">CleanTrack</span>
                    </div>
                    <div class="text-[11px] font-semibold text-slate-500 mt-0.5">CENRO Solid Waste Operations · Valencia City</div>
                </div>
            </a>
        </div>

        <!-- Login Card -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xl shadow-slate-200/50 p-6 sm:p-7">
            <div class="mb-5">
                <h1 class="text-lg font-bold text-slate-900">{{ $portalHeading }}</h1>
                <p class="text-xs text-slate-500 mt-1">Each Barangay LGU and Barangay Garbage Truck Driver signs into their own dedicated portal.</p>
            </div>

            @auth
                <div class="mb-4 p-3 rounded-xl bg-slate-100 border border-slate-200 text-slate-700 text-xs flex items-center justify-between gap-2">
                    <div class="truncate">
                        Signed in as <strong class="text-slate-900">{{ auth()->user()->name }}</strong>
                    </div>
                    @if (!empty($currentPortalUrl))
                        <a href="{{ $currentPortalUrl }}" class="font-semibold text-emerald-700 hover:underline shrink-0">My Portal &rarr;</a>
                    @endif
                </div>
            @endauth

            @if (session('status'))
                <div class="mb-4 p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-medium flex items-center gap-2">
                    <i data-lucide="check-circle-2" class="w-4 h-4 shrink-0 text-emerald-600"></i>
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            @if (session('info'))
                <div class="mb-4 p-3 rounded-xl bg-sky-50 border border-sky-200 text-sky-800 text-xs font-medium flex items-center gap-2">
                    <i data-lucide="info" class="w-4 h-4 shrink-0 text-sky-600"></i>
                    <span>{{ session('info') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="mb-4 p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-medium flex items-center gap-2">
                    <i data-lucide="alert-circle" class="w-4 h-4 shrink-0 text-rose-600"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-4 p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-medium">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.post') }}" id="loginForm" class="space-y-4">
                @csrf
                <div>
                    <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">Official Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                        placeholder="batangan@valencia.gov.ph"
                        class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-none transition">
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="password" class="block text-xs font-semibold text-slate-700">Password</label>
                        <button type="button" onclick="openForgotModal()" class="text-[11px] font-semibold text-emerald-600 hover:text-emerald-700 hover:underline">
                            Forgot Password?
                        </button>
                    </div>
                    <input type="password" id="password" name="password" required
                        placeholder="••••••••"
                        class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-none transition">
                </div>

                <div class="flex items-center justify-between text-xs">
                    <label class="inline-flex items-center gap-2 text-slate-600 cursor-pointer">
                        <input type="checkbox" name="remember" class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                        <span>Keep me signed in</span>
                    </label>
                    <a href="{{ route('landing') }}" class="font-semibold text-emerald-600 hover:text-emerald-700">Public Resident Portal &rarr;</a>
                </div>

                <button type="submit"
                    class="w-full py-2.5 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold shadow-sm shadow-emerald-600/20 transition flex items-center justify-center gap-2">
                    <i data-lucide="log-in" class="w-4 h-4"></i>
                    <span>Sign In to Portal</span>
                </button>
            </form>

            @if (config('app.show_demo_logins', true))
            <!-- Quick Demo Account Selector (All 31 Barangays + 31 Drivers + CENRO Admin) -->
            <div class="mt-6 pt-5 border-t border-slate-100 space-y-2.5">
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Quick Portal Access (Default Pass: password123)</p>

                <!-- 1. CENRO Admin -->
                <button type="button" onclick="fillAndSubmit('admin@valencia.gov.ph', 'password123')"
                    class="w-full px-3.5 py-2.5 rounded-xl border text-left transition flex items-center justify-between group {{ $requestedPortal === 'admin' ? 'border-emerald-500 bg-emerald-50/80 ring-2 ring-emerald-500/20' : 'border-slate-200 hover:border-emerald-300 hover:bg-emerald-50/60' }}">
                    <div class="flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                            <i data-lucide="shield-check" class="w-4 h-4"></i>
                        </span>
                        <div>
                            <div class="text-xs font-bold text-slate-800">CENRO Admin Command Center</div>
                            <div class="text-[11px] text-slate-500">admin@valencia.gov.ph · Monitors all 31 Barangays</div>
                        </div>
                    </div>
                    <i data-lucide="arrow-right" class="w-4 h-4 text-slate-400 group-hover:text-emerald-600 transition"></i>
                </button>

                <!-- 2. Any of the 31 Barangay LGU Portals -->
                <div class="p-3 rounded-xl border space-y-2 {{ $requestedPortal === 'barangay' ? 'border-sky-500 bg-sky-50/70 ring-2 ring-sky-500/20' : 'border-slate-200 bg-slate-50/50' }}">
                    <div class="flex items-center gap-2">
                        <span class="w-7 h-7 rounded-lg bg-sky-100 text-sky-700 flex items-center justify-center shrink-0">
                            <i data-lucide="building-2" class="w-3.5 h-3.5"></i>
                        </span>
                        <div>
                            <div class="text-xs font-bold text-slate-800">Barangay LGU Portal (31 Barangays)</div>
                            <div class="text-[10px] text-slate-500">Pick any Barangay to sign into its dedicated portal</div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 min-w-0">
                        <select id="demoBarangaySelect" class="flex-1 min-w-0 w-full truncate text-xs font-semibold rounded-lg border border-slate-200 bg-white px-2.5 py-2 text-slate-800 focus:outline-none focus:border-sky-500">
                            @foreach (($barangays ?? []) as $b)
                                <option value="{{ $b->slug }}@valencia.gov.ph">Brgy. {{ $b->name }} ({{ $b->slug }}@valencia.gov.ph)</option>
                            @endforeach
                        </select>
                        <button type="button" onclick="fillAndSubmit(document.getElementById('demoBarangaySelect').value, 'password123')"
                            class="px-3 py-2 rounded-lg bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold shrink-0 whitespace-nowrap transition">
                            Sign In
                        </button>
                    </div>
                </div>

                <!-- 3. Any of the 31 Barangay Garbage Truck Drivers -->
                <div class="p-3 rounded-xl border space-y-2 {{ $requestedPortal === 'driver' ? 'border-amber-500 bg-amber-50/70 ring-2 ring-amber-500/20' : 'border-slate-200 bg-slate-50/50' }}">
                    <div class="flex items-center gap-2">
                        <span class="w-7 h-7 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center shrink-0">
                            <i data-lucide="truck" class="w-3.5 h-3.5"></i>
                        </span>
                        <div>
                            <div class="text-xs font-bold text-slate-800">Barangay Truck Driver (31 Trucks)</div>
                            <div class="text-[10px] text-slate-500">Pick any Barangay truck to sign in as its driver</div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 min-w-0">
                        <select id="demoDriverSelect" class="flex-1 min-w-0 w-full truncate text-xs font-semibold rounded-lg border border-slate-200 bg-white px-2.5 py-2 text-slate-800 focus:outline-none focus:border-amber-500">
                            @foreach (($barangays ?? []) as $b)
                                <option value="driver.{{ $b->slug }}@valencia.gov.ph">Brgy. {{ $b->name }} — {{ $b->driver_name }}</option>
                            @endforeach
                        </select>
                        <button type="button" onclick="fillAndSubmit(document.getElementById('demoDriverSelect').value, 'password123')"
                            class="px-3 py-2 rounded-lg bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold shrink-0 whitespace-nowrap transition">
                            Sign In
                        </button>
                    </div>
                </div>
            </div>
            @endif
        </div>

        <p class="text-center text-[11px] text-slate-400 mt-5">
            City Environment and Natural Resources Office · Valencia City, Bukidnon
        </p>
    </div>

    <!-- FORGOT PASSWORD REQUEST MODAL (Sends live request to CENRO Admin) -->
    <div id="forgotModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-200 space-y-4">
            <div class="flex items-start justify-between gap-2 pb-3 border-b border-slate-100">
                <div class="flex items-center gap-2.5">
                    <span class="w-9 h-9 rounded-xl bg-amber-50 text-amber-700 border border-amber-200 flex items-center justify-center shrink-0">
                        <i data-lucide="key-round" class="w-4 h-4"></i>
                    </span>
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Forgot Password?</h3>
                        <p class="text-[11px] text-slate-500">Request a password reset directly from CENRO Admin.</p>
                    </div>
                </div>
                <button type="button" onclick="closeForgotModal()" class="text-slate-400 hover:text-slate-600 p-1 rounded-lg">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>

            <div id="forgotAlert" class="hidden p-3 rounded-xl text-xs font-medium"></div>

            <form id="forgotForm" onsubmit="submitForgotRequest(event)" class="space-y-3 text-xs">
                <div>
                    <label for="forgotEmail" class="block text-[11px] font-semibold text-slate-700 mb-1">Registered Official Email *</label>
                    <input type="email" id="forgotEmail" required placeholder="e.g. bagontaas@valencia.gov.ph or driver.bagontaas@valencia.gov.ph"
                        class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:border-emerald-500 outline-none">
                </div>
                <div>
                    <label for="forgotPhone" class="block text-[11px] font-semibold text-slate-700 mb-1">Mobile Number (for temporary password)</label>
                    <input type="text" id="forgotPhone" placeholder="e.g. 0917-xxx-xxxx (optional)"
                        class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:border-emerald-500 outline-none">
                </div>
                <div>
                    <label for="forgotReason" class="block text-[11px] font-semibold text-slate-700 mb-1">Note / Reason (optional)</label>
                    <input type="text" id="forgotReason" placeholder="e.g. Forgotten password after changing phone"
                        class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:border-emerald-500 outline-none">
                </div>

                <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-200/80 text-[11px] text-slate-500">
                    Your request appears immediately in the <strong class="text-slate-700">CENRO Admin Portal</strong>. For urgent access, call CENRO Hotline <strong class="font-mono text-slate-700">(088) 828-2124</strong>.
                </div>

                <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
                    <button type="button" onclick="closeForgotModal()" class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold transition">
                        Cancel
                    </button>
                    <button type="submit" id="forgotSubmitBtn" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold transition">
                        Send Reset Request
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        lucide.createIcons();
        function fillAndSubmit(email, pass) {
            if (!email) return;
            document.getElementById('email').value = email;
            document.getElementById('password').value = pass;
            document.getElementById('loginForm').submit();
        }

        function openForgotModal() {
            const modal = document.getElementById('forgotModal');
            const loginEmail = (document.getElementById('email').value || '').trim();
            if (loginEmail) document.getElementById('forgotEmail').value = loginEmail;
            const alertBox = document.getElementById('forgotAlert');
            alertBox.className = 'hidden p-3 rounded-xl text-xs font-medium';
            alertBox.textContent = '';
            modal.classList.remove('hidden');
            lucide.createIcons();
            setTimeout(() => document.getElementById('forgotEmail').focus(), 50);
        }

        function closeForgotModal() {
            document.getElementById('forgotModal').classList.add('hidden');
        }

        document.getElementById('forgotModal').addEventListener('click', function (e) {
            if (e.target === this) closeForgotModal();
        });

        async function submitForgotRequest(e) {
            e.preventDefault();
            const btn = document.getElementById('forgotSubmitBtn');
            const alertBox = document.getElementById('forgotAlert');
            const email = document.getElementById('forgotEmail').value.trim();
            const contact_phone = document.getElementById('forgotPhone').value.trim();
            const reason = document.getElementById('forgotReason').value.trim();

            btn.disabled = true;
            btn.textContent = 'Sending...';
            alertBox.className = 'hidden p-3 rounded-xl text-xs font-medium';

            try {
                const res = await fetch('/api/password-reset-requests', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify({ email, contact_phone, reason })
                });
                const data = await res.json();
                if (!res.ok) {
                    alertBox.className = 'p-3 rounded-xl text-xs font-medium bg-rose-50 border border-rose-200 text-rose-800';
                    alertBox.textContent = data.message || 'Unable to submit reset request.';
                } else {
                    alertBox.className = 'p-3 rounded-xl text-xs font-medium bg-emerald-50 border border-emerald-200 text-emerald-800';
                    alertBox.textContent = data.message || 'Password reset request sent to CENRO Admin!';
                    document.getElementById('forgotPhone').value = '';
                    document.getElementById('forgotReason').value = '';
                }
            } catch (err) {
                alertBox.className = 'p-3 rounded-xl text-xs font-medium bg-rose-50 border border-rose-200 text-rose-800';
                alertBox.textContent = 'Network error. Please check your connection and try again.';
            } finally {
                btn.disabled = false;
                btn.textContent = 'Send Reset Request';
            }
        }
    </script>
</body>
</html>
