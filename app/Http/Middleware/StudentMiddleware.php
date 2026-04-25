<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class StudentMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Kiểm tra người dùng đã đăng nhập chưa
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Vui lòng đăng nhập để tiếp tục');
        }
        
        // Kiểm tra role có phải student không
        if (Auth::user()->role !== 'student') {
            // Nếu là admin, chuyển hướng về trang admin
            if (Auth::user()->role === 'admin') {
                return redirect()->route('admin.dashboard')->with('error', 'Bạn không có quyền truy cập khu vực sinh viên');
            }
            
            // Nếu role không xác định
            Auth::logout();
            return redirect()->route('login')->with('error', 'Tài khoản không có quyền truy cập');
        }
        
        // Kiểm tra tài khoản có bị khóa không (nếu có trường is_active)
        if (Auth::user()->is_active === false) {
            Auth::logout();
            return redirect()->route('login')->with('error', 'Tài khoản của bạn đã bị khóa. Vui lòng liên hệ quản trị viên');
        }
        
        // Kiểm tra student_id có tồn tại không
        if (empty(Auth::user()->student_id)) {
            return redirect()->route('student.profile.edit')->with('warning', 'Vui lòng cập nhật mã số sinh viên');
        }
        
        return $next($request);
    }
}