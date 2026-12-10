<?php

namespace App\Services;

use App\Models\Student;

class AcademicRiskAnalyzer
{
    public function analyze(Student $student): array
    {
        $generalAverage = $student->generalAverage();
        $examAverage = $student->examAverage();
        $attendance = $student->attendanceAverage();

        $riskScore = round(($generalAverage * 0.45) + ($examAverage * 0.40) + ($attendance * 0.15), 1);

        if ($riskScore < 75 || $generalAverage < 75 || $examAverage < 75 || $attendance < 75) {
            $level = 'High Risk';
        } elseif ($riskScore < 85 || $generalAverage < 85 || $examAverage < 85 || $attendance < 85) {
            $level = 'At Risk';
        } else {
            $level = 'On Track';
        }

        $reasons = [];

        if ($generalAverage < 75) {
            $reasons[] = 'general average below 75%';
        } elseif ($generalAverage < 85) {
            $reasons[] = 'general average needs improvement';
        }

        if ($examAverage < 75) {
            $reasons[] = 'exam average below 75%';
        } elseif ($examAverage < 85) {
            $reasons[] = 'exam performance needs improvement';
        }

        if ($attendance < 75) {
            $reasons[] = 'attendance below 75%';
        } elseif ($attendance < 85) {
            $reasons[] = 'attendance needs improvement';
        }

        return [
            'level' => $level,
            'score' => $riskScore,
            'general_average' => $generalAverage,
            'exam_average' => $examAverage,
            'attendance' => $attendance,
            'reasons' => $reasons,
        ];
    }

    public function warningMessage(Student $student, array $analysis): string
    {
        $reasonText = $analysis['reasons'] === []
            ? 'academic performance has declined'
            : implode(', ', $analysis['reasons']);

        return "SPUP academic warning: {$student->name}, you are {$analysis['level']} with a risk score of {$analysis['score']}%. Your {$reasonText}. Please contact your academic adviser.";
    }
}
