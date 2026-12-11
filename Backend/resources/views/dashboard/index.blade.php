@extends('layouts.app')

@section('content')

<div class="w-full overflow-hidden">

<!-- ===================== STATS ===================== -->
<div class="grid grid-cols-5 gap-6 mb-6">

    <div class="group bg-white rounded-2xl p-6 shadow-sm border border-slate-100 transition-all duration-300 ease-in-out hover:-translate-y-1 hover:shadow-xl hover:border-teal-200 hover:bg-teal-50/30">
        <h3 class="text-gray-500 group-hover:text-teal-700 transition-colors duration-300">Revenue (Last 7 Days)</h3>
        <h2 class="text-3xl font-bold mt-2 text-slate-800 group-hover:text-teal-700 transition-colors duration-300">${{ number_format($revenueLast7Days ?? 0, 0) }}</h2>
    </div>

    <div class="group bg-white rounded-2xl p-6 shadow-sm border border-slate-100 transition-all duration-300 ease-in-out hover:-translate-y-1 hover:shadow-xl hover:border-teal-200 hover:bg-teal-50/30">
        <h3 class="text-gray-500 group-hover:text-teal-700 transition-colors duration-300">Orders</h3>
        <h2 class="text-3xl font-bold mt-2 text-slate-800 group-hover:text-teal-700 transition-colors duration-300">{{ $ordersTotalCount ?? 0 }}</h2>
    </div>

    <div class="group bg-gradient-to-br from-teal-500 to-emerald-500 rounded-2xl p-6 shadow-md border border-teal-400 transition-all duration-300 ease-in-out hover:-translate-y-1 hover:shadow-xl hover:scale-[1.01]">
        <h3 class="text-teal-50/90 group-hover:text-white transition-colors duration-300">Categories</h3>
        <h2 class="text-3xl font-bold mt-2 text-white">{{ $categoriesCount ?? 0 }}</h2>
    </div>

    <div class="group bg-white rounded-2xl p-6 shadow-sm border border-slate-100 transition-all duration-300 ease-in-out hover:-translate-y-1 hover:shadow-xl hover:border-teal-200 hover:bg-teal-50/30">
        <h3 class="text-gray-500 group-hover:text-teal-700 transition-colors duration-300">Customers</h3>
        <h2 class="text-3xl font-bold mt-2 text-slate-800 group-hover:text-teal-700 transition-colors duration-300">{{ $customersCount }}</h2>
    </div>

    <div class="group bg-white rounded-2xl p-6 shadow-sm border border-slate-100 transition-all duration-300 ease-in-out hover:-translate-y-1 hover:shadow-xl hover:border-teal-200 hover:bg-teal-50/30">
        <h3 class="text-gray-500 group-hover:text-teal-700 transition-colors duration-300">Products</h3>
        <h2 class="text-3xl font-bold mt-2 text-slate-800 group-hover:text-teal-700 transition-colors duration-300">{{ $productsCount }}</h2>
    </div>

</div>

