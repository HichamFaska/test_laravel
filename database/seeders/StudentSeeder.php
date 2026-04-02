<?php

namespace Database\Seeders;

use App\Models\Filiere;
use App\Models\Student;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        $filiereIds = Filiere::pluck('id');

        Student::factory()
            ->count(100)
            ->make()
            ->each(function (Student $student) use ($filiereIds) {
                $student->filiere_id = $filiereIds->random();
                $student->save();
            });
    }
}
