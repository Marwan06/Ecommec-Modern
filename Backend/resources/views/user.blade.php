@extends('layouts.app')

@section('content')

@php
    // Backward-compatible wrapper for the old /user route
    $users = $users ?? [];
@endphp

<div class="p-8">


    <div class="flex items-center justify-between mb-8">

        <div>
            <h1 class="text-3xl font-bold text-slate-800">Users</h1>
            <p class="text-slate-400 mt-2">Manage users</p>
        </div>

    </div>

    <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">

        <div class="p-6 border-b border-slate-200 flex justify-between items-center">
            <input
                type="text"
                placeholder="Search users..."
                class="w-80 px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500">
        </div>

        <div class="overflow-x-auto">

            <table class="w-full">

                <thead class="bg-slate-50">

                    <tr>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-slate-600">ID</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Image</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Name</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Email</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Password</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Role</th>
                    </tr>

                </thead>

                <tbody>

                    {{-- Users From Database --}}
                    @forelse(($users ?? []) as $user)
                        <tr class="border-t border-slate-200">
                            <td class="px-6 py-4 text-sm text-slate-700">{{ $user->id }}</td>

                            <td class="px-6 py-4">
                                @php
                                    $img = $user->img;
                                @endphp

                                @if($img)
                                    <img
                                        src="{{ asset('uploads/' . $img) }}"
                                        alt="{{ $user->name }}"
                                        class="w-12 h-12 object-cover rounded-xl border border-slate-200">
                                @else
                                    <span class="text-slate-400 text-sm">—</span>
                                @endif
                            </td>

                            <td class="px-6 py-4 text-sm text-slate-700">{{ $user->name }}</td>
                            <td class="px-6 py-4 text-sm text-slate-700">{{ $user->email }}</td>

                            <td class="px-6 py-4 text-sm text-slate-700">{{ $user->password }}</td>

                            <td class="px-6 py-4 text-sm text-slate-700">{{ $user->role }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-slate-500">No users found</td>
                        </tr>
                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection

