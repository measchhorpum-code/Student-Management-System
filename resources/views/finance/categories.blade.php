@extends('layouts.app')
@section('title', __('Fee Categories'))
@section('content')
@if($errors->any())
    <div class="alert alert-danger" role="alert">@foreach($errors->all() as $error)<div>{{$error}}</div>@endforeach</div>
@endif
<div class="d-flex justify-content-between mb-4">
    <h3 class="fw-bold">{{__('Fee Categories')}}</h3>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#categoryModal">{{__('Add Category')}}</button>
</div>
<div class="card p-3">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>{{__('Name')}}</th><th>{{__('Amount')}}</th><th>{{__('Frequency')}}</th><th>{{__('Description')}}</th><th>{{__('Actions')}}</th></tr></thead>
            <tbody>
            @forelse($categories as $category)
                <tr>
                    <td class="fw-semibold">{{$category->name}}</td>
                    <td>${{number_format($category->amount, 2)}}</td>
                    <td>{{__(ucwords(str_replace('_', ' ', $category->frequency)))}}</td>
                    <td>{{$category->description ?? '-'}}</td>
                    <td class="text-end">
                        <button type="button" class="btn btn-sm btn-light" data-bs-toggle="modal" data-bs-target="#categoryEdit{{$category->id}}" aria-label="{{__('Edit Fee Category')}}" title="{{__('Edit Fee Category')}}"><i class="bi bi-pencil"></i></button>
                        @include('partials.delete-form', ['action' => route('fee-categories.destroy', $category)])
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center py-5 text-muted">{{__('No fee categories found')}}</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{$categories->links()}}
</div>

@foreach($categories as $category)
    <div class="modal fade" id="categoryEdit{{$category->id}}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form method="POST" action="{{route('fee-categories.update', $category)}}" class="modal-content">
                @csrf
                @method('PUT')
                <div class="modal-header"><h5 class="modal-title">{{__('Edit Fee Category')}}</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{__('Close')}}"></button></div>
                <div class="modal-body">
                    <div class="mb-3"><label class="form-label">{{__('Name')}}</label><input name="name" value="{{old('name', $category->name)}}" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label">{{__('Amount')}}</label><input type="number" min="0" step="0.01" name="amount" value="{{old('amount', $category->amount)}}" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label">{{__('Frequency')}}</label><select name="frequency" class="form-select">@foreach(['term', 'monthly', 'annual', 'one_time'] as $frequency)<option value="{{$frequency}}" @selected(old('frequency', $category->frequency) === $frequency)>{{__(ucwords(str_replace('_', ' ', $frequency)))}}</option>@endforeach</select></div>
                    <div><label class="form-label">{{__('Description')}}</label><textarea name="description" class="form-control">{{old('description', $category->description)}}</textarea></div>
                </div>
                <div class="modal-footer"><button class="btn btn-primary">{{__('Update Fee Category')}}</button></div>
            </form>
        </div>
    </div>
@endforeach

<div class="modal fade" id="categoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="{{route('fee-categories.store')}}" class="modal-content">
            @csrf
            <div class="modal-header"><h5 class="modal-title">{{__('Add Fee Category')}}</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{__('Close')}}"></button></div>
            <div class="modal-body">
                <div class="mb-3"><label class="form-label">{{__('Name')}}</label><input name="name" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">{{__('Amount')}}</label><input type="number" min="0" step="0.01" name="amount" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">{{__('Frequency')}}</label><select name="frequency" class="form-select"><option value="term">{{__('Term')}}</option><option value="monthly">{{__('Monthly')}}</option><option value="annual">{{__('Annual')}}</option><option value="one_time">{{__('One Time')}}</option></select></div>
                <div><label class="form-label">{{__('Description')}}</label><textarea name="description" class="form-control"></textarea></div>
            </div>
            <div class="modal-footer"><button class="btn btn-primary">{{__('Save Category')}}</button></div>
        </form>
    </div>
</div>
@endsection
