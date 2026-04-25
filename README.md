# 🎓 Student Management System - Laravel

Hệ thống quản lý sinh viên với **12 chức năng sidebar** - Laravel 10 + Bootstrap 5

---

## ⚡ Cài đặt nhanh

```bash
git clone https://github.com/nhanduc2908/student-management-laravel.git
cd student-management-laravel
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm run build
php artisan serve
```

---

## 🔐 Tài khoản mẫu

| Vai trò | Email | Mật khẩu |
|---------|-------|----------|
| Sinh viên | `student@example.com` | `123456` |
| Admin | `admin@example.com` | `123456` |

---

## 📋 12 chức năng

| # | Chức năng | Mô tả |
|---|-----------|-------|
| 1 | Dashboard | Thống kê số liệu, biểu đồ GPA |
| 2 | Khóa học | DS khóa học đã đăng ký |
| 3 | Lịch học & thi | Xem lịch theo tuần |
| 4 | Đăng ký học phần | Đăng ký/hủy môn học |
| 5 | Bảng điểm | Xem điểm, GPA, xếp loại |
| 6 | Học phí | Hóa đơn, thanh toán online |
| 7 | Bài tập | Nộp bài, xem điểm |
| 8 | Thông báo | Real-time notification |
| 9 | Tin nhắn | Chat nội bộ |
| 10 | Diễn đàn | Thảo luận theo môn |
| 11 | Hồ sơ | Cập nhật thông tin |
| 12 | Đăng xuất | Thoát hệ thống |

---

## 🛠️ Yêu cầu

- PHP ≥ 8.1
- Composer
- MySQL ≥ 5.7
- Node.js ≥ 16

---

## 📁 Cấu trúc nổi bật

```
app/Models/           # 12 Models
app/Http/Controllers/Student/  # 11 Controllers
database/migrations/  # 11 migrations
resources/views/student/  # 11 Blade views
public/js/            # 8 JavaScript files
```

---

## 📞 Liên hệ

**GitHub:** [nhanduc2908](https://github.com/nhanduc2908)

---

**⭐ Star repo nếu thấy hữu ích!**
