<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Barangay Staff Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8fafc;
        }
        .navbar {
            background-color: #007bff;
            color: white;
        }
        .navbar-brand, .nav-link, .navbar-text {
            color: white !important;
        }
        .card {
            border-radius: 12px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        table td, table th {
            vertical-align: middle;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg px-4">
    <a class="navbar-brand fw-bold" href="#">🐾 Barangay: {{ $barangay }}</a>
    <div class="collapse navbar-collapse">
        <ul class="navbar-nav ms-auto">
            <li class="nav-item"><a class="nav-link" href="#">Dashboard</a></li>
            <li class="nav-item"><a class="nav-link" href="#">Vaccinations</a></li>
            <li class="nav-item"><a class="nav-link" href="#">Reports</a></li>
            <li class="nav-item"><a class="nav-link" href="#">Profile</a></li>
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

    <!-- Stats Section -->
    <div class="row text-center mb-4">
        <div class="col-md-4">
            <div class="card bg-success text-white">
                <div class="card-body">
                    🐶 <h4>{{ $stats['total_dogs'] }}</h4>
                    <p>Total Dogs</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    💉 <h4>{{ $stats['vaccinated'] }}</h4>
                    <p>Vaccinated Dogs</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    🧾 <h4>{{ $stats['coverage'] }}%</h4>
                    <p>Coverage</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Vaccination Form -->
    <div class="card mb-4">
        <div class="card-header bg-light">
            <strong>➕ Add New Vaccination Record</strong>
        </div>
        <div class="card-body">
            <form class="row g-2">
                <div class="col-md-2"><input type="text" class="form-control" placeholder="Owner Name"></div>
                <div class="col-md-2"><input type="text" class="form-control" placeholder="Dog Name"></div>
                <div class="col-md-2"><input type="text" class="form-control" placeholder="Breed"></div>
                <div class="col-md-2"><input type="date" class="form-control"></div>
                <div class="col-md-2"><input type="text" class="form-control" placeholder="Vaccine No."></div>
                <div class="col-md-2"><button class="btn btn-success w-100">💾 Save</button></div>
            </form>
        </div>
    </div>

    <!-- Search Section -->
    <div class="card mb-4">
        <div class="card-header bg-light">
            <strong>🔍 Search Records</strong>
        </div>
        <div class="card-body">
            <form class="row g-2">
                <div class="col-md-6"><input type="text" class="form-control" placeholder="Search Dog Name / Owner"></div>
                <div class="col-md-4"><input type="date" class="form-control"></div>
                <div class="col-md-2"><button class="btn btn-primary w-100">Search</button></div>
            </form>
        </div>
    </div>

    <!-- Table Section -->
    <div class="card mb-4">
        <div class="card-header bg-light">
            <strong>📋 Results Table</strong>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead class="table-secondary">
                    <tr>
                        <th>Dog Name</th>
                        <th>Owner</th>
                        <th>Date</th>
                        <th>Vaccine No</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($records as $r)
                        <tr>
                            <td>{{ $r['dog'] }}</td>
                            <td>{{ $r['owner'] }}</td>
                            <td>{{ $r['date'] }}</td>
                            <td>{{ $r['vaccine'] }}</td>
                            <td>{{ $r['status'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Barangay Report -->
    <div class="card mb-5">
        <div class="card-header bg-light">
            <strong>📊 Barangay Report</strong>
        </div>
        <div class="card-body">
            <p><strong>Total Dogs:</strong> {{ $stats['total_dogs'] }}</p>
            <p><strong>Vaccinated:</strong> {{ $stats['vaccinated'] }}</p>
            <p><strong>Pending:</strong> {{ $stats['total_dogs'] - $stats['vaccinated'] }}</p>
        </div>
    </div>
</div>

</body>
</html>
