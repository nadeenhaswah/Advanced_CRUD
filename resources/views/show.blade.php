<!DOCTYPE html>
<html>
<head>
    <title>Department Details</title>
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

    <p><strong>ID:</strong> {{ $department->id }}</p>
    <p><strong>Name:</strong> {{ $department->name }}</p>

    <a href="{{ route('departments.index') }}">⬅ Back to list</a>
</div>

</body>
</html>
