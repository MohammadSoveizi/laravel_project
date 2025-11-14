<!DOCTYPE html>
<html lang="fa">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Task Management')</title>
    <style>
        body {
            font-family: "Tahoma", sans-serif;
            direction: rtl;
            margin: 40px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #999;
            padding: 8px;
            text-align: center;
        }
        th {
            background: #f0f0f0;
        }
        a, button {
            text-decoration: none;
            padding: 5px 10px;
            margin: 2px;
            display: inline-block;
        }
        .btn-primary { background-color: #007bff; color: white; }
        .btn-secondary { background-color: #6c757d; color: white; }
        .btn-danger { background-color: #dc3545; color: white; }
        .btn-info { background-color: #17a2b8; color: white; }
    </style>
</head>
<body>
    <h2 style="text-align:center;">Task Management</h2>
    <hr>
    @yield('content')
</body>
</html>
