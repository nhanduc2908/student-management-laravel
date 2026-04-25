<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Course;

class CourseSeeder extends Seeder
{
    public function run()
    {
        $courses = [
            [
                'course_code' => 'IT101',
                'course_name' => 'Nhập môn Công nghệ thông tin',
                'credits' => 3,
                'teacher_name' => 'TS. Nguyễn Văn A',
                'schedule_day' => 'Monday',
                'time_start' => '07:30',
                'time_end' => '09:30',
                'room' => 'A101',
                'max_students' => 60,
                'current_students' => 45,
                'semester' => 'HK1',
                'academic_year' => 2024,
                'description' => 'Môn học cơ bản về CNTT'
            ],
            [
                'course_code' => 'IT102',
                'course_name' => 'Lập trình Cơ bản',
                'credits' => 4,
                'teacher_name' => 'ThS. Trần Thị B',
                'schedule_day' => 'Tuesday',
                'time_start' => '09:45',
                'time_end' => '12:15',
                'room' => 'B202',
                'max_students' => 50,
                'current_students' => 50,
                'semester' => 'HK1',
                'academic_year' => 2024,
                'description' => 'Lập trình C/C++ cơ bản'
            ],
            [
                'course_code' => 'IT103',
                'course_name' => 'Cấu trúc dữ liệu',
                'credits' => 4,
                'teacher_name' => 'PGS. Lê Văn C',
                'schedule_day' => 'Wednesday',
                'time_start' => '13:00',
                'time_end' => '15:30',
                'room' => 'C303',
                'max_students' => 55,
                'current_students' => 40,
                'semester' => 'HK1',
                'academic_year' => 2024,
                'description' => 'Cấu trúc dữ liệu và giải thuật'
            ],
            [
                'course_code' => 'IT104',
                'course_name' => 'Cơ sở dữ liệu',
                'credits' => 3,
                'teacher_name' => 'TS. Phạm Thị D',
                'schedule_day' => 'Thursday',
                'time_start' => '07:30',
                'time_end' => '09:30',
                'room' => 'D404',
                'max_students' => 60,
                'current_students' => 35,
                'semester' => 'HK1',
                'academic_year' => 2024,
                'description' => 'Thiết kế và quản trị CSDL'
            ],
            [
                'course_code' => 'IT105',
                'course_name' => 'Lập trình Web',
                'credits' => 3,
                'teacher_name' => 'ThS. Hoàng Văn E',
                'schedule_day' => 'Friday',
                'time_start' => '13:00',
                'time_end' => '15:30',
                'room' => 'E505',
                'max_students' => 50,
                'current_students' => 30,
                'semester' => 'HK1',
                'academic_year' => 2024,
                'description' => 'HTML, CSS, JavaScript, PHP/Laravel'
            ],
        ];
        
        foreach ($courses as $course) {
            Course::create($course);
        }
    }
}