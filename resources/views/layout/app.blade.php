<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <title>Coffee Admin</title>
</head>
<body class="bg-[#FDFBF7] flex">

    <aside class="w-64 h-screen bg-[#3E2723] text-white fixed p-6 flex flex-col">
        <div class="text-2xl font-bold mb-10 text-amber-200">☕ BrewDash</div>

        <nav class="flex-1 space-y-4">
            <a href="/dashboard" class="flex items-center p-3 rounded hover:bg-white/10"><i class="fas fa-chart-line mr-3"></i> Dashboard</a>
            <a href="/categories" class="flex items-center p-3 rounded hover:bg-white/10"><i class="fas fa-folder mr-3"></i> Categories</a>
            <a href="/products" class="flex items-center p-3 rounded hover:bg-white/10"><i class="fas fa-coffee mr-3"></i> Products</a>
            <a href="/sales" class="flex items-center p-3 rounded hover:bg-white/10"><i class="fas fa-shopping-cart mr-3"></i> Sales</a>
            <a href="/settings" class="flex items-center p-3 rounded hover:bg-white/10"><i class="fas fa-cog mr-3"></i> Settings</a>
        </nav>

        <form method="POST" action="{{ route('logout') }}" class="border-t border-white/10 pt-4">
            @csrf
            <button class="flex items-center text-red-300 hover:text-red-500 transition">
                <i class="fas fa-sign-out-alt mr-3"></i> Logout
            </button>
        </form>
    </aside>

    <main class="ml-64 w-full p-10">
        @yield('content')
    </main>

</body>
</html>
