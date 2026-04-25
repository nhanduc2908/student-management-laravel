<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Thống kê cá nhân
        $stats = [
            'total_courses' => $user->courses()->count(),
            'total_credits' => $user->courses()->sum('credits'),
            'average_grade' => \DB::table('grades')
                                  ->join('registrations', 'grades.registration_id', '=', 'registrations.id')
                                  ->where('registrations.student_id', $user->id)
                                  ->avg('total_grade') ?? 0
        ];
        
        return view('student.profile', compact('user', 'stats'));
    }
    
    public function update(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:15',
            'address' => 'nullable|string|max:500',
            'dob' => 'nullable|date',
            'avatar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);
        
        $data = $request->only(['name', 'phone', 'address', 'dob']);
        
        // Xử lý avatar
        if ($request->hasFile('avatar')) {
            // Xóa avatar cũ
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }
            
            $path = $request->file('avatar')->store('avatars', 'public');
            $data['avatar'] = $path;
        }
        
        $user->update($data);
        
        return redirect()->route('student.profile')
                         ->with('success', 'Cập nhật thông tin thành công');
    }
    
    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:6|confirmed'
        ]);
        
        $user = Auth::user();
        
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->with('error', 'Mật khẩu hiện tại không đúng');
        }
        
        $user->update([
            'password' => Hash::make($request->new_password)
        ]);
        
        return redirect()->route('student.profile')
                         ->with('success', 'Đổi mật khẩu thành công');
    }
}