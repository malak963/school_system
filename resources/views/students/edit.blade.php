@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-slate-800">Edit Student</h1>
            <p class="text-slate-500">Update student information</p>
        </div>
        <a href="{{ route('students.index') }}" class="bg-slate-600 hover:bg-slate-700 text-white px-5 py-3 rounded-xl">Back</a>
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
        <form action="{{ route('students.update', $student) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-6">
                <label class="block text-sm font-medium text-slate-700 mb-2">Full Name</label>
                <input type="text" name="name" value="{{ old('name', $student->name) }}" class="w-full border border-slate-300 rounded-xl px-4 py-3">
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-slate-700 mb-2">Email Address</label>
                <input type="email" name="email" value="{{ old('email', $student->email) }}" class="w-full border border-slate-300 rounded-xl px-4 py-3">
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-slate-700 mb-2">Birth Date</label>
                <input type="date" name="birth_date" value="{{ old('birth_date', $student->birth_date) }}" class="w-full border border-slate-300 rounded-xl px-4 py-3">
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-slate-700 mb-2">Phone</label>
                <input type="text" name="phone" value="{{ old('phone', $student->phone) }}" class="w-full border border-slate-300 rounded-xl px-4 py-3">
            </div>

            <div class="mb-8">
                <label class="block text-sm font-medium text-slate-700 mb-2">Assigned Classroom</label>
                <select name="classroom_id" class="w-full border border-slate-300 rounded-xl px-4 py-3">
                    @foreach($classrooms as $classroom)
                        <option value="{{ $classroom->id }}" {{ old('classroom_id', $student->classroom_id) == $classroom->id ? 'selected' : '' }}>
                            {{ $classroom->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('students.index') }}" class="px-6 py-3 rounded-xl bg-slate-200">Cancel</a>
                <button type="submit" class="px-6 py-3 rounded-xl bg-yellow-500 hover:bg-yellow-600 text-white">Update Student</button>
            </div>
        </form>
    </div>
</div>
@endsection