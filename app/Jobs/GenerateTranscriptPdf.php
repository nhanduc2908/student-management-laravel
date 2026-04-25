<?php

namespace App\Jobs;

use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class GenerateTranscriptPdf implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    
    protected $studentId;
    protected $semester;
    
    public function __construct($studentId, $semester)
    {
        $this->studentId = $studentId;
        $this->semester = $semester;
    }
    
    public function handle()
    {
        $student = User::find($this->studentId);
        $grades = $student->grades()->where('semester', $this->semester)->get();
        
        $pdf = Pdf::loadView('pdf.transcript', compact('student', 'grades'));
        
        $fileName = "transcripts/{$student->student_id}_{$this->semester}.pdf";
        Storage::put($fileName, $pdf->output());
        
        // Gửi thông báo cho sinh viên
        $student->notify('Bảng điểm đã sẵn sàng', 'Bảng điểm của bạn đã được tạo', 'grade', $fileName);
    }
}