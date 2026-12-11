@extends('layouts.app')

@section('content')

<div class="p-8">

<div class="flex items-center justify-between mb-8">

    <div>
        <h1 class="text-3xl font-bold text-slate-800">
            Inventory
        </h1>

        <p class="text-slate-400 mt-2">
            Manage your inventory
        </p>
    </div>

</div>

<div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">

<div class="p-6 border-b border-slate-200 flex justify-between items-center">

        <form method="GET" action="{{ route('inventory.index') }}" class="w-full">
            <input
                type="text"
                name="search"
                placeholder="Search by name or id..."
                value="{{ request('search') }}"
                class="w-80 px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500">
        </form>


        <div class="text-sm text-slate-500">
            Total: <span class="font-semibold">{{ $products->count() }}</span>
        </div>

    </div>

    <div class="overflow-x-auto">

        <table class="w-full">

            <thead class="bg-slate-50">

                <tr>

                    <th class="px-6 py-4 text-left text-sm font-semibold text-slate-600">
                        ID
                    </th>

                    <th class="px-6 py-4 text-left text-sm font-semibold text-slate-600">
                        Name
                    </th>

                    <th class="px-6 py-4 text-left text-sm font-semibold text-slate-600">
                        Stock
                    </th>

                    <th class="px-6 py-4 text-left text-sm font-semibold text-slate-600">
                        Count
                    </th>

                </tr>

            </thead>

            <tbody>

                @forelse(($products ?? []) as $product)
                    <tr class="border-t border-slate-200">
                        <td class="px-6 py-4 text-sm text-slate-700">{{ $product->id }}</td>
                        <td class="px-6 py-4 text-sm text-slate-700">{{ $product->name }}</td>
                        <td class="px-6 py-4 text-sm text-slate-700">{{ $product->stock }}</td>
                        <td class="px-6 py-4 text-sm text-slate-700">{{ $product->count }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-8 text-center text-slate-500">No inventory items found</td>
                    </tr>
                @endforelse

            </tbody>

        </table>

    </div>

</div>

</div>

@endsection

