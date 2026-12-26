@extends('layouts.app')
@section('title',__('Academic Years'))
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h3 class="fw-bold mb-0">{{__('Academic Years')}}</h3><small class="text-muted">{{__('Manage school enrollment periods')}}</small></div>
    <a href="{{ route('academic-years.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>{{__('Add Academic Year')}}</a>
</div>
<div class="card p-3">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>{{__('Name')}}</th><th>{{__('Start Date')}}</th><th>{{__('End Date')}}</th><th>{{__('Current')}}</th><th>{{__('Status')}}</th><th>{{__('Actions')}}</th></tr></thead>
            <tbody>
            @forelse($academicYears as $academicYear)
                <tr>
                    <td class="fw-semibold">{{ $academicYear->name }}</td>
                    <td>{{ $academicYear->start_date->translatedFormat('M d, Y') }}</td>
                    <td>{{ $academicYear->end_date->translatedFormat('M d, Y') }}</td>
                    <td>@if($academicYear->is_current)<span class="badge bg-primary">{{__('Current')}}</span>@else<span class="text-muted">-</span>@endif</td>
                    <td><span class="badge bg-{{ $academicYear->status === 'active' ? 'success' : 'secondary' }}">{{__($academicYear->status==='active'?'Active':'Inactive')}}</span></td>
                    <td class="text-end"><a href="{{ route('academic-years.edit', $academicYear) }}" class="btn btn-sm btn-light" aria-label="{{__('Edit')}}"><i class="bi bi-pencil"></i></a> @include('partials.delete-form', ['action' => route('academic-years.destroy', $academicYear)])</td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center py-5 text-muted">{{__('No academic years found')}}</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $academicYears->links() }}
</div>
@endsection