<!-- ===================== CHARTS ===================== -->
<div class="grid grid-cols-3 gap-6">

    <!-- Revenue -->
    <div class="col-span-2 bg-white rounded-2xl p-6 shadow-sm min-w-0 overflow-hidden">

        <div class="flex justify-between mb-6">
            <h2 class="text-xl font-semibold">Revenue</h2>
            <span class="text-gray-500">Last 7 Days</span>
        </div>

        <div class="flex items-end justify-between gap-3 h-64 w-full overflow-hidden">

            <div class="bg-teal-500 w-10 rounded-t-xl h-20"></div>
            <div class="bg-teal-500 w-10 rounded-t-xl h-32"></div>
            <div class="bg-teal-500 w-10 rounded-t-xl h-40"></div>
            <div class="bg-teal-500 w-10 rounded-t-xl h-52"></div>
            <div class="bg-teal-500 w-10 rounded-t-xl h-36"></div>
            <div class="bg-teal-500 w-10 rounded-t-xl h-56"></div>
            <div class="bg-teal-500 w-10 rounded-t-xl h-44"></div>

        </div>

    </div>

    <!-- Donut -->
    <div class="bg-white rounded-2xl p-6 shadow-sm">

        <h2 class="text-xl font-semibold mb-6">Order Time</h2>

        <div class="flex justify-center">

            <div class="w-40 h-40 rounded-full border-[20px] border-teal-500 relative">

                <div class="absolute inset-0 flex items-center justify-center">
                    <div class="text-center">
                        <h2 class="text-2xl font-bold">{{ number_format($ordersTotalCount ?? 0) }}</h2>
                        <p class="text-sm text-gray-500">Orders</p>
                    </div>
                </div>

            </div>

        </div>

        <div class="mt-6 space-y-3">

            <div class="flex justify-between">
                <span>Morning</span>
                <span>35%</span>
            </div>

            <div class="flex justify-between">
                <span>Lunch</span>
                <span>40%</span>
            </div>

            <div class="flex justify-between">
                <span>Dinner</span>
                <span>25%</span>
            </div>

        </div>

    </div>

</div>

