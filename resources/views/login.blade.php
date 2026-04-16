<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #FFF4E0;
        }
        .card {
            border: none;
        }
        .btn-orange {
            background-color: #FF6F00;
            border-color: #FF6F00;
        }
        .btn-orange:hover {
            background-color: #e65c00;
            border-color: #e65c00;
        }
        .card-title {
            color: #FF6F00;
        }
        a {
            color: #FF6F00;
        }
        a:hover {
            color: #e65c00;
            text-decoration: none;
        }
        .error-msg {
            color: red;
            margin-top: 10px;
        }
        input.form-control {
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="card shadow-sm" style="width: 100%; max-width: 400px;">
        <div class="card-body">
            <h3 class="card-title text-center mb-4">Login</h3>

            <form action="{{ route('loginPost') }}" method="POST">
                @csrf
                <input type="email" name="email" class="form-control" placeholder="Email" required autofocus>
                <input type="password" name="password" class="form-control" placeholder="Password" required>
                <div class="d-grid">
                    <button type="submit" class="btn btn-orange">Login</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
