<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{Attendance,Payment,Student};
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
 public function index(){ return view('reports.index',['studentCount'=>Student::count(),'attendanceCount'=>Attendance::count(),'paymentCount'=>Payment::count(),'revenue'=>Payment::sum('amount')]); }
 public function studentsCsv(): StreamedResponse
 {
     $filename='student-report-'.$this->timestamp().'.csv';
     return response()->streamDownload(function(){
         $out=fopen('php://output','w');
         fputcsv($out,['Student ID','First Name','Last Name','Gender','Class','Academic Year','Status']);
         Student::with(['schoolClass','academicYear'])->chunk(200,function($students)use($out){
             foreach($students as $student){
                 fputcsv($out,[$student->student_id,$student->first_name,$student->last_name,$student->gender,$student->schoolClass?->name,$student->academicYear?->name,$student->status]);
             }
         });
         fclose($out);
     },$filename,['Content-Type'=>'text/csv']);
 }
 public function paymentsCsv(): StreamedResponse
 {
     $filename='payment-report-'.$this->timestamp().'.csv';
     return response()->streamDownload(function(){
         $out=fopen('php://output','w');
         fputcsv($out,['Reference','Student','Fee','Amount','Method','Status','Paid At']);
         Payment::with('studentFee.student','studentFee.feeCategory')->chunk(200,function($payments)use($out){
             foreach($payments as $payment){
                 fputcsv($out,[$payment->reference,$payment->studentFee?->student?->full_name,$payment->studentFee?->feeCategory?->name,$payment->amount,$payment->payment_method,$payment->status,$payment->paid_at?->format('Y-m-d H:i:s')]);
             }
         });
         fclose($out);
     },$filename,['Content-Type'=>'text/csv']);
 }
 public function printStudents()
 {
     $students=Student::with(['schoolClass','academicYear'])->latest()->get();
     return view('reports.print-students',compact('students'));
 }
 private function timestamp(): string { return now()->format('Ymd-His'); }
}
