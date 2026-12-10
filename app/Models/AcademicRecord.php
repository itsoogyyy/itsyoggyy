<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AcademicRecord extends Model
{
    protected $fillable = [
        'student_id',
        'subject',
        'term',
        'exam_score',
        'general_average',
        'attendance',
    ];

    protected function casts(): array
    {
        return [
            'exam_score' => 'float',
            'general_average' => 'float',
            'attendance' => 'float',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }
}
