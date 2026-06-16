@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-8">
    <div>
        <h1 class="text-4xl font-bold text-[#1E3A5F]">Classrooms</h1>
        <p class="text-slate-500 mt-2">Manage all classrooms</p>
    </div>

    <div class="flex gap-3">
        <a href="{{ route('students.index') }}"
           class="bg-[#1E3A5F] hover:bg-[#16304D] text-white px-5 py-3 rounded-xl shadow">
            Students
        </a>

        <a href="{{ route('teachers.index') }}"
           class="bg-[#C9A227] hover:bg-[#B28E1F] text-white px-5 py-3 rounded-xl shadow">
            Teachers
        </a>

        <a href="{{ route('classrooms.create') }}"
           class="bg-emerald-700 hover:bg-emerald-800 text-white px-5 py-3 rounded-xl shadow">
            Add Classroom
        </a>
    </div>
</div>

@if(session('success'))
<div class="mb-6 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 p-4">
    {{ session('success') }}
</div>
@endif

<div class="bg-white rounded-3xl shadow-lg border border-slate-200 overflow-hidden">
    <table class="w-full">
        <thead class="bg-[#1E3A5F] text-white">
            <tr>
                <th class="p-4 text-left">Name</th>
                <th class="p-4 text-left">Description</th>
                <th class="p-4 text-center">Capacity</th>
                <th class="p-4 text-center">Students</th>
                <th class="p-4 text-center">Teachers</th>
                <th class="p-4 text-center">Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse($classrooms as $classroom)
            <tr class="border-b hover:bg-[#F8FAFC] transition">
                <td class="p-4 font-medium">{{ $classroom->name }}</td>
                <td class="p-4 text-slate-600">{{ Str::limit($classroom->description, 50) }}</td>
                <td class="p-4 text-center">{{ $classroom->capacity }}</td>

                <td class="p-4 text-center text-[#1E3A5F] font-semibold">
                    {{ $classroom->students_count }}
                </td>

                <td class="p-4 text-center text-[#C9A227] font-semibold">
                    {{ $classroom->teachers_count }}
                </td>

                <td class="p-4">
                    <div class="flex justify-center gap-2">
                        <a href="{{ route('classrooms.show', $classroom) }}"
                           class="px-4 py-2 bg-[#C9A227] hover:bg-[#B28E1F] text-white rounded-xl transition">
                            View
                        </a>

                        <a href="{{ route('classrooms.edit', $classroom) }}"
                           class="px-4 py-2 bg-[#1E3A5F] hover:bg-[#16304D] text-white rounded-xl transition">
                            Edit
                        </a>

                        <form action="{{ route('classrooms.destroy', $classroom) }}" method="POST"
                              onsubmit="return confirm('Delete classroom?')">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="px-4 py-2 bg-red-700 hover:bg-red-800 text-white rounded-xl transition">
                                Delete
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center p-10 text-slate-500">
                    No classrooms found
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">
    {{ $classrooms->links() }}
</div>
@endsection