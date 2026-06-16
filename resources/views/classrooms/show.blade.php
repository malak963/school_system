@extends('layouts.app')

@section('content')

<div class="mb-8">

    <h1 class="text-3xl font-bold">

        {{ $classroom->name }}

    </h1>

    <p class="text-slate-500 mt-2">

        {{ $classroom->description }}

    </p>

</div>

<div class="grid md:grid-cols-3 gap-6 mb-8">

    <div class="bg-white shadow rounded-2xl p-6">

        <h3 class="text-slate-500">
            Capacity
        </h3>

        <p class="text-4xl font-bold mt-2">
            {{ $classroom->capacity }}
        </p>

    </div>

    <div class="bg-white shadow rounded-2xl p-6">

        <h3 class="text-slate-500">
            Students
        </h3>

        <p class="text-4xl font-bold mt-2">
            {{ $classroom->students->count() }}
        </p>

    </div>

    <div class="bg-white shadow rounded-2xl p-6">

        <h3 class="text-slate-500">
            Teachers
        </h3>

        <p class="text-4xl font-bold mt-2">
            {{ $classroom->teachers->count() }}
        </p>

    </div>

</div>

<div class="grid md:grid-cols-2 gap-6">

    <div class="bg-white rounded-2xl shadow p-6">

        <h2 class="text-xl font-bold mb-4">

            Students

        </h2>

        @forelse($classroom->students as $student)

            <div class="border-b py-3">

                {{ $student->name }}

            </div>

        @empty

            <p class="text-slate-500">

                No students assigned

            </p>

        @endforelse

    </div>

    <div class="bg-white rounded-2xl shadow p-6">

        <h2 class="text-xl font-bold mb-4">

            Teachers

        </h2>

        @forelse($classroom->teachers as $teacher)

            <div class="border-b py-3">

                {{ $teacher->name }}

            </div>

        @empty

            <p class="text-slate-500">

                No teachers assigned

            </p>

        @endforelse

    </div>

</div>

@endsection