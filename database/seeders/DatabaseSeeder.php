<?php

namespace Database\Seeders;

use App\Models\Major;
use App\Models\Student;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $majors = [];
        foreach (['IT', 'CS', 'Math', 'Physics', 'English'] as $name) {
            $majors[$name] = Major::create(['name' => $name]);
        }

        $rows = [
            ['ST001', 'Sok Dara',       'Male',   'IT',      1],
            ['ST002', 'Chan Sreyneang', 'Female', 'CS',      2],
            ['ST003', 'Vann Rithy',     'Male',   'Math',    3],
            ['ST004', 'Kim Sophea',     'Female', 'English', 4],
            ['ST005', 'Lim Vuthy',      'Male',   'Physics', 2],
            ['ST006', 'Heng Malis',     'Female', 'IT',      3],
        ];

        foreach ($rows as [$code, $name, $gender, $major, $year]) {
            Student::create([
                'student_code'  => $code,
                'full_name'     => $name,
                'gender'        => $gender,
                'email'         => strtolower($code) . '@example.com',
                'phone'         => '012' . random_int(100000, 999999),
                'major_id'      => $majors[$major]->id,
                'year_of_study' => $year,
            ]);
        }
    }
}