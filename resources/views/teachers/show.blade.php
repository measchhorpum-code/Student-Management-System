@extends('layouts.app')
@section('title', $teacher->name)
@section('content')
<div class="d-flex justify-content-between mb-4">
    <h3 class="fw-bold">{{__('Teacher Profile')}}</h3>
    <div>
        <a href="{{route('teachers.edit', $teacher)}}" class="btn btn-primary">{{__('Edit')}}</a>
        @include('partials.delete-form', ['action' => route('teachers.destroy', $teacher)])
        <a href="{{route('teachers.index')}}" class="btn btn-light">{{__('Back')}}</a>
    </div>
</div>
<div class="row g-3">
    <div class="col-lg-5">
        <div class="card p-4">
            @if($teacher->photo)
                <img src="{{asset('storage/'.$teacher->photo)}}" alt="{{__('Photo')}}" class="rounded-circle mx-auto mb-3" style="width:120px;height:120px;object-fit:cover">
            @else
                <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-grid mx-auto mb-3" style="width:120px;height:120px;place-items:center;font-size:3rem" aria-hidden="true"><i class="bi bi-person"></i></div>
            @endif
            <h5>{{__('Personal Information')}}</h5>
            <hr>
            <div class="mb-3"><small class="text-muted">{{__('Teacher ID')}}</small><div>{{$teacher->teacher_id}}</div></div>
            <div class="mb-3"><small class="text-muted">{{__('Gender')}}</small><div>{{__($teacher->gender ?? '—')}}</div></div>
            <div class="mb-3"><small class="text-muted">{{__('Date of Birth')}}</small><div>{{$teacher->date_of_birth?->translatedFormat('F d, Y') ?? '-'}}</div></div>
            <div class="mb-3"><small class="text-muted">{{__('Hire Date')}}</small><div>{{$teacher->hire_date?->translatedFormat('F d, Y') ?? '-'}}</div></div>
            <div class="mb-3"><small class="text-muted">{{__('Phone')}}</small><div>{{$teacher->phone ?? '-'}}</div></div>
            <div class="mb-3"><small class="text-muted">{{__('Email')}}</small><div>{{$teacher->email ?? '-'}}</div></div>
            <div class="mb-3"><small class="text-muted">{{__('Qualification')}}</small><div>{{$teacher->qualification ?? '-'}}</div></div>
            <div class="mb-3"><small class="text-muted">{{__('Specialization')}}</small><div>{{$teacher->specialization ?? '-'}}</div></div>
            <div><small class="text-muted">{{__('Status')}}</small><div>{{__($teacher->status === 'active' ? 'Active' : ucfirst($teacher->status))}}</div></div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card p-4 mb-3">
            <h5>{{__('Assigned Classes')}}</h5>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead><tr><th>{{__('Class')}}</th><th>{{__('Code')}}</th></tr></thead>
                    <tbody>
                    @forelse($teacher->classes as $class)
                        <tr><td>{{$class->name}}</td><td>{{$class->code}}</td></tr>
                    @empty
                        <tr><td colspan="2" class="text-center text-muted py-4">{{__('No assigned classes')}}</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card p-4">
            <h5>{{__('Assigned Subjects')}}</h5>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead><tr><th>{{__('Subject')}}</th><th>{{__('Code')}}</th></tr></thead>
                    <tbody>
                    @forelse($teacher->subjects as $subject)
                        <tr><td>{{$subject->name}}</td><td>{{$subject->code}}</td></tr>
                    @empty
                        <tr><td colspan="2" class="text-center text-muted py-4">{{__('No assigned subjects')}}</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
