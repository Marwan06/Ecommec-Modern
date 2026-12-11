<aside class="w-72 h-screen fixed left-0 top-0 bg-white border-r flex flex-col overflow-y-auto z-50">

    <div class="p-6 border-b">
        <h1 class="text-2xl font-bold text-teal-600">
            Dashboard
        </h1>
    </div>

    <nav class="flex-1 p-4 space-y-2">

        <a href="{{ url('/') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->is('/') ? 'bg-teal-500 text-white font-medium' : 'hover:bg-slate-100' }}">
            Dashboard
        </a>

        <a href="{{ route('analytics.index') }}"class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->is('analytics') ? 'bg-teal-500 text-white font-medium' : 'hover:bg-slate-100' }}">
            Analytics
        </a>

        <a href="{{ url('/products') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->is('products*') ? 'bg-teal-500 text-white font-medium' : 'hover:bg-slate-100' }}">
            Products
        </a>

        <a href="{{ url('/inventory') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->is('inventory') ? 'bg-teal-500 text-white font-medium' : 'hover:bg-slate-100' }}">
            Inventory
        </a>


        <a href="{{ route('orders.index') }}"class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->is('orders') || request()->is('orders/*') ? 'bg-teal-500 text-white font-medium' : 'hover:bg-slate-100' }}">
            Orders
        </a>


        <a href="{{ route('offers.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->is('offers*') ? 'bg-teal-500 text-white font-medium' : 'hover:bg-slate-100' }}">
            Offers
        </a>

        <a href="{{ route('reviews.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->is('reviews*') ? 'bg-teal-500 text-white font-medium' : 'hover:bg-slate-100' }}">
            Reviews
        </a>


        <a href="{{ route('customers.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->is('customers') || request()->is('customers/*') ? 'bg-teal-500 text-white font-medium' : 'hover:bg-slate-100' }}">
        Customer
        </a>

        <a href="{{ route('users.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->is('users') || request()->is('users/*') || request()->is('user') ? 'bg-teal-500 text-white font-medium' : 'hover:bg-slate-100' }}">
            User
        </a>



        <a href="{{ route('settings') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->is('settings') ? 'bg-teal-500 text-white font-medium' : 'hover:bg-slate-100' }}">
            Settings
        </a>


    </nav>

</aside>

