@extends('layouts.app')

@section('content')
<div class="p-8">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-3xl font-bold text-slate-800">Product Details</h1>
            <p class="text-slate-400 mt-2">View information about this product</p>
        </div>

        <a href="{{ route('products.index') }}" class="px-5 py-3 bg-slate-100 text-slate-700 rounded-xl hover:bg-slate-200 transition">
            Back
        </a>
    </div>

    <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="p-6 border-b border-slate-200">
            <h2 class="text-xl font-semibold">{{ $product->name }}</h2>
            <p class="text-slate-500 mt-1">{{ $product->company }}</p>
        </div>

        <div class="p-6">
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
                $firstImage = $images[0] ?? null;
            @endphp

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="md:col-span-1">
                    @if($firstImage)
                        <img
                            src="{{ asset('uploads/products/'.$firstImage) }}"
                            alt="{{ $product->name }}"
                            id="main-product-image" class="w-full h-96 object-contain bg-slate-50 rounded-2xl border border-slate-200">



                    @else
                        <div class="w-full h-96 bg-slate-50 border border-slate-200 rounded-2xl flex items-center justify-center text-slate-400">
                            No image
                        </div>
                    @endif
                </div>


                <div class="md:col-span-2">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="bg-slate-50 rounded-2xl p-4">
                            <div class="text-sm text-slate-500">Price</div>
                            <div class="text-lg font-semibold text-slate-800">{{ $product->price }}</div>
                        </div>

                        <div class="bg-slate-50 rounded-2xl p-4">
                            <div class="text-sm text-slate-500">Stock</div>
                            <div class="text-lg font-semibold text-slate-800">{{ $product->stock }}</div>
                        </div>

                        <div class="bg-slate-50 rounded-2xl p-4">
                            <div class="text-sm text-slate-500">Count</div>
                            <div class="text-lg font-semibold text-slate-800">{{ $product->count }}</div>
                        </div>

                        <div class="bg-slate-50 rounded-2xl p-4">
                            <div class="text-sm text-slate-500">Company</div>
                            <div class="text-lg font-semibold text-slate-800">{{ $product->company }}</div>
                        </div>
                    </div>

                    @if(count($images) > 1)
                        <div class="mt-6">
                            <div class="text-sm font-semibold text-slate-700 mb-3">Other images</div>

                            <div class="grid grid-cols-3 gap-3">
                                @foreach($images as $img)
                                    <img
                                        src="{{ asset('uploads/products/'.$img) }}"
                                        alt="{{ $product->name }}"
                                        onclick="document.getElementById('main-product-image').src=this.src"
                                    class="w-full h-24 object-contain bg-white rounded-xl border border-slate-200 p-1 cursor-pointer hover:border-indigo-300 transition">
                                @endforeach

                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

