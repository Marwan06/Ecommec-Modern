@extends('layouts.app')

@section('content')
<div class="p-8">

    <!-- HEADER -->
    <div class="flex justify-between items-center mb-8">

        <div>
            <h1 class="text-3xl font-bold text-slate-800">Offers</h1>
            <p class="text-slate-400 mt-2">Manage product discounts and promotions</p>
        </div>

        <a href="{{ route('offers.create') }}"
           class="px-5 py-3 bg-teal-500 text-white rounded-2xl shadow-sm hover:bg-teal-600 transition">
            + New Offer
        </a>

    </div>

    @if(session('success'))
        <div class="mb-6 p-4 bg-green-50 text-green-700 rounded-2xl border border-green-200">
            {{ session('success') }}
        </div>
    @endif

    <!-- TABLE CARD -->
    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">

        <!-- HEADER ROW -->
        <div class="p-6 border-b border-slate-100 flex justify-between items-center">

            <h2 class="text-lg font-semibold text-slate-700">
                All Offers
            </h2>

            <span class="text-sm text-slate-400">
                Total: {{ $offers->count() }}
            </span>

        </div>

        <table class="w-full">

            <thead class="bg-slate-50">
                <tr>
                    <th class="p-4 text-left text-sm font-semibold text-slate-600">Product</th>
                    <th class="p-4 text-left text-sm font-semibold text-slate-600">Discount</th>
                    <th class="p-4 text-left text-sm font-semibold text-slate-600">Old Price</th>
                    <th class="p-4 text-left text-sm font-semibold text-slate-600">New Price</th>
                    <th class="p-4 text-left text-sm font-semibold text-slate-600">Status</th>
                    <th class="p-4 text-left text-sm font-semibold text-slate-600">Actions</th>
                </tr>
            </thead>

            <tbody>

            @foreach($offers as $offer)

                <tr class="border-t hover:bg-slate-50 transition">

                    <!-- PRODUCT -->
                    <td class="p-4">
                        <div class="flex items-center gap-3">

                            <!-- ICON -->
                            <div class="w-10 h-10 rounded-xl bg-teal-100 flex items-center justify-center relative">

                                <!-- GREEN DOT (ACTIVE BADGE) -->
                                @if($offer->status == 'active')
                                    <span class="absolute -top-1 -right-1 w-3 h-3 bg-green-500 rounded-full border-2 border-white"></span>
                                @endif

                                <svg xmlns="http://www.w3.org/2000/svg"
                                     class="w-5 h-5 text-teal-600"
                                     fill="none" viewBox="0 0 24 24"
                                     stroke="currentColor">
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          stroke-width="2"
                                          d="M20 12H4" />
                                </svg>

                            </div>

                            <div>
                                <div class="font-semibold text-slate-800">
                                    {{ $offer->product->name }}
                                </div>
                                <div class="text-xs text-slate-400">
                                    {{ $offer->product->company }}
                                </div>
                            </div>

                        </div>
                    </td>

                    <!-- DISCOUNT -->
                    <td class="p-4">
                        <span class="px-3 py-1 bg-orange-50 text-orange-600 rounded-xl text-sm font-semibold">
                            -{{ $offer->discount }}%
                        </span>
                    </td>

                    <!-- OLD PRICE -->
                    <td class="p-4 text-red-400 line-through font-medium">
                        ${{ $offer->old_price }}
                    </td>

                    <!-- NEW PRICE -->
                    <td class="p-4 font-bold text-green-600">
                        ${{ $offer->new_price }}
                    </td>

                    <!-- STATUS -->
                    <td class="p-4">
                        <span class="px-3 py-1 rounded-full text-xs font-semibold
                            {{ $offer->status == 'active'
                                ? 'bg-green-100 text-green-600'
                                : 'bg-slate-100 text-slate-500' }}">
                            {{ ucfirst($offer->status) }}
                        </span>
                    </td>

                    <!-- ACTIONS -->
                    <td class="p-4">
                        <div class="flex gap-2">

                            <a href="{{ route('offers.edit', $offer->id) }}"
                               class="px-3 py-2 bg-slate-100 rounded-xl text-sm hover:bg-slate-200">
                                Edit
                            </a>

                            <form action="{{ route('offers.destroy', $offer->id) }}" method="POST">
                                @csrf
                                @method('DELETE')

                                <button class="px-3 py-2 bg-red-50 text-red-600 rounded-xl text-sm hover:bg-red-100">
                                    Delete
                                </button>

                            </form>

                        </div>
                    </td>

                </tr>

            @endforeach

            </tbody>

        </table>

    </div>

</div>
@endsection