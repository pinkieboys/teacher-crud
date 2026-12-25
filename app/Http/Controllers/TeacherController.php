<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    // READ
    public function index()
    {
        $teachers = Teacher::orderBy('id')->get();

        return view('teachers.index', compact('teachers'));
    }

    // CREATE
    public function create()
    {
        return view('teachers.create');
    }

    public function store(Request $request)
    {
        Teacher::create($this->validated($request));

        return redirect()->route('teachers.index')->with('success', 'Teacher created successfully.');
    }

    // UPDATE
    public function edit(Teacher $teacher)
    {
        return view('teachers.edit', compact('teacher'));
    }

    public function update(Request $request, Teacher $teacher)
    {
        $teacher->update($this->validated($request));

        return redirect()->route('teachers.index')->with('success', 'Teacher updated successfully.');
    }

    // DELETE
    public function delete(Teacher $teacher)
    {
        return view('teachers.delete', compact('teacher'));
    }

    public function destroy(Teacher $teacher)
    {
        $teacher->delete();

        return redirect()->route('teachers.index')->with('success', 'Teacher deleted successfully.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'full_name' => 'required|string|max:100',
            'gender'    => 'required|in:Male,Female',
            'tel'       => 'required|string|max:20',
        ]);
    }
}
