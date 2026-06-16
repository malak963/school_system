@extends('layouts.app')

@section('content')
@php
    $summaryCards = [
        [
            'label' => 'Students',
            'value' => $summary['students'] ?? 0,
            'description' => 'Registered learners',
            'icon' => 'students',
            'accent' => 'text-sky-700',
            'surface' => 'bg-sky-50',
            'ring' => 'ring-sky-100',
        ],
        [
            'label' => 'Teachers',
            'value' => $summary['teachers'] ?? 0,
            'description' => 'Academic staff',
            'icon' => 'teachers',
            'accent' => 'text-amber-700',
            'surface' => 'bg-amber-50',
            'ring' => 'ring-amber-100',
        ],
        [
            'label' => 'Classrooms',
            'value' => $summary['classrooms'] ?? 0,
            'description' => 'Learning spaces',
            'icon' => 'classrooms',
            'accent' => 'text-emerald-700',
            'surface' => 'bg-emerald-50',
            'ring' => 'ring-emerald-100',
        ],
        [
            'label' => 'Capacity',
            'value' => $summary['capacity'] ?? 0,
            'description' => 'Available seats',
            'icon' => 'capacity',
            'accent' => 'text-violet-700',
            'surface' => 'bg-violet-50',
            'ring' => 'ring-violet-100',
        ],
    ];

    $quickLinks = [
        [
            'label' => 'Student Records',
            'description' => 'Manage enrollment and contact information',
            'route' => route('students.index'),
            'color' => 'text-sky-700',
        ],
        [
            'label' => 'Teacher Records',
            'description' => 'Review staff details and assignments',
            'route' => route('teachers.index'),
            'color' => 'text-amber-700',
        ],
        [
            'label' => 'Classroom Management',
            'description' => 'Track capacity and classroom activity',
            'route' => route('classrooms.index'),
            'color' => 'text-emerald-700',
        ],
    ];
@endphp

