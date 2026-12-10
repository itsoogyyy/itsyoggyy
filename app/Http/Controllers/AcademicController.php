<?php

namespace App\Http\Controllers;

use App\Models\AcademicRecord;
use App\Models\Student;
use App\Services\AcademicRiskAnalyzer;
use App\Services\StudentRiskSmsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AcademicController extends Controller
{
    public function __construct(
        private readonly AcademicRiskAnalyzer $riskAnalyzer,
        private readonly StudentRiskSmsService $smsService,
    ) {}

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

        $riskAnalyses = $students->mapWithKeys(fn (Student $student) => [
            $student->id => $this->riskAnalyzer->analyze($student),
        ]);

        return view('products.index', compact('students', 'counts', 'riskAnalyses'));
    }

    public function create(): View
    {
        return view('products.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $studentData = $request->validate([
            'student_number' => ['required', 'string', 'max:30', 'unique:students,student_number'],
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', 'unique:students,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'program' => ['required', 'string', 'max:100'],
            'year_level' => ['required', 'string', 'max:30'],
            'subject' => ['required', 'string', 'max:100'],
            'term' => ['required', 'string', 'max:50'],
            'exam_score' => ['required', 'numeric', 'between:0,100'],
            'general_average' => ['required', 'numeric', 'between:0,100'],
            'attendance' => ['required', 'numeric', 'between:0,100'],
        ]);

        $student = Student::create($request->only('student_number', 'name', 'email', 'phone', 'program', 'year_level'));

        AcademicRecord::create([
            'student_id' => $student->id,
            'subject' => $studentData['subject'],
            'term' => $studentData['term'],
            'exam_score' => $studentData['exam_score'],
            'general_average' => $studentData['general_average'],
            'attendance' => $studentData['attendance'],
        ]);

        $this->evaluateAndWarn($student);

        return redirect()->route('students.show', $student)->with('success', 'Student record created and academic risk analyzed.');
    }

    public function show(Student $student): View
    {
        $student->load('academicRecords');
        $riskAnalysis = $this->riskAnalyzer->analyze($student);

        return view('products.show', compact('student', 'riskAnalysis'));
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
        $this->evaluateAndWarn($student);

        return redirect()->route('students.show', $student)->with('success', 'Academic record added and risk analyzed.');
    }

    public function sendWarning(Student $student): RedirectResponse
    {
        $analysis = $this->riskAnalyzer->analyze($student);

        if ($analysis['level'] === 'On Track') {
            return redirect()->route('students.show', $student)
                ->with('success', 'AI analysis found this student on track. No warning was sent.');
        }

        $message = $this->riskAnalyzer->warningMessage($student, $analysis);
        $sent = $this->smsService->sendWarning($student, $message);
        $status = $student->fresh()->risk_sms_status;

        $successMessage = $sent
            ? "AI warning processed for {$student->phone}. Status: {$status}."
            : 'Warning could not be sent. Check the student mobile number and SMS status.';

        return redirect()->route('students.show', $student)->with('success', $successMessage);
    }

    private function evaluateAndWarn(Student $student): void
    {
        $analysis = $this->riskAnalyzer->analyze($student);

        if ($analysis['level'] === 'On Track') {
            $student->update(['risk_sms_status' => 'No warning needed']);

            return;
        }

        $message = $this->riskAnalyzer->warningMessage($student, $analysis);
        $this->smsService->sendWarning($student, $message);
    }
}
