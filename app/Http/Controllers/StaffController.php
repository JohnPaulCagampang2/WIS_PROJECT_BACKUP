<?php



namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StaffController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role !== 'staff') {
            return redirect('/')->with('error', 'Unauthorized access.');
        }

        // Temporary example data (replace with DB queries later)
        $barangay = $user->barangay ?? 'San Isidro';
        $stats = [
            'total_dogs' => 143,
            'vaccinated' => 110,
            'coverage' => 77,
        ];

        $records = [
            ['dog' => 'Buddy', 'owner' => 'Ana Cruz', 'date' => '2025-10-20', 'vaccine' => 'VX-345', 'status' => '✅'],
            ['dog' => 'Coco', 'owner' => 'Ben Dela', 'date' => '2025-10-18', 'vaccine' => 'VX-342', 'status' => '✅'],
        ];

        return view('staff.dashboard', compact('user', 'barangay', 'stats', 'records'));
    }
}