<div class="space-y-8">
    <section class="relative overflow-hidden rounded-lg bg-slate-900 text-white shadow-sm">
        <img
            src="{{ asset('std.avif') }}"
            alt=""
            aria-hidden="true"
            fetchpriority="high"
            class="absolute inset-0 h-full w-full object-cover opacity-20"
        >
        <div class="absolute inset-0 bg-slate-900/80"></div>

        <div class="relative flex flex-col gap-6 p-6 lg:flex-row lg:items-end lg:justify-between lg:p-8">
            <div class="max-w-2xl">
                <p class="text-sm font-semibold uppercase tracking-wide text-sky-200">
                    Academic Overview
                </p>

                <h1 class="mt-3 text-3xl font-bold tracking-normal sm:text-4xl">
                    Welcome back, {{ Auth::user()->name }}
                </h1>

                <p class="mt-3 max-w-xl text-sm leading-6 text-slate-200">
                    Monitor core school data, review recent activity, and move quickly into the main administration areas.
                </p>
            </div>

            <div class="rounded-lg border border-white/10 bg-white/10 px-4 py-3 text-sm text-slate-100 backdrop-blur">
                <span class="block text-slate-300">Total capacity</span>
                <span class="mt-1 block text-2xl font-bold">{{ number_format($summary['capacity'] ?? 0) }}</span>
            </div>
        </div>
    </section>

    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($summaryCards as $card)
            <article class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-sm font-medium text-slate-500">{{ $card['label'] }}</p>
                        <p class="mt-2 text-3xl font-bold text-slate-900">{{ number_format($card['value']) }}</p>
                    </div>

                    <div class="{{ $card['surface'] }} {{ $card['accent'] }} {{ $card['ring'] }} flex h-11 w-11 items-center justify-center rounded-lg ring-1">
                        @switch($card['icon'])
                            @case('students')
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 21v-2a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v2" />
                                    <circle cx="10" cy="7" r="4" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21v-2a4 4 0 0 0-3-3.87" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 3.13a4 4 0 0 1 0 7.75" />
                                </svg>
                                @break

                            @case('teachers')
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M18 20a6 6 0 0 0-12 0" />
                                    <circle cx="12" cy="10" r="4" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 6h-4" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 10h-3" />
                                </svg>
                                @break

                            @case('classrooms')
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 21V7l8-4 8 4v14" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 21v-8h6v8" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 9h.01M12 9h.01M16 9h.01" />
                                </svg>
                                @break

                            @default
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 19V5" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 19V9" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 19V7" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 19v-5" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 19V3" />
                                </svg>
                        @endswitch
                    </div>
                </div>

                <p class="mt-4 text-sm text-slate-500">{{ $card['description'] }}</p>
            </article>
        @endforeach
    </section>

    <section class="grid gap-6 xl:grid-cols-[minmax(0,1fr)_380px]">
        <div class="rounded-lg border border-slate-200 bg-white shadow-sm">
            <div class="flex flex-col gap-2 border-b border-slate-200 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-base font-semibold text-slate-900">Recent Students</h2>
                    <p class="text-sm text-slate-500">Latest registrations across classrooms.</p>
                </div>

                <a href="{{ route('students.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-sky-700 hover:text-sky-800">
                    View all
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="m12 5 7 7-7 7" />
                    </svg>
                </a>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse ($recentStudents as $student)
                    <div class="grid gap-3 px-5 py-4 sm:grid-cols-[minmax(0,1fr)_180px] sm:items-center">
                        <div class="min-w-0">
                            <p class="truncate font-medium text-slate-900">{{ $student->name }}</p>
                            <p class="truncate text-sm text-slate-500">{{ $student->email }}</p>
                        </div>

                        <div class="text-sm text-slate-500 sm:text-right">
                            {{ $student->classroom?->name ?? 'No classroom' }}
                        </div>
                    </div>
                @empty
                    <div class="px-5 py-10 text-center">
                        <p class="font-medium text-slate-700">No students yet</p>
                        <p class="mt-1 text-sm text-slate-500">New registrations will appear here.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <aside class="space-y-6">
            <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="text-base font-semibold text-slate-900">Quick Access</h2>

                <div class="mt-4 space-y-3">
                    @foreach ($quickLinks as $link)
                        <a href="{{ $link['route'] }}" class="group flex items-center justify-between gap-4 rounded-lg border border-slate-200 p-4 transition hover:border-slate-300 hover:bg-slate-50">
                            <span class="min-w-0">
                                <span class="block font-medium text-slate-900">{{ $link['label'] }}</span>
                                <span class="mt-1 block text-sm text-slate-500">{{ $link['description'] }}</span>
                            </span>

                            <span class="{{ $link['color'] }} flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-white ring-1 ring-slate-200 transition group-hover:translate-x-0.5">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m12 5 7 7-7 7" />
                                </svg>
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="text-base font-semibold text-slate-900">Classroom Load</h2>
                <p class="mt-1 text-sm text-slate-500">Most active classrooms by students.</p>

                <div class="mt-5 space-y-4">
                    @forelse ($busyClassrooms as $classroom)
                        @php
                            $capacity = max((int) $classroom->capacity, 1);
                            $usage = min(100, round(($classroom->students_count / $capacity) * 100));
                        @endphp

                        <div>
                            <div class="flex items-center justify-between gap-3 text-sm">
                                <span class="truncate font-medium text-slate-800">{{ $classroom->name }}</span>
                                <span class="shrink-0 text-slate-500">{{ $classroom->students_count }}/{{ $classroom->capacity }}</span>
                            </div>

                            <div class="mt-2 h-2 overflow-hidden rounded-full bg-slate-100">
                                <div class="h-full rounded-full bg-emerald-500" style="width: {{ $usage }}%"></div>
                            </div>

                            <p class="mt-1 text-xs text-slate-400">{{ $classroom->teachers_count }} assigned teachers</p>
                        </div>
                    @empty
                        <p class="rounded-lg bg-slate-50 px-4 py-6 text-center text-sm text-slate-500">
                            Classroom activity will appear after adding records.
                        </p>
                    @endforelse
                </div>
            </div>
        </aside>
    </section>
</div>

@endsection
