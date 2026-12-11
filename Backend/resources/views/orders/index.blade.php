@extends('layouts.app')

@section('content')
<div class="w-full max-w-full overflow-hidden p-4 sm:p-6 lg:p-8">
    <div class="mb-6 flex flex-col gap-4 sm:mb-8 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#0F4F46]">
                Administration
            </p>
            <h1 class="mt-2 text-2xl font-black text-slate-800 sm:text-3xl">
                Orders
            </h1>
            <p class="mt-2 text-sm text-slate-400">
                Manage customer orders and delivery status.
            </p>
        </div>

        <a href="{{ route('orders.create') }}"
           class="inline-flex w-fit items-center rounded-xl bg-[#0F4F46] px-4 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-[#0B3C35]">
            + Add Order
        </a>
    </div>

    @if(session('success'))
        <div class="mb-6 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    <div class="w-full max-w-full overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 p-4 sm:p-6">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <form method="GET" action="{{ route('orders.index') }}" class="flex w-full flex-col gap-2 sm:max-w-xl sm:flex-row">
    <input
        type="text"
        name="search"
        value="{{ request('search') }}"
        placeholder="Search orders, customers, products..."
        class="min-w-0 flex-1 rounded-xl border border-slate-200 px-3 py-2.5 text-sm outline-none transition focus:border-[#0F4F46] focus:ring-4 focus:ring-emerald-900/10"
    >

    <select
        name="status"
        onchange="this.form.submit()"
        class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm font-bold text-slate-600 outline-none transition focus:border-[#0F4F46] focus:ring-4 focus:ring-emerald-900/10 sm:w-40"
    >
        <option value="">All statuses</option>
        <option value="pending" @selected(request('status') === 'pending')>Pending</option>
        <option value="processing" @selected(request('status') === 'processing')>Processing</option>
        <option value="shipped" @selected(request('status') === 'shipped')>Shipped</option>
        <option value="completed" @selected(request('status') === 'completed')>Completed</option>
        <option value="cancelled" @selected(request('status') === 'cancelled')>Cancelled</option>
    </select>

    <button
        type="submit"
        class="shrink-0 rounded-xl bg-slate-100 px-4 py-2.5 text-sm font-bold text-slate-600 transition hover:bg-slate-200"
    >
        Search
    </button>
</form>


                <div class="text-sm text-slate-500">
                    Total:
                    <span class="font-black text-[#0F4F46]">{{ $orders->count() }}</span>
                </div>
            </div>
        </div>

        {{-- Desktop table --}}
        <div class="hidden w-full md:block">
            <table class="w-full table-fixed text-sm">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="w-[7%] px-3 py-4 text-left text-[11px] font-bold uppercase tracking-wide text-slate-500">ID</th>
                        <th class="w-[16%] px-3 py-4 text-left text-[11px] font-bold uppercase tracking-wide text-slate-500">Customer</th>
                        <th class="w-[17%] px-3 py-4 text-left text-[11px] font-bold uppercase tracking-wide text-slate-500">Product</th>
                        <th class="w-[7%] px-3 py-4 text-left text-[11px] font-bold uppercase tracking-wide text-slate-500">Qty</th>
                        <th class="w-[12%] px-3 py-4 text-left text-[11px] font-bold uppercase tracking-wide text-slate-500">Total</th>
                        <th class="w-[14%] px-3 py-4 text-left text-[11px] font-bold uppercase tracking-wide text-slate-500">Status</th>
                        <th class="w-[27%] px-3 py-4 text-left text-[11px] font-bold uppercase tracking-wide text-slate-500">Control</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($orders as $order)
                        <tr class="border-t border-slate-100 transition hover:bg-slate-50/70">
                            <td class="px-3 py-4 font-black text-slate-700">#{{ $order->id }}</td>

                            <td class="max-w-0 px-3 py-4">
                                <p class="truncate font-bold text-slate-800">{{ $order->customer->name ?? 'N/A' }}</p>
                                <p class="mt-1 truncate text-xs text-slate-400">{{ $order->customer->email ?? '' }}</p>
                            </td>

                            <td class="max-w-0 px-3 py-4 font-medium text-slate-700">
                                <p class="truncate">{{ $order->product->name ?? 'N/A' }}</p>
                            </td>

                            <td class="px-3 py-4 text-slate-600">{{ $order->quantity }}</td>

                            <td class="px-3 py-4">
                                <p class="font-black text-[#0F4F46]">${{ number_format((float) $order->total_price, 2) }}</p>
                                <p class="mt-1 text-[10px] text-slate-400">
                                    Subtotal: ${{ number_format((float) ($order->subtotal ?? $order->total_price), 2) }}
                                </p>
                            </td>

                            <td class="px-3 py-4">
                                @if($order->status === 'completed')
                                    <span class="inline-flex rounded-full bg-green-100 px-2.5 py-1 text-[11px] font-bold text-green-700">Completed</span>
                                @elseif($order->status === 'processing')
                                    <span class="inline-flex rounded-full bg-blue-100 px-2.5 py-1 text-[11px] font-bold text-blue-700">Processing</span>
                                @elseif($order->status === 'shipped')
                                    <span class="inline-flex rounded-full bg-purple-100 px-2.5 py-1 text-[11px] font-bold text-purple-700">Shipped</span>
                                @elseif($order->status === 'cancelled')
                                    <span class="inline-flex rounded-full bg-red-100 px-2.5 py-1 text-[11px] font-bold text-red-700">Cancelled</span>
                                @else
                                    <span class="inline-flex rounded-full bg-yellow-100 px-2.5 py-1 text-[11px] font-bold text-yellow-700">Pending</span>
                                @endif
                            </td>

                            <td class="px-3 py-4">
                                <div class="flex flex-wrap items-center gap-2">
                                    <form action="{{ route('orders.update-status', $order->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <select
                                            name="status"
                                            onchange="this.form.submit()"
                                            class="max-w-[130px] rounded-xl border border-slate-200 bg-white px-2 py-2 text-xs font-bold text-slate-600 outline-none focus:border-[#0F4F46]"
                                        >
                                            <option value="pending" @selected($order->status === 'pending')>Pending</option>
                                            <option value="processing" @selected($order->status === 'processing')>Processing</option>
                                            <option value="shipped" @selected($order->status === 'shipped')>Shipped</option>
                                            <option value="completed" @selected($order->status === 'completed')>Completed</option>
                                            <option value="cancelled" @selected($order->status === 'cancelled')>Cancelled</option>
                                        </select>
                                    </form>

                                    <a href="{{ route('orders.edit', $order->id) }}"
                                       class="rounded-xl bg-slate-100 px-3 py-2 text-xs font-bold text-slate-600 transition hover:bg-slate-200">
                                        Edit
                                    </a>

                                    <form action="{{ route('orders.destroy', $order->id) }}" method="POST" onsubmit="return confirm('Delete this order?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="rounded-xl bg-red-50 px-3 py-2 text-xs font-bold text-red-700 transition hover:bg-red-100">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-500">No Orders Found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Mobile cards --}}
        <div class="space-y-4 p-4 md:hidden">
            @forelse($orders as $order)
                <article class="rounded-2xl border border-slate-200 p-4 shadow-sm">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-xs font-black text-[#0F4F46]">Order #{{ $order->id }}</p>
                            <h2 class="mt-1 truncate text-base font-black text-slate-800">
                                {{ $order->product->name ?? 'N/A' }}
                            </h2>
                            <p class="mt-1 truncate text-xs text-slate-500">
                                {{ $order->customer->name ?? 'N/A' }}
                            </p>
                        </div>

                        @if($order->status === 'completed')
                            <span class="shrink-0 rounded-full bg-green-100 px-2.5 py-1 text-[10px] font-bold text-green-700">Completed</span>
                        @elseif($order->status === 'processing')
                            <span class="shrink-0 rounded-full bg-blue-100 px-2.5 py-1 text-[10px] font-bold text-blue-700">Processing</span>
                        @elseif($order->status === 'shipped')
                            <span class="shrink-0 rounded-full bg-purple-100 px-2.5 py-1 text-[10px] font-bold text-purple-700">Shipped</span>
                        @elseif($order->status === 'cancelled')
                            <span class="shrink-0 rounded-full bg-red-100 px-2.5 py-1 text-[10px] font-bold text-red-700">Cancelled</span>
                        @else
                            <span class="shrink-0 rounded-full bg-yellow-100 px-2.5 py-1 text-[10px] font-bold text-yellow-700">Pending</span>
                        @endif
                    </div>

                    <div class="mt-4 grid grid-cols-3 gap-2 border-y border-slate-100 py-3 text-xs">
                        <div>
                            <p class="text-slate-400">Quantity</p>
                            <p class="mt-1 font-bold text-slate-700">{{ $order->quantity }}</p>
                        </div>
                        <div>
                            <p class="text-slate-400">Total</p>
                            <p class="mt-1 font-black text-[#0F4F46]">${{ number_format((float) $order->total_price, 2) }}</p>
                        </div>
                        <div>
                            <p class="text-slate-400">Profit</p>
                            <p class="mt-1 font-bold text-slate-700">${{ number_format((float) ($order->profit ?? 0), 2) }}</p>
                        </div>
                    </div>

                    <div class="mt-4 flex flex-col gap-2">
                        <form action="{{ route('orders.update-status', $order->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <select
                                name="status"
                                onchange="this.form.submit()"
                                class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-xs font-bold text-slate-600 outline-none focus:border-[#0F4F46]"
                            >
                                <option value="pending" @selected($order->status === 'pending')>Pending</option>
                                <option value="processing" @selected($order->status === 'processing')>Processing</option>
                                <option value="shipped" @selected($order->status === 'shipped')>Shipped</option>
                                <option value="completed" @selected($order->status === 'completed')>Completed</option>
                                <option value="cancelled" @selected($order->status === 'cancelled')>Cancelled</option>
                            </select>
                        </form>

                        <div class="flex gap-2">
                            <a href="{{ route('orders.edit', $order->id) }}"
                               class="flex-1 rounded-xl bg-slate-100 px-3 py-2.5 text-center text-xs font-bold text-slate-600">
                                Edit
                            </a>

                            <form class="flex-1" action="{{ route('orders.destroy', $order->id) }}" method="POST" onsubmit="return confirm('Delete this order?')">
                                @csrf
                                @method('DELETE')
                                <button class="w-full rounded-xl bg-red-50 px-3 py-2.5 text-xs font-bold text-red-700">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </article>
            @empty
                <div class="py-10 text-center text-sm text-slate-500">No Orders Found</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
