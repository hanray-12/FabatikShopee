@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex items-start justify-between gap-4">
        <div>
            <div class="flex items-center gap-3">
                <div class="text-2xl">🛒</div>
                <div>
                    <h1 class="text-3xl font-black tracking-tight">Keranjang</h1>
                    <p class="text-sm text-gray-500">Atur qty tanpa reload, sat-set 😄</p>
                </div>
            </div>
        </div>

        <form action="{{ route('cart.clear') }}" method="POST">
            @csrf
            <button type="submit" class="px-5 py-3 rounded-2xl bg-gray-100 hover:bg-gray-200 transition font-bold">
                Kosongkan
            </button>
        </form>
    </div>

    <div class="mt-6 grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- LEFT --}}
        <div class="lg:col-span-2">
            <div class="bg-white rounded-3xl border shadow-sm overflow-hidden">
                <div class="p-6 flex items-center justify-between">
                    <div>
                        <div class="font-black text-lg">Item</div>
                        <div class="text-sm text-gray-500">
                            {{ $summary['count'] ?? 0 }} item
                        </div>
                    </div>
                    <div class="text-sm text-gray-500">
                        Subtotal:
                        <span class="font-black text-green-600">
                            Rp <span id="cartSubtotalText">{{ number_format($summary['subtotal'] ?? 0,0,',','.') }}</span>
                        </span>
                    </div>
                </div>

                <div class="border-t"></div>

                @if(empty($cartItems))
                    <div class="p-10 text-center text-gray-500 space-y-4">
                        <div>Keranjang kamu kosong.</div>

                        <a href="{{ route('home') }}"
                           class="inline-flex items-center justify-center px-6 py-3 rounded-2xl bg-gray-900 text-white font-bold hover:bg-gray-800 transition">
                            Belanja lagi
                        </a>
                    </div>
                @else
                    <div class="divide-y">
                        @foreach($cartItems as $id => $item)
                            @php
                                $itemSubtotal = ((int)$item['price']) * ((int)$item['quantity']);
                            @endphp

                            <div class="p-6 flex items-center justify-between gap-6">
                                <div class="flex items-center gap-4 min-w-0">
                                    <div class="w-16 h-16 rounded-2xl bg-gray-100 overflow-hidden shrink-0">
                                        @if(!empty($item['image']))
                                            <img src="{{ asset('storage/'.$item['image']) }}" class="w-full h-full object-cover" alt="">
                                        @else
                                            <div class="w-full h-full grid place-items-center text-gray-400">IMG</div>
                                        @endif
                                    </div>

                                    <div class="min-w-0">
                                        <div class="font-black truncate">{{ $item['name'] }}</div>
                                        <div class="text-sm text-gray-500">
                                            Rp {{ number_format($item['price'],0,',','.') }}
                                            @if(isset($item['stock']))
                                                • stok {{ $item['stock'] }}
                                            @endif
                                        </div>

                                        <!-- qty controls -->
                                        <div class="mt-3 flex items-center gap-2">
                                            <button
                                                type="button"
                                                class="cart-dec w-9 h-9 rounded-xl border hover:bg-gray-50 transition font-black"
                                                data-product="{{ $id }}"
                                                aria-label="Kurangi"
                                            >−</button>

                                            <input
                                                class="cart-qty w-14 h-9 rounded-xl border text-center font-bold bg-white"
                                                data-product="{{ $id }}"
                                                value="{{ $item['quantity'] }}"
                                                inputmode="numeric"
                                                pattern="[0-9]*"
                                            />

                                            <button
                                                type="button"
                                                class="cart-inc w-9 h-9 rounded-xl border hover:bg-gray-50 transition font-black"
                                                data-product="{{ $id }}"
                                                aria-label="Tambah"
                                            >+</button>

                                            <span class="text-xs text-gray-500 ml-2 cart-loading hidden" data-loading="{{ $id }}">⏳</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="text-right">
                                    <div class="text-xs text-gray-500">Subtotal</div>
                                    <div class="font-black text-green-600">
                                        Rp <span class="itemSubtotalText" data-subtotal="{{ $id }}">{{ number_format($itemSubtotal,0,',','.') }}</span>
                                    </div>

                                    <form action="{{ route('cart.remove', $id) }}" method="POST" class="mt-3">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-700 text-sm">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        {{-- RIGHT --}}
        <div class="lg:col-span-1">
            <div class="bg-white rounded-3xl border shadow-sm p-6 sticky top-24">
                <div class="font-black text-xl">Ringkasan</div>

                <div class="mt-4 space-y-3 text-sm">
                    <div class="flex items-center justify-between">
                        <div class="text-gray-500">Total item</div>
                        <div class="font-bold" id="cartCountText">{{ $summary['count'] ?? 0 }}</div>
                    </div>

                    <div class="flex items-center justify-between">
                        <div class="text-gray-500">Subtotal</div>
                        <div class="font-black text-green-600">
                            Rp <span id="cartSubtotalText2">{{ number_format($summary['subtotal'] ?? 0,0,',','.') }}</span>
                        </div>
                    </div>

                    <div class="pt-3 border-t flex items-center justify-between">
                        <div class="font-black">Total</div>
                        <div class="font-black text-green-600">
                            Rp <span id="cartTotalText">{{ number_format($summary['total'] ?? 0,0,',','.') }}</span>
                        </div>
                    </div>
                </div>

                <a
                    href="{{ route('checkout.index') }}"
                    class="mt-5 w-full inline-flex items-center justify-center gap-2 px-5 py-4 rounded-2xl bg-gray-900 text-white font-black hover:opacity-90 transition"
                >
                    Checkout →
                </a>

                <p class="mt-3 text-xs text-gray-500">
                    * Total di atas belum termasuk ongkir (cek di checkout).
                </p>
            </div>
        </div>
    </div>
