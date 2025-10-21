<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();

        // Sample pet data (replace with your DB later)
        $pets = [
            [
                'name' => 'Bella',
                'breed' => 'Labrador',
                'last_vaccine' => '2025-10-15',
                'next_due' => '2026-10-15',
                'certificate' => 'VX-123',
                'status' => 'Completed ✅',
            ],
            [
                'name' => 'Max',
                'breed' => 'Aspin',
                'last_vaccine' => '2025-09-02',
                'next_due' => '2026-09-02',
                'certificate' => 'VX-098',
                'status' => 'Completed ✅',
            ],
        ];

        return view('user.dashboard', compact('user', 'pets'));
    }
}
