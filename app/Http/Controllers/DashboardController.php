<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $summary = [
            'students' => Student::query()->count(),
            'teachers' => Teacher::query()->count(),
            'classrooms' => Classroom::query()->count(),
            'capacity' => Classroom::query()->sum('capacity'),
        ];

        $recentStudents = Student::query()
            ->select([
                'id',
                'name',
                'email',
                'classroom_id',
                'created_at',
            ])
            ->with('classroom:id,name')
            ->latest()
            ->take(5)
            ->get();

        $busyClassrooms = Classroom::query()
            ->select([
                'id',
                'name',
                'capacity',
            ])
            ->withCount([
                'students',
                'teachers',
            ])
            ->orderByDesc('students_count')
            ->orderBy('name')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'summary',
            'recentStudents',
            'busyClassrooms'
        ));
    }
}
