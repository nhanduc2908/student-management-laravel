<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Tạo admin
        User::create([
            'student_id' => null,
            'name' => 'Quản trị viên',
            'email' => 'admin@example.com',
            'password' => Hash::make('123456'),
            'phone' => '0900123456',
            'role' => 'admin',
            'is_active' => true
        ]);
        
        // Tạo sinh viên mẫu
        $students = [
            [
                'student_id' => 'SV001',
                'name' => 'Nguyễn Văn An',
                'email' => 'nguyenvana@student.edu',
                'phone' => '0900000001',
                'address' => 'Hà Nội',
                'dob' => '2000-01-15'
            ],
            [
                'student_id' => 'SV002',
                'name' => 'Trần Thị Bình',
                'email' => 'tranthibinh@student.edu',
                'phone' => '0900000002',
                'address' => 'Hải Phòng',
                'dob' => '2000-03-20'
            ],
            [
                'student_id' => 'SV003',
                'name' => 'Lê Văn Cường',
                'email' => 'levancuong@student.edu',
                'phone' => '0900000003',
                'address' => 'Đà Nẵng',
                'dob' => '2000-05-10'
            ],
        ];
        
        foreach ($students as $student) {
            User::create(array_merge($student, [
                'password' => Hash::make('123456'),
                'role' => 'student',
                'is_active' => true
            ]));
        }
    }
}