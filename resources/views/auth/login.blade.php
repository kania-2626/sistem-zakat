<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — BMH Kaltim</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --bmh-green: #1a6b3a; --bmh-gold: #f0c040;
            --bg: #f4f6f5; --card-bg: #fff;
            --text: #1a1a1a; --text-muted: #6c757d;
            --border: #dee2e6; --input-bg: #fff;
        }
        [data-theme="dark"] {
            --bg: #0f1512; --card-bg: #1a2820;
            --text: #e8f5e9; --text-muted: #90a896;
            --border: #2e4a38; --input-bg: #1e3328;
        }
        * { transition: background-color 0.3s, color 0.2s; }
        body {
            background: var(--bg);
            min-height: 100vh;
            display: flex; align-items: center; justify-content: center;
            font-family: 'Segoe UI', sans-serif;
        }
        .login-card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 2.5rem 2rem;
            width: 100%; max-width: 400px;
            box-shadow: 0 8px 32px rgba(26,107,58,0.08);
        }
        .login-logo {
            width: 56px; height: 56px;
            background: var(--bmh-green);
            border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 1rem;
        }
        .login-logo span { color: var(--bmh-gold); font-size: 28px; font-weight: 700; }
        .login-title { text-align: center; color: var(--text); font-weight: 700; font-size: 20px; }
        .login-sub   { text-align: center; color: var(--text-muted); font-size: 13px; margin-bottom: 1.5rem; }
        .form-label  { color: var(--text); font-size: 13px; font-weight: 600; }
        .form-control {
            background: var(--input-bg); color: var(--text);
            border-color: var(--border);
        }
        .form-control:focus {
            background: var(--input-bg); color: var(--text);
            border-color: var(--bmh-green);
            box-shadow: 0 0 0 0.2rem rgba(26,107,58,0.2);
        }
        .btn-login {
            background: var(--bmh-green); color: #fff;
            border: none; width: 100%; padding: 0.65rem;
            border-radius: 8px; font-weight: 600; font-size: 15px;
        }
        .btn-login:hover { background: #145530; color: #fff; }
        .toggle-wrap {
            position: absolute; top: 1.2rem; right: 1.2rem;
            display: flex; align-items: center; gap: 8px;
        }
        /* toggle mini */
        .toggle-switch { position:relative; width:48px; height:24px; --light:#d8dbe0; --dark:#1a6b3a; }
        .switch-label  { position:absolute; width:100%; height:24px; background:var(--dark); border-radius:12px; cursor:pointer; border:2px solid var(--dark); }
        .checkbox      { position:absolute; display:none; }
        .slider        { position:absolute; width:100%; height:100%; border-radius:12px; transition:0.3s; }
        .checkbox:checked ~ .slider { background-color:var(--light); }
        .slider::before {
            content:""; position:absolute; top:3px; left:4px;
            width:13px; height:13px; border-radius:50%;
            box-shadow: inset 6px -2px 0 0 var(--light);
            background:var(--dark); transition:0.3s;
        }
        .checkbox:checked ~ .slider::before {
            transform:translateX(23px); background:#f0c040; box-shadow:none;
        }
    </style>
</head>
<body>
    <div style="position:relative;">
        <div class="toggle-wrap">
            <i class="bi bi-sun" id="theme-icon" style="font-size:14px;color:var(--text-muted);"></i>
            <div class="toggle-switch">
                <input type="checkbox" class="checkbox" id="darkToggle">
                <label class="switch-label" for="darkToggle"><span class="slider"></span></label>
            </div>
        </div>

        <div class="login-card">
            <div class="login-logo"><span>B</span></div>
            <div class="login-title">Baitul Maal Hidayatullah</div>
            <div class="login-sub">Sistem Monitoring Zakat Kaltim</div>

            @if($errors->any())
                <div class="alert alert-danger py-2" style="font-size:13px;">
                    <i class="bi bi-exclamation-circle me-1"></i>{{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.post') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control"
                           value="{{ old('email') }}" placeholder="nama@bmhkaltim.com" required autofocus>
                </div>
                <div class="mb-4">
                    <label class="form-label">Password</label>
                    <div class="input-group">
                        <input type="password" name="password" id="pw-input" class="form-control" required>
                        <button type="button" class="btn btn-outline-secondary" id="pw-toggle"
                                style="border-color:var(--border);background:var(--input-bg);color:var(--text-muted);">
                            <i class="bi bi-eye" id="pw-icon"></i>
                        </button>
                    </div>
                </div>
                <button type="submit" class="btn-login">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Masuk
                </button>
            </form>

            <div class="text-center mt-3" style="font-size:11px;color:var(--text-muted);">
                &copy; {{ date('Y') }} BMH Kaltim
            </div>
        </div>
    </div>

    <script>
        // Dark mode
        const html = document.documentElement;
        const toggle = document.getElementById('darkToggle');
        const icon   = document.getElementById('theme-icon');
        const saved  = localStorage.getItem('bmh-theme') || 'light';
        applyTheme(saved);
        toggle.addEventListener('change', () => applyTheme(toggle.checked ? 'dark' : 'light'));
        function applyTheme(t) {
            html.setAttribute('data-theme', t);
            localStorage.setItem('bmh-theme', t);
            toggle.checked = t === 'dark';
            icon.className = t === 'dark' ? 'bi bi-moon-stars' : 'bi bi-sun';
        }
        // Show/hide password
        document.getElementById('pw-toggle').addEventListener('click', function () {
            const inp = document.getElementById('pw-input');
            const ic  = document.getElementById('pw-icon');
            if (inp.type === 'password') { inp.type = 'text'; ic.className = 'bi bi-eye-slash'; }
            else { inp.type = 'password'; ic.className = 'bi bi-eye'; }
        });
    </script>
</body>
</html>
