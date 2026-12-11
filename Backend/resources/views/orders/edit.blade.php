@extends('layouts.app')

@section('content')
<div class="p-8">

    <div class="mb-8">
        <h1 class="text-3xl font-bold text-slate-800">Edit Order</h1>
        <p class="text-slate-400 mt-2">Update order information</p>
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

        <form action="{{ route('orders.update', $order->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                {{-- Customer --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Customer
                    </label>

                    <select
                        name="customer_id"
                        class="w-full px-4 py-3 border border-slate-300 rounded-xl">

                        @foreach($customers as $customer)
                            <option
                                value="{{ $customer->id }}"
                                @selected(old('customer_id', $order->customer_id) == $customer->id)>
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
                        class="w-full px-4 py-3 border border-slate-300 rounded-xl">

                        @foreach($products as $product)
                            <option
                                value="{{ $product->id }}"
                                @selected(old('product_id', $order->product_id) == $product->id)>
                                {{ $product->name }}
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
                        value="{{ old('quantity', $order->quantity) }}"
                        class="w-full px-4 py-3 border border-slate-300 rounded-xl">
                </div>

                {{-- Status --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Status
                    </label>

                    <select
                        name="status"
                        class="w-full px-4 py-3 border border-slate-300 rounded-xl">

                        <option value="pending"
                            @selected(old('status', $order->status) == 'pending')>
                            Pending
                        </option>

                        <option value="processing"
                            @selected(old('status', $order->status) == 'processing')>
                            Processing
                        </option>

                        <option value="completed"
                            @selected(old('status', $order->status) == 'completed')>
                            Completed
                        </option>

                        <option value="cancelled"
                            @selected(old('status', $order->status) == 'cancelled')>
                            Cancelled
                        </option>

                    </select>
                </div>

            </div>

            <div class="mt-8 flex justify-end gap-4">

                <a href="{{ route('orders.index') }}" class="btn">
                    Cancel
                </a>

                <button type="submit" class="button">
                    Save Changes
                </button>

            </div>

        </form>

    </div>

</div>
@endsection