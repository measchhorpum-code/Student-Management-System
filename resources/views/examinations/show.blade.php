@extends('layouts.app')
@section('title',$examination->name)
@section('content')
<div class="d-flex justify-content-between mb-4"><h3 class="fw-bold">{{$examination->name}}</h3><div><a href="{{route('examinations.edit',$examination)}}" class="btn btn-primary">Edit</a><a href="{{route('examinations.index')}}" class="btn btn-light">Back</a></div></div>
<div class="card p-4"><div class="row g-3"><div class="col-md-4"><small class="text-muted">Type</small><div>{{$examination->type??'-'}}</div></div><div class="col-md-4"><small class="text-muted">Date</small><div>{{$examination->exam_date->format('F d, Y')}}</div></div><div class="col-md-4"><small class="text-muted">Class</small><div>{{$examination->schoolClass?->name??'All classes'}}</div></div></div></div>
@endsection
