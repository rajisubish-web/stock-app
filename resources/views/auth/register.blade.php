<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Company Registration</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5" style="max-width:420px">
    <h4 class="mb-3">Company Registration</h4>
    @if ($errors->any()) <div class="alert alert-danger">{{ $errors->first() }}</div> @endif
    <form method="POST" action="{{ url('/register') }}">
        @csrf
        <input type="text" name="company_name" class="form-control mb-2" placeholder="Company name" value="{{ old('company_name') }}" required>
        <input type="text" name="phone" class="form-control mb-2" placeholder="Phone" value="{{ old('phone') }}">
        <input type="text" name="name" class="form-control mb-2" placeholder="Your name" value="{{ old('name') }}" required>
        <input type="email" name="email" class="form-control mb-2" placeholder="Email" value="{{ old('email') }}" required>
        <input type="password" name="password" class="form-control mb-2" placeholder="Password (min 8)" required>
        <input type="password" name="password_confirmation" class="form-control mb-2" placeholder="Confirm password" required>
        <button class="btn btn-dark w-100">Register</button>
    </form>
    <a href="{{ route('login') }}">Login</a>
</div>
</body>
</html>
