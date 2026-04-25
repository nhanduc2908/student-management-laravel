@extends('layouts.app')

@section('title', 'Khóa học của tôi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Khóa học của tôi</h1>
</div>

<div class="row">
    @forelse($courses ?? [] as $course)
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title">{{ $course->course_name }}</h5>
                    <h6 class="card-subtitle mb-2 text-muted">{{ $course->course_code }}</h6>
                    <p class="card-text">
                        <strong>Giảng viên:</strong> {{ $course->teacher_name }}<br>
                        <strong>Tín chỉ:</strong> {{ $course->credits }}<br>
                        <strong>Lịch:</strong> {{ $course->schedule_display }}<br>
                        <strong>Phòng:</strong> {{ $course->room }}
                    </p>
                    <div class="progress mb-2">
                        <div class="progress-bar" role="progressbar" style="width: {{ $course->progress ?? 0 }}%">
                            {{ $course->progress ?? 0 }}%
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-transparent">
                    <a href="{{ route('student.courses.show', $course->id) }}" class="btn btn-primary btn-sm">
                        Xem chi tiết
                    </a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-info">
                Bạn chưa đăng ký khóa học nào. <a href="{{ route('student.register') }}">Đăng ký ngay</a>
            </div>
        </div>
    @endforelse
</div>
@endsection