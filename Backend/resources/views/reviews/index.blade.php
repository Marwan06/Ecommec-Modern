@extends('layouts.app')

@section('content')
<div class="w-full max-w-full overflow-hidden p-4 sm:p-6 lg:p-8">
    <div class="mb-6 flex flex-col gap-4 sm:mb-8 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#0F4F46]">Customer feedback</p>
            <h1 class="mt-2 text-2xl font-black text-slate-800 sm:text-3xl">Reviews & Ratings</h1>
            <p class="mt-2 text-sm text-slate-400">Monitor product feedback and customer sentiment.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-6 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    <div class="mb-6 grid gap-4 md:grid-cols-4">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-400">Total reviews</p>
            <p class="mt-2 text-3xl font-black text-slate-800">{{ $stats['total'] }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-400">Approved</p>
            <p class="mt-2 text-3xl font-black text-[#0F4F46]">{{ $stats['approved'] }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-400">Pending</p>
            <p class="mt-2 text-3xl font-black text-amber-600">{{ $stats['pending'] }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-400">Average rating</p>
            <p class="mt-2 text-3xl font-black text-amber-500">{{ $stats['average'] }}/5</p>
        </div>
    </div>

    <div class="w-full max-w-full overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 p-4 sm:p-6">
            <form method="GET" action="{{ route('reviews.index') }}" class="flex flex-col gap-3 lg:flex-row">
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search by customer, product or comment..."
                    class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm outline-none transition focus:border-[#0F4F46] focus:ring-4 focus:ring-emerald-900/10"
                >

                <select name="status" class="rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm font-bold text-slate-600 outline-none focus:border-[#0F4F46] focus:ring-4 focus:ring-emerald-900/10">
                    <option value="">All statuses</option>
                    <option value="approved" @selected(request('status') === 'approved')>Approved</option>
                    <option value="pending" @selected(request('status') === 'pending')>Pending</option>
                    <option value="rejected" @selected(request('status') === 'rejected')>Rejected</option>
                </select>

                <select name="product_id" class="rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm font-bold text-slate-600 outline-none focus:border-[#0F4F46] focus:ring-4 focus:ring-emerald-900/10">
                    <option value="">All products</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}" @selected(request('product_id') == $product->id)>{{ $product->name }}</option>
                    @endforeach
                </select>

                <button type="submit" class="rounded-xl bg-[#0F4F46] px-4 py-2.5 text-sm font-bold text-white transition hover:bg-[#0B3C35]">
                    Filter
                </button>
            </form>
        </div>

        <div class="hidden w-full md:block">
            <table class="w-full table-fixed text-sm">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-3 py-4 text-left text-[11px] font-bold uppercase tracking-wide text-slate-500">Customer</th>
                        <th class="px-3 py-4 text-left text-[11px] font-bold uppercase tracking-wide text-slate-500">Product</th>
                        <th class="px-3 py-4 text-left text-[11px] font-bold uppercase tracking-wide text-slate-500">Rating</th>
                        <th class="px-3 py-4 text-left text-[11px] font-bold uppercase tracking-wide text-slate-500">Comment</th>
                        <th class="px-3 py-4 text-left text-[11px] font-bold uppercase tracking-wide text-slate-500">Status</th>
                        <th class="px-3 py-4 text-left text-[11px] font-bold uppercase tracking-wide text-slate-500">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reviews as $review)
                        <tr class="border-t border-slate-100 transition hover:bg-slate-50/70">
                            <td class="px-3 py-4">
                                <p class="font-bold text-slate-800">{{ $review->customer_name }}</p>
                                <p class="mt-1 text-xs text-slate-400">{{ $review->created_at->format('d M Y') }}</p>
                            </td>

                            <td class="px-3 py-4">
                                <p class="font-bold text-slate-700">{{ $review->product?->name ?? 'Unknown Product' }}</p>
                            </td>

                            <td class="px-3 py-4">
                                <div class="inline-flex items-center gap-1 rounded-full bg-amber-50 px-2.5 py-1 text-xs font-bold text-amber-600">
                                    ⭐ {{ $review->rating }}/5
                                </div>
                            </td>

                            <td class="px-3 py-4 text-slate-600">
                                <p class="line-clamp-3">{{ $review->comment }}</p>
                            </td>

                            <td class="px-3 py-4">
                                @if($review->status === 'approved')
                                    <span class="inline-flex rounded-full bg-green-100 px-2.5 py-1 text-[11px] font-bold text-green-700">Approved</span>
                                @elseif($review->status === 'pending')
                                    <span class="inline-flex rounded-full bg-amber-100 px-2.5 py-1 text-[11px] font-bold text-amber-700">Pending</span>
                                @else
                                    <span class="inline-flex rounded-full bg-red-100 px-2.5 py-1 text-[11px] font-bold text-red-700">Rejected</span>
                                @endif
                            </td>

                            <td class="px-3 py-4">
                                <div class="flex flex-wrap gap-2">
                                    <form action="{{ route('reviews.update-status', $review->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" onchange="this.form.submit()" class="rounded-xl border border-slate-200 bg-white px-2 py-2 text-xs font-bold text-slate-600 outline-none focus:border-[#0F4F46]">
                                            <option value="approved" @selected($review->status === 'approved')>Approved</option>
                                            <option value="pending" @selected($review->status === 'pending')>Pending</option>
                                            <option value="rejected" @selected($review->status === 'rejected')>Rejected</option>
                                        </select>
                                    </form>

                                    <form action="{{ route('reviews.destroy', $review->id) }}" method="POST" onsubmit="return confirm('Delete this review?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-xl bg-red-50 px-3 py-2 text-xs font-bold text-red-700 transition hover:bg-red-100">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-slate-500">No reviews found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="space-y-4 p-4 md:hidden">
            @forelse($reviews as $review)
                <article class="rounded-2xl border border-slate-200 p-4 shadow-sm">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="font-black text-slate-800">{{ $review->customer_name }}</p>
                            <p class="mt-1 text-xs text-slate-400">{{ $review->product?->name ?? 'Unknown Product' }}</p>
                        </div>

                        <span class="inline-flex rounded-full bg-amber-50 px-2 py-1 text-[10px] font-bold text-amber-600">⭐ {{ $review->rating }}/5</span>
                    </div>

                    <p class="mt-3 text-sm leading-6 text-slate-600">{{ $review->comment }}</p>

                    <div class="mt-4 flex flex-wrap items-center gap-2">
                        @if($review->status === 'approved')
                            <span class="inline-flex rounded-full bg-green-100 px-2.5 py-1 text-[10px] font-bold text-green-700">Approved</span>
                        @elseif($review->status === 'pending')
                            <span class="inline-flex rounded-full bg-amber-100 px-2.5 py-1 text-[10px] font-bold text-amber-700">Pending</span>
                        @else
                            <span class="inline-flex rounded-full bg-red-100 px-2.5 py-1 text-[10px] font-bold text-red-700">Rejected</span>
                        @endif
                    </div>
                </article>
            @empty
                <div class="rounded-2xl border border-slate-200 p-8 text-center text-slate-500">No reviews found</div>
            @endforelse
        </div>

        @if($reviews->hasPages())
            <div class="border-t border-slate-200 px-4 py-4">
                {{ $reviews->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
