<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BarangayController extends Controller
{
    public function index()
    {
        $stats = [
            'total_dogs' => 120,
            'vaccinated' => 90,
            'coverage' => round((90/120)*100),
        ];

        $records = [
            ['owner' => 'Juan Dela Cruz', 'dog' => 'Buddy', 'date' => '2025-10-20', 'vaccine' => 'V001'],
            ['owner' => 'Maria Santos', 'dog' => 'Choco', 'date' => '2025-10-18', 'vaccine' => 'V002'],
        ];

        return view('barangay.dashboard', compact('stats', 'records'));
    }
}
