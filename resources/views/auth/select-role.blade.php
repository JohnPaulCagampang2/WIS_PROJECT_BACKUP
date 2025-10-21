<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Select Role | Vaccination Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">
    <div class="bg-white p-8 rounded-2xl shadow-lg text-center w-80">
        <h2 class="text-2xl font-bold mb-6 text-blue-700">Login as</h2>

        <div class="space-y-3">
            <a href="{{ route('login.form', 'admin') }}" 
               class="block bg-blue-600 hover:bg-blue-700 text-white py-2 rounded-md font-semibold">
               Admin
            </a>

            <a href="{{ route('login.form', 'staff') }}" 
               class="block bg-green-600 hover:bg-green-700 text-white py-2 rounded-md font-semibold">
               Staff
            </a>

            <a href="{{ route('login.form', 'user') }}" 
               class="block bg-purple-600 hover:bg-purple-700 text-white py-2 rounded-md font-semibold">
               User
            </a>
        </div>
    </div>

    {{-- ✅ Show SweetAlert if user just logged out --}}
    @if(session('status'))
    <script>
        Swal.fire({
            icon: 'success',
            title: '{{ session('status') }}',
            showConfirmButton: false,
            timer: 1800
        });
    </script>
    @endif
</body>
</html>
