@extends('layouts.app')
@section('title', __('Student Fees'))
@section('content')
@if($errors->any())
    <div class="alert alert-danger" role="alert">@foreach($errors->all() as $error)<div>{{$error}}</div>@endforeach</div>
@endif
<div class="d-flex justify-content-between mb-4">
    <h3 class="fw-bold">{{__('Student Fees')}}</h3>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#studentFeeModal">{{__('Assign Fee')}}</button>
</div>
<div class="card p-3">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>{{__('Student')}}</th><th>{{__('Category')}}</th><th>{{__('Academic Year')}}</th><th>{{__('Amount')}}</th><th>{{__('Due Date')}}</th><th>{{__('Actions')}}</th></tr></thead>
            <tbody>
            @forelse($fees as $fee)
                <tr>
                    <td>{{$fee->student?->full_name}}</td>
                    <td>{{$fee->feeCategory?->name}}</td>
                    <td>{{$fee->academicYear?->name}}</td>
                    <td>${{number_format($fee->amount, 2)}}</td>
                    <td>{{$fee->due_date?->translatedFormat('M d, Y') ?? '-'}}</td>
                    <td class="text-end">
                        <button type="button" class="btn btn-sm btn-light" data-bs-toggle="modal" data-bs-target="#studentFeeEdit{{$fee->id}}" aria-label="{{__('Edit Student Fee')}}" title="{{__('Edit Student Fee')}}"><i class="bi bi-pencil"></i></button>
                        @include('partials.delete-form', ['action' => route('student-fees.destroy', $fee)])
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center py-5 text-muted">{{__('No student fees assigned')}}</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{$fees->links()}}
</div>

@foreach($fees as $fee)
    <div class="modal fade" id="studentFeeEdit{{$fee->id}}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form method="POST" action="{{route('student-fees.update', $fee)}}" class="modal-content">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">{{__('Edit Student Fee')}}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{__('Close')}}"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3"><label class="form-label">{{__('Student')}}</label><input value="{{$fee->student?->full_name}}" class="form-control" disabled></div>
                    <div class="mb-3"><label class="form-label">{{__('Fee Category')}}</label><input value="{{$fee->feeCategory?->name}}" class="form-control" disabled></div>
                    <div class="mb-3"><label class="form-label">{{__('Amount')}}</label><input type="number" step="0.01" min="{{$fee->paidAmount()}}" name="amount" value="{{old('amount', $fee->amount)}}" class="form-control" required></div>
                    <div><label class="form-label">{{__('Due Date')}}</label><input type="date" name="due_date" value="{{old('due_date', $fee->due_date?->format('Y-m-d'))}}" class="form-control"></div>
                    @if($fee->payments->isNotEmpty())
                        <div class="form-text mt-2">{{__('Fee amount cannot be less than payments already recorded.')}}</div>
                    @endif
                </div>
                <div class="modal-footer"><button class="btn btn-primary">{{__('Update Student Fee')}}</button></div>
            </form>
        </div>
    </div>
@endforeach

<div class="modal fade" id="studentFeeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="{{route('student-fees.store')}}" class="modal-content">
            @csrf
            <div class="modal-header"><h5 class="modal-title">{{__('Assign Student Fee')}}</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{__('Close')}}"></button></div>
            <div class="modal-body">
                <div class="mb-3"><label class="form-label">{{__('Student')}}</label><select name="student_id" class="form-select" required><option value="">{{__('Select')}}</option>@foreach($students as $student)<option value="{{$student->id}}">{{$student->full_name}} ({{$student->student_id}})</option>@endforeach</select></div>
                <div class="mb-3"><label class="form-label">{{__('Fee Category')}}</label><select name="fee_category_id" class="form-select" required><option value="">{{__('Select')}}</option>@foreach($categories as $category)<option value="{{$category->id}}">{{$category->name}}</option>@endforeach</select></div>
                <div class="mb-3"><label class="form-label">{{__('Academic Year')}}</label><select name="academic_year_id" class="form-select" required>@foreach($academicYears as $year)<option value="{{$year->id}}">{{$year->name}}</option>@endforeach</select></div>
                <div class="mb-3"><label class="form-label">{{__('Amount')}}</label><input type="number" step="0.01" name="amount" class="form-control" required></div>
                <div><label class="form-label">{{__('Due Date')}}</label><input type="date" name="due_date" class="form-control"></div>
            </div>
            <div class="modal-footer"><button class="btn btn-primary">{{__('Assign Fee')}}</button></div>
        </form>
    </div>
</div>
@endsection
