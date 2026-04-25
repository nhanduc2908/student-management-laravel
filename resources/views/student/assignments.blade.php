@extends('layouts.app')

@section('title', 'Bài tập')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Bài tập</h1>
    <div>
        <span class="badge bg-success">Đã nộp: {{ $stats['submitted'] ?? 0 }}</span>
        <span class="badge bg-warning">Chưa nộp: {{ $stats['pending'] ?? 0 }}</span>
        <span class="badge bg-danger">Trễ hạn: {{ $stats['late'] ?? 0 }}</span>
    </div>
</div>

<div class="table-responsive">
    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>Môn học</th>
                <th>Bài tập</th>
                <th>Hạn nộp</th>
                <th>Trạng thái</th>
                <th>Điểm</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
            @forelse($assignments ?? [] as $assignment)
                <tr class="{{ $assignment->is_overdue && !$assignment->submitted ? 'table-danger' : '' }}">
                    <td>{{ $assignment->course->course_name }}</td>
                    <td>{{ $assignment->title }}</td>
                    <td>{{ $assignment->due_date->format('d/m/Y') }}</td>
                    <td>
                        @if($assignment->submitted)
                            <span class="badge bg-success">
                                ✅ Đã nộp
                                @if($assignment->is_late)
                                    <span class="badge bg-warning">(Trễ)</span>
                                @endif
                            </span>
                        @elseif($assignment->is_overdue)
                            <span class="badge bg-danger">⏰ Quá hạn</span>
                        @else
                            <span class="badge bg-warning">⏳ Chưa nộp</span>
                        @endif
                    </td>
                    <td>
                        @if($assignment->submission && $assignment->submission->score)
                            {{ $assignment->submission->score }}/{{ $assignment->max_score }}
                        @else
                            --
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('student.assignments.show', $assignment->id) }}" class="btn btn-sm btn-primary">
                            <i class="fas fa-eye"></i> Xem
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Chưa có bài tập nào</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection