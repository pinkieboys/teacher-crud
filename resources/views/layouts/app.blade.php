<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title') - Teacher CRUD</title>
    <style>
        body { font-family: system-ui, sans-serif; background: #f1f5f9; color: #0f172a; margin: 0; }
        .card { max-width: 760px; margin: 40px auto; background: #fff; padding: 32px; border-radius: 12px; box-shadow: 0 4px 16px #0001; }
        h1 { margin-top: 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { padding: 10px; border-bottom: 1px solid #e2e8f0; text-align: left; }
        th { background: #1e3a8a; color: #fff; }
        label { display: block; margin: 14px 0 6px; font-weight: 600; }
        input, select { width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box; font-size: 15px; }
        .btn { display: inline-block; border: 0; border-radius: 6px; padding: 8px 16px; color: #fff; background: #2563eb; text-decoration: none; cursor: pointer; font-size: 14px; }
        .edit { background: #d97706; } .danger { background: #dc2626; } .gray { background: #64748b; }
        .actions { margin-top: 20px; }
        .success { background: #dcfce7; color: #166534; padding: 10px 14px; border-radius: 6px; }
        .error { color: #dc2626; font-size: 14px; }
    </style>
</head>
<body>
    <div class="card">
        @if (session('success'))
            <p class="success">{{ session('success') }}</p>
        @endif

        @yield('content')
    </div>
</body>
</html>
