<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - ServisGadget</title>
    <style>
        *{box-sizing:border-box}
        body{font:15px/1.5 system-ui,-apple-system,"Segoe UI",Roboto,sans-serif;margin:0;background:#f8fafc;color:#0f172a;display:flex;align-items:center;justify-content:center;min-height:100vh;padding:16px}
        .login-box{background:#fff;padding:32px;border-radius:14px;border:1px solid #e2e8f0;box-shadow:0 4px 16px rgba(15,23,42,.06);width:100%;max-width:380px}
        .login-brand{display:flex;align-items:center;justify-content:center;gap:10px;margin-bottom:20px;font-size:20px;font-weight:700}
        .login-brand span{background:#2563eb;border-radius:9px;width:36px;height:36px;display:grid;place-items:center}
        .login-brand img{width:22px;height:22px;object-fit:contain}
        label{display:block;margin-top:12px;font-weight:600;font-size:13px}
        input[type="email"],input[type="password"]{width:100%;padding:9px 11px;margin-top:4px;border:1px solid #cbd5e1;border-radius:8px;font:inherit}
        input:focus{outline:2px solid #2563eb;outline-offset:1px}
        .error{color:#dc2626;font-size:12px;margin-top:4px}
        .alert-success{background:#dcfce7;color:#166534;padding:10px 14px;border-radius:8px;margin-bottom:16px;font-size:14px}
        .checkbox-row{display:flex;align-items:center;gap:8px;margin-top:14px;font-size:14px}
        .checkbox-row label{display:inline;margin-top:0;font-weight:400}
        .btn{margin-top:20px;width:100%;padding:10px;background:#2563eb;color:#fff;border:none;border-radius:8px;cursor:pointer;font-size:15px;font-weight:600}
        .btn:hover{background:#1d4ed8}
    </style>
</head>
<body>
    <div class="login-box">
        <div class="login-brand">
            <span><img src="{{ asset('images/logo.png') }}" alt="Logo"></span>
            ServisGadget
        </div>

        @if (session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf

            <label for="email">Email</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" autofocus>
            @error('email')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="password">Password</label>
            <input type="password" name="password" id="password">
            @error('password')
                <div class="error">{{ $message }}</div>
            @enderror

            <div class="checkbox-row">
                <input type="checkbox" name="remember" id="remember">
                <label for="remember">Ingat saya</label>
            </div>

            <button type="submit" class="btn">Masuk</button>
        </form>
    </div>
</body>
</html>