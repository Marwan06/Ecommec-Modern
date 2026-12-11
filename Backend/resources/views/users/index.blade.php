@extends('layouts.app')

@section('content')
<div class="p-8">

    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-3xl font-bold text-slate-800">Users</h1>
            <p class="text-slate-400 mt-2">Manage users</p>
        </div>

        <a href="{{ route('users.create') }}" class="button">
            + Add User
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
                <input
                    type="text"
                    placeholder="Search users..."
                    class="w-80 px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500">

                <div class="text-sm text-slate-500">
                    Total: <span class="font-semibold">{{ $users->count() }}</span>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-slate-600">ID</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Image</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Name</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Email</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Role</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Password</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-slate-600">Control</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($users as $user)
                        <tr class="border-t border-slate-200">
                            <td class="px-6 py-4 text-sm text-slate-700">{{ $user->id }}</td>

                            <td class="px-6 py-4">
                                @php $img = $user->img; @endphp
                                @if($img)
<img
                                        src="{{ asset('uploads/users/' . $img) }}"
                                        alt="{{ $user->name }}"
                                        class="w-12 h-12 object-cover rounded-xl border border-slate-200">
                                @else
                                    <span class="text-slate-400 text-sm">—</span>
                                @endif
                            </td>

                            <td class="px-6 py-4 text-sm text-slate-700">{{ $user->name }}</td>
                            <td class="px-6 py-4 text-sm text-slate-700">{{ $user->email }}</td>
                            <td class="px-6 py-4 text-sm text-slate-700">{{ $user->role }}</td>

                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <span class="password-mask text-sm text-slate-700">••••••••••</span>
                                    <button type="button" class="toggle-password text-slate-600 hover:text-slate-900" data-password="{{ $user->password }}" aria-label="Toggle password">
                                        👁️
                                    </button>
                                </div>
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex gap-2">
                                    <a href="{{ route('users.edit', $user->id) }}" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 hover:bg-slate-200">Edit</a>
                                    <form action="{{ route('users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Delete this user?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-4 py-2 rounded-xl bg-red-50 text-red-700 hover:bg-red-100">Delete</button>
                                    </form>
                                </div>
                            </td>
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

