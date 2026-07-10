<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Laporin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .btn-primary {
            background-color: #2563ea;
        }
        .btn-primary:hover {
            background-color: #1d4ed8;
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="min-h-screen flex items-center justify-center">
        <div class="bg-white rounded-2xl shadow-xl p-8 w-full max-w-md">
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-primary">Admin Laporin</h1>
                <p class="text-gray-500 mt-2">Silahkan login untuk mengelola laporan</p>
            </div>

            @if($errors->any())
                <div class="bg-red-100 border border-red-500 text-red-800 p-3 rounded-xl mb-4">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ url('/admin/login') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-2">Email</label>
                    <input type="email" name="email" 
                           class="w-full px-4 py-3 border rounded-xl focus:outline-none focus:border-primary"
                           placeholder="admin@laporin.test" required>
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 font-semibold mb-2">Password</label>
                    <input type="password" name="password" 
                           class="w-full px-4 py-3 border rounded-xl focus:outline-none focus:border-primary"
                           placeholder="********" required>
                </div>

                <button type="submit" class="btn-primary text-white w-full py-3 rounded-xl font-semibold text-lg">
                    LOGIN
                </button>
            </form>

            <div class="text-center text-gray-400 text-sm mt-6">
                Demo: admin@laporin.test / admin123
            </div>
        </div>
    </div>
</body>
</html>