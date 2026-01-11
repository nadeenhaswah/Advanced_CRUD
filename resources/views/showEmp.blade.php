<!DOCTYPE html>
<html>
<head>
    <title>emp Details</title>
    <style>
        body { font-family: Arial; background: #f4f6f8; }
        .container { width: 40%; margin: 50px auto; background: #fff; padding: 20px; }
        p { font-size: 18px; }
        a { text-decoration: none; color: #3498db; }
    </style>
</head>
<body>

<div class="container">
    <h2>Department Details</h2>

    <p><strong>ID:</strong> {{ $employee->id }}</p>
    <p><strong>Fisrt Name:</strong> {{ $employee->first_name }}</p>
    <p><strong>Last Name:</strong> {{ $employee->last_name }}</p>
    <p><strong>Email:</strong> {{ $employee->email}}</p>
<p><strong>Department:</strong>
    {{ $employee->department->name ?? 'No Department' }}
</p>

    <a href="{{ route('employees.index') }}">⬅ Back to list</a>
</div>

</body>
</html>
