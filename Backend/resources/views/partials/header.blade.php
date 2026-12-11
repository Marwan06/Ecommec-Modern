<header class="bg-white border-b px-8 py-4">

    <div class="flex items-center justify-between">

        <input
            type="text"
            placeholder="Search..."
            class="w-96 border rounded-xl px-4 py-2"
        >

        <div class="flex items-center gap-4">

            {{-- Avatar on the left --}}
            <div class="w-12 h-12 rounded-full bg-teal-500 overflow-hidden">
                @php($img = auth()->user()?->img)
                @if($img)
                    <img src="{{ asset('uploads/users/' . $img) }}" alt="avatar" class="w-full h-full object-cover" />
                @endif
            </div>

            <div class="text-right">
                <div class="flex items-center gap-3">
                    <div>
                        <a href="{{ route('orders.index') }}" class="block hover:text-teal-600">
                            <h3 class="font-semibold">
                                {{ auth()->user()?->name ?? 'User' }}
                            </h3>

                            <p class="text-sm text-gray-500">
                                {{ auth()->user()?->role ?? '' }}
                            </p>
                        </a>
                    </div>


                    <a
                        href="{{ route('logout') }}"
                        class="inline-flex items-center px-4 py-2 rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-50 transition font-semibold"
                    >
                        Logout
                    </a>
                </div>
            </div>

        </div>

    </div>

</header>

