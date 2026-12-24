<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Forgot Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { min-height:100vh; background:linear-gradient(135deg,#eef2ff,#dbeafe); }
        .card { max-width:430px; border:0; border-radius:18px; }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center p-3">
    <div class="card w-100 p-4">
        <h3 class="mb-2">Forgot password</h3>
        <p class="text-muted">Enter your email to receive a reset link.</p>
        <form method="POST" action="{{ route('password.email') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label">Email address</label>
                <input type="email" name="email" value="{{ old('email') }}" class="form-control form-control-lg" required>
            </div>
            @if(session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif
            <?php if ($errors->has('email')): ?>
                <div class="alert alert-danger">{{ $errors->first('email') }}</div>
            <?php endif; ?>
            <button class="btn btn-primary w-100">Send Reset Link</button>
        </form>
        <a class="d-block text-center mt-3" href="{{ route('login') }}">Back to login</a>
    </div>
</body>
</html>
