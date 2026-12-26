@extends('layouts.app')
@section('title',$subject->name)
@section('content')
<div class="d-flex justify-content-between mb-4"><h3 class="fw-bold">{{$subject->name}}</h3><div>@if(in_array(auth()->user()->role,['super_admin','school_admin'],true))<a href="{{route('subjects.edit',$subject)}}" class="btn btn-primary">{{__('Edit')}}</a> @include('partials.delete-form', ['action' => route('subjects.destroy', $subject)])@endif<a href="{{route('subjects.index')}}" class="btn btn-light">{{__('Back')}}</a></div></div>
<div class="card p-4"><div class="row g-3"><div class="col-md-4"><small class="text-muted">{{__('Code')}}</small><div>{{$subject->code}}</div></div><div class="col-md-4"><small class="text-muted">{{__('Teacher')}}</small><div>{{$subject->teacher?->name??'-'}}</div></div><div class="col-md-4"><small class="text-muted">{{__('Class')}}</small><div>{{$subject->schoolClass?->name??'-'}}</div></div><div class="col-12"><small class="text-muted">{{__('Description')}}</small><div>{{$subject->description??'-'}}</div></div></div></div>
@endsection
