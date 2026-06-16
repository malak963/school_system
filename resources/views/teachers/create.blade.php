@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-slate-800">Add Teacher</h1>
            <p class="text-slate-500">Create a new teacher profile</p>
        </div>
        <a href="{{ route('teachers.index') }}" class="bg-slate-600 hover:bg-slate-700 text-white px-5 py-3 rounded-xl">Back</a>
    </div>

    @if ($errors->any())
        <div class="mb-6 bg-red-100 border border-red-300 text-red-700 p-4 rounded-xl">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-2xl shadow p-8">
        <form action="{{ route('teachers.store') }}" method="POST">
            @csrf

            <div class="mb-6">
                <label class="block text-sm font-medium text-slate-700 mb-2">Full Name</label>
                <input type="text" name="name" value="{{ old('name') }}" class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-slate-700 mb-2">Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" class="w-full border border-slate-300 rounded-xl px-4 py-3">
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-slate-700 mb-2">Phone (optional)</label>
                <input type="text" name="phone" value="{{ old('phone') }}" class="w-full border border-slate-300 rounded-xl px-4 py-3">
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-slate-700 mb-2">Specialization</label>
                <input type="text" name="specialization" value="{{ old('specialization') }}" class="w-full border border-slate-300 rounded-xl px-4 py-3">
            </div>

            <div class="mb-8">
                <label class="block text-sm font-medium text-slate-700 mb-2">Assigned Classroom</label>
                <select name="classroom_id" class="w-full border border-slate-300 rounded-xl px-4 py-3">
                    <option value="">Select Classroom</option>
                    @foreach($classrooms as $classroom)
                        <option value="{{ $classroom->id }}" {{ old('classroom_id') == $classroom->id ? 'selected' : '' }}>
                            {{ $classroom->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('teachers.index') }}" class="px-6 py-3 rounded-xl bg-slate-200">Cancel</a>
                <button type="submit" class="px-6 py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white">Save Teacher</button>
            </div>
        </form>
    </div>
</div>
@endsection