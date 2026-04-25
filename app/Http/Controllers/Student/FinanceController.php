<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FinanceController extends Controller
{
    public function index()
    {
        $studentId = Auth::id();
        
        // Lấy thông tin học phí
        $invoices = $this->getInvoices($studentId);
        
        $summary = [
            'total_amount' => $invoices->sum('amount'),
            'paid_amount' => $invoices->where('status', 'paid')->sum('amount'),
            'unpaid_amount' => $invoices->where('status', 'unpaid')->sum('amount'),
            'overdue_amount' => $invoices->where('status', 'overdue')->sum('amount')
        ];
        
        // Lịch sử giao dịch
        $transactions = $this->getTransactions($studentId);
        
        return view('student.finance', compact('invoices', 'summary', 'transactions'));
    }
    
    private function getInvoices($studentId)
    {
        return \DB::table('invoices')
            ->where('student_id', $studentId)
            ->orderBy('due_date', 'asc')
            ->get();
    }
    
    private function getTransactions($studentId)
    {
        return \DB::table('transactions')
            ->where('student_id', $studentId)
            ->orderBy('created_at', 'desc')
            ->get();
    }
    
    public function payment(Request $request, $invoiceId)
    {
        $request->validate([
            'payment_method' => 'required|in:banking,momo,vnpay,cash'
        ]);
        
        // Xử lý thanh toán (tích hợp cổng thanh toán)
        // ...
        
        return redirect()->route('student.finance')->with('success', 'Thanh toán thành công!');
    }
}