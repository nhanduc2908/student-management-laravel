<?php

namespace App\Jobs;

use App\Models\Grade;
use App\Imports\GradesImport;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Maatwebsite\Excel\Facades\Excel;

class ProcessGradeImport implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    
    protected $filePath;
    protected $courseId;
    
    public function __construct($filePath, $courseId)
    {
        $this->filePath = $filePath;
        $this->courseId = $courseId;
    }
    
    public function handle()
    {
        Excel::import(new GradesImport($this->courseId), $this->filePath);
        
        // Xóa file sau khi import
        unlink(storage_path('app/' . $this->filePath));
    }
}