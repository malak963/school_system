<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use Illuminate\Http\Request;

class ClassroomController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index()
{
    $classrooms = Classroom::withCount([
        'students',
        'teachers'
    ])
    ->latest()
    ->paginate(10);

    return view(
        'classrooms.index',
        compact('classrooms')
    );
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('classrooms.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255'
            ],

            'description' => [
                'nullable',
                'string'
            ],

            'capacity' => [
                'required',
                'integer',
                'min:1'
            ],
        ]);

        Classroom::create($validated);

        return redirect()
            ->route('classrooms.index')
            ->with(
                'success',
                'Classroom created successfully.'
            );
    }

    /**
     * Display the specified resource.
     */
    public function show(Classroom $classroom)
    {
        $classroom->load([
            'students',
            'teachers'
        ]);

        return view(
            'classrooms.show',
            compact('classroom')
        );
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Classroom $classroom)
    {
        return view(
            'classrooms.edit',
            compact('classroom')
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(
        Request $request,
        Classroom $classroom
    ) {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255'
            ],

            'description' => [
                'nullable',
                'string'
            ],

            'capacity' => [
                'required',
                'integer',
                'min:1'
            ],
        ]);

        $classroom->update($validated);

        return redirect()
            ->route('classrooms.index')
            ->with(
                'success',
                'Classroom updated successfully.'
            );
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Classroom $classroom)
    {
        $classroom->delete();

        return redirect()
            ->route('classrooms.index')
            ->with(
                'success',
                'Classroom deleted successfully.'
            );
    }
}