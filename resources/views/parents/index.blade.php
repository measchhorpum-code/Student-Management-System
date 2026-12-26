@extends('layouts.app')
@section('title',__('Parents'))
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4"><div><h3 class="fw-bold mb-0">{{__('Parents & Guardians')}}</h3><small class="text-muted">{{__('Manage family records')}}</small></div><a href="{{route('parents.create')}}" class="btn btn-primary">{{__('Add Parent')}}</a></div>
<div class="card p-3">
    <form class="mb-3"><input name="search" value="{{request('search')}}" class="form-control" placeholder="{{__('Search parent name, phone or email')}}"></form>
    <div class="table-responsive"><table class="table align-middle"><thead><tr><th>{{__('Name')}}</th><th>{{__('Phone')}}</th><th>{{__('Email')}}</th><th>{{__('Children')}}</th><th>{{__('Actions')}}</th></tr></thead><tbody>
    @forelse($parents as $parent)<tr><td><div class="d-flex align-items-center gap-2">@if($parent->photo)<img src="{{asset('storage/'.$parent->photo)}}" alt="{{$parent->name}}" class="rounded-circle" style="width:40px;height:40px;object-fit:cover">@else<span class="bg-primary bg-opacity-10 text-primary rounded-circle d-grid" style="width:40px;height:40px;place-items:center" aria-hidden="true"><i class="bi bi-person"></i></span>@endif<span class="fw-semibold">{{$parent->name}}</span></div></td><td>{{$parent->phone??'-'}}</td><td>{{$parent->email??'-'}}</td><td><span class="badge bg-primary bg-opacity-10 text-primary">{{$parent->students_count}}</span></td><td class="text-end"><a href="{{route('parents.show',$parent)}}" class="btn btn-sm btn-light" aria-label="{{__('View')}}"><i class="bi bi-eye"></i></a><a href="{{route('parents.edit',$parent)}}" class="btn btn-sm btn-light" aria-label="{{__('Edit')}}"><i class="bi bi-pencil"></i></a> @include('partials.delete-form', ['action' => route('parents.destroy', $parent)])</td></tr>@empty<tr><td colspan="5" class="text-center py-5 text-muted">{{__('No parents found')}}</td></tr>@endforelse
    </tbody></table></div>{{$parents->links()}}
</div>
@endsection
