@extends('layouts.app')

@section('content')

<div class="p-8">

<div class="mb-8">
    <h1 class="text-3xl font-bold text-slate-800">
        Create Product
    </h1>

    <p class="text-slate-400 mt-2">
        Add a new product to your store
    </p>
</div>

@if ($errors->any())
    <div class="mb-6 rounded-xl bg-red-50 border border-red-200 p-4">
        <ul class="list-disc list-inside text-red-600">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="bg-white rounded-3xl shadow-sm border border-slate-200 p-8">

    <form action="{{ route('products.store') }}"
            method="POST"
            enctype="multipart/form-data">

        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <!-- Product Name -->
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                    Product Name
                </label>

                <input
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Enter product name"
                    class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-teal-500">
            </div>

            <!-- Company -->
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                    Company
                </label>

                <input
                    type="text"
                    name="company"
                    value="{{ old('company') }}"
                    placeholder="Apple, Samsung, Dell..."
                    class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-teal-500">
            </div>

            <!-- Category -->
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                    Category
                </label>

                <input
                    type="text"
                    name="category"
                    list="product-categories"
                    value="{{ old('category') }}"
                    placeholder="Choose an existing category or type a new one"
                    class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-teal-500">

                <datalist id="product-categories">
                    @foreach(($categories ?? []) as $categoryOption)
                        <option value="{{ $categoryOption }}"></option>
                    @endforeach
                </datalist>
            </div>

            <!-- Price -->
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                    Price
                </label>

                <input
                    type="number"
                    name="price"
                    value="{{ old('price') }}"
                    placeholder="0"
                    class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-teal-500">
            </div>

            <!-- Stock -->
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                    Stock
                </label>

                <input
                    type="number"
                    name="stock"
                    value="{{ old('stock') }}"
                    placeholder="Available stock"
                    class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-teal-500">
            </div>

            <!-- Count -->
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                    Sold Count
                </label>

                <input
                    type="number"
                    name="count"
                    value="{{ old('count') }}"
                    placeholder="0"
                    class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-teal-500">
            </div>

        </div>

        <!-- Description -->
        <div class="mt-6">
            <label class="block text-sm font-medium text-slate-700 mb-2">
                Description
            </label>

            <textarea
                name="description"
                rows="6"
                placeholder="Write product description..."
                class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-teal-500">{{ old('description') }}</textarea>
        </div>

        <!-- Images -->
        <div class="mt-6">
            <label class="block text-sm font-medium text-slate-700 mb-2">
                Product Images
            </label>

            <input
                type="file"
                name="img[]"
                multiple
                accept="image/*"
                class="w-full px-4 py-3 border border-slate-300 rounded-xl bg-slate-50">
        </div>

        <div class="mt-8 flex justify-end gap-4">

            <a href="{{ route('products.index') }}"
                class="px-6 py-3 border border-slate-300 rounded-xl">
                Cancel
            </a>

            <button
                type="submit"
                class="px-6 py-3 bg-teal-500 hover:bg-teal-600 text-white rounded-xl">
                Save Product
            </button>

        </div>

    </form>

</div>


</div>

@endsection
