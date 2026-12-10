<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    protected $fillable = [
        'student_number',
        'name',
        'email',
        'phone',
        'program',
        'year_level',
        'risk_sms_sent_at',
        'risk_sms_status',
    ];

    protected function casts(): array
    {
        return [
            'risk_sms_sent_at' => 'datetime',
        ];
    }

    public function academicRecords(): HasMany
    {
        return $this->hasMany(AcademicRecord::class);
    }

    public function generalAverage(): float
    {
        $average = $this->academicRecords()->avg('general_average');

        return $average === null ? 0 : (float) $average;
    }

    public function examAverage(): float
    {
        $average = $this->academicRecords()->avg('exam_score');

        return $average === null ? 0 : (float) $average;
    }

    public function attendanceAverage(): float
    {
        $average = $this->academicRecords()->avg('attendance');

        return $average === null ? 0 : (float) $average;
    }

    public function riskLevel(): string
    {
        $generalAverage = $this->generalAverage();
        $examAverage = $this->examAverage();
        $attendance = $this->attendanceAverage();

        if ($generalAverage < 75 || $examAverage < 75 || $attendance < 75) {
            return 'High Risk';
        }

        if ($generalAverage < 85 || $examAverage < 85 || $attendance < 85) {
            return 'At Risk';
        }

        return 'On Track';
    }
}
