<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</head>
<body>
        @if(session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Success',
        text: "{{ session('success') }}",
        timer: 2500,
        showConfirmButton: false
    });
</script>
@endif

<form action="{{ route('employees.update', $employee->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div>
        <label>First Name</label>
        <input type="text" name="first_name"
               value="{{ old('first_name', $employee->first_name) }}">
    </div>

    <div>
        <label>Last Name</label>
        <input type="text" name="last_name"
               value="{{ old('last_name', $employee->last_name) }}">
    </div>

    <div>
        <label>Email</label>
        <input type="email" name="email"
               value="{{ old('email', $employee->email) }}">
    </div>

    <div>
        <label>Department</label>
        <select name="department_id">
            <option value="">-- Select Department --</option>

            @foreach($departments as $department)
                <option value="{{ $department->id }}"
                    {{ old('department_id', $employee->department_id) == $department->id ? 'selected' : '' }}>
                    {{ $department->name }}
                </option>
            @endforeach
        </select>
    </div>

    <button type="submit">Update</button>
</form>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.querySelectorAll('.delete-form').forEach(form => {
    form.addEventListener('submit', function(e) {
        e.preventDefault();

        Swal.fire({
            title: 'Are you sure?',
            text: "This employee will be updated!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, update it!'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });
});
</script>
</body>
</html>
