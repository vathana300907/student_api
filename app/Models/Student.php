<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_code', 'full_name', 'gender', 'email',
        'phone', 'major_id', 'year_of_study',
    ];

    public function major()
    {
        return $this->belongsTo(Major::class, 'major_id', 'id');
    }

    // JSON ដែល Flutter ត្រូវការ (camelCase, major ជាអក្សរ)
    public function toApi(): array
    {
        return [
            'id'          => $this->id,
            'studentCode' => $this->student_code,
            'fullName'    => $this->full_name,
            'gender'      => $this->gender,
            'email'       => $this->email,
            'phone'       => $this->phone,
            'major'       => $this->major?->name,
            'yearOfStudy' => $this->year_of_study,
        ];
    }
}