<!-- ===================== RATING + FOOD ===================== -->
<div class="grid grid-cols-3 gap-6 mt-6">

    <!-- Rating -->
    <div class="bg-white rounded-2xl p-6 shadow-sm">

        <h2 class="text-xl font-semibold mb-6">Offers Spotlight</h2>

        <div class="space-y-4">

            @php
                $offersSpot = $offersSpot ?? [];
                $maxDiscount = 1;
                if(count($offersSpot) > 0) {
                    $maxDiscount = (float) collect($offersSpot)->max(fn($o) => (float)($o->discount ?? 0)) ?: 1;
                }
            @endphp

            @forelse($offersSpot as $o)
                @php
                    $discount = (float)($o->discount ?? 0);
                    $pct = $maxDiscount > 0 ? (int) round(($discount / $maxDiscount) * 100) : 0;
                @endphp

                <div class="p-4 bg-slate-50 rounded-xl border border-slate-100">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-teal-100 flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-teal-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4" />
                                    </svg>
                                </div>
                                @php
                                    $prodImgRaw = $o->product->img ?? null;
                                    $prodImages = [];
                                    if (is_string($prodImgRaw) && strlen($prodImgRaw) > 0) {
                                        $decoded = json_decode($prodImgRaw, true);
                                        $prodImages = is_array($decoded) ? $decoded : [$prodImgRaw];
                                    } elseif (is_array($prodImgRaw)) {
                                        $prodImages = $prodImgRaw;
                                    }
                                    $prodFirstImage = $prodImages[0] ?? null;
                                @endphp
                                <div class="min-w-0 flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-slate-100 border border-slate-200 overflow-hidden flex items-center justify-center">
                                        @if($prodFirstImage)
                                            <img src="{{ asset('uploads/products/'.$prodFirstImage) }}" alt="{{ $o->product->name ?? 'Product' }}" class="w-full h-full object-cover" />
                                        @else
                                            <span class="text-xs text-slate-400">No Img</span>
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <h3 class="font-semibold text-slate-800 truncate">{{ $o->product->name ?? 'N/A' }}</h3>
                                        <p class="text-xs text-slate-500 truncate">{{ $o->product->company ?? 'Product' }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <span class="shrink-0 px-3 py-1 rounded-full text-xs font-semibold {{ ($o->status ?? 'inactive') === 'active' ? 'bg-green-100 text-green-700' : 'bg-slate-100 text-slate-600' }}">
                            {{ ucfirst($o->status ?? 'inactive') }}
                        </span>
                    </div>

                    <div class="mt-3">
                        <div class="flex justify-between mb-2">
                            <span class="text-sm text-slate-600">Discount</span>
                            <span class="text-sm font-bold text-teal-600">{{ number_format($discount, 2) }}%</span>
                        </div>
                        <div class="h-3 bg-slate-200 rounded-full overflow-hidden">
                            <div class="h-3 bg-teal-500 rounded-full" style="width: {{ max(5, $pct) }}%;"></div>
                        </div>
                    </div>

                    <div class="mt-3 flex items-center justify-between text-xs text-slate-500">
                        <span>From {{ optional($o->start_date)->format('M d') }}</span>
                        <span>To {{ optional($o->end_date)->format('M d') }}</span>
                    </div>
                </div>
            @empty
                <div class="text-gray-500">No offers yet.</div>
            @endforelse

            @if(count($offersSpot) > 0)
                <div class="pt-1">
                    <a href="{{ route('offers.index') }}" class="text-teal-500 font-semibold hover:text-teal-600">View All Offers →</a>
                </div>
            @endif


        </div>

    </div>

    <!-- Most Ordered Product -->
    <div class="col-span-2 bg-white rounded-2xl p-6 shadow-sm">

        <div class="flex justify-between mb-6">
            <h2 class="text-xl font-semibold">Most Ordered Product</h2>
            <button class="text-teal-500">View All</button>
        </div>

        <div class="space-y-4">
            @forelse($mostOrderedProducts ?? [] as $item)
                @php
                    $mprodImgRaw = $item->product->img ?? null;
                    $mprodImages = [];
                    if (is_string($mprodImgRaw) && strlen($mprodImgRaw) > 0) {
                        $decoded = json_decode($mprodImgRaw, true);
                        $mprodImages = is_array($decoded) ? $decoded : [$mprodImgRaw];
                    } elseif (is_array($mprodImgRaw)) {
                        $mprodImages = $mprodImgRaw;
                    }
                    $mprodFirstImage = $mprodImages[0] ?? null;
                @endphp

                <div class="flex items-center justify-between p-4 bg-slate-50 rounded-xl">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 rounded-xl bg-teal-100 border border-teal-50 overflow-hidden">
                            @if($mprodFirstImage)
                                <img src="{{ asset('uploads/products/'.$mprodFirstImage) }}" alt="{{ $item->product->name ?? 'Product' }}" class="w-full h-full object-cover" />
                            @else
                                <div class="w-full h-full flex items-center justify-center text-xs text-slate-400">No Img</div>
                            @endif
                        </div>

                        <div>
                            <h3 class="font-semibold">{{ $item->product->name ?? 'N/A' }}</h3>
                            <p class="text-sm text-gray-500">{{ $item->product->company ?? 'Product' }}</p>
                        </div>
                    </div>
                    <span class="font-bold">{{ number_format($item->total_qty ?? 0) }} Orders</span>
                </div>
            @empty
                <div class="text-gray-500">No order data yet.</div>
            @endforelse
        </div>

    </div>

</div>

<!-- ===================== ORDERS CHART ===================== -->
<div class="bg-white rounded-2xl p-6 shadow-sm mt-6">

    <div class="flex justify-between items-center mb-6">
        <h2 class="text-xl font-semibold">Orders Overview</h2>
        <span class="text-gray-500">Monthly Report</span>
    </div>

    <div class="h-72 flex items-end justify-between gap-2">

        @php
            $max = 1;
            if(!empty($monthlyRevenue) && count($monthlyRevenue) > 0) {
                $max = (float) ($monthlyRevenue->max() ?? 0);
                $max = $max > 0 ? $max : 1;
            }
        @endphp

        @foreach(($monthlyLabels ?? []) as $i => $label)
            @php
                $value = (float) ($monthlyRevenue[$i] ?? 0);
                // map value -> px height (10..72)
                $height = (int) round(10 + (($value / $max) * 62));
            @endphp
            <div class="flex flex-col items-center">
                <div class="w-2 bg-teal-500 rounded-full" style="height: {{ $height }}px;"></div>
                <span class="text-xs mt-2">{{ $label }}</span>
            </div>
        @endforeach

    </div>

</div>

</div>

@endsection

