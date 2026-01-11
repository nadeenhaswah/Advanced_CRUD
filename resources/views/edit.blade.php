<!DOCTYPE html>
<html>
<head>
    <title>Edit Department</title>
    <style>
        body { font-family: Arial; background: #f4f6f8; }
        .container { width: 40%; margin: 50px auto; background: #fff; padding: 20px; }
        input { width: 100%; padding: 8px; margin: 10px 0; }
        button { padding: 8px 15px; background: #f39c12; color: #fff; border: none; }
    </style>
</head>
<body>

<div class="container">
    <h2>Edit Department</h2>

    <form action="{{ route('departments.update', $department->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Department Name</label>
        <input type="text" name="name" value="{{ $department->name }}" required>

        <button type="submit">Update</button>
    </form>
</div>

</body>
</html>
