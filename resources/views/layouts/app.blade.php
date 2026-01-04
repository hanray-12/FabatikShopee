<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>FabatikShopee</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased text-gray-900">

    <!-- TOAST CONTAINER -->
    <div id="toast-container" class="fixed top-4 right-4 z-[9999] space-y-3"></div>
    <div id="toast-flash"
         class="hidden"
         data-success="{{ session('success') ? e(session('success')) : '' }}"
         data-error="{{ session('error') ? e(session('error')) : '' }}">
    </div>

@php
    $cartCount = 0;

    if (Auth::check()) {
        $cart = \App\Models\Cart::where('user_id', Auth::id())->first();
        if ($cart) {
            $cartCount = $cart->items()->sum('quantity');
        }
    }

    $isHome = request()->routeIs('home');
@endphp

<div class="min-h-screen relative overflow-hidden">

    {{-- ✅ Background gradasi + blob + watermark (AKTIF CUMA DI HOME) --}}
    @if($isHome)
        <div class="absolute inset-0 bg-gradient-to-br from-gray-50 via-white to-gray-100"></div>

        <div class="absolute -top-24 -left-24 w-[420px] h-[420px] bg-red-200/40 blur-3xl rounded-full"></div>
        <div class="absolute -bottom-28 -right-28 w-[520px] h-[520px] bg-gray-900/10 blur-3xl rounded-full"></div>

        <img
            src="{{ asset('images/Logo-Fabatik.jpeg') }}"
            alt="Watermark"
            class="pointer-events-none select-none absolute -right-24 -bottom-24 w-[520px] md:w-[760px]
                   opacity-[0.12] rotate-[-10deg]"
        />
    @else
        {{-- halaman selain home tetap background netral --}}
        <div class="absolute inset-0 bg-white"></div>
    @endif

    <!-- CONTENT WRAPPER -->
    <div class="relative z-10">

        <!-- NAV -->
        <nav class="sticky top-0 z-40 bg-white/80 backdrop-blur border-b">
            <div class="max-w-7xl mx-auto px-4 py-3">
                <div class="flex items-center gap-3">
                    <!-- Brand -->
                    <a href="{{ route('home') }}" class="flex items-center gap-3 shrink-0">
                        <img src="{{ asset('images/Logo-Fabatik.jpeg') }}" class="h-10 w-10 rounded-full object-cover border" alt="Fabatik">
                        <div class="leading-tight">
                            <div class="font-black tracking-tight text-lg">
                                <span class="text-red-600">Fabatik</span><span>Shopee</span>
                            </div>
                            <div class="text-xs text-gray-500">By-Rayhan.</div>
                        </div>
                    </a>

                    <!-- Search (Desktop) -->
                    <div class="hidden md:flex flex-1 justify-center">
                        <form method="GET" action="{{ route('home') }}" class="w-full max-w-xl">
                            <div class="relative">
                                <input
                                    type="text"
                                    name="search"
                                    value="{{ request('search') }}"
                                    placeholder="Cari produk..."
                                    class="ui-input !rounded-full !pr-12"
                                />
                                <button
                                    type="submit"
                                    class="absolute right-1 top-1/2 -translate-y-1/2 rounded-full bg-red-600 text-white px-3 py-2 shadow-sm hover:bg-red-700 transition"
                                    aria-label="Search"
                                >
                                    🔍
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Right -->
                    <div class="flex items-center gap-3 ml-auto">
                        <!-- Cart -->
                        <a href="{{ route('cart.index') }}" class="relative inline-flex items-center justify-center w-10 h-10 rounded-full bg-gray-100 hover:bg-gray-200 transition">
                            🛒
                            @if($cartCount > 0)
                                <span id="cart-count" class="absolute -top-1 -right-1 bg-red-600 text-white text-xs font-bold rounded-full min-w-[20px] h-5 px-1 flex items-center justify-center">
                                    {{ $cartCount }}
                                </span>
                            @endif
                        </a>

                        <!-- Auth -->
                        @auth
                            <details data-autoclose="true" class="relative">
                                <summary class="list-none cursor-pointer select-none">
                                    <div class="flex items-center gap-2">
                                        <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-gray-900 text-white font-semibold shadow-sm hover:bg-gray-800 transition">
                                            <span class="text-sm">⚙️</span>
                                            <span>{{ Auth::user()->isAdmin() ? 'Admin' : 'Akun' }}</span>
                                        </span>

                                        <span class="text-sm font-bold text-gray-700">{{ Auth::user()->name }}</span>
                                        <span class="text-gray-500 text-sm">▼</span>
                                    </div>
                                </summary>

                                <div data-dropdown="true" class="absolute right-0 mt-3 w-56 bg-white border shadow-lg rounded-2xl overflow-hidden">
                                    <div class="p-3 text-sm text-gray-600 border-b">
                                        Login sebagai <span class="font-bold">{{ Auth::user()->email }}</span>
                                    </div>

                                    @if(Auth::user()->isAdmin())
                                        <a href="{{ route('admin.dashboard') }}" class="block px-4 py-3 hover:bg-gray-50 transition font-semibold">
                                            Dashboard Admin
                                        </a>
                                    @endif

                                    <a href="{{ route('orders.index') }}" class="block px-4 py-3 hover:bg-gray-50 transition font-semibold">
                                        Order Saya
                                    </a>

                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="w-full text-left px-4 py-3 hover:bg-gray-50 transition font-semibold text-red-600">
                                            Logout
                                        </button>
                                    </form>
                                </div>
                            </details>
                        @else
                            <div class="flex items-center gap-2">
                                <a href="{{ route('login') }}" class="px-4 py-2 rounded-full bg-gray-900 text-white font-semibold hover:bg-gray-800 transition">
                                    Login
                                </a>

                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="px-4 py-2 rounded-full bg-gray-100 text-gray-900 font-semibold hover:bg-gray-200 transition">
                                        Register
                                    </a>
                                @endif
                            </div>
                        @endauth
                    </div>
                </div>

                <!-- Search (Mobile) -->
                <div class="md:hidden mt-3">
                    <form method="GET" action="{{ route('home') }}">
                        <div class="relative">
                            <input
                                type="text"
                                name="search"
                                value="{{ request('search') }}"
                                placeholder="Cari produk..."
                                class="ui-input !rounded-full !pr-12"
                            />
                            <button
                                type="submit"
                                class="absolute right-1 top-1/2 -translate-y-1/2 rounded-full bg-red-600 text-white px-3 py-2 shadow-sm hover:bg-red-700 transition"
                                aria-label="Search"
                            >
                                🔍
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </nav>

        <!-- Page -->
        <main class="max-w-7xl mx-auto px-4 py-6">
            @yield('content')
        </main>

        <!-- Back to Top -->
        <button id="backToTop" class="backtop" aria-label="Back to top">
            ↑
        </button>

        <footer class="mt-20 border-t bg-white/80 backdrop-blur">
            <div class="max-w-7xl mx-auto px-6 py-10 grid md:grid-cols-3 gap-8">

                <div>
                    <div class="flex items-center gap-2">
                        <img src="{{ asset('images/Logo-Fabatik.jpeg') }}" class="h-10 w-10 rounded-full object-cover border" alt="Fabatik">
                        <div class="font-black text-lg">
                            <span class="text-red-600">Fabatik</span><span>Shopee</span>
                        </div>
                    </div>
                    <p class="mt-3 text-sm text-gray-600">
                        Ecommerce batik sederhana dengan fitur cart, checkout, dan admin dashboard.
                    </p>
                </div>

                <div class="text-sm text-gray-600 space-y-2">
                    <div class="font-bold text-gray-900">Menu</div>
                    <a href="{{ route('home') }}" class="block hover:text-gray-900">Katalog</a>
                    <a href="{{ route('cart.index') }}" class="block hover:text-gray-900">Keranjang</a>
                    @auth
                        <a href="{{ route('orders.index') }}" class="block hover:text-gray-900">Order Saya</a>
                    @endauth
                </div>

                <div class="text-sm text-gray-600">
                    <div class="font-bold text-gray-900">Info</div>
                    <p class="mt-2">
                        © {{ date('Y') }} FabatikShopee. All rights reserved.
                    </p>
                </div>

            </div>
        </footer>

        <script>
            (function () {
                const container = document.getElementById("toast-container");
                if (!container) return;

                function toastClasses(type) {
                    const base = "max-w-sm w-[320px] ui-card px-4 py-3 shadow-lg border flex items-start gap-3";
                    if (type === "success") return base + " border-green-200 bg-green-50 text-green-800";
                    if (type === "error") return base + " border-red-200 bg-red-50 text-red-800";
                    return base + " border-gray-200 bg-white text-gray-800";
                }

                function icon(type) {
                    if (type === "success") return "✅";
                    if (type === "error") return "⚠️";
                    return "🔔";
                }

                window.showToast = function (type, message) {
                    if (!message) return;

                    const el = document.createElement("div");
                    el.className = toastClasses(type);
                    el.setAttribute("role", "status");
                    el.innerHTML = `
                        <div class="text-lg leading-none mt-0.5">${icon(type)}</div>
                        <div class="flex-1 text-sm font-semibold leading-snug">${message}</div>
                        <button class="ml-2 text-gray-500 hover:text-gray-800 text-sm font-black" aria-label="Close">✕</button>
                    `;

                    const closeBtn = el.querySelector("button");
                    closeBtn.addEventListener("click", () => el.remove());

                    container.appendChild(el);

                    setTimeout(() => {
                        if (el && el.parentNode) el.remove();
                    }, 3000);
                };

                const flash = document.getElementById("toast-flash");
                if (flash) {
                    const success = flash.getAttribute("data-success") || "";
                    const error = flash.getAttribute("data-error") || "";
                    if (success.trim()) window.showToast("success", success);
                    if (error.trim()) window.showToast("error", error);
                }
            })();
        </script>

    </div>
</div>

</body>
</html>
