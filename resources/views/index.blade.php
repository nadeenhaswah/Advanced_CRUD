<!DOCTYPE html>
<html>
<head>
    <title>Departments</title>
    <style>
        body { font-family: Arial; background: #f4f6f8; }
        .container { width: 70%; margin: 40px auto; background: #fff; padding: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 10px; border-bottom: 1px solid #ddd; text-align: center; }
        a { text-decoration: none; color: #3498db; }
        .btn { padding: 5px 10px; border: none; cursor: pointer; }
        .btn-delete { background: #e74c3c; color: #fff; }
        .top { display: flex; justify-content: space-between; margin-bottom: 15px; }
    </style>
</head>
<body>

<div class="container">
    <div class="top">
        <h2>Departments</h2>
        <a href="{{ route('departments.create') }}">➕ Add Department</a>
    </div>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Actions</th>
        </tr>

        @foreach ($departments as $department)
        <tr>
            <td>{{ $department->id }}</td>
            <td>{{ $department->name }}</td>
            <td>
                <a href="{{ route('departments.show', $department->id) }}">View</a> |
                <a href="{{ route('departments.edit', $department->id) }}">Edit</a> |

                <form action="{{ route('departments.destroy', $department->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-delete">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
</div>

</body>
</html>
