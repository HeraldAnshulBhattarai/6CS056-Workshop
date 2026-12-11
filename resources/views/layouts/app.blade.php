<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Training Institute</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 35px; background: #f4f4f4; }
        .container { max-width: 1000px; margin: auto; background: white; padding: 25px; border-radius: 8px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        input, textarea { display: block; width: 100%; padding: 9px; margin: 7px 0 15px; box-sizing: border-box; }
        button, .btn { padding: 9px 14px; cursor: pointer; text-decoration: none; border: 0; background: #2563eb; color: white; border-radius: 4px; }
        .danger { background: #dc2626; }
        .success { color: green; margin-bottom: 15px; }
        .error { color: red; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Training Institute Management System</h1>
        @yield('content')
    </div>
</body>
</html>
