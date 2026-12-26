@extends('layouts.app')
@section('title', $parent->exists ? __('Edit Parent') : __('Add Parent'))
@section('content')
<div class="d-flex justify-content-between mb-4">
    <h3 class="fw-bold">{{$parent->exists ? __('Edit Parent') : __('Add Parent')}}</h3>
    <a href="{{route('parents.index')}}" class="btn btn-light">{{__('Back')}}</a>
</div>
<form method="POST" enctype="multipart/form-data" action="{{$parent->exists ? route('parents.update', $parent) : route('parents.store')}}" class="card p-4">
    @csrf
    @if($parent->exists) @method('PUT') @endif
    <div class="row g-3">
        <div class="col-md-6"><label class="form-label">{{__('Full Name *')}}</label><input name="name" value="{{old('name', $parent->name)}}" class="form-control" required></div>
        <div class="col-md-3"><label class="form-label">{{__('Phone')}}</label><input name="phone" value="{{old('phone', $parent->phone)}}" class="form-control"></div>
        <div class="col-md-3"><label class="form-label">{{__('Email')}}</label><input type="email" name="email" value="{{old('email', $parent->email)}}" class="form-control"></div>
        <div class="col-md-6"><label class="form-label">{{__('Occupation')}}</label><input name="occupation" value="{{old('occupation', $parent->occupation)}}" class="form-control"></div>
        <div class="col-md-6"><label class="form-label">{{__('Address')}}</label><textarea name="address" class="form-control">{{old('address', $parent->address)}}</textarea></div>
        <div class="col-md-4">
            <label class="form-label">{{__('Profile Photo')}}</label>
            @if($parent->photo)
                <img src="{{asset('storage/'.$parent->photo)}}" alt="{{$parent->name}}" class="d-block rounded mb-2" style="width:96px;height:96px;object-fit:cover">
            @endif
            <input type="file" name="photo" accept="image/jpeg,image/png,image/webp" class="form-control">
            <small class="text-muted">{{__('JPEG, PNG or WebP, up to 2 MB')}}</small>
        </div>
    </div>
    @if($errors->any())
        <div class="alert alert-danger mt-3">@foreach($errors->all() as $error)<div>{{$error}}</div>@endforeach</div>
    @endif
    <div class="text-end mt-4"><button class="btn btn-primary">{{__('Save Parent')}}</button></div>
</form>
@endsection
