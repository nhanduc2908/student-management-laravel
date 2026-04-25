<?php

namespace App\Jobs;

use App\Models\User;
use App\Mail\BulkMail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendBulkEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    
    protected $recipients;
    protected $subject;
    protected $content;
    
    public function __construct($recipients, $subject, $content)
    {
        $this->recipients = $recipients;
        $this->subject = $subject;
        $this->content = $content;
    }
    
    public function handle()
    {
        foreach ($this->recipients as $email) {
            Mail::to($email)->send(new BulkMail($this->subject, $this->content));
        }
    }
}