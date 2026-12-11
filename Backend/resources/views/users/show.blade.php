@extends('layouts.app')

@section('content')
<div class="p-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-slate-800">User Details</h1>
        <p class="text-slate-400 mt-2">View user information</p>
    </div>

    <div class="bg-white rounded-3xl shadow-sm border border-slate-200 p-8">
        @php $img = $user->img ?? null; @endphp

        <div class="flex items-start gap-6">
            <div>
                @if($img)
                    <img
src="{{ asset('uploads/users/' . $img) }}"
                        alt="{{ $user->name }}"
                        class="w-24 h-24 object-cover rounded-2xl border border-slate-200">
                @else
                    <div class="w-24 h-24 rounded-2xl bg-slate-50 border border-slate-200 flex items-center justify-center text-slate-400">—</div>
                @endif
            </div>

            <div class="flex-1">
                <div class="text-sm text-slate-500">Name</div>
                <div class="text-lg font-semibold text-slate-800">{{ $user->name }}</div>

                <div class="mt-4 text-sm text-slate-500">Email</div>
                <div class="text-lg font-semibold text-slate-800">{{ $user->email }}</div>

                <div class="mt-4 text-sm text-slate-500">Role</div>
                <div class="text-lg font-semibold text-slate-800">{{ $user->role }}</div>
            </div>
        </div>

        <div class="mt-8 flex justify-end gap-4">
            <a href="{{ route('users.index') }}" class="btn">Back</a>
            <a href="{{ route('users.edit', $user->id) }}" class="button">Edit</a>
        </div>
    </div>
</div>
@endsection

