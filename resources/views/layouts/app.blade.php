<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>KMS - @yield('title')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 font-sans">

<div class="flex h-screen">

    <!-- SIDEBAR -->
    <!-- SIDEBAR -->
        <aside id="sidebar" class="w-64 bg-slate-800 text-white flex flex-col h-screen transition-all duration-300">
            @include('layouts.navigation')
        </aside>

    <!-- MAIN CONTENT -->
    <main id="mainContent" class="flex-1 flex flex-col transition-all duration-300">

        <!-- HEADER -->
        <header class="bg-white shadow px-8 py-4 flex justify-between items-center">

            <div class="flex items-center space-x-4">
                <button onclick="toggleSidebar()" 
                        class="bg-gray-200 px-3 py-2 rounded-lg hover:bg-gray-300">
                    ☰
                </button>

                <h2 class="text-2xl font-semibold text-gray-800">
                    @yield('title')
                </h2>
            </div>

            <div>
                <input type="text"
                       placeholder="Search..."
                       class="border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
            </div>

        </header>

        <!-- PAGE CONTENT -->
        <div class="p-8 overflow-y-auto">
            @yield('content')
        </div>

    </main>

</div>

<script>
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');

    if (sidebar.classList.contains('w-64')) {
        sidebar.classList.remove('w-64');
        sidebar.classList.add('w-0');
        sidebar.classList.add('overflow-hidden');
    } else {
        sidebar.classList.remove('w-0');
        sidebar.classList.remove('overflow-hidden');
        sidebar.classList.add('w-64');
    }
}
</script>

</body>
</html>