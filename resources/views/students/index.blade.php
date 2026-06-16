@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-8">
    <div>
        <h1 class="text-4xl font-bold text-[#1E3A5F]">Students</h1>
        <p class="text-slate-500 mt-2">Manage all students</p>
    </div>

    <a href="{{ route('students.create') }}"
       class="bg-emerald-700 hover:bg-emerald-800 text-white px-6 py-3 rounded-xl shadow-lg transition">
        Add Student
    </a>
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
                <th class="p-4 text-left">Email</th>
                <th class="p-4 text-left">Birth Date</th>
                <th class="p-4 text-left">Phone</th>
                <th class="p-4 text-left">Classroom</th>
                <th class="p-4 text-center">Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse($students as $student)
            <tr class="border-b hover:bg-[#F8FAFC] transition">
                <td class="p-4 font-medium">{{ $student->name }}</td>
                <td class="p-4 text-slate-600">{{ $student->email }}</td>
                <td class="p-4 text-slate-600">
                    {{ $student->birth_date ? \Carbon\Carbon::parse($student->birth_date)->format('Y-m-d') : '—' }}
                </td>
                <td class="p-4 text-slate-600">{{ $student->phone ?? '—' }}</td>
                <td class="p-4 text-slate-600">{{ $student->classroom->name ?? '—' }}</td>

                <td class="p-4">
                    <div class="flex justify-center gap-2">
                        <a href="{{ route('students.show', $student) }}"
                           class="px-4 py-2 bg-[#C9A227] hover:bg-[#B28E1F] text-white rounded-xl transition">
                            View
                        </a>

                        <a href="{{ route('students.edit', $student) }}"
                           class="px-4 py-2 bg-[#1E3A5F] hover:bg-[#16304D] text-white rounded-xl transition">
                            Edit
                        </a>

                        <form action="{{ route('students.destroy', $student) }}" method="POST"
                              onsubmit="return confirm('Delete this student?')">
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
                    No students found
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">
    {{ $students->links() }}
</div>
@endsection