<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <div class="card">
        <div class="card-header">
            <h3>Add Student</h3>
        </div>

        <div class="card-body">

            <form action="{{ route('students.store') }}" method="POST">

                @csrf

                <!-- Name -->
                <div class="mb-3">
                    <label class="form-label">Student Name</label>
                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        placeholder="Enter Student Name">
                </div>

                <!-- Email -->
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        placeholder="Enter Email">
                </div>

                <!-- Phone -->
                <div class="mb-3">
                    <label class="form-label">Phone</label>
                    <input
                        type="text"
                        name="phone"
                        class="form-control"
                        placeholder="Enter Phone Number">
                </div>

                <button type="submit" class="btn btn-primary">
                    Save Student
                </button>

                <a href="{{ route('students.index') }}" class="btn btn-secondary">
                    Back
                </a>

            </form>

        </div>
    </div>

</div>

</body>
</html>
