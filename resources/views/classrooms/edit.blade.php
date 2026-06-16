@extends('layouts.app')

@section('content')

<div class="max-w-4xl mx-auto">

    <div class="flex justify-between items-center mb-8">

        <div>

            <h1 class="text-3xl font-bold text-slate-800">
                Edit Classroom
            </h1>

            <p class="text-slate-500">
                Update classroom information
            </p>

        </div>

        <a
            href="{{ route('classrooms.index') }}"
            class="bg-slate-600 hover:bg-slate-700 text-white px-5 py-3 rounded-xl">

            Back

        </a>

    </div>

    @if ($errors->any())

        <div
            class="mb-6 bg-red-100 border border-red-300 text-red-700 p-4 rounded-xl">

            <ul class="list-disc pl-5">

                @foreach ($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    <div class="bg-white rounded-2xl shadow p-8">

        <form
            action="{{ route('classrooms.update', $classroom) }}"
            method="POST">

            @csrf
            @method('PUT')

            <!-- Name -->

            <div class="mb-6">

                <label
                    class="block text-sm font-medium text-slate-700 mb-2">

                    Classroom Name

                </label>

                <input
                    type="text"
                    name="name"
                    value="{{ old('name', $classroom->name) }}"
                    class="w-full border border-slate-300 rounded-xl px-4 py-3">

            </div>

            <!-- Description -->

            <div class="mb-6">

                <label
                    class="block text-sm font-medium text-slate-700 mb-2">

                    Description

                </label>

                <textarea
                    name="description"
                    rows="5"
                    class="w-full border border-slate-300 rounded-xl px-4 py-3">{{ old('description', $classroom->description) }}</textarea>

            </div>

            <!-- Capacity -->

            <div class="mb-8">

                <label
                    class="block text-sm font-medium text-slate-700 mb-2">

                    Capacity

                </label>

                <input
                    type="number"
                    name="capacity"
                    min="1"
                    value="{{ old('capacity', $classroom->capacity) }}"
                    class="w-full border border-slate-300 rounded-xl px-4 py-3">

            </div>

            <div class="flex justify-end gap-3">

                <a
                    href="{{ route('classrooms.index') }}"
                    class="px-6 py-3 rounded-xl bg-slate-200">

                    Cancel

                </a>

                <button
                    type="submit"
                    class="px-6 py-3 rounded-xl bg-yellow-500 hover:bg-yellow-600 text-white">

                    Update Classroom

                </button>

            </div>

        </form>

    </div>

</div>

@endsection