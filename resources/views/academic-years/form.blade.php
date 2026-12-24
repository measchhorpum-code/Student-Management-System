@extends('layouts.app')
@section('title',$academicYear->exists?'Edit Academic Year':'Add Academic Year')
@section('content')
<div class="d-flex justify-content-between mb-4"><h3 class="fw-bold">{{$academicYear->exists?'Edit Academic Year':'Add Academic Year'}}</h3><a href="{{route('academic-years.index')}}" class="btn btn-light">Back</a></div>
<form method="POST" action="{{$academicYear->exists?route('academic-years.update',$academicYear):route('academic-years.store')}}" class="card p-4">
    @csrf @if($academicYear->exists)@method('PUT')@endif
    <div class="row g-3">
        <div class="col-md-4"><label class="form-label">Academic Year Name *</label><input name="name" value="{{old('name',$academicYear->name)}}" class="form-control" placeholder="2026-2027" required></div>
        <div class="col-md-3"><label class="form-label">Start Date *</label><input type="date" name="start_date" value="{{old('start_date',$academicYear->start_date?->format('Y-m-d'))}}" class="form-control" required></div>
        <div class="col-md-3"><label class="form-label">End Date *</label><input type="date" name="end_date" value="{{old('end_date',$academicYear->end_date?->format('Y-m-d'))}}" class="form-control" required></div>
        <div class="col-md-2"><label class="form-label">Status *</label><select name="status" class="form-select"><option value="active" @selected(old('status',$academicYear->status??'active')==='active')>Active</option><option value="inactive" @selected(old('status',$academicYear->status)==='inactive')>Inactive</option></select></div>
        <div class="col-12"><div class="form-check form-switch"><input type="checkbox" name="is_current" value="1" class="form-check-input" id="isCurrent" @checked(old('is_current',$academicYear->is_current))><label class="form-check-label" for="isCurrent">Set as current academic year</label></div></div>
    </div>
    @if($errors->any())<div class="alert alert-danger mt-3">@foreach($errors->all() as $error)<div>{{$error}}</div>@endforeach</div>@endif
    <div class="text-end mt-4"><button class="btn btn-primary">Save Academic Year</button></div>
</form>
@endsection
