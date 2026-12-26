@extends('layouts.app')
@section('title',$examination->name)
@section('content')
<div class="d-flex justify-content-between mb-4"><h3 class="fw-bold">{{$examination->name}}</h3><div>@if(in_array(auth()->user()->role,['super_admin','school_admin'],true))<a href="{{route('examinations.edit',$examination)}}" class="btn btn-primary">{{__('Edit')}}</a> @include('partials.delete-form', ['action' => route('examinations.destroy', $examination)])@endif<a href="{{route('examinations.index')}}" class="btn btn-light">{{__('Back')}}</a></div></div>
<div class="card p-4"><div class="row g-3"><div class="col-md-4"><small class="text-muted">{{__('Type')}}</small><div>{{$examination->type??'-'}}</div></div><div class="col-md-4"><small class="text-muted">{{__('Date')}}</small><div>{{$examination->exam_date->translatedFormat('F d, Y')}}</div></div><div class="col-md-4"><small class="text-muted">{{__('Class')}}</small><div>{{$examination->schoolClass?->name??__('All classes')}}</div></div></div></div>
@endsection
