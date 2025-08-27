
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - PortoIndah</title>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>
<body>
    <div class="container" style="max-width:400px;margin:60px auto;">
        <div class="window" style="box-shadow:4px 4px 0px 0px #000;border-radius:12px;">
            <div class="card-header">
                <div class="browser-controls">
                    <div class="control yellow"></div>
                    <div class="control green"></div>
                    <div class="control red"></div>
                </div>
                <div class="card-title">Login Admin</div>
            </div>
            <div class="window-content">
                @if(session('status'))
                    <div style="color:green;margin-bottom:10px;">{{ session('status') }}</div>
                @endif
                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="email">Email</label>
                        <input type="email" name="email" id="email" class="form-control" required autofocus value="{{ old('email') }}">
                        @error('email')<div style="color:red;font-size:13px;">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label for="password">Password</label>
                        <input type="password" name="password" id="password" class="form-control" required>
                        @error('password')<div style="color:red;font-size:13px;">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label><input type="checkbox" name="remember"> Remember me</label>
                    </div>
                    <div class="mb-3" style="display:flex;justify-content:space-between;align-items:center;">
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" style="font-size:13px;">Forgot password?</a>
                        @endif
                        <button type="submit" class="btn">Log in</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
