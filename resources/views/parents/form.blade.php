@extends('layouts.app')
@section('title',$parent->exists?'Edit Parent':'Add Parent')
@section('content')
<div class="d-flex justify-content-between mb-4"><h3 class="fw-bold">{{$parent->exists?'Edit Parent':'Add Parent'}}</h3><a href="{{route('parents.index')}}" class="btn btn-light">Back</a></div>
<form method="POST" action="{{$parent->exists?route('parents.update',$parent):route('parents.store')}}" class="card p-4">@csrf @if($parent->exists)@method('PUT')@endif
<div class="row g-3"><div class="col-md-6"><label class="form-label">Full Name *</label><input name="name" value="{{old('name',$parent->name)}}" class="form-control" required></div><div class="col-md-3"><label class="form-label">Phone</label><input name="phone" value="{{old('phone',$parent->phone)}}" class="form-control"></div><div class="col-md-3"><label class="form-label">Email</label><input type="email" name="email" value="{{old('email',$parent->email)}}" class="form-control"></div><div class="col-md-6"><label class="form-label">Occupation</label><input name="occupation" value="{{old('occupation',$parent->occupation)}}" class="form-control"></div><div class="col-md-6"><label class="form-label">Address</label><textarea name="address" class="form-control">{{old('address',$parent->address)}}</textarea></div></div>
@if($errors->any())<div class="alert alert-danger mt-3">@foreach($errors->all() as $error)<div>{{$error}}</div>@endforeach</div>@endif<div class="text-end mt-4"><button class="btn btn-primary">Save Parent</button></div></form>
@endsection
