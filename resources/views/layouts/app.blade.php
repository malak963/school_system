<!DOCTYPE html>

<html lang="en" dir="ltr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>School Management System</title>

    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="bg-slate-100 font-sans antialiased text-slate-900">
@php
    $navigation = config('nav');
    $brand = $navigation['brand'] ?? [];
    $visual = $navigation['visual'] ?? [];
    $navItems = $navigation['sidebar']['items'] ?? [];
    $userMenuItems = $navigation['user_menu'] ?? [];
    $user = Auth::user();
    $initial = \Illuminate\Support\Str::of($user->name ?? 'U')->substr(0, 1)->upper();
    $currentNavItem = collect($navItems)->first(fn (array $item): bool => request()->routeIs($item['active']));
    $routeName = request()->route()?->getName();
    $pageTitle = $currentNavItem['label']
        ?? ($navigation['pages'][$routeName]['label'] ?? null)
        ?? ($brand['page_fallback'] ?? 'Dashboard');
@endphp

<div class="app-backdrop" aria-hidden="true">
    <img
        src="{{ asset($visual['backdrop'] ?? 'std.avif') }}"
        alt=""
        class="app-backdrop__image"
    >
</div>

<div x-data="{ sidebarOpen: false }" class="app-shell min-h-screen">
    <div
        x-cloak
        x-show="sidebarOpen"
        x-transition.opacity
        @click="sidebarOpen = false"
        class="fixed inset-0 z-30 bg-slate-950/60 backdrop-blur-sm lg:hidden"
    ></div>

    <aside
        x-cloak
        class="premium-sidebar fixed inset-y-0 left-0 z-40 flex w-72 -translate-x-full flex-col text-white shadow-xl transition-transform duration-200 lg:translate-x-0"
        :class="{ 'translate-x-0': sidebarOpen }"
    >
        <div class="relative border-b border-white/10 p-6">
            <div class="flex items-center gap-3">
                <div class="premium-brand-mark flex h-12 w-12 items-center justify-center rounded-lg text-sky-100 ring-1 ring-white/10">
                    @include('partials.nav-icon', ['icon' => $brand['icon'] ?? 'academic-cap', 'class' => 'h-6 w-6'])
                </div>

                <div>
                    <h1 class="text-lg font-bold tracking-normal">{{ $brand['name'] ?? 'School Management' }}</h1>
                    <p class="mt-1 text-sm text-slate-400">{{ $brand['subtitle'] ?? 'Administration Panel' }}</p>
                </div>
            </div>
        </div>

        <nav class="flex-1 space-y-1 p-4">
            @foreach ($navItems as $item)
                <a
                    href="{{ route($item['route']) }}"
                    title="{{ $item['description'] ?? $item['label'] }}"
                    @class([
                        'group relative flex items-center gap-3 rounded-lg px-4 py-3 text-sm font-medium transition',
                        'premium-nav-active text-white shadow-sm' => request()->routeIs($item['active']),
                        'text-slate-300 hover:bg-white/5 hover:text-white' => ! request()->routeIs($item['active']),
                    ])
                >
                    @if (request()->routeIs($item['active']))
                        <span class="absolute left-0 top-1/2 h-7 w-1 -translate-y-1/2 rounded-r-full bg-sky-300"></span>
                    @endif

                    @include('partials.nav-icon', ['icon' => $item['icon'], 'class' => 'h-5 w-5 shrink-0'])

                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach
        </nav>

        <div class="p-4">
            <div class="premium-sidebar-card rounded-lg border border-white/10 p-4">
                <p class="text-xs font-semibold uppercase text-sky-200">{{ $visual['workspace_label'] ?? 'Live Workspace' }}</p>
                <p class="mt-2 text-sm font-medium text-white">{{ $visual['academic_year'] ?? 'Academic Year 2026' }}</p>
            </div>
        </div>
    </aside>

    <div class="lg:pl-72">
        <header class="premium-header sticky top-0 z-20 border-b border-white/70 bg-white/90 backdrop-blur-xl">
            <div class="flex items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-8">
                <div class="flex min-w-0 items-center gap-3">
                    <button
                        type="button"
                        @click="sidebarOpen = true"
                        class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-slate-200 text-slate-600 transition hover:bg-slate-50 hover:text-slate-900 lg:hidden"
                        aria-label="Open navigation"
                    >
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>

                    <div class="min-w-0">
                        <p class="text-sm font-medium text-slate-500">{{ $brand['system_label'] ?? 'School Management System' }}</p>
                        <h2 class="truncate text-xl font-bold text-slate-900">{{ $pageTitle }}</h2>
                    </div>
                </div>

                <div class="relative" x-data="{ open: false }">
                    <button
                        type="button"
                        @click="open = !open"
                        class="flex items-center gap-3 rounded-lg border border-transparent bg-white/40 px-2 py-1.5 text-slate-700 transition hover:border-slate-200 hover:bg-white"
                    >
                        <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-slate-900 text-sm font-bold text-white shadow-sm ring-2 ring-white">
                            {{ $initial }}
                        </span>

                        <span class="hidden max-w-40 truncate text-sm font-medium sm:block">
                            {{ $user->name }}
                        </span>

                        <svg class="h-4 w-4 transition-transform" :class="{ 'rotate-180': open }" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                        </svg>
                    </button>

                    <div
                        x-cloak
                        x-show="open"
                        @click.away="open = false"
                        x-transition
                        class="absolute right-0 z-50 mt-3 w-56 overflow-hidden rounded-lg border border-slate-200 bg-white shadow-xl shadow-slate-900/10"
                    >
                        @foreach ($userMenuItems as $menuItem)
                            @if (($menuItem['type'] ?? 'link') === 'form')
                                <form action="{{ route($menuItem['route']) }}" method="{{ $menuItem['method'] ?? 'POST' }}">
                                    @csrf

                                    <button
                                        type="submit"
                                        @class([
                                            'flex w-full items-center gap-3 px-4 py-3 text-left text-sm',
                                            'text-red-600 hover:bg-red-50' => $menuItem['danger'] ?? false,
                                            'text-slate-700 hover:bg-slate-50' => ! ($menuItem['danger'] ?? false),
                                        ])
                                    >
                                        @include('partials.nav-icon', ['icon' => $menuItem['icon'], 'class' => 'h-4 w-4'])
                                        {{ $menuItem['label'] }}
                                    </button>
                                </form>
                            @else
                                <a href="{{ route($menuItem['route']) }}" class="flex items-center gap-3 px-4 py-3 text-sm text-slate-700 hover:bg-slate-50">
                                    @include('partials.nav-icon', ['icon' => $menuItem['icon'], 'class' => 'h-4 w-4 text-slate-400'])
                                    {{ $menuItem['label'] }}
                                </a>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
        </header>

        <main class="relative px-4 py-6 sm:px-6 lg:px-8">
            @yield('content')
        </main>
    </div>
</div>

</body>
</html>
