<?php

namespace App\Http\Controllers;

use App\Models\{Attendance,Payment,SchoolClass,Student,StudentFee,Subject,Teacher};
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today=Carbon::today();
        $pending=StudentFee::withSum('payments','amount')->get()->sum(fn($fee)=>max(0,(float)$fee->amount-(float)($fee->payments_sum_amount??0)));
        return view('dashboard',['totalStudents'=>Student::count(),'totalTeachers'=>Teacher::count(),'totalClasses'=>SchoolClass::count(),'totalSubjects'=>Subject::count(),'presentToday'=>Attendance::whereDate('attendance_date',$today)->where('status','present')->count(),'absentToday'=>Attendance::whereDate('attendance_date',$today)->where('status','absent')->count(),'totalRevenue'=>Payment::sum('amount'),'pendingPayments'=>$pending,'recentStudents'=>Student::latest()->take(5)->get()]);
    }
}
