@extends('layouts.app')

@section('content')

<div class="p-8">

<div class="flex items-center justify-between mb-8">

    <div>
        <h1 class="text-3xl font-bold text-slate-800">
            Products
        </h1>

        <p class="text-slate-400 mt-2">
            Manage your products
        </p>
    </div>

    <a href="{{ route('products.create' )}}"
    class="button">
        + Add Product
    </a>

</div>

<div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">

<div class="p-6 border-b border-slate-200 flex justify-between items-center">

        <form method="GET" action="{{ route('products.index') }}" class="w-full">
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
                        Image
                    </th>

                    <th class="px-6 py-4 text-left text-sm font-semibold text-slate-600">
                        Name
                    </th>

                    <th class="px-6 py-4 text-left text-sm font-semibold text-slate-600">
                        Company
                    </th>

                    <th class="px-6 py-4 text-left text-sm font-semibold text-slate-600">
                        Price
                    </th>

                    <th class="px-6 py-4 text-left text-sm font-semibold text-slate-600">
                        Stock
                    </th>

                    <th class="px-6 py-4 text-left text-sm font-semibold text-slate-600">
                        Count
                    </th>

                    <th class="px-6 py-4 text-center text-sm font-semibold text-slate-600">
                        Control
                    </th>

                </tr>

            </thead>

            <tbody>

                {{-- Products From Database --}}
                @forelse(($products ?? []) as $product)
                    <tr class="border-t border-slate-200">
                        <td class="px-6 py-4 text-sm text-slate-700">{{ $product->id }}</td>

                        <td class="px-6 py-4">
                            @php
                                $imgRaw = $product->img;
                                $images = [];
                                if (is_string($imgRaw) && strlen($imgRaw) > 0) {
                                    $decoded = json_decode($imgRaw, true);
                                    if (is_array($decoded)) {
                                        $images = $decoded;
                                        ksort($images);
                                    } else {
                                        $images = [$imgRaw];
                                    }
                                } elseif (is_array($imgRaw)) {
                                    $images = $imgRaw;
                                    ksort($images);
                                }
                                $images = array_values(array_filter($images, fn ($img) => is_string($img) && trim($img) !== ''));
                                $first = $images[0] ?? null;
                            @endphp

                            @if($first)
                                <img
                                    src="{{ asset('uploads/products/'.$first) }}"
                                    alt="{{ $product->name }}"
                                    class="w-12 h-12 object-cover rounded-xl border border-slate-200">
                            @else
                                <span class="text-slate-400 text-sm">—</span>
                            @endif
                        </td>

                        <td class="px-6 py-4 text-sm text-slate-700">{{ $product->name }}</td>
                        <td class="px-6 py-4 text-sm text-slate-700">{{ $product->company }}</td>
                        <td class="px-6 py-4 text-sm text-slate-700">{{ $product->price }}</td>
                        <td class="px-6 py-4 text-sm text-slate-700">{{ $product->stock }}</td>
                        <td class="px-6 py-4 text-sm text-slate-700">{{ $product->count }}</td>

                        <td class="px-6 py-4 text-center">
                            <div class="inline-flex items-center gap-2">
                                <a href="{{ route('products.show', $product->id) }}" class="px-3 py-1.5 bg-teal-500 text-white rounded-xl hover:bg-teal-600 transition text-sm">
                                    Show
                                </a>

                                <a href="{{ route('products.edit', $product->id) }}" class="px-3 py-1.5 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 transition text-sm">
                                    Edit
                                </a>


                                <form action="{{ route('products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Delete this product?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 bg-rose-500 text-white rounded-xl hover:bg-rose-600 transition text-sm">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-6 py-8 text-center text-slate-500">No products found</td>
                    </tr>
                @endforelse

            </tbody>


        </table>

    </div>

</div>

</div>

@endsection
