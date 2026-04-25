<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Notification;
use App\Models\User;

class NotificationSeeder extends Seeder
{
    public function run()
    {
        $student = User::where('student_id', 'SV001')->first();
        
        $notifications = [
            [
                'title' => 'Thông báo lịch thi',
                'content' => 'Lịch thi học kỳ 1 năm học 2024-2025 đã được công bố. Vui lòng kiểm tra lịch thi chi tiết.',
                'type' => 'exam',
                'link' => '/student/schedule'
            ],
            [
                'title' => 'Đăng ký học phần',
                'content' => 'Đợt đăng ký học phần bắt đầu từ ngày 01/11/2024. Vui lòng đăng ký sớm.',
                'type' => 'registration',
                'link' => '/student/register'
            ],
            [
                'title' => 'Nộp học phí',
                'content' => 'Hạn nộp học phý đợt 1 là ngày 30/11/2024.',
                'type' => 'finance',
                'link' => '/student/finance'
            ],
        ];
        
        foreach ($notifications as $notif) {
            Notification::create(array_merge($notif, [
                'user_id' => $student->id,
                'is_read' => false
            ]));
        }
    }
}