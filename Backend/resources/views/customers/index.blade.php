@extends('layouts.app')

@section('content')
<div class="p-8">

    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-3xl font-bold text-slate-800">Customers</h1>
            <p class="text-slate-400 mt-2">Manage customers</p>
        </div>

        <a href="{{ route('customers.create') }}" class="button">
            + Add Customer
        </a>
    </div>

    @if (session('success'))
        <div class="mb-6 rounded-xl bg-emerald-50 border border-emerald-200 p-4 text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">

<div class="p-6 border-b border-slate-200">
    <div class="flex justify-between items-center">

        <form action="{{ route('customers.index') }}" method="GET">
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Search by ID or Name..."
                class="w-80 px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500">
        </form>

        <div class="text-sm text-slate-500">
            Total:
            <span class="font-semibold">
                {{ $customers->count() }}
            </span>
        </div>

    </div>
</div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-slate-600">ID</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Name</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Email</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Phone</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Address</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Role</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Password</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Control</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($customers as $customer)
                        <tr class="border-t border-slate-200">

                            <td class="px-6 py-4 text-sm text-slate-700">
                                {{ $customer->id }}
                            </td>

                            <td class="px-6 py-4 text-sm text-slate-700">
                                {{ $customer->name }}
                            </td>

                            <td class="px-6 py-4 text-sm text-slate-700">
                                {{ $customer->email }}
                            </td>

                            <td class="px-6 py-4 text-sm text-slate-700">
                                {{ $customer->phone ?? '-' }}
                            </td>

                            <td class="px-6 py-4 text-sm text-slate-700">
                                {{ $customer->address ?? '-' }}
                            </td>

                            <td class="px-6 py-4 text-sm text-slate-700">
                                {{ ucfirst($customer->role) }}
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <span class="password-mask text-sm text-slate-700">••••••••••</span>
                                    <button type="button" class="toggle-password text-slate-600 hover:text-slate-900" data-password="{{ $customer->password }}" aria-label="Toggle password">
                                        👁️
                                    </button>
                                </div>
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex gap-2">

                                    <a href="{{ route('customers.edit', $customer->id) }}"
                                       class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 hover:bg-slate-200">
                                        Edit
                                    </a>

                                    <form action="{{ route('customers.destroy', $customer->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Delete this customer?');">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="px-4 py-2 rounded-xl bg-red-50 text-red-700 hover:bg-red-100">
                                            Delete
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-slate-500">
                                No customers found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>
@endsection