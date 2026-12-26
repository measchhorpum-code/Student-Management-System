<!doctype html>
<html lang="{{app()->getLocale()}}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>{{__('Forgot Password')}}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Noto+Sans+Khmer:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { min-height:100vh; background:linear-gradient(135deg,#eef2ff,#dbeafe); }
        .card { max-width:430px; border:0; border-radius:18px; }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center p-3" style="font-family:Inter,'Noto Sans Khmer',sans-serif">
    <div class="card w-100 p-4">
        <div class="d-flex justify-content-end mb-3">@include('partials.language-switcher')</div>
        <h3 class="mb-2">{{__('Forgot password')}}</h3>
        <p class="text-muted">{{__('Enter your email to receive a reset link.')}}</p>
        <form method="POST" action="{{ route('password.email') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label">{{__('Email address')}}</label>
                <input type="email" name="email" value="{{ old('email') }}" class="form-control form-control-lg" required>
            </div>
            @if(session('status'))
                <div class="alert alert-success">{{ __(session('status')) }}</div>
            @endif
            @if ($errors->has('email'))
                <div class="alert alert-danger">{{ __($errors->first('email')) }}</div>
            @endif
            <button class="btn btn-primary w-100">{{__('Send Reset Link')}}</button>
        </form>
        <a class="d-block text-center mt-3" href="{{ route('login') }}">{{__('Back to login')}}</a>
    </div>
</body>
</html>
