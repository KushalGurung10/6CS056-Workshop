<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function index()
    {
        return view('student.list');
    }

    public function create()
    {
        return view('student.create');
    }

    public function store(Request $request)
    {
        $student = Student::create(
            $request->validate($this->rules())
        );

        return redirect()
            ->route('students.index')
            ->with('success', "Student {$student->name} created successfully!");
    }

    public function show(Student $student)
    {
        return view('student.detail', [
            'student' => $student,
        ]);
    }

    public function edit(Student $student)
    {
        return view('student.edit', [
            'student' => $student,
        ]);
    }

    public function update(Request $request, Student $student)
    {
        $student->update(
            $request->validate($this->rules($student))
        );

        return redirect()
            ->route('students.show', $student)
            ->with('success', 'Student updated successfully!');
    }

    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()
            ->route('students.index')
            ->with('success', 'Student deleted successfully!');
    }

    private function rules($student = null): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('students', 'name')->ignore($student?->id),
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('students', 'email')->ignore($student?->id),
            ],

            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'date_of_birth' => 'nullable|date',
        ];
    }

    public function data(Request $request)
    {
        // Get the search term
        $search = $request->input('search');

        // Get the requested page
        $page = $request->input('page', 1);

        // Students per page
        $perPage = 10;

        // Create a Student query
        $query = Student::query();

        // Apply search condition
        if ($search) {
            $query->where('name', 'like', "%{$search}%");
        }

        // Get total number of students
        $total = $query->count();

        // Apply pagination in ascending ID order
        $students = $query
            ->orderBy('id', 'asc')
            ->skip(($page - 1) * $perPage)
            ->take($perPage)
            ->get();

        // Calculate last page
        $lastPage = max(1, ceil($total / $perPage));

        // Return JSON response
        return response()->json([
            'students' => $students,
            'current_page' => (int) $page,
            'last_page' => $lastPage,
        ]);
    }
}
