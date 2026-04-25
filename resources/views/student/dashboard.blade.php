@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="row">
    <div class="col-12">
        <h1 class="mb-4">Chào mừng trở lại, {{ Auth::user()->name }}! 👋</h1>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title">Khóa học</h5>
                        <h2>{{ $stats['totalCourses'] ?? 0 }}</h2>
                        <small>đang học</small>
                    </div>
                    <i class="fas fa-book fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card bg-warning text-dark">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title">Bài tập</h5>
                        <h2>{{ $stats['pendingAssignments'] ?? 0 }}</h2>
                        <small>chưa nộp</small>
                    </div>
                    <i class="fas fa-tasks fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card bg-danger text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title">Học phí</h5>
                        <h2>{{ number_format($stats['unpaidFees'] ?? 0) }}đ</h2>
                        <small>chưa thanh toán</small>
                    </div>
                    <i class="fas fa-credit-card fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title">Điểm TB</h5>
                        <h2>{{ $stats['averageGrade'] ?? 0 }}</h2>
                        <small>/4.0</small>
                    </div>
                    <i class="fas fa-chart-line fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5>Hoạt động gần đây</h5>
            </div>
            <div class="card-body">
                <ul class="list-unstyled">
                    @forelse($recentActivities ?? [] as $activity)
                        <li class="mb-2">
                            <i class="{{ $activity['icon'] }} me-2"></i>
                            {{ $activity['message'] }}
                            <small class="text-muted float-end">{{ $activity['time'] }}</small>
                        </li>
                        <hr>
                    @empty
                        <li class="text-muted">Chưa có hoạt động nào</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5>Thông báo mới</h5>
            </div>
            <div class="card-body">
                @forelse($recentNotifications ?? [] as $notif)
                    <div class="alert alert-{{ $notif->is_read ? 'secondary' : 'info' }} mb-2">
                        <strong>{{ $notif->title }}</strong>
                        <small class="d-block text-muted">{{ $notif->created_at->diffForHumans() }}</small>
                    </div>
                @empty
                    <p class="text-muted">Không có thông báo mới</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection