@extends('layouts.app')
@section('title','Parents')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4"><div><h3 class="fw-bold mb-0">Parents & Guardians</h3><small class="text-muted">Manage family records</small></div><a href="{{route('parents.create')}}" class="btn btn-primary">Add Parent</a></div>
<div class="card p-3">
    <form class="mb-3"><input name="search" value="{{request('search')}}" class="form-control" placeholder="Search parent name, phone or email"></form>
    <div class="table-responsive"><table class="table align-middle"><thead><tr><th>Name</th><th>Phone</th><th>Email</th><th>Children</th><th></th></tr></thead><tbody>
    @forelse($parents as $parent)<tr><td class="fw-semibold">{{$parent->name}}</td><td>{{$parent->phone??'-'}}</td><td>{{$parent->email??'-'}}</td><td><span class="badge bg-primary bg-opacity-10 text-primary">{{$parent->students_count}}</span></td><td class="text-end"><a href="{{route('parents.show',$parent)}}" class="btn btn-sm btn-light"><i class="bi bi-eye"></i></a><a href="{{route('parents.edit',$parent)}}" class="btn btn-sm btn-light"><i class="bi bi-pencil"></i></a></td></tr>@empty<tr><td colspan="5" class="text-center py-5 text-muted">No parents found</td></tr>@endforelse
    </tbody></table></div>{{$parents->links()}}
</div>
@endsection
