@extends('layouts.app')
@section('title', $parent->name)
@section('content')
<div class="d-flex justify-content-between mb-4">
    <h3 class="fw-bold">{{$parent->name}}</h3>
    <div>
        <a href="{{route('parents.edit', $parent)}}" class="btn btn-primary">{{__('Edit')}}</a>
        @include('partials.delete-form', ['action' => route('parents.destroy', $parent)])
        <a href="{{route('parents.index')}}" class="btn btn-light">{{__('Back')}}</a>
    </div>
</div>
<div class="row g-3">
    <div class="col-lg-4">
        <div class="card p-4 text-center">
            @if($parent->photo)
                <img src="{{asset('storage/'.$parent->photo)}}" alt="{{$parent->name}}" class="rounded-circle mx-auto mb-3" style="width:120px;height:120px;object-fit:cover">
            @else
                <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-grid mx-auto mb-3" style="width:120px;height:120px;place-items:center;font-size:3rem" aria-hidden="true"><i class="bi bi-person"></i></div>
            @endif
            <h4>{{$parent->name}}</h4>
            <div class="text-muted">{{__('Parent / Guardian')}}</div>
            <hr>
            <div class="text-start">
                <div class="mb-3"><small class="text-muted">{{__('Phone')}}</small><div>{{$parent->phone ?? '-'}}</div></div>
                <div class="mb-3"><small class="text-muted">{{__('Email')}}</small><div>{{$parent->email ?? '-'}}</div></div>
                <div class="mb-3"><small class="text-muted">{{__('Occupation')}}</small><div>{{$parent->occupation ?? '-'}}</div></div>
                <div><small class="text-muted">{{__('Address')}}</small><div>{{$parent->address ?? '-'}}</div></div>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card p-4">
            <h5>{{__('Children')}}</h5>
            <div class="table-responsive">
                <table class="table">
                    <thead><tr><th>{{__('Student')}}</th><th>{{__('ID')}}</th><th>{{__('Class')}}</th><th>{{__('Relationship')}}</th></tr></thead>
                    <tbody>
                    @forelse($parent->students as $student)
                        <tr><td>{{$student->full_name}}</td><td>{{$student->student_id}}</td><td>{{$student->schoolClass?->name ?? '-'}}</td><td>{{__($student->pivot->relationship ?? 'Guardian')}}</td></tr>
                    @empty
                        <tr><td colspan="4" class="text-center py-4 text-muted">{{__('No students linked')}}</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
