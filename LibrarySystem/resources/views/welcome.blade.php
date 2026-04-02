<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-md navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="/">Library System</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    @guest
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('register') }}">Register</a>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="card text-center">
            <div class="card-header bg-primary text-white">
                <h1>Welcome to Library System</h1>
            </div>
            <div class="card-body">
                <p class="lead">Your one-stop destination for borrowing and managing books!</p>
                <hr>
                <h5>Features:</h5>
                <ul class="list-unstyled">
                    <li>✅ User Registration & Login</li>
                    <li>✅ Role Management (Admin, Librarian, Member)</li>
                    <li>✅ Book Management (Add, Edit, Delete)</li>
                    <li>✅ Borrowing System with Limit Control</li>
                    <li>✅ View Borrowed Books History</li>
                </ul>
                @guest
                    <a href="{{ route('register') }}" class="btn btn-success btn-lg mt-3">Get Started</a>
                @else
                    <a href="{{ route('dashboard') }}" class="btn btn-primary btn-lg mt-3">Go to Dashboard</a>
                @endguest
            </div>
        </div>
    </div>
</body>
</html>