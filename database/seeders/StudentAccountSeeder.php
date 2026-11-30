<?php

namespace Database\Seeders;

use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class StudentAccountSeeder extends Seeder
{
    public function run(): void
    {
        $students = Student::query()->orderBy('id')->get();

        foreach ($students as $index => $student) {
            if ($student->user_id) {
                continue;
            }

            $email = $index === 0
                ? 'siswa@saungacademy.id'
                : strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $student->nis)) . '@saungacademy.id';

            $user = User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => $student->full_name,
                    'password' => Hash::make('SiswaSaung!26'),
                    'role' => 'student',
                ],
            );

            $student->update(['user_id' => $user->id]);
        }
    }
}