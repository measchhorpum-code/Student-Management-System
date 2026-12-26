@extends('layouts.app')
@section('title', __('Graduation Certificates'))
@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <h3 class="fw-bold mb-1">{{__('Graduation Certificates')}}</h3>
        <p class="text-muted mb-0">{{__('Certificates are available only for students marked as graduated.')}}</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{route('settings.index')}}" class="btn btn-light"><i class="bi bi-gear me-1" aria-hidden="true"></i>{{__('Edit certificate template')}}</a>
        <a href="{{route('certificates.template')}}" target="_blank" class="btn btn-outline-primary"><i class="bi bi-eye me-1" aria-hidden="true"></i>{{__('Preview template')}}</a>
    </div>
</div>
<div class="card p-3">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>{{__('Student')}}</th><th>{{__('Student ID')}}</th><th>{{__('Class')}}</th><th>{{__('Academic Year')}}</th><th></th></tr></thead>
            <tbody>
            @forelse($students as $student)
                <tr>
                    <td class="fw-semibold">{{$student->full_name}}</td>
                    <td>{{$student->student_id}}</td>
                    <td>{{$student->schoolClass?->name ?? '-'}}</td>
                    <td>{{$student->academicYear?->name ?? '-'}}</td>
                    <td class="text-end"><a href="{{route('certificates.graduation', $student)}}" target="_blank" class="btn btn-sm btn-primary"><i class="bi bi-printer me-1" aria-hidden="true"></i>{{__('View certificate')}}</a></td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center py-5 text-muted">{{__('No students are currently marked as graduated.')}}</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{$students->links()}}
</div>
@endsection
