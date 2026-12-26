@extends('layouts.app')
@section('title', __('User Management'))
@section('content')
@if($errors->any())
    <div class="alert alert-danger" role="alert">@foreach($errors->all() as $error)<div>{{$error}}</div>@endforeach</div>
@endif
<div class="d-flex justify-content-between mb-4">
    <h3 class="fw-bold">{{__('User Accounts')}}</h3>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#userModal">{{__('Add User')}}</button>
</div>
<div class="card p-3">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>{{__('Name')}}</th><th>{{__('Email')}}</th><th>{{__('Role')}}</th><th>{{__('Status')}}</th><th>{{__('Actions')}}</th></tr></thead>
            <tbody>
            @forelse($users as $user)
                <tr>
                    <td class="fw-semibold">{{$user->name}}</td>
                    <td>{{$user->email}}</td>
                    <td>{{__(ucwords(str_replace('_', ' ', $user->role)))}}</td>
                    <td><span class="badge bg-{{$user->is_active ? 'success' : 'secondary'}}">{{$user->is_active ? __('Active') : __('Inactive')}}</span></td>
                    <td class="text-end">
                        @if($user->id !== auth()->id() && ($user->role !== 'super_admin' || auth()->user()->role === 'super_admin'))
                            <button type="button" class="btn btn-sm btn-light" data-bs-toggle="modal" data-bs-target="#userEdit{{$user->id}}" aria-label="{{__('Edit User')}}" title="{{__('Edit User')}}"><i class="bi bi-pencil"></i></button>
                        @endif
                        @if($user->id !== auth()->id() && ($user->role !== 'super_admin' || auth()->user()->role === 'super_admin'))
                            @include('partials.delete-form', ['action' => route('users.destroy', $user)])
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center py-5 text-muted">{{__('No users found')}}</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{$users->links()}}
</div>

@foreach($users as $user)
    @if($user->id !== auth()->id() && ($user->role !== 'super_admin' || auth()->user()->role === 'super_admin'))
        <div class="modal fade" id="userEdit{{$user->id}}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <form method="POST" action="{{route('users.update', $user)}}" class="modal-content">
                    @csrf
                    @method('PUT')
                    <div class="modal-header"><h5 class="modal-title">{{__('Edit User')}}</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{__('Close')}}"></button></div>
                    <div class="modal-body">
                        <div class="mb-3"><label class="form-label">{{__('Name')}}</label><input name="name" value="{{old('name', $user->name)}}" class="form-control" required maxlength="150"></div>
                        <div class="mb-3"><label class="form-label">{{__('Email')}}</label><input type="email" name="email" value="{{old('email', $user->email)}}" class="form-control" required maxlength="255"></div>
                        <div class="mb-3"><label class="form-label">{{__('Phone')}}</label><input name="phone" value="{{old('phone', $user->phone)}}" class="form-control" maxlength="30"></div>
                        <div class="mb-3"><label class="form-label">{{__('Role')}}</label><select name="role" class="form-select" required>@foreach($roles as $role)<option value="{{$role}}" @selected(old('role', $user->role) === $role)>{{__(ucwords(str_replace('_', ' ', $role)))}}</option>@endforeach</select></div>
                        <div class="mb-3"><label class="form-label">{{__('New Password')}}</label><input type="password" name="password" class="form-control" autocomplete="new-password"><div class="form-text">{{__('Leave blank to keep the current password.')}}</div></div>
                        <div class="form-check"><input type="checkbox" name="is_active" value="1" class="form-check-input" id="activeUser{{$user->id}}" @checked(old('is_active', $user->is_active))><label for="activeUser{{$user->id}}" class="form-check-label">{{__('Active')}}</label></div>
                    </div>
                    <div class="modal-footer"><button class="btn btn-primary">{{__('Update User')}}</button></div>
                </form>
            </div>
        </div>
    @endif
@endforeach

<div class="modal fade" id="userModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="{{route('users.store')}}" class="modal-content">
            @csrf
            <div class="modal-header"><h5 class="modal-title">{{__('Create User')}}</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{__('Close')}}"></button></div>
            <div class="modal-body">
                <div class="mb-3"><label class="form-label">{{__('Name')}}</label><input name="name" value="{{old('name')}}" class="form-control" required maxlength="150"></div>
                <div class="mb-3"><label class="form-label">{{__('Email')}}</label><input type="email" name="email" value="{{old('email')}}" class="form-control" required maxlength="255"></div>
                <div class="mb-3"><label class="form-label">{{__('Phone')}}</label><input name="phone" value="{{old('phone')}}" class="form-control" maxlength="30"></div>
                <div class="mb-3"><label class="form-label">{{__('Password')}}</label><input type="password" name="password" class="form-control" required minlength="8" autocomplete="new-password"></div>
                <div class="mb-3"><label class="form-label">{{__('Role')}}</label><select name="role" class="form-select" required>@foreach($roles as $role)<option value="{{$role}}" @selected(old('role', $loop->first ? $role : null) === $role)>{{__(ucwords(str_replace('_', ' ', $role)))}}</option>@endforeach</select></div>
                <div class="form-check"><input type="checkbox" name="is_active" value="1" class="form-check-input" id="activeUser" @checked(old('is_active', true))><label for="activeUser" class="form-check-label">{{__('Active')}}</label></div>
            </div>
            <div class="modal-footer"><button class="btn btn-primary">{{__('Create User')}}</button></div>
        </form>
    </div>
</div>
@endsection
