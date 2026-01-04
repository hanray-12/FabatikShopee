@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex items-center gap-3">
        <div class="text-2xl">🧾</div>
        <div>
            <h1 class="text-3xl font-black tracking-tight">Checkout</h1>
            <p class="text-sm text-gray-500">Cek lagi sebelum pesanan dibuat.</p>
        </div>
    </div>

    <div class="mt-6 grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- LEFT --}}
        <div class="lg:col-span-2">
            <div class="bg-white rounded-3xl border shadow-sm overflow-hidden">
                <div class="p-6">
                    <div class="font-black text-lg">Item di Keranjang</div>
                    <div class="text-sm text-gray-500">{{ $summary['count'] ?? 0 }} item</div>
                </div>
                <div class="border-t"></div>

                @if(empty($cartItems))
                    <div class="p-10 text-center text-gray-500">
                        Keranjang kamu kosong.
                    </div>
                @else
                    <div class="divide-y">
                        @foreach($cartItems as $id => $item)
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
                                            {{ $item['quantity'] }} x Rp {{ number_format($item['price'],0,',','.') }}
                                        </div>
                                    </div>
                                </div>

                                <div class="font-black text-green-600">
                                    Rp {{ number_format(((int)$item['price']*(int)$item['quantity']),0,',','.') }}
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
                        <div class="font-bold">{{ $summary['count'] ?? 0 }}</div>
                    </div>

                    <div class="flex items-center justify-between">
                        <div class="text-gray-500">Subtotal</div>
                        <div class="font-black text-green-600">Rp {{ number_format($summary['subtotal'] ?? 0,0,',','.') }}</div>
                    </div>

                    <div class="flex items-center justify-between">
                        <div class="text-gray-500">Ongkir (dummy)</div>
                        <div class="font-bold">Rp {{ number_format($summary['shipping'] ?? 0,0,',','.') }}</div>
                    </div>

                    <div class="pt-3 border-t flex items-center justify-between">
                        <div class="font-black">Total akhir</div>
                        <div class="font-black text-green-600">Rp {{ number_format($summary['total'] ?? 0,0,',','.') }}</div>
                    </div>
                </div>

                <form action="{{ route('checkout.process') }}" method="POST" class="mt-5">
                    @csrf
                    <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-5 py-4 rounded-2xl bg-gray-900 text-white font-black hover:opacity-90 transition">
                        ✅ Proses Checkout <span class="opacity-80">⏳</span>
                    </button>
                </form>

                <p class="mt-3 text-xs text-gray-500">
                    * Ongkir dummy buat kebutuhan demo.
                </p>

                <a href="{{ route('cart.index') }}" class="mt-4 inline-flex text-sm font-bold text-gray-700 hover:text-gray-900">
                    ← Kembali ke Keranjang
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
