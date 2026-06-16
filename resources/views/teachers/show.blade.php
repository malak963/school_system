@extends('layouts.app')

@section('content')
<div class="mb-8">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold">{{ $teacher->name }}</h1>
            <p class="text-slate-500 mt-2">{{ $teacher->specialization ?? 'No specialization' }}</p>
        </div>
        <a href="{{ route('teachers.index') }}" class="bg-slate-600 hover:bg-slate-700 text-white px-5 py-3 rounded-xl">Back</a>
    </div>
</div>

<div class="grid md:grid-cols-2 gap-6 mb-8">
    <div class="bg-white shadow rounded-2xl p-6">
        <h3 class="text-slate-500">Email</h3>
        <p class="text-xl font-medium mt-2">{{ $teacher->email }}</p>
    </div>
    <div class="bg-white shadow rounded-2xl p-6">
        <h3 class="text-slate-500">Phone</h3>
        <p class="text-xl font-medium mt-2">{{ $teacher->phone ?? '—' }}</p>
    </div>
    <div class="bg-white shadow rounded-2xl p-6">
        <h3 class="text-slate-500">Assigned Classroom</h3>
        <p class="text-xl font-medium mt-2">{{ $teacher->classroom->name ?? 'None' }}</p>
    </div>
</div>
@endsection