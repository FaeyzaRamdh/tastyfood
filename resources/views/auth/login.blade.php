<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Tasty Food</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="bg-white p-8 rounded-2xl shadow-md w-full max-w-md">
        <h2 class="text-2xl font-black uppercase text-center mb-6">LOGIN ADMIN</h2>

        @if ($errors->any())
            <div class="bg-red-100 text-red-600 text-xs p-3 rounded mb-4">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold uppercase mb-1">Email</label>
                <input type="email" name="email" required
                    class="w-full border rounded p-3 text-sm focus:outline-none focus:border-black">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase mb-1">Password</label>
                <input type="password" name="password" required
                    class="w-full border rounded p-3 text-sm focus:outline-none focus:border-black">
            </div>

            <button type="submit"
                class="w-full bg-black text-white font-bold py-3 rounded text-xs uppercase hover:bg-gray-800 transition">
                Masuk
            </button>
        </form>
    </div>
</body>

</html>
