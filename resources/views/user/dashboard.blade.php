<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Pet Owner Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8fafc; }
        .navbar { background-color: #198754; }
        .navbar-brand, .nav-link { color: white !important; }
        .card { border-radius: 12px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .pet-card { background: #fff; border-left: 6px solid #198754; margin-bottom: 20px; }
        .pet-card h5 { color: #198754; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg px-4">
    <a class="navbar-brand fw-bold" href="#">🐾 Pet Owner Portal</a>
    <div class="collapse navbar-collapse">
        <ul class="navbar-nav ms-auto">
            <li class="nav-item"><a class="nav-link" href="#">Dashboard</a></li>
            <li class="nav-item"><a class="nav-link" href="#">My Pets</a></li>
            <li class="nav-item"><a class="nav-link" href="#">Certificates</a></li>
            <li class="nav-item"><a class="nav-link" href="#">Reminders</a></li>
            <li class="nav-item">
    <a class="nav-link text-warning" href="#" 
       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
        Logout
    </a>
</li>

<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
    @csrf
</form>

        </ul>
    </div>
</nav>

<div class="container mt-4">

    <!-- Greeting -->
    <div class="card mb-4">
        <div class="card-body text-center">
            <h4>🐾 Hello, {{ $user->name ?? 'User' }}!</h4>
            <p class="text-muted">Welcome to your Pet Vaccination Dashboard</p>
        </div>
    </div>

    <!-- Pets Section -->
    <div class="card mb-4">
        <div class="card-header bg-light">
            <strong>Your Pets</strong>
        </div>
        <div class="card-body">
            @foreach($pets as $pet)
                <div class="pet-card p-3">
                    <h5>🐶 {{ $pet['name'] }} ({{ $pet['breed'] }})</h5>
                    <p>Last Vaccination: <strong>{{ $pet['last_vaccine'] }}</strong></p>
                    <p>Next Due: <strong>{{ $pet['next_due'] }}</strong></p>
                    <div>
                        <button class="btn btn-outline-primary btn-sm">📄 View Certificate</button>
                        <button class="btn btn-outline-warning btn-sm">🔔 Set Reminder</button>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- History Section -->
    <div class="card mb-4">
        <div class="card-header bg-light">
            <strong>📊 Vaccination History</strong>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead class="table-secondary">
                    <tr>
                        <th>Date</th>
                        <th>Vaccine No</th>
                        <th>Type</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>2025-10-15</td>
                        <td>VX-123</td>
                        <td>Rabies</td>
                        <td>Completed ✅</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

</div>

</body>
</html>
