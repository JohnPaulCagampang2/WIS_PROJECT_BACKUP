<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? ucfirst(Auth::user()->role) }} | Vaccination Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 font-sans text-gray-900">
    @php
        $role = Auth::user()->role ?? 'guest';
        $colors = [
            'admin' => 'bg-blue-800',
            'staff' => 'bg-blue-700',
            'barangay' => 'bg-green-700',
        ];
        $sidebarColor = $colors[$role] ?? 'bg-gray-800';
    @endphp

    <div class="flex h-screen">
        <!-- Sidebar -->
        <aside class="w-64 {{ $sidebarColor }} text-white flex flex-col">
            <div class="p-6 text-2xl font-bold border-b border-opacity-20 border-white">
                🏥 {{ ucfirst($role) }} Panel
            </div>
            <nav class="flex-1 p-4 space-y-2">
                @if ($role === 'admin')
                    <a href="/admin/dashboard" class="block py-2.5 px-4 rounded hover:bg-opacity-30 hover:bg-white">Dashboard</a>
                    <a href="/barangay/dashboard" class="block py-2.5 px-4 rounded hover:bg-opacity-30 hover:bg-white">Barangays</a>
                    <a href="/admin/staff" class="block py-2.5 px-4 rounded hover:bg-opacity-30 hover:bg-white">Staff</a>
                    <a href="/admin/reports" class="block py-2.5 px-4 rounded hover:bg-opacity-30 hover:bg-white">Reports</a>
                @elseif ($role === 'staff')
                    <a href="/staff/dashboard" class="block py-2.5 px-4 rounded hover:bg-opacity-30 hover:bg-white">Dashboard</a>
                    <a href="/staff/vaccinations" class="block py-2.5 px-4 rounded hover:bg-opacity-30 hover:bg-white">Vaccinations</a>
                    <a href="/staff/reports" class="block py-2.5 px-4 rounded hover:bg-opacity-30 hover:bg-white">Reports</a>
                @elseif ($role === 'barangay')
                    <a href="/barangay/dashboard" class="block py-2.5 px-4 rounded hover:bg-opacity-30 hover:bg-white">Dashboard</a>
                    <a href="/barangay/records" class="block py-2.5 px-4 rounded hover:bg-opacity-30 hover:bg-white">Records</a>
                    <a href="/barangay/reports" class="block py-2.5 px-4 rounded hover:bg-opacity-30 hover:bg-white">Reports</a>
                @endif
            </nav>
            <div class="p-4 border-t border-opacity-20 border-white">
                <a href="#" class="block py-2 px-4 rounded bg-red-600 hover:bg-red-700 text-center"
                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    Logout
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 overflow-y-auto">
            <div class="p-6">
                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>
