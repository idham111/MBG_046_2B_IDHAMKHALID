<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>
    <h2>Form Login</h2>

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div>
            <label>Email</label><br>
            <input type="email" name="email" value="{{ old('email') }}" required>
        </div>
        <div style="margin-top: 10px;">
            <label>Password</label><br>
            <input type="password" name="password" required>
        </div>
        <div style="margin-top: 10px;">
            <button type="submit">Login</button>
        </div>
    </form>

    @if ($errors->any())
        <div style="color: red; margin-top: 15px;">
            {{ $errors->first() }}
        </div>
    @endif
</body>
</html>