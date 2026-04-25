<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class StudentResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'student_id' => $this->student_id,
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'avatar' => $this->avatar_url,
            'gpa' => $this->calculateGPA(),
            'total_credits' => $this->courses()->sum('credits'),
            'registered_courses_count' => $this->courses()->count(),
            'created_at' => $this->created_at,
        ];
    }
}