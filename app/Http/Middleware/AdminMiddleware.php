<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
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
        
        // Kiểm tra role có phải admin không
        if (Auth::user()->role !== 'admin') {
            // Nếu là student, chuyển hướng về trang student
            if (Auth::user()->role === 'student') {
                return redirect()->route('student.dashboard')->with('error', 'Bạn không có quyền truy cập khu vực quản trị');
            }
            
            // Nếu role không xác định
            Auth::logout();
            return redirect()->route('login')->with('error', 'Tài khoản không có quyền truy cập');
        }
        
        // Kiểm tra admin có bị khóa không
        if (Auth::user()->is_active === false) {
            Auth::logout();
            return redirect()->route('login')->with('error', 'Tài khoản quản trị đã bị khóa');
        }
        
        // Log hoạt động của admin (tuỳ chọn)
        $this->logAdminActivity($request);
        
        return $next($request);
    }
    
    /**
     * Ghi log hoạt động của admin
     */
    private function logAdminActivity(Request $request): void
    {
        // Chỉ ghi log cho các method POST, PUT, PATCH, DELETE
        $methods = ['POST', 'PUT', 'PATCH', 'DELETE'];
        
        if (in_array($request->method(), $methods)) {
            \Illuminate\Support\Facades\Log::channel('admin')->info('Admin Activity', [
                'admin_id' => Auth::id(),
                'admin_name' => Auth::user()->name,
                'method' => $request->method(),
                'url' => $request->fullUrl(),
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'input' => $request->except(['password', 'password_confirmation'])
            ]);
        }
    }
}