@extends('layouts.app')
@section('title', __('Finance'))
@section('content')
@if($errors->any())
    <div class="alert alert-danger" role="alert">@foreach($errors->all() as $error)<div>{{$error}}</div>@endforeach</div>
@endif
<div class="d-flex justify-content-between mb-4">
    <h3 class="fw-bold">{{__('Payments & Fees')}}</h3>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#paymentModal">{{__('Record Payment')}}</button>
</div>
<div class="row g-3">
    <div class="col-lg-8">
        <div class="card p-3">
            <h5>{{__('Student Fees')}}</h5>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead><tr><th>{{__('Student')}}</th><th>{{__('Fee')}}</th><th>{{__('Amount')}}</th><th>{{__('Paid')}}</th><th>{{__('Status')}}</th></tr></thead>
                    <tbody>
                    @forelse($fees as $fee)
                        <tr>
                            <td>{{$fee->student?->full_name}}</td>
                            <td>{{$fee->feeCategory?->name}}</td>
                            <td>${{number_format($fee->amount, 2)}}</td>
                            <td>${{number_format($fee->paidAmount(), 2)}}</td>
                            <td><span class="badge bg-{{$fee->paidAmount() >= $fee->amount ? 'success' : 'warning'}}">{{$fee->paidAmount() >= $fee->amount ? __('Paid') : __('Outstanding')}}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center py-5 text-muted">{{__('No fees found')}}</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            {{$fees->links()}}
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card p-3">
            <h5>{{__('Payment History')}}</h5>
            @forelse($payments as $payment)
                <div class="border-bottom py-2">
                    <div class="fw-semibold">
                        ${{number_format($payment->amount, 2)}}
                        <span class="badge bg-success float-end">{{__($payment->status === 'paid' ? 'Paid' : ucfirst($payment->status))}}</span>
                    </div>
                    <small class="text-muted">{{$payment->studentFee?->student?->full_name}} · {{$payment->studentFee?->feeCategory?->name}}</small>
                    <div><small class="text-muted">{{$payment->reference}}</small></div>
                    <div class="text-end mt-2">
                        <button type="button" class="btn btn-sm btn-light" data-bs-toggle="modal" data-bs-target="#paymentEdit{{$payment->id}}" aria-label="{{__('Edit Payment')}}" title="{{__('Edit Payment')}}"><i class="bi bi-pencil"></i></button>
                        @include('partials.delete-form', ['action' => route('payments.destroy', $payment)])
                    </div>
                </div>
            @empty
                <div class="text-muted py-4 text-center">{{__('No payments')}}</div>
            @endforelse
            {{$payments->links()}}
        </div>
    </div>
</div>

@foreach($payments as $payment)
    <div class="modal fade" id="paymentEdit{{$payment->id}}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form method="POST" action="{{route('payments.update', $payment)}}" class="modal-content">
                @csrf
                @method('PUT')
                <div class="modal-header"><h5 class="modal-title">{{__('Edit Payment')}}</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{__('Close')}}"></button></div>
                <div class="modal-body">
                    <div class="mb-3"><label class="form-label">{{__('Student Fee')}}</label><input value="{{$payment->studentFee?->student?->full_name}} - {{$payment->studentFee?->feeCategory?->name}}" class="form-control" disabled></div>
                    <div class="mb-3"><label class="form-label">{{__('Amount')}}</label><input type="number" min="0.01" step="0.01" name="amount" value="{{$payment->amount}}" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label">{{__('Payment Method')}}</label><select name="payment_method" class="form-select" required>@foreach(['cash', 'bank_transfer', 'card'] as $method)<option value="{{$method}}" @selected($payment->payment_method === $method)>{{__($method)}}</option>@endforeach</select></div>
                    <div class="mb-3"><label class="form-label">{{__('Paid At')}}</label><input type="datetime-local" name="paid_at" value="{{$payment->paid_at?->format('Y-m-d\TH:i')}}" class="form-control"></div>
                    <div><label class="form-label">{{__('Notes')}}</label><textarea name="notes" class="form-control">{{$payment->notes}}</textarea></div>
                </div>
                <div class="modal-footer"><button class="btn btn-primary">{{__('Update Payment')}}</button></div>
            </form>
        </div>
    </div>
@endforeach

<div class="modal fade" id="paymentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="{{route('payments.store')}}" class="modal-content">
            @csrf
            <div class="modal-header"><h5 class="modal-title">{{__('Record Payment')}}</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{__('Close')}}"></button></div>
            <div class="modal-body">
                <div class="mb-3"><label class="form-label">{{__('Student Fee')}}</label><select name="student_fee_id" class="form-select" required><option value="">{{__('Select fee')}}</option>@foreach($fees as $fee)<option value="{{$fee->id}}">{{$fee->student?->full_name}} - ${{number_format($fee->amount, 2)}}</option>@endforeach</select></div>
                <div class="mb-3"><label class="form-label">{{__('Amount')}}</label><input type="number" min="0.01" step="0.01" name="amount" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">{{__('Payment Method')}}</label><select name="payment_method" class="form-select"><option value="cash">{{__('cash')}}</option><option value="bank_transfer">{{__('bank_transfer')}}</option><option value="card">{{__('card')}}</option></select></div>
                <div><label class="form-label">{{__('Notes')}}</label><textarea name="notes" class="form-control"></textarea></div>
            </div>
            <div class="modal-footer"><button class="btn btn-primary">{{__('Save Payment')}}</button></div>
        </form>
    </div>
</div>
@endsection
