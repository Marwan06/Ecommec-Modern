@extends('layouts.app')

@section('content')
<div class="p-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-slate-800">Edit User</h1>
        <p class="text-slate-400 mt-2">Update the user information</p>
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
        <form action="{{ route('users.update', $user->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Name</label>
                    <input
                        type="text"
                        name="name"
                        value="{{ old('name', $user->name) }}"
                        placeholder="Enter name"
                        class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Email</label>
                    <input
                        type="email"
                        name="email"
                        value="{{ old('email', $user->email) }}"
                        placeholder="Enter email"
                        class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">New Password (optional)</label>
                    <input
                        type="password"
                        name="password"
                        placeholder="Leave blank to keep current"
                        class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Role</label>
                    <select name="role" class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="editor" @selected(old('role', $user->role) === 'editor')>editor</option>
                        <option value="admin" @selected(old('role', $user->role) === 'admin')>admin</option>
                        <option value="owner" @selected(old('role', $user->role) === 'owner')>owner</option>
                    </select>
                </div>

                <div class="md:col-span-2">
                    <div class="flex items-center gap-4 mb-3">
                        <div class="text-sm font-medium text-slate-700">Current image:</div>
                        @php $img = $user->img; @endphp
                        @if($img)
                            <img
                                src="{{ asset('uploads/users/' . $img) }}"
                                alt="{{ $user->name }}"
                                class="w-16 h-16 object-cover rounded-xl border border-slate-200">
                        @else
                            <span class="text-slate-400">—</span>
                        @endif
                    </div>

                    <label class="block text-sm font-medium text-slate-700 mb-2">Replace Image (optional)</label>
                    <input
                        type="file"
                        name="img"
                        accept="image/*"
                        class="w-full px-4 py-3 border border-slate-300 rounded-xl bg-slate-50">
                </div>

            </div>

            <div class="mt-8 flex justify-end gap-4">
                <a href="{{ route('users.index') }}" class="btn">Cancel</a>
                <button type="submit" class="button">Save Changes</button>
            </div>
        </form>
    </div>
</div>
@endsection

