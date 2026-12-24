<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{Payment,StudentFee};
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
 public function index(){ $fees=StudentFee::with(['student','feeCategory','payments'])->latest()->paginate(12); $payments=Payment::with('studentFee.student')->latest()->take(10)->get(); return view('finance.payments',compact('fees','payments')); }
 public function store(Request $request){
  $data=$request->validate(['student_fee_id'=>'required|exists:student_fees,id','amount'=>'required|numeric|min:0.01','payment_method'=>'required','notes'=>'nullable']);
  DB::transaction(function()use($data){
   $fee=StudentFee::withSum('payments','amount')->lockForUpdate()->findOrFail($data['student_fee_id']);
   $balance=(float)$fee->amount-(float)($fee->payments_sum_amount??0);
   abort_if((float)$data['amount']>$balance,422,'Payment exceeds outstanding balance.');
   $status=(float)$data['amount']===$balance?'paid':'partial';
   Payment::create(['reference'=>'PAY-'.strtoupper(bin2hex(random_bytes(4))),'student_fee_id'=>$fee->id,'amount'=>$data['amount'],'payment_method'=>$data['payment_method'],'status'=>$status,'paid_at'=>now(),'notes'=>$data['notes']??null]);
  });
  return back()->with('success','Payment recorded successfully.');
 }
}
