<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Major;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentApiController extends Controller
{
    private function validated(Request $request, ?Student $student = null): array
    {
        $d = $request->validate([
            'studentCode' => ['required', 'string', 'max:20',
                Rule::unique('students', 'student_code')->ignore($student?->id)],
            'fullName'    => ['required', 'string', 'max:255'],
            'gender'      => ['required', 'in:Male,Female'],
            'email'       => ['required', 'email',
                Rule::unique('students', 'email')->ignore($student?->id)],
            'phone'       => ['required', 'string', 'max:30'],
            'major'       => ['required', 'exists:majors,name'],
            'yearOfStudy' => ['required', 'integer', 'between:1,4'],
        ]);

        return [
            'student_code'  => $d['studentCode'],
            'full_name'     => $d['fullName'],
            'gender'        => $d['gender'],
            'email'         => $d['email'],
            'phone'         => $d['phone'],
            'major_id'      => Major::where('name', $d['major'])->value('id'),
            'year_of_study' => $d['yearOfStudy'],
        ];
    }

    public function index()
    {
        return Student::with('major')->orderBy('student_code')->get()
            ->map->toApi()->values();
    }

    public function store(Request $request)
    {
        $student = Student::create($this->validated($request));
        return response()->json($student->load('major')->toApi(), 201);
    }

    public function show(Student $student)
    {
        return response()->json($student->load('major')->toApi());
    }

    public function update(Request $request, Student $student)
    {
        $student->update($this->validated($request, $student));
        return response()->json($student->load('major')->toApi(), 200);
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return response()->json(null, 204);
    }
}