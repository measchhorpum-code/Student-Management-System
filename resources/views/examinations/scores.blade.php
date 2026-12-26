@extends('layouts.app')
@section('title',__('Enter Scores'))
@section('content')
<div class="d-flex justify-content-between mb-4"><div><h3 class="fw-bold mb-0">{{$examination->name}}</h3><small class="text-muted">{{__('Enter student scores')}}</small></div><a href="{{route('examinations.index')}}" class="btn btn-light">{{__('Back')}}</a></div>
<form method="POST" action="{{route('examinations.scores.store',$examination)}}" class="card p-4">@csrf
<div class="mb-3 col-md-3"><label class="form-label">{{__('Maximum Marks')}}</label><input type="number" name="max_marks" value="{{old('max_marks',100)}}" min="1" class="form-control" required></div>
@if($students->isEmpty() || $subjects->isEmpty())<div class="alert alert-info">{{__('Assign a class and subjects to this examination before entering scores.')}}</div>@else
<div class="table-responsive"><table class="table align-middle"><thead><tr><th>{{__('Student')}}</th>@foreach($subjects as $subject)<th>{{$subject->name}}</th>@endforeach</tr></thead><tbody>@foreach($students as $student)<tr><td><div class="fw-semibold">{{$student->full_name}}</div><small class="text-muted">{{$student->student_id}}</small></td>@foreach($subjects as $subject)@php($score = $scores->get($student->id.'-'.$subject->id))<td><div class="d-flex align-items-center gap-1"><input type="number" step="0.01" min="0" name="scores[{{$student->id}}][{{$subject->id}}]" value="{{$score?->marks??''}}" class="form-control" style="max-width:120px">@if($score)<button type="submit" form="delete-score-{{$score->id}}" class="btn btn-sm btn-outline-danger" aria-label="{{__('Delete score')}}" title="{{__('Delete score')}}"><i class="bi bi-trash" aria-hidden="true"></i></button>@endif</div></td>@endforeach</tr>@endforeach</tbody></table></div><div class="text-end"><button class="btn btn-primary">{{__('Save Scores')}}</button></div>@endif
</form>
@foreach($scores as $score)
<form id="delete-score-{{$score->id}}" method="POST" action="{{route('examinations.scores.destroy', [$examination, $score])}}" class="d-none" onsubmit="return confirm(this.dataset.confirm)" data-confirm="{{__('Are you sure you want to delete this record?')}}">@csrf @method('DELETE')</form>
@endforeach
@endsection
