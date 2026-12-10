<?php

namespace Database\Seeders;

use App\Models\AcademicRecord;
use App\Models\Student;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $students = [
            ['student_number' => '2026-001', 'name' => 'Alicia Santos', 'email' => 'alicia.santos@example.com', 'program' => 'BS Computer Science', 'year_level' => '3rd Year', 'exam_score' => 91, 'general_average' => 89, 'attendance' => 96],
            ['student_number' => '2026-002', 'name' => 'Marco Reyes', 'email' => 'marco.reyes@example.com', 'program' => 'BS Information Technology', 'year_level' => '2nd Year', 'exam_score' => 82, 'general_average' => 81, 'attendance' => 88],
            ['student_number' => '2026-003', 'name' => 'Kyla Mendoza', 'email' => 'kyla.mendoza@example.com', 'program' => 'BS Accountancy', 'year_level' => '1st Year', 'exam_score' => 68, 'general_average' => 72, 'attendance' => 81],
            ['student_number' => '2026-004', 'name' => 'Nathan Cruz', 'email' => 'nathan.cruz@example.com', 'program' => 'BS Engineering', 'year_level' => '4th Year', 'exam_score' => 94, 'general_average' => 92, 'attendance' => 98],
            ['student_number' => '2026-005', 'name' => 'Sofia Garcia', 'email' => 'sofia.garcia@example.com', 'program' => 'BS Psychology', 'year_level' => '2nd Year', 'exam_score' => 77, 'general_average' => 79, 'attendance' => 72],
            ['student_number' => '2026-006', 'name' => 'Gabriel Torres', 'email' => 'gabriel.torres@example.com', 'program' => 'BS Business Administration', 'year_level' => '3rd Year', 'exam_score' => 87, 'general_average' => 86, 'attendance' => 90],
        ];

        foreach ($students as $studentData) {
            $student = Student::updateOrCreate(
                ['student_number' => $studentData['student_number']],
                collect($studentData)->only(['name', 'email', 'program', 'year_level'])->all(),
            );

            AcademicRecord::updateOrCreate(
                ['student_id' => $student->id, 'subject' => 'General Subjects', 'term' => 'First Semester'],
                collect($studentData)->only(['exam_score', 'general_average', 'attendance'])->all(),
            );
        }
    }
}