</div>

{{-- AJAX QTY SCRIPT --}}
<script>
(function () {
    const tokenMeta = document.querySelector('meta[name="csrf-token"]');
    const csrf = tokenMeta ? tokenMeta.getAttribute('content') : null;

    function formatIDR(num) {
        try {
            return new Intl.NumberFormat('id-ID').format(num);
        } catch (e) {
            return String(num);
        }
    }

    async function patchQty(productId, qty) {
        const url = "{{ url('/') }}/cart/" + productId + "/qty";

        const loadingEl = document.querySelector(`[data-loading="${productId}"]`);
        if (loadingEl) loadingEl.classList.remove('hidden');

        try {
            const res = await fetch(url, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    ...(csrf ? { 'X-CSRF-TOKEN': csrf } : {})
                },
                body: JSON.stringify({ qty })
            });

            if (!res.ok) {
                window.location.reload();
                return;
            }

            const data = await res.json();
            if (!data || !data.ok) {
                window.location.reload();
                return;
            }

            const qtyInput = document.querySelector(`.cart-qty[data-product="${productId}"]`);
            if (qtyInput) qtyInput.value = data.qty;

            const itemWrap = qtyInput ? qtyInput.closest('.p-6') : null;
            if (itemWrap) {
                const priceText = itemWrap.querySelector('.text-sm.text-gray-500')?.innerText || '';
                const m = priceText.match(/Rp\s([\d\.\,]+)/);
                let price = 0;
                if (m && m[1]) {
                    price = parseInt(m[1].replace(/\./g,'').replace(/,/g,'')) || 0;
                }
                const itemSubtotal = price * (data.qty || 0);
                const subEl = document.querySelector(`.itemSubtotalText[data-subtotal="${productId}"]`);
                if (subEl) subEl.textContent = formatIDR(itemSubtotal);
            }

            if (data.summary) {
                const count = data.summary.count ?? 0;
                const subtotal = data.summary.subtotal ?? 0;
                const total = data.summary.total ?? subtotal;

                const c1 = document.getElementById('cartCountText');
                if (c1) c1.textContent = count;

                const s1 = document.getElementById('cartSubtotalText');
                const s2 = document.getElementById('cartSubtotalText2');
                const t1 = document.getElementById('cartTotalText');

                if (s1) s1.textContent = formatIDR(subtotal);
                if (s2) s2.textContent = formatIDR(subtotal);
                if (t1) t1.textContent = formatIDR(total);
            }
        } catch (e) {
            window.location.reload();
        } finally {
            if (loadingEl) loadingEl.classList.add('hidden');
        }
    }

    document.addEventListener('click', function (e) {
        const dec = e.target.closest('.cart-dec');
        const inc = e.target.closest('.cart-inc');

        if (!dec && !inc) return;

        const btn = dec || inc;
        const productId = btn.getAttribute('data-product');
        if (!productId) return;

        const qtyInput = document.querySelector(`.cart-qty[data-product="${productId}"]`);
        let qty = qtyInput ? parseInt(qtyInput.value || '1') : 1;
        if (isNaN(qty) || qty < 1) qty = 1;

        if (dec) qty = Math.max(1, qty - 1);
        if (inc) qty = qty + 1;

        patchQty(productId, qty);
    });

    document.addEventListener('change', function (e) {
        const input = e.target.closest('.cart-qty');
        if (!input) return;

        const productId = input.getAttribute('data-product');
        let qty = parseInt(input.value || '1');
        if (isNaN(qty) || qty < 1) qty = 1;

        patchQty(productId, qty);
    });
})();
</script>
@endsection
