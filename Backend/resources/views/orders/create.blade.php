@extends('layouts.app')

@section('content')
<div class="p-8">

    <div class="mb-8">
        <h1 class="text-3xl font-bold text-slate-800">Add Order</h1>
        <p class="text-slate-400 mt-2">Create a new order</p>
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

        <form action="{{ route('orders.store') }}" method="POST">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                {{-- Customer --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Customer
                    </label>

                    <select
                        name="customer_id"
                        class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500">

                        <option value="">Select Customer</option>

                        @foreach($customers as $customer)
                            <option
                                value="{{ $customer->id }}"
                                @selected(old('customer_id') == $customer->id)>
                                {{ $customer->name }}
                            </option>
                        @endforeach

                    </select>
                </div>

                {{-- Product --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Product
                    </label>

                    <select
                        name="product_id"
                        class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500">

                        <option value="">Select Product</option>

                        @foreach($products as $product)
                            <option
                                value="{{ $product->id }}"
                                @selected(old('product_id') == $product->id)>
                                {{ $product->name }}
                                ({{ $product->price }})
                            </option>
                        @endforeach

                    </select>
                </div>

                {{-- Quantity --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Quantity
                    </label>

                    <input
                        type="number"
                        min="1"
                        name="quantity"
                        value="{{ old('quantity',1) }}"
                        class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                {{-- Status --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Status
                    </label>

                    <select
                        name="status"
                        class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500">

                        <option value="pending">Pending</option>
                        <option value="processing">Processing</option>
                        <option value="completed">Completed</option>
                        <option value="cancelled">Cancelled</option>

                    </select>
                </div>

            </div>

            <div class="mt-8 flex justify-end gap-4">

                <a href="{{ route('orders.index') }}" class="btn">
                    Cancel
                </a>

                <button type="submit" class="button">
                    Save Order
                </button>

            </div>

        </form>

    </div>

</div>
@endsection