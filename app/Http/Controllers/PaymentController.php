<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\StudentFee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PaymentController extends Controller
{
    public function index()
    {
        $fees = StudentFee::with(['student', 'feeCategory', 'payments'])->latest()->paginate(12);
        $payments = Payment::with(['studentFee.student', 'studentFee.feeCategory'])->latest()->paginate(10);

        return view('finance.payments', compact('fees', 'payments'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'student_fee_id' => 'required|exists:student_fees,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'required|in:cash,bank_transfer,card',
            'notes' => 'nullable|string|max:2000',
        ]);
        DB::transaction(function () use ($data) {
            $fee = StudentFee::withSum('payments', 'amount')->lockForUpdate()->findOrFail($data['student_fee_id']);
            $balance = (float) $fee->amount - (float) ($fee->payments_sum_amount ?? 0);
            abort_if((float) $data['amount'] > $balance, 422, __('Payment exceeds outstanding balance.'));
            $status = (float) $data['amount'] === $balance ? 'paid' : 'partial';
            Payment::create(['reference' => 'PAY-'.strtoupper(bin2hex(random_bytes(4))), 'student_fee_id' => $fee->id, 'amount' => $data['amount'], 'payment_method' => $data['payment_method'], 'status' => $status, 'paid_at' => now(), 'notes' => $data['notes'] ?? null]);
        });

        return back()->with('success', __('Payment recorded successfully.'));
    }

    public function update(Request $request, Payment $payment)
    {
        $data = $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'required|in:cash,bank_transfer,card',
            'paid_at' => 'nullable|date',
            'notes' => 'nullable|string|max:2000',
        ]);

        DB::transaction(function () use ($data, $payment) {
            $studentFee = StudentFee::query()->lockForUpdate()->findOrFail($payment->student_fee_id);
            $lockedPayment = Payment::query()->lockForUpdate()->findOrFail($payment->id);
            $otherPaymentsAmount = $studentFee->payments()
                ->where('id', '!=', $lockedPayment->id)
                ->sum('amount');
            $availableBalance = (float) $studentFee->amount - (float) $otherPaymentsAmount;

            if ((float) $data['amount'] > $availableBalance) {
                throw ValidationException::withMessages([
                    'amount' => __('Payment exceeds outstanding balance.'),
                ]);
            }

            $lockedPayment->update($data);
            $this->recalculatePaymentStatuses($studentFee);
        });

        return back()->with('success', __('Payment updated successfully.'));
    }

    public function destroy(Payment $payment)
    {
        DB::transaction(function () use ($payment) {
            $studentFee = StudentFee::query()->lockForUpdate()->findOrFail($payment->student_fee_id);
            $payment = Payment::query()->lockForUpdate()->findOrFail($payment->id);
            $payment->delete();

            $this->recalculatePaymentStatuses($studentFee);
        });

        return back()->with('success', __('Payment deleted successfully.'));
    }

    private function recalculatePaymentStatuses(StudentFee $studentFee): void
    {
        $payments = $studentFee->payments()
            ->orderBy('created_at')
            ->orderBy('id')
            ->get();

        foreach ($payments as $remainingPayment) {
            $remainingPayment->update(['status' => 'partial']);
        }

        $lastPayment = $payments->last();
        if ($lastPayment && (float) $payments->sum('amount') >= (float) $studentFee->amount) {
            $lastPayment->update(['status' => 'paid']);
        }
    }
}
