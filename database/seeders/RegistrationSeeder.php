<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Registration;
use App\Models\User;
use App\Models\Course;

class RegistrationSeeder extends Seeder
{
    public function run()
    {
        $student = User::where('student_id', 'SV001')->first();
        $courses = Course::all();
        
        // Đăng ký 3 môn đầu cho sinh viên SV001
        $registeredCourses = $courses->take(3);
        
        foreach ($registeredCourses as $course) {
            Registration::create([
                'student_id' => $student->id,
                'course_id' => $course->id,
                'semester' => 'HK1-2024',
                'status' => 'registered',
                'registered_date' => now()
            ]);
        }
    }
}