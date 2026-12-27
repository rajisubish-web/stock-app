<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5" style="max-width:420px">
    <h4 class="mb-3">Login</h4>
    @if ($errors->any()) <div class="alert alert-danger">{{ $errors->first() }}</div> @endif
    <form method="POST" action="{{ url('/login') }}">
        @csrf
        <input type="email" name="email" class="form-control mb-2" placeholder="Email" value="{{ old('email') }}" required>
        <input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
        <button class="btn btn-dark w-100">Login</button>
    </form>
    <a href="{{ route('register') }}">Register company</a>
</div>
</body>
</html>
