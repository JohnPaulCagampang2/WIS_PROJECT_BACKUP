@extends('layouts.app')

@section('content')
<div class="container-fluid p-4" style="background-color: #f8f9fa; min-height: 100vh;">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">
            <img src="/images/logo.png" alt="Logo" style="width:40px; height:40px; margin-right:10px;">
            Vaccination Management System
        </h3>
        <nav>
            <a href="#" class="btn btn-outline-primary mx-1">Dashboard</a>
            <a href="#" class="btn btn-outline-primary mx-1">Barangays</a>
            <a href="#" class="btn btn-outline-primary mx-1">Staff</a>
            <a href="#" class="btn btn-outline-primary mx-1">Reports</a>
            <a href="#" class="btn btn-outline-primary mx-1">Export</a>
            <a href="#" class="btn btn-outline-secondary mx-1">⚙️</a>
        </nav>
    </div>

    <!-- Stats Section -->
    <div class="row text-center mb-4">
        <div class="col-md-3 mb-3">
            <div class="card shadow-sm border-success">
                <div class="card-body">
                    <h5 class="text-success fw-bold">Total Barangays</h5>
                    <h3>16</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card shadow-sm border-primary">
                <div class="card-body">
                    <h5 class="text-primary fw-bold">Total Dogs</h5>
                    <h3>2,340</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card shadow-sm border-warning">
                <div class="card-body">
                    <h5 class="text-warning fw-bold">Vaccinated Dogs</h5>
                    <h3>1,875</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card shadow-sm border-danger">
                <div class="card-body">
                    <h5 class="text-danger fw-bold">Coverage</h5>
                    <h3>80%</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Coverage Chart -->
    <div class="card mb-4 shadow-sm">
        <div class="card-header fw-bold bg-light">📊 Vaccination Coverage by Barangay</div>
        <div class="card-body">
            <p>[Barangay A] <span class="text-success">██████████████████</span> 92%</p>
            <p>[Barangay B] <span class="text-primary">██████████</span> 65%</p>
            <p>[Barangay C] <span class="text-warning">██████████████</span> 85%</p>
        </div>
    </div>

    <!-- Upcoming Schedules -->
    <div class="card mb-4 shadow-sm">
        <div class="card-header fw-bold bg-light">📅 Upcoming Vaccination Schedules</div>
        <div class="card-body">
            <ul>
                <li>Barangay A: <strong>Oct 23, 2025</strong></li>
                <li>Barangay B: <strong>Oct 25, 2025</strong></li>
            </ul>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="card shadow-sm mb-5">
        <div class="card-header fw-bold bg-light">📈 Recent Activity</div>
        <div class="card-body">
            <p>✅ Staff Ana added 12 records in Barangay C</p>
            <p>✅ 5 Certificates generated today</p>
        </div>
    </div>
</div>
@endsection