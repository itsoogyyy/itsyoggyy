<?php

namespace App\Http\Controllers;

use App\Models\AcademicRecord;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AcademicController extends Controller
{
    public function index(Request $request): View
    {
        $query = Student::with('academicRecords');

        if ($search = $request->string('search')->toString()) {
            $query->where(function ($builder) use ($search) {
                $builder->where('name', 'like', "%{$search}%")
                    ->orWhere('student_number', 'like', "%{$search}%")
                    ->orWhere('program', 'like', "%{$search}%");
            });
        }

        $students = $query->orderBy('name')->get();

        $counts = [
            'high' => $students->filter(fn (Student $student) => $student->riskLevel() === 'High Risk')->count(),
            'atRisk' => $students->filter(fn (Student $student) => $student->riskLevel() === 'At Risk')->count(),
            'onTrack' => $students->filter(fn (Student $student) => $student->riskLevel() === 'On Track')->count(),
        ];

        $programs = Student::distinct()->orderBy('program')->pluck('program');

        return view('academic.index', compact('students', 'counts', 'programs'));
    }

    public function create(): View
    {
        return view('academic.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $studentData = $request->validate([
            'student_number' => ['required', 'string', 'max:30', 'unique:students,student_number'],
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', 'unique:students,email'],
            'program' => ['required', 'string', 'max:100'],
            'year_level' => ['required', 'string', 'max:30'],
            'subject' => ['required', 'string', 'max:100'],
            'term' => ['required', 'string', 'max:50'],
            'exam_score' => ['required', 'numeric', 'between:0,100'],
            'general_average' => ['required', 'numeric', 'between:0,100'],
            'attendance' => ['required', 'numeric', 'between:0,100'],
        ]);

        $student = Student::create($request->only('student_number', 'name', 'email', 'program', 'year_level'));

        AcademicRecord::create([
            'student_id' => $student->id,
            'subject' => $studentData['subject'],
            'term' => $studentData['term'],
            'exam_score' => $studentData['exam_score'],
            'general_average' => $studentData['general_average'],
            'attendance' => $studentData['attendance'],
        ]);

        return redirect()->route('students.show', $student)->with('success', 'Student record created.');
    }

    public function show(Student $student): View
    {
        $student->load('academicRecords');

        return view('academic.show', compact('student'));
    }

    public function addRecord(Request $request, Student $student): RedirectResponse
    {
        $data = $request->validate([
            'subject' => ['required', 'string', 'max:100'],
            'term' => ['required', 'string', 'max:50'],
            'exam_score' => ['required', 'numeric', 'between:0,100'],
            'general_average' => ['required', 'numeric', 'between:0,100'],
            'attendance' => ['required', 'numeric', 'between:0,100'],
        ]);

        $student->academicRecords()->create($data);

        return redirect()->route('students.show', $student)->with('success', 'Academic record added.');
    }
}
