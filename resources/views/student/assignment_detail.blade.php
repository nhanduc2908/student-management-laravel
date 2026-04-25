@extends('layouts.app')

@section('title', $assignment->title)

@section('content')
<div class="card">
    <div class="card-header">
        <h3>{{ $assignment->title }}</h3>
        <small class="text-muted">Môn: {{ $assignment->course->course_name }}</small>
    </div>
    <div class="card-body">
        <div class="row mb-4">
            <div class="col-md-6">
                <p><strong>📅 Hạn nộp:</strong> {{ $assignment->due_date->format('d/m/Y H:i') }}</p>
                <p><strong>📊 Điểm tối đa:</strong> {{ $assignment->max_score }}</p>
                <p><strong>⏰ Trạng thái:</strong> 
                    @if($assignment->is_overdue)
                        <span class="badge bg-danger">Đã quá hạn</span>
                    @else
                        <span class="badge bg-success">Còn {{ $assignment->days_remaining }} ngày</span>
                    @endif
                </p>
            </div>
        </div>
        
        <div class="mb-4">
            <h5>Mô tả bài tập</h5>
            <div class="border p-3 bg-light">
                {!! nl2br(e($assignment->description)) !!}
            </div>
        </div>
        
        @if($assignment->file_url)
            <div class="mb-4">
                <h5>Tài liệu đính kèm</h5>
                <a href="{{ asset('storage/' . $assignment->file_url) }}" class="btn btn-sm btn-info" target="_blank">
                    <i class="fas fa-download"></i> Tải tài liệu
                </a>
            </div>
        @endif
        
        @if($submission)
            <div class="alert alert-info">
                <h5>Bài đã nộp</h5>
                <p><strong>Ngày nộp:</strong> {{ $submission->created_at->format('d/m/Y H:i') }}</p>
                <p><strong>File:</strong> <a href="{{ $submission->file_url }}" target="_blank">Xem file đã nộp</a></p>
                @if($submission->comment)
                    <p><strong>Ghi chú:</strong> {{ $submission->comment }}</p>
                @endif
                @if($submission->score)
                    <p><strong>Điểm:</strong> {{ $submission->score }}/{{ $assignment->max_score }}</p>
                    @if($submission->feedback)
                        <p><strong>Nhận xét:</strong> {{ $submission->feedback }}</p>
                    @endif
                @endif
            </div>
        @else
            <form action="{{ route('student.assignments.upload', $assignment->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label for="file" class="form-label">Chọn file nộp bài (PDF, DOC, DOCX, ZIP - tối đa 10MB)</label>
                    <input type="file" class="form-control @error('file') is-invalid @enderror" id="file" name="file" required>
                    @error('file')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="comment" class="form-label">Ghi chú (nếu có)</label>
                    <textarea class="form-control" id="comment" name="comment" rows="3"></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Nộp bài</button>
            </form>
        @endif
    </div>
</div>
@endsection