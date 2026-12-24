@extends('layouts.app')
@section('title',$student->exists?'Edit Student':'Add Student')
@section('content')
<div class="d-flex justify-content-between mb-4"><h3 class="fw-bold">{{$student->exists?'Edit Student':'Add Student'}}</h3><a href="{{route('students.index')}}" class="btn btn-light">Back</a></div>
<form class="card p-4" method="POST" enctype="multipart/form-data" action="{{$student->exists?route('students.update',$student):route('students.store')}}">@csrf @if($student->exists)@method('PUT')
<div class="row g-3">
<div class="col-md-3"><label class="form-label">Student ID</label><input name="student_id" value="{{old('student_id',$student->student_id)}}" class="form-control" placeholder="Auto generated"></div>
<div class="col-md-3"><label class="form-label">First Name *</label><input name="first_name" value="{{old('first_name',$student->first_name)}}" class="form-control" required></div>
<div class="col-md-3"><label class="form-label">Last Name *</label><input name="last_name" value="{{old('last_name',$student->last_name)}}" class="form-control" required></div>
<div class="col-md-3"><label class="form-label">Gender *</label><select name="gender" class="form-select" required><option value="">Select</option>@foreach(['male','female','other'] as $g)<option value="{{$g}}" @selected(old('gender',$student->gender)===$g)>{{ucfirst($g)}}</option>@endforeach</select></div>
<div class="col-md-4"><label class="form-label">Date of Birth</label><input type="date" name="date_of_birth" value="{{old('date_of_birth',$student->date_of_birth?->format('Y-m-d'))}}" class="form-control"></div>
<div class="col-md-4"><label class="form-label">Place of Birth</label><input name="place_of_birth" value="{{old('place_of_birth',$student->place_of_birth)}}" class="form-control"></div>
<div class="col-md-4"><label class="form-label">Profile Photo</label><input type="file" name="photo" accept="image/*" class="form-control"></div>
<div class="col-md-4"><label class="form-label">Phone</label><input name="phone" value="{{old('phone',$student->phone)}}" class="form-control"></div>
<div class="col-md-4"><label class="form-label">Email</label><input type="email" name="email" value="{{old('email',$student->email)}}" class="form-control"></div>
<div class="col-md-4"><label class="form-label">Enrollment Date *</label><input type="date" name="enrollment_date" value="{{old('enrollment_date',$student->enrollment_date?->format('Y-m-d')??date('Y-m-d'))}}" class="form-control" required></div>
<div class="col-md-6"><label class="form-label">Class</label><select name="school_class_id" class="form-select"><option value="">Select class</option>@foreach($classes as $class)<option value="{{$class->id}}" @selected(old('school_class_id',$student->school_class_id)==$class->id)>{{$class->name}}</option>@endforeach</select></div>
<div class="col-md-3"><label class="form-label">Academic Year</label><select name="academic_year_id" class="form-select"><option value="">Select year</option>@foreach($years as $year)<option value="{{$year->id}}" @selected(old('academic_year_id',$student->academic_year_id)==$year->id)>{{$year->name}}</option>@endforeach</select></div>
<div class="col-md-3"><label class="form-label">Status</label><select name="status" class="form-select">@foreach(['active','inactive','graduated','withdrawn'] as $status)<option @selected(old('status',$student->status??'active')==$status)>{{$status}}</option>@endforeach</select></div>
<div class="col-12"><label class="form-label">Address</label><textarea name="address" class="form-control" rows="3">{{old('address',$student->address)}}</textarea></div>
<div class="col-md-6"><label class="form-label">Parent / Guardian</label><select name="parent_id" class="form-select"><option value="">Not linked</option>@foreach($parents as $parent)<option value="{{$parent->id}}" @selected(old('parent_id',$student->parents->first()?->id)==$parent->id)>{{$parent->name}}</option>@endforeach</select></div>
<div class="col-md-6"><label class="form-label">Relationship</label><input name="relationship" value="{{old('relationship',$student->parents->first()?->pivot->relationship)}}" class="form-control" placeholder="Father, Mother, Guardian"></div>
</div>
@if($errors->any())<div class="alert alert-danger mt-3">@foreach($errors->all() as $error)<div>{{$error}}</div>@endforeach</div>@endif
<div class="mt-4 text-end"><button class="btn btn-primary px-4">Save Student</button></div></form>
@endsection
