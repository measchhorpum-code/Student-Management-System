@extends('layouts.app')
@section('title','Students')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4"><div><h3 class="fw-bold mb-0">Students</h3><small class="text-muted">Manage student records</small></div><a href="{{route('students.create')}}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Student</a></div>
<div class="card"><div class="card-body">
<form class="mb-3"><div class="input-group"><span class="input-group-text bg-white"><i class="bi bi-search"></i></span><input name="search" value="{{request('search')}}" class="form-control" placeholder="Search name or student ID"><button class="btn btn-outline-secondary">Search</button></div></form>
<div class="table-responsive"><table class="table align-middle"><thead><tr><th>Student</th><th>ID</th><th>Gender</th><th>Class</th><th>Status</th><th></th></tr></thead><tbody>@forelse($students as $student)<tr><td><div class="fw-semibold">{{$student->full_name}}</div><div class="small text-muted">{{$student->email}}</div></td><td>{{$student->student_id}}</td><td>{{ucfirst($student->gender)}} </td><td>{{$student->schoolClass?->name??'-'}}</td><td><span class="badge bg-{{$student->status==='active'?'success':'secondary'}}">{{$student->status}}</span></td><td class="text-end"><a class="btn btn-sm btn-light" href="{{route('students.show',$student)}}"><i class="bi bi-eye"></i></a><a class="btn btn-sm btn-light" href="{{route('students.edit',$student)}}"><i class="bi bi-pencil"></i></a></td></tr>@empty<tr><td colspan="6" class="text-center py-5 text-muted">No students found</td></tr>@endforelse</tbody></table></div>{{$students->links()}}
</div></div>
@endsection
