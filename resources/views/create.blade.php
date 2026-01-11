<!DOCTYPE html>
<html>
<head>
    <title>Create Department</title>
    <style>
        body { font-family: Arial; background: #f4f6f8; }
        .container { width: 40%; margin: 50px auto; background: #fff; padding: 20px; }
        input { width: 100%; padding: 8px; margin: 10px 0; }
        button { padding: 8px 15px; background: #2ecc71; color: #fff; border: none; }
        a { display: inline-block; margin-top: 10px; }
    </style>
</head>
<body>

<div class="container">
    <h2>Add Department</h2>

    <form action="{{ route('departments.store') }}" method="POST">
        @csrf

        <label>Department Name</label>
        <input type="text" name="name" required>

        <button type="submit">Save</button>
    </form>

    <a href="{{ route('departments.index') }}">⬅ Back</a>
</div>

</body>
</html>

