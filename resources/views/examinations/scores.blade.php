@extends('layouts.app')
@section('title','Enter Scores')
@section('content')
<div class="d-flex justify-content-between mb-4"><div><h3 class="fw-bold mb-0">{{$examination->name}}</h3><small class="text-muted">Enter student scores</small></div><a href="{{route('examinations.index')}}" class="btn btn-light">Back</a></div>
<form method="POST" action="{{route('examinations.scores.store',$examination)}}" class="card p-4">@csrf
<div class="mb-3 col-md-3"><label class="form-label">Maximum Marks</label><input type="number" name="max_marks" value="{{old('max_marks',100)}}" min="1" class="form-control" required></div>
@if($students->isEmpty() || $subjects->isEmpty())<div class="alert alert-info">Assign a class and subjects to this examination before entering scores.</div>@else
<div class="table-responsive"><table class="table align-middle"><thead><tr><th>Student</th>@foreach($subjects as $subject)<th>{{$subject->name}}</th>@endforeach</tr></thead><tbody>@foreach($students as $student)<tr><td><div class="fw-semibold">{{$student->full_name}}</div><small class="text-muted">{{$student->student_id}}</small></td>@foreach($subjects as $subject)<td><input type="number" step="0.01" min="0" name="scores[{{$student->id}}][{{$subject->id}}]" value="{{$scores[$student->id.'-'.$subject->id]->marks??''}}" class="form-control" style="max-width:120px"></td>@endforeach</tr>@endforeach</tbody></table></div><div class="text-end"><button class="btn btn-primary">Save Scores</button></div>@endif
</form>
@endsection
