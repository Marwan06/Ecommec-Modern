@extends('layouts.app')

@section('content')
<div class="grid grid-cols-3 gap-6 mb-8">

    <div class="bg-white rounded-3xl p-6 border">
        <h3 class="text-slate-500">Products</h3>
        <h2 class="text-3xl font-bold">{{ $productsCount }}</h2>
    </div>

    <div class="bg-white rounded-3xl p-6 border">
        <h3 class="text-slate-500">Users</h3>
        <h2 class="text-3xl font-bold">{{ $usersCount }}</h2>
    </div>

    <div class="bg-white rounded-3xl p-6 border">
        <h3 class="text-slate-500">Customers</h3>
        <h2 class="text-3xl font-bold">{{ $customersCount }}</h2>
    </div>

</div>

<div class="bg-white rounded-3xl border overflow-hidden mb-8">

    <div class="p-6 border-b">
        <h2 class="text-xl font-semibold">
            Top Products
        </h2>
    </div>

    <table class="w-full">

        <thead class="bg-slate-50">
            <tr>
                <th class="px-6 py-4 text-left">ID</th>
                <th class="px-6 py-4 text-left">Name</th>
                <th class="px-6 py-4 text-left">Company</th>
                <th class="px-6 py-4 text-left">Sold</th>
            </tr>
        </thead>

        <tbody>

            @foreach($topProducts as $product)

            <tr class="border-t">

                <td class="px-6 py-4">
                    {{ $product->id }}
                </td>

                <td class="px-6 py-4">
                    {{ $product->name }}
                </td>

                <td class="px-6 py-4">
                    {{ $product->company }}
                </td>

                <td class="px-6 py-4">
                    {{ $product->count }}
                </td>

            </tr>

            @endforeach

        </tbody>

    </table>

</div>

<div class="bg-white rounded-3xl border overflow-hidden mb-8">

    <div class="p-6 border-b">
        <h2 class="text-xl font-semibold">
            Latest Customers
        </h2>
    </div>

    <table class="w-full">

        <thead class="bg-slate-50">
            <tr>
                <th class="px-6 py-4 text-left">ID</th>
                <th class="px-6 py-4 text-left">Name</th>
                <th class="px-6 py-4 text-left">Email</th>
                <th class="px-6 py-4 text-left">Role</th>
            </tr>
        </thead>

        <tbody>

            @foreach($latestCustomers as $customer)

            <tr class="border-t">

                <td class="px-6 py-4">
                    {{ $customer->id }}
                </td>

                <td class="px-6 py-4">
                    {{ $customer->name }}
                </td>

                <td class="px-6 py-4">
                    {{ $customer->email }}
                </td>

                <td class="px-6 py-4">
                    {{ $customer->role }}
                </td>

            </tr>

            @endforeach

        </tbody>

    </table>

</div>

<div class="bg-white rounded-3xl border overflow-hidden">

    <div class="p-6 border-b">
        <h2 class="text-xl font-semibold">
            Low Stock Products
        </h2>
    </div>

    <table class="w-full">

        <thead class="bg-slate-50">
            <tr>
                <th class="px-6 py-4 text-left">Product</th>
                <th class="px-6 py-4 text-left">Stock</th>
            </tr>
        </thead>

        <tbody>

            @foreach($lowStock as $product)

            <tr class="border-t">

                <td class="px-6 py-4">
                    {{ $product->name }}
                </td>

                <td class="px-6 py-4 text-red-500 font-bold">
                    {{ $product->stock }}
                </td>

            </tr>

            @endforeach

        </tbody>

    </table>

</div>
@endsection