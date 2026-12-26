@extends('layouts.app')
@section('title',$class->exists?__('Edit Class'):__('Add Class'))
@section('content')
<div class="d-flex justify-content-between mb-4"><h3 class="fw-bold">{{$class->exists?__('Edit Class'):__('Add Class')}}</h3><a href="{{route('classes.index')}}" class="btn btn-light">{{__('Back')}}</a></div>
<form method="POST" action="{{$class->exists?route('classes.update',$class):route('classes.store')}}" class="card p-4">
@csrf @if($class->exists)@method('PUT')@endif
<div class="row g-3">
<div class="col-md-6"><label class="form-label">{{__('Class Name *')}}</label><input name="name" value="{{old('name',$class->name)}}" class="form-control" required></div>
<div class="col-md-3"><label class="form-label">{{__('Class Code *')}}</label><input name="code" value="{{old('code',$class->code)}}" class="form-control" required></div>
<div class="col-md-3"><label class="form-label">{{__('Grade Level')}}</label><input name="grade_level" value="{{old('grade_level',$class->grade_level)}}" class="form-control"></div>
<div class="col-md-4"><label class="form-label">{{__('Academic Year *')}}</label><select name="academic_year_id" class="form-select" required><option value="">{{__('Select')}}</option>@foreach($years as $year)<option value="{{$year->id}}" @selected(old('academic_year_id',$class->academic_year_id)==$year->id)>{{$year->name}}</option>@endforeach</select></div>
<div class="col-md-4"><label class="form-label">{{__('Class Teacher')}}</label><select name="class_teacher_id" class="form-select"><option value="">{{__('Select')}}</option>@foreach($teachers as $teacher)<option value="{{$teacher->id}}" @selected(old('class_teacher_id',$class->class_teacher_id)==$teacher->id)>{{$teacher->name}}</option>@endforeach</select></div>
<div class="col-md-2"><label class="form-label">{{__('Room')}}</label><input name="room_number" value="{{old('room_number',$class->room_number)}}" class="form-control"></div>
<div class="col-md-2"><label class="form-label">{{__('Capacity *')}}</label><input type="number" name="capacity" value="{{old('capacity',$class->capacity??40)}}" class="form-control" required></div>
<div class="col-12"><label class="form-label">{{__('Description')}}</label><textarea name="description" class="form-control">{{old('description',$class->description)}}</textarea></div>
<input type="hidden" name="status" value="{{old('status',$class->status??'active')}}">
</div><div class="text-end mt-4"><button class="btn btn-primary">{{__('Save Class')}}</button></div></form>
@endsection
