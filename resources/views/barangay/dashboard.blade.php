@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold text-green-700 mb-4">Barangay Dashboard</h1>

<div class="grid grid-cols-3 gap-4 mb-6">
    <div class="p-4 bg-green-100 rounded shadow">
        <h2 class="text-lg font-semibold">🐶 Total Dogs</h2>
        <p class="text-3xl font-bold">{{ $stats['total_dogs'] ?? 0 }}</p>
    </div>
    <div class="p-4 bg-green-100 rounded shadow">
        <h2 class="text-lg font-semibold">💉 Vaccinated</h2>
        <p class="text-3xl font-bold">{{ $stats['vaccinated'] ?? 0 }}</p>
    </div>
    <div class="p-4 bg-green-100 rounded shadow">
        <h2 class="text-lg font-semibold">📈 Coverage</h2>
        <p class="text-3xl font-bold">{{ $stats['coverage'] ?? 0 }}%</p>
    </div>
</div>

<div class="bg-white p-4 rounded shadow">
    <h3 class="text-lg font-semibold mb-3">📋 Vaccination Records</h3>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Owner</th>
                <th>Dog</th>
                <th>Date</th>
                <th>Vaccine</th>
            </tr>
        </thead>
        <tbody>
            @foreach($records ?? [] as $r)
                <tr>
                    <td>{{ $r['owner'] }}</td>
                    <td>{{ $r['dog'] }}</td>
                    <td>{{ $r['date'] }}</td>
                    <td>{{ $r['vaccine'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
