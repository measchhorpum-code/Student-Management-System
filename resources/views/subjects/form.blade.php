@extends('layouts.app')
@section('title',$subject->exists?'Edit Subject':'Add Subject')
@section('content')
<div class="d-flex justify-content-between mb-4"><h3 class="fw-bold">{{$subject->exists?'Edit Subject':'Add Subject'}}</h3><a href="{{route('subjects.index')}}" class="btn btn-light">Back</a></div>
<form method="POST" action="{{$subject->exists?route('subjects.update',$subject):route('subjects.store')}}" class="card p-4">
@csrf @if($subject->exists)@method('PUT')@endif
<div class="row g-3">
<div class="col-md-6"><label class="form-label">Subject Name *</label><input name="name" value="{{old('name',$subject->name)}}" class="form-control" required></div>
<div class="col-md-6"><label class="form-label">Subject Code *</label><input name="code" value="{{old('code',$subject->code)}}" class="form-control" required></div>
<div class="col-md-6"><label class="form-label">Teacher</label><select name="teacher_id" class="form-select"><option value="">Select</option>@foreach($teachers as $teacher)<option value="{{$teacher->id}}" @selected(old('teacher_id',$subject->teacher_id)==$teacher->id)>{{$teacher->name}}</option>@endforeach</select></div>
<div class="col-md-6"><label class="form-label">Class</label><select name="school_class_id" class="form-select"><option value="">Select</option>@foreach($classes as $class)<option value="{{$class->id}}" @selected(old('school_class_id',$subject->school_class_id)==$class->id)>{{$class->name}}</option>@endforeach</select></div>
<div class="col-12"><label class="form-label">Description</label><textarea name="description" class="form-control">{{old('description',$subject->description)}}</textarea></div>
<input type="hidden" name="status" value="active">
</div><div class="text-end mt-4"><button class="btn btn-primary">Save Subject</button></div></form>
@endsection
