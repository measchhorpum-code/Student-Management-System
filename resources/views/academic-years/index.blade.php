@extends('layouts.app')
@section('title','Academic Years')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h3 class="fw-bold mb-0">Academic Years</h3><small class="text-muted">Manage school enrollment periods</small></div>
    <a href="{{ route('academic-years.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Academic Year</a>
</div>
<div class="card p-3">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Name</th><th>Start Date</th><th>End Date</th><th>Current</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @forelse($academicYears as $academicYear)
                <tr>
                    <td class="fw-semibold">{{ $academicYear->name }}</td>
                    <td>{{ $academicYear->start_date->format('M d, Y') }}</td>
                    <td>{{ $academicYear->end_date->format('M d, Y') }}</td>
                    <td>@if($academicYear->is_current)<span class="badge bg-primary">Current</span>@else<span class="text-muted">-</span>@endif</td>
                    <td><span class="badge bg-{{ $academicYear->status === 'active' ? 'success' : 'secondary' }}">{{ ucfirst($academicYear->status) }}</span></td>
                    <td class="text-end"><a href="{{ route('academic-years.edit', $academicYear) }}" class="btn btn-sm btn-light"><i class="bi bi-pencil"></i></a></td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center py-5 text-muted">No academic years found</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $academicYears->links() }}
</div>
@endsection
