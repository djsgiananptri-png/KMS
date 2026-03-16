<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>KMS Dashboard</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">

<div class="flex h-screen">

    <!-- SIDEBAR --> 
    <aside id="sidebar" class="w-64 bg-slate-800 text-white flex flex-col h-screen transition-all duration-300 overflow-hidden">

        <!-- Logo -->
        <div class="p-6 border-b border-slate-700">
            <h1 class="text-2xl font-bold">KMS</h1>
            <p class="text-sm text-slate-300">Knowledge Management System</p>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 p-4 space-y-2 text-sm overflow-y-auto">

            <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-2 rounded bg-slate-700">
                Dashboard
            </a>

            <a href="{{ route('documents') }}" class="flex items-center px-4 py-2 rounded hover:bg-slate-700">
                Documents
            </a>

            <a href="{{ route('categories') }}" class="flex items-center px-4 py-2 rounded hover:bg-slate-700">
                Categories
            </a>

            <a href="{{ route('users') }}" class="flex items-center px-4 py-2 rounded hover:bg-slate-700">
                Users
            </a>

            <a href="{{ route('upload') }}" class="flex items-center px-4 py-2 rounded hover:bg-slate-700">
                Upload
            </a>

            <a href="{{ route('approvals') }}" class="flex items-center px-4 py-2 rounded hover:bg-slate-700">
                Approvals
            </a>

            <a href="{{ route('reports') }}" class="flex items-center px-4 py-2 rounded hover:bg-slate-700">
                Reports
            </a>

            <a href="{{ route('audit.trail') }}" class="flex items-center px-4 py-2 rounded hover:bg-slate-700">
                Audit Trail
            </a>

            <a href="{{ route('admin') }}" class="flex items-center px-4 py-2 rounded hover:bg-slate-700">
                Admin
            </a>

        </nav>

        <!-- Logout -->
        <div class="p-4 border-t border-slate-700 mt-auto">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="w-full bg-red-500 hover:bg-red-600 text-white py-2 rounded-lg">
                    Logout
                </button>
            </form>
        </div>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="flex-1 flex flex-col">

        <!-- HEADER -->
        <header class="bg-white shadow px-8 py-4 flex justify-between items-center">

            <div class="flex items-center space-x-4">
                <button onclick="toggleSidebar()" 
                        class="bg-gray-200 px-3 py-2 rounded-lg hover:bg-gray-300">
                    ☰
                </button>

                <h2 class="text-2xl font-semibold text-gray-800">
                    Dashboard
                </h2>
            </div>

            <div class="flex items-center space-x-4">
                <input type="text"
                       placeholder="Search..."
                       class="border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
            </div>

        </header>

        <!-- DASHBOARD CONTENT -->

        <div class="p-8">

            <!-- STAT CARDS -->
            <div class="grid grid-cols-4 gap-6 mb-6">

                <!-- TOTAL REPORTS -->
                 <div class="bg-white p-6 rounded-xl shadow-sm"> 
                    <p class="text-gray-500 text-sm">Total Reports</p>
                    <h3 class="text-3xl font-bold text-gray-800">
                        {{ $totalReports ?? 0 }}
                    </h3>
                </div> 

                <!-- ACTIVE USERS -->
                 <div class="bg-white p-6 rounded-xl shadow-sm">
                    <p class="text-gray-500 text-sm">Active Users</p>
                    <h3 class="text-3xl font-bold text-gray-800">
                        1
                    </h3>
                </div> 

                <!-- PENDING APPROVALS -->
                <div class="bg-white p-6 rounded-xl shadow-sm">
                    <p class="text-gray-500 text-sm">Pending Approvals</p>
                    <h3 class="text-3xl font-bold text-gray-800">
                        0
                    </h3>
                </div>

                <!-- DOCUMENTS -->
                <div class="bg-white p-6 rounded-xl shadow-sm">
                    <p class="text-gray-500 text-sm">Documents</p>
                    <h3 class="text-3xl font-bold text-gray-800">
                        0
                    </h3>
                </div>

            </div>

            <!-- WELCOME CARD -->
             <!-- <div class="bg-white p-6 rounded-xl shadow-sm text-gray-600">
                Welcome to the Dashboard 🎉
            </div>

        </div> -->

    </main>

</div>

<!-- TOGGLE SCRIPT -->
<script>
function toggleSidebar() {

    const sidebar = document.getElementById('sidebar');

    if (sidebar.classList.contains('w-64')) {
        sidebar.classList.remove('w-64');
        sidebar.classList.add('w-0');
    } else {
        sidebar.classList.remove('w-0');
        sidebar.classList.add('w-64');
    }

}
</script>

</body>
</html>