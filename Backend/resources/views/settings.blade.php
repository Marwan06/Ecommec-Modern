@extends('layouts.app')

@section('content')
<div class="p-6">

    {{-- Hero --}}
    <div class="relative overflow-hidden bg-white rounded-3xl border border-slate-200 shadow-sm mb-6">
        <div class="absolute -top-24 -right-24 w-72 h-72 rounded-full bg-teal-500/10 blur-2xl"></div>
        <div class="absolute -bottom-24 -left-24 w-72 h-72 rounded-full bg-indigo-500/10 blur-2xl"></div>

        <div class="p-8 sm:p-10">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">
                <div>
                    <div class="inline-flex items-center gap-2 rounded-full bg-teal-50 border border-teal-100 px-4 py-2 text-teal-700 text-sm font-semibold">
                        <span class="inline-block w-2.5 h-2.5 rounded-full bg-teal-500"></span>
                        Settings
                    </div>

                    <h1 class="mt-4 text-3xl sm:text-4xl font-bold text-slate-900">Control your app in one place</h1>
                    <p class="mt-2 text-slate-500">Update profile, appearance and security. Clean, professional and ready for production.</p>
                </div>

                <div class="flex gap-3">
                    <a href="javascript:void(0)" class="inline-flex items-center gap-2 px-5 py-3 rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-50 transition font-semibold">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a4 4 0 0 1-4 4H7l-4 0V7a4 4 0 0 1 4-4h10a4 4 0 0 1 4 4v8z"/><path d="M7 8h10"/><path d="M7 12h6"/></svg>
                        Preview
                    </a>
                    <button type="button" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-teal-500 text-white hover:bg-teal-600 transition font-semibold shadow-sm">
                        <span class="text-lg leading-none">✓</span>
                        Save all
                    </button>
                </div>
            </div>

            <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-slate-50 border border-slate-200 rounded-2xl p-4">
                    <p class="text-sm text-slate-500">Account</p>
                    <p class="mt-1 font-bold text-slate-900">Profile & preferences</p>
                </div>
                <div class="bg-slate-50 border border-slate-200 rounded-2xl p-4">
                    <p class="text-sm text-slate-500">Appearance</p>
                    <p class="mt-1 font-bold text-slate-900">Theme & layout</p>
                </div>
                <div class="bg-slate-50 border border-slate-200 rounded-2xl p-4">
                    <p class="text-sm text-slate-500">Security</p>
                    <p class="mt-1 font-bold text-slate-900">Password & 2FA</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabs / Sections --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Left navigation --}}
        <div class="lg:col-span-1">
            <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-4 sticky top-6">
                <h2 class="text-sm font-semibold text-slate-600 px-2 mb-3">Quick actions</h2>

                <nav class="space-y-2">
                    <a href="#account" class="block rounded-2xl px-4 py-3 border border-slate-200 bg-teal-50 text-teal-900 font-semibold">
                        Account
                    </a>
                    <a href="#appearance" class="block rounded-2xl px-4 py-3 border border-slate-200 hover:bg-slate-50 text-slate-700 font-semibold">
                        Appearance
                    </a>
                    <a href="#security" class="block rounded-2xl px-4 py-3 border border-slate-200 hover:bg-slate-50 text-slate-700 font-semibold">
                        Security
                    </a>
                </nav>

                <div class="mt-4 rounded-2xl bg-indigo-50 border border-indigo-100 p-4">
                    <p class="text-sm font-semibold text-indigo-800">Tip</p>
                    <p class="text-sm text-indigo-700/90 mt-1">Use the buttons inside each section to save changes.</p>
                </div>
            </div>
        </div>

        {{-- Main content --}}
        <div class="lg:col-span-2">

            {{-- Account --}}
            <section id="account" class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden mb-6">
                <div class="p-6 border-b border-slate-200">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <h2 class="text-xl font-bold text-slate-900">Account</h2>
                            <p class="text-sm text-slate-500 mt-1">Update your basic account information.</p>
                        </div>
                        <div class="hidden md:flex items-center gap-2 rounded-full bg-teal-50 border border-teal-100 px-4 py-2 text-teal-700 text-sm font-semibold">
                            <span class="w-2.5 h-2.5 rounded-full bg-teal-500"></span>
                            {{ auth()->user()->role }}

                        </div>

                    </div>
                </div>

                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Name</label>
                            <input type="text" name="name" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-teal-500" value="{{ auth()->user()->name }}" />

                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Email</label>
                            <input type="email" name="email" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-teal-500" value="{{ auth()->user()->email }}" />

                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Current Role</label>
                            <input type="text" class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50 focus:outline-none" value="{{ auth()->user()->role }}" disabled />

                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Timezone</label>
                            <select class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-teal-500">
                                <option>UTC</option>
                                <option>Europe/Cairo</option>
                                <option>Asia/Baghdad</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mt-7">
                        <p class="text-sm text-slate-500">Changes are local demo fields.</p>
                        <button type="button" class="px-6 py-3 bg-teal-500 text-white rounded-xl hover:bg-teal-600 transition font-semibold shadow-sm">
                            Save account
                        </button>
                    </div>
                </div>
            </section>

            {{-- Appearance --}}
            <section id="appearance" class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden mb-6">
                <div class="p-6 border-b border-slate-200">
                    <h2 class="text-xl font-bold text-slate-900">Appearance</h2>
                    <p class="text-sm text-slate-500 mt-1">Control theme and layout preferences.</p>
                </div>

                <div class="p-6">

                    @php
                        $currentTheme = session('theme') ?? (auth()->user()->theme ?? 'Light');
                        $compactSidebar = session('compact_sidebar') ?? (auth()->user()->compact_sidebar ?? 'off');
                        $compactSidebarVal = in_array($compactSidebar, ['On','on','on ', 'on']) ? 'On' : (($compactSidebar === 'On') ? 'On' : 'Off');
                        $compactSidebarVal = ($compactSidebar === 'On' || $compactSidebar === 'on' || $compactSidebar === 'on ') ? 'On' : ($compactSidebar === 'off' ? 'Off' : $compactSidebarVal);
                    @endphp

                    <form method="POST" action="{{ route('settings.appearance.update') }}">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">Theme</label>
                                <select name="theme" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-teal-500">
                                    <option value="Light" {{ $currentTheme === 'Light' || $currentTheme === 'light' ? 'selected' : '' }}>Light</option>
                                    <option value="Dark" {{ $currentTheme === 'Dark' || $currentTheme === 'dark' ? 'selected' : '' }}>Dark</option>
                                    <option value="System" {{ $currentTheme === 'System' || $currentTheme === 'system' ? 'selected' : '' }}>System</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">Compact sidebar</label>
                                <select name="compact_sidebar" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-teal-500">
                                    <option value="Off" {{ $compactSidebarVal === 'Off' ? 'selected' : '' }}>Off</option>
                                    <option value="On" {{ $compactSidebarVal === 'On' ? 'selected' : '' }}>On</option>
                                </select>
                            </div>
                        </div>

                        <div class="mt-7 flex items-center justify-end">
                            <button type="submit" class="px-6 py-3 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 transition font-semibold shadow-sm">
                                Update appearance
                            </button>
                        </div>
                    </form>

                </div>

            </section>

            {{-- Security --}}
            <section id="security" class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="p-6 border-b border-slate-200">
                    <h2 class="text-xl font-bold text-slate-900">Security</h2>
                    <p class="text-sm text-slate-500 mt-1">Password and session management.</p>
                </div>

                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Current password</label>
                            <input type="password" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-teal-500" placeholder="••••••••" />
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">New password</label>
                            <input type="password" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-teal-500" placeholder="••••••••" />
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Confirm password</label>
                            <input type="password" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-teal-500" placeholder="••••••••" />
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Two-factor authentication</label>
                            <select class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-teal-500">
                                <option>Disabled</option>
                                <option>Enabled</option>
                            </select>
                        </div>
                    </div>

                    <div class="mt-7 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                        <div class="text-sm text-rose-700 bg-rose-50 border border-rose-100 rounded-2xl px-4 py-3">
                            Keep your password secure and enable 2FA for best protection.
                        </div>
                        <button type="button" class="px-6 py-3 bg-rose-500 text-white rounded-xl hover:bg-rose-600 transition font-semibold shadow-sm">
                            Change password
                        </button>
                    </div>
                </div>
            </section>

        </div>
    </div>

</div>
@endsection

