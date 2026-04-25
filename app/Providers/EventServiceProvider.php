<?php

namespace App\Providers;

use App\Events\AssignmentSubmitted;
use App\Events\CourseRegistered;
use App\Listeners\SendAssignmentNotification;
use App\Listeners\UpdateCourseQuota;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        Registered::class => [
            SendEmailVerificationNotification::class,
        ],
        AssignmentSubmitted::class => [
            SendAssignmentNotification::class,
        ],
        CourseRegistered::class => [
            UpdateCourseQuota::class,
        ],
    ];
    
    public function boot()
    {
        //
    }
}