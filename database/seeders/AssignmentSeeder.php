<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Assignment;
use App\Models\Course;

class AssignmentSeeder extends Seeder
{
    public function run()
    {
        $courses = Course::all();
        
        $assignments = [
            ['title' => 'Bài tập 1', 'description' => 'Viết chương trình tính tổng 2 số', 'due_date' => '2024-11-15', 'max_score' => 10],
            ['title' => 'Bài tập 2', 'description' => 'Viết chương trình giải phương trình bậc 2', 'due_date' => '2024-11-30', 'max_score' => 15],
            ['title' => 'Bài tập lớn', 'description' => 'Xây dựng ứng dụng quản lý sinh viên', 'due_date' => '2024-12-20', 'max_score' => 30],
        ];
        
        foreach ($courses as $course) {
            foreach ($assignments as $assignment) {
                Assignment::create([
                    'course_id' => $course->id,
                    'title' => $assignment['title'] . ' - ' . $course->course_name,
                    'description' => $assignment['description'],
                    'due_date' => $assignment['due_date'],
                    'max_score' => $assignment['max_score']
                ]);
            }
        }
    }
}