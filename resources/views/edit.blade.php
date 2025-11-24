<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">
    <h2 class="mb-4 fw-bold">Edit User</h2>

    <div class="card shadow-sm">
        <div class="card-body">

            <form action="/user/update/{{ $user->id }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="name" value="{{ $user->name }}" class="form-control" required>
                </div>

                <div class="mb-4">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" value="{{ $user->email }}" class="form-control" required>
                </div>

                <button class="btn btn-success">Update User</button>
                <a href="/" class="btn btn-secondary">Back</a>
            </form>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
