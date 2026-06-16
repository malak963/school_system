@extends('layouts.app')

@section('content')
@php
    $user = Auth::user();
    $initial = \Illuminate\Support\Str::of($user->name ?? 'U')->substr(0, 1)->upper();
@endphp

<div class="mx-auto max-w-5xl space-y-6">
    <section class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
        <div class="bg-slate-900 px-6 py-8 text-white sm:px-8">
            <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center gap-4">
                    <div class="flex h-20 w-20 items-center justify-center rounded-lg bg-white text-3xl font-bold text-slate-900 shadow-sm">
                        {{ $initial }}
                    </div>

                    <div class="min-w-0">
                        <h1 class="truncate text-2xl font-bold">{{ $user->name }}</h1>
                        <p class="mt-1 truncate text-sm text-slate-300">{{ $user->email }}</p>
                    </div>
                </div>

                <a
                    href="{{ route('profile.edit') }}"
                    class="inline-flex items-center justify-center rounded-lg bg-white px-4 py-2.5 text-sm font-semibold text-slate-900 shadow-sm transition hover:bg-slate-100"
                >
                    Edit Profile
                </a>
            </div>
        </div>

        <div class="grid gap-4 p-6 sm:grid-cols-2 sm:p-8">
            <div class="rounded-lg border border-slate-200 bg-slate-50 p-5">
                <p class="text-sm font-medium text-slate-500">Full Name</p>
                <p class="mt-2 text-lg font-semibold text-slate-900">{{ $user->name }}</p>
            </div>

            <div class="rounded-lg border border-slate-200 bg-slate-50 p-5">
                <p class="text-sm font-medium text-slate-500">Email Address</p>
                <p class="mt-2 break-words text-lg font-semibold text-slate-900">{{ $user->email }}</p>
            </div>

            <div class="rounded-lg border border-slate-200 bg-slate-50 p-5">
                <p class="text-sm font-medium text-slate-500">Member Since</p>
                <p class="mt-2 text-lg font-semibold text-slate-900">{{ $user->created_at->format('d M Y') }}</p>
            </div>

            <div class="rounded-lg border border-slate-200 bg-slate-50 p-5">
                <p class="text-sm font-medium text-slate-500">Last Updated</p>
                <p class="mt-2 text-lg font-semibold text-slate-900">{{ $user->updated_at->diffForHumans() }}</p>
            </div>
        </div>
    </section>
</div>
@endsection
