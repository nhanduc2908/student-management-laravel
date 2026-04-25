<?php

namespace App\Traits;

use Illuminate\Support\Facades\Log;

trait HasAuditLog
{
    public static function bootHasAuditLog()
    {
        static::created(function ($model) {
            $model->logActivity('created');
        });
        
        static::updated(function ($model) {
            $model->logActivity('updated');
        });
        
        static::deleted(function ($model) {
            $model->logActivity('deleted');
        });
    }
    
    public function logActivity($action)
    {
        Log::channel('audit')->info($action, [
            'model' => get_class($this),
            'id' => $this->id,
            'user_id' => auth()->id(),
            'ip' => request()->ip(),
            'data' => $this->getDirty()
        ]);
    }
}