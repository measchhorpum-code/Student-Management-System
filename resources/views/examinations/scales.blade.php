@extends('layouts.app')
@section('title', __('Grading System'))
@section('content')
@if($errors->any())
    <div class="alert alert-danger" role="alert">@foreach($errors->all() as $error)<div>{{$error}}</div>@endforeach</div>
@endif
<div class="d-flex justify-content-between mb-4"><h3 class="fw-bold">{{__('Configurable Grading System')}}</h3></div>
<div class="row g-3">
    <div class="col-lg-7">
        <div class="card p-3">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead><tr><th>{{__('Scale')}}</th><th>{{__('Range')}}</th><th>{{__('Grade')}}</th><th>{{__('Remark')}}</th><th>{{__('Actions')}}</th></tr></thead>
                    <tbody>
                    @forelse($scales as $scale)
                        <tr>
                            <td class="fw-semibold">{{$scale->name}}</td>
                            <td>{{$scale->minimum_percentage}}% - {{$scale->maximum_percentage}}%</td>
                            <td><span class="badge bg-primary">{{$scale->grade}}</span></td>
                            <td>{{$scale->remark ?? '-'}}</td>
                            <td class="text-end">
                                <button type="button" class="btn btn-sm btn-light" data-bs-toggle="modal" data-bs-target="#scaleEdit{{$scale->id}}" aria-label="{{__('Edit Grading Scale')}}" title="{{__('Edit Grading Scale')}}"><i class="bi bi-pencil"></i></button>
                                @include('partials.delete-form', ['action' => route('grades.scales.destroy', $scale)])
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center py-5 text-muted">{{__('No grading rules configured')}}</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <form method="POST" action="{{route('grades.scales.store')}}" class="card p-4">
            @csrf
            <div class="row g-3">
                <div class="col-12"><label class="form-label">{{__('Scale Name')}}</label><input name="name" class="form-control" required></div>
                <div class="col-6"><label class="form-label">{{__('Minimum %')}}</label><input type="number" min="0" max="100" step="0.01" name="minimum_percentage" class="form-control" required></div>
                <div class="col-6"><label class="form-label">{{__('Maximum %')}}</label><input type="number" min="0" max="100" step="0.01" name="maximum_percentage" class="form-control" required></div>
                <div class="col-6"><label class="form-label">{{__('Grade')}}</label><input name="grade" class="form-control" maxlength="10" required></div>
                <div class="col-6"><label class="form-label">{{__('Remark')}}</label><input name="remark" class="form-control"></div>
            </div>
            <button class="btn btn-primary mt-3 w-100">{{__('Add Grading Scale')}}</button>
        </form>
    </div>
</div>

@foreach($scales as $scale)
    <div class="modal fade" id="scaleEdit{{$scale->id}}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form method="POST" action="{{route('grades.scales.update', $scale)}}" class="modal-content">
                @csrf
                @method('PUT')
                <div class="modal-header"><h5 class="modal-title">{{__('Edit Grading Scale')}}</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{__('Close')}}"></button></div>
                <div class="modal-body">
                    <div class="mb-3"><label class="form-label">{{__('Scale Name')}}</label><input name="name" value="{{old('name', $scale->name)}}" class="form-control" required></div>
                    <div class="row g-3">
                        <div class="col-6"><label class="form-label">{{__('Minimum %')}}</label><input type="number" min="0" max="100" step="0.01" name="minimum_percentage" value="{{old('minimum_percentage', $scale->minimum_percentage)}}" class="form-control" required></div>
                        <div class="col-6"><label class="form-label">{{__('Maximum %')}}</label><input type="number" min="0" max="100" step="0.01" name="maximum_percentage" value="{{old('maximum_percentage', $scale->maximum_percentage)}}" class="form-control" required></div>
                        <div class="col-6"><label class="form-label">{{__('Grade')}}</label><input name="grade" value="{{old('grade', $scale->grade)}}" maxlength="10" class="form-control" required></div>
                        <div class="col-6"><label class="form-label">{{__('Remark')}}</label><input name="remark" value="{{old('remark', $scale->remark)}}" class="form-control"></div>
                    </div>
                </div>
                <div class="modal-footer"><button class="btn btn-primary">{{__('Update Grading Scale')}}</button></div>
            </form>
        </div>
    </div>
@endforeach
@endsection
