@extends('layouts.app')
@section('title', __('System Settings'))
@section('content')
<div class="d-flex justify-content-between mb-4">
    <h3 class="fw-bold">{{__('System Settings')}}</h3>
    <a href="{{route('users.index')}}" class="btn btn-light"><i class="bi bi-people me-1"></i>{{__('User Management')}}</a>
</div>
@if($errors->any())
    <div class="alert alert-danger" role="alert">@foreach($errors->all() as $error)<div>{{$error}}</div>@endforeach</div>
@endif
<form method="POST" action="{{route('settings.update')}}" enctype="multipart/form-data" class="card p-4">
    @csrf
    @method('PUT')
    <div class="row g-3">
        <div class="col-md-6"><label class="form-label">{{__('School Name *')}}</label><input name="school_name" value="{{old('school_name', $settings['school_name'] ?? 'EduManage School')}}" class="form-control" required></div>
        <div class="col-md-6"><label class="form-label">{{__('Principal Name')}}</label><input name="principal_name" value="{{old('principal_name', $settings['principal_name'] ?? '')}}" class="form-control"><div class="form-text">{{__('This name appears on graduation certificates.')}}</div></div>
        <div class="col-md-6"><label class="form-label">{{__('School Email')}}</label><input type="email" name="school_email" value="{{old('school_email', $settings['school_email'] ?? '')}}" class="form-control"></div>
        <div class="col-md-6"><label class="form-label">{{__('School Phone')}}</label><input name="school_phone" value="{{old('school_phone', $settings['school_phone'] ?? '')}}" class="form-control"></div>
        <div class="col-md-6"><label class="form-label">{{__('Timezone')}}</label><input name="timezone" value="{{old('timezone', $settings['timezone'] ?? 'Asia/Phnom_Penh')}}" class="form-control"></div>
        <div class="col-md-12"><label class="form-label">{{__('School Address')}}</label><textarea name="school_address" class="form-control">{{old('school_address', $settings['school_address'] ?? '')}}</textarea></div>
        <div class="col-md-12"><label class="form-label">{{__('Current Academic Term')}}</label><input name="academic_term" value="{{old('academic_term', $settings['academic_term'] ?? '')}}" class="form-control"></div>
    </div>

    <hr class="my-4">
    <h4 class="h5 fw-bold">{{__('Graduation Certificate Template')}}</h4>
    <p class="text-muted">{{__('These shared settings apply to certificate previews and all issued certificates.')}}</p>
    <div class="row g-3">
        <div class="col-md-6"><label class="form-label">{{__('Certificate Eyebrow')}}</label><input name="certificate_eyebrow" value="{{old('certificate_eyebrow', $settings['certificate_eyebrow'] ?? 'Official Certificate')}}" class="form-control" maxlength="150"></div>
        <div class="col-md-6"><label class="form-label">{{__('Certificate Title')}}</label><input name="certificate_title" value="{{old('certificate_title', $settings['certificate_title'] ?? 'Certificate of Graduation')}}" class="form-control" maxlength="150"></div>
        <div class="col-md-12"><label class="form-label">{{__('Certificate Introduction')}}</label><input name="certificate_intro" value="{{old('certificate_intro', $settings['certificate_intro'] ?? 'This certificate is proudly presented to')}}" class="form-control" maxlength="255"></div>
        <div class="col-md-12"><label class="form-label">{{__('Certificate Statement')}}</label><textarea name="certificate_statement" class="form-control" maxlength="1000" rows="3">{{old('certificate_statement', $settings['certificate_statement'] ?? 'for successfully completing the academic requirements of :school_name.')}}</textarea><div class="form-text">{{__('Use :school_name to insert the school name.')}}</div></div>
        <div class="col-md-6"><label class="form-label">{{__('Signatory Title')}}</label><input name="certificate_signatory_title" value="{{old('certificate_signatory_title', $settings['certificate_signatory_title'] ?? 'Principal')}}" class="form-control" maxlength="100"></div>
        <div class="col-md-6"><label class="form-label">{{__('Certificate Issue Date')}}</label><input type="date" name="certificate_issued_date" value="{{old('certificate_issued_date', $settings['certificate_issued_date'] ?? '')}}" class="form-control"><div class="form-text">{{__('Leave blank to use the current date.')}}</div></div>
        <div class="col-md-6">
            <label class="form-label">{{__('Certificate Logo')}}</label>
            <input type="file" name="certificate_logo_file" accept="image/jpeg,image/png,image/webp" class="form-control">
            <div class="form-text">{{__('Upload a JPG, PNG, or WebP image up to 2 MB.')}}</div>
            @if(!empty($settings['certificate_logo']))
                <div class="d-flex align-items-center gap-3 mt-3">
                    <img src="{{asset('storage/'.$settings['certificate_logo'])}}" alt="{{__('Current certificate logo')}}" style="max-width: 140px; max-height: 80px; object-fit: contain;">
                    <label class="form-check-label"><input type="checkbox" name="remove_certificate_logo" value="1" class="form-check-input"> {{__('Remove current logo')}}</label>
                </div>
            @endif
        </div>
    </div>
    <div class="text-end mt-4"><button class="btn btn-primary">{{__('Save Settings')}}</button></div>
</form>
@endsection
