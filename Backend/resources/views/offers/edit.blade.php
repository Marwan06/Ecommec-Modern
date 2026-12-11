@extends('layouts.app')

@section('content')
<div class="p-8">

    <div class="mb-8">
        <h1 class="text-3xl font-bold text-slate-800">Edit Offer</h1>
        <p class="text-slate-400 mt-2">Update offer details</p>
    </div>

    @if ($errors->any())
        <div class="mb-6 bg-red-50 border border-red-200 text-red-600 p-4 rounded-xl">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-3xl border shadow-sm p-8">

        <form action="{{ route('offers.update', $offer->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- Product -->
                <div>
                    <label class="text-sm text-slate-600">Product</label>

                    <select name="product_id"
                        class="w-full mt-2 px-4 py-3 border rounded-xl">

                        @foreach($products as $product)
                            <option value="{{ $product->id }}"
                                @selected($offer->product_id == $product->id)>
                                {{ $product->name }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <!-- Discount -->
                <div>
                    <label class="text-sm text-slate-600">Discount %</label>

                    <input type="number" name="discount"
                        value="{{ $offer->discount }}"
                        class="w-full mt-2 px-4 py-3 border rounded-xl">
                </div>

                <!-- Start -->
                <div>
                    <label class="text-sm text-slate-600">Start Date</label>

                    <input type="date" name="start_date"
                        value="{{ $offer->start_date }}"
                        class="w-full mt-2 px-4 py-3 border rounded-xl">
                </div>

                <!-- End -->
                <div>
                    <label class="text-sm text-slate-600">End Date</label>

                    <input type="date" name="end_date"
                        value="{{ $offer->end_date }}"
                        class="w-full mt-2 px-4 py-3 border rounded-xl">
                </div>

            </div>

            <div class="mt-8 flex justify-end gap-3">

                <a href="{{ route('offers.index') }}"
                    class="px-5 py-3 bg-slate-100 rounded-xl">
                    Cancel
                </a>

                <button class="px-5 py-3 bg-teal-500 text-white rounded-xl">
                    Update Offer
                </button>

            </div>

        </form>

    </div>

</div>
@endsection