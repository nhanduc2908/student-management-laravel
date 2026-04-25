<div class="bg-dark text-white" id="sidebar-wrapper">
    <div class="sidebar-heading text-center py-4">
        <h4>🎓 Student Portal</h4>
        <small>{{ Auth::user()->student_id ?? 'MSSV: SV001' }}</small>
    </div>
    
    <div class="list-group list-group-flush">
        <a href="{{ route('student.dashboard') }}" class="list-group-item list-group-item-action bg-dark text-white">
            <i class="fas fa-home me-2"></i> Dashboard
        </a>
        <a href="{{ route('student.courses') }}" class="list-group-item list-group-item-action bg-dark text-white">
            <i class="fas fa-book me-2"></i> Khóa học của tôi
        </a>
        <a href="{{ route('student.schedule') }}" class="list-group-item list-group-item-action bg-dark text-white">
            <i class="fas fa-calendar-alt me-2"></i> Lịch học & thi
        </a>
        <a href="{{ route('student.register') }}" class="list-group-item list-group-item-action bg-dark text-white">
            <i class="fas fa-edit me-2"></i> Đăng ký học phần
        </a>
        <a href="{{ route('student.transcript') }}" class="list-group-item list-group-item-action bg-dark text-white">
            <i class="fas fa-chart-line me-2"></i> Bảng điểm
        </a>
        <a href="{{ route('student.finance') }}" class="list-group-item list-group-item-action bg-dark text-white">
            <i class="fas fa-credit-card me-2"></i> Học phí
            @if($unpaidFees ?? 0 > 0)
                <span class="badge bg-danger float-end">{{ number_format($unpaidFees) }}đ</span>
            @endif
        </a>
        <a href="{{ route('student.assignments') }}" class="list-group-item list-group-item-action bg-dark text-white">
            <i class="fas fa-tasks me-2"></i> Bài tập
            @if($pendingAssignments ?? 0 > 0)
                <span class="badge bg-warning float-end">{{ $pendingAssignments }}</span>
            @endif
        </a>
        <a href="{{ route('student.notifications') }}" class="list-group-item list-group-item-action bg-dark text-white">
            <i class="fas fa-bell me-2"></i> Thông báo
            @if($unreadNotifications ?? 0 > 0)
                <span class="badge bg-danger float-end">{{ $unreadNotifications }}</span>
            @endif
        </a>
        <a href="{{ route('student.messages') }}" class="list-group-item list-group-item-action bg-dark text-white">
            <i class="fas fa-envelope me-2"></i> Tin nhắn
            @if($unreadMessages ?? 0 > 0)
                <span class="badge bg-info float-end">{{ $unreadMessages }}</span>
            @endif
        </a>
        <a href="{{ route('student.forum') }}" class="list-group-item list-group-item-action bg-dark text-white">
            <i class="fas fa-comments me-2"></i> Diễn đàn lớp
        </a>
        <a href="{{ route('student.profile') }}" class="list-group-item list-group-item-action bg-dark text-white">
            <i class="fas fa-user me-2"></i> Hồ sơ
        </a>
    </div>
</div>

<style>
    #sidebar-wrapper {
        min-height: 100vh;
        margin-left: -15rem;
        transition: margin 0.25s ease-out;
        width: 15rem;
    }
    
    #wrapper.toggled #sidebar-wrapper {
        margin-left: 0;
    }
    
    #page-content-wrapper {
        min-width: 100vw;
        transition: min-width 0.25s ease-out;
    }
    
    #wrapper.toggled #page-content-wrapper {
        min-width: calc(100vw - 15rem);
    }
    
    @media (min-width: 768px) {
        #sidebar-wrapper {
            margin-left: 0;
        }
        #page-content-wrapper {
            min-width: 0;
            width: 100%;
        }
        #wrapper.toggled #sidebar-wrapper {
            margin-left: -15rem;
        }
    }
    
    .list-group-item {
        border: none;
        border-radius: 0;
        transition: all 0.3s;
    }
    
    .list-group-item:hover {
        background-color: #0d6efd !important;
        padding-left: 2rem;
    }
</style>