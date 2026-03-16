<!-- SIDEBAR NAVIGATION -->
<div class="p-6 border-b border-slate-700">
    <div class="flex items-center space-x-4">
        <!-- Logo -->
        <img src="{{ asset('images/ptri_logo.png') }}" 
             alt="PTRI Logo"
             class="w-16 h-16 object-contain">

        <!-- Text -->
        <div class="flex flex-col leading-tight">
            <h1 class="text-3xl font-bold text-white">KMS</h1>
            <p class="text-slate-300 text-sm">Knowledge Management System</p>
        </div>
    </div>
</div>

<!-- SIDEBAR MENU LINKS -->
<nav class="flex-1 p-4 space-y-2 text-sm overflow-y-auto bg-slate-800 text-white">

    <a href="{{ route('dashboard') }}" class="block px-4 py-2 rounded hover:bg-slate-700">
        Dashboard
    </a>

    <a href="{{ route('documents') }}" class="block px-4 py-2 rounded hover:bg-slate-700">
        Documents
    </a>

    <a href="{{ route('upload') }}" class="block px-4 py-2 rounded hover:bg-slate-700">
        Upload
    </a>

    <a href="{{ route('categories') }}" class="block px-4 py-2 rounded hover:bg-slate-700">
        Categories
    </a>

    <a href="{{ route('approvals') }}" class="block px-4 py-2 rounded hover:bg-slate-700">
        Approvals
    </a>

    <a href="{{ route('reports') }}" class="block px-4 py-2 rounded hover:bg-slate-700">
        Reports
    </a>

    <a href="{{ route('users') }}" class="block px-4 py-2 rounded hover:bg-slate-700">
        Users
    </a>

    <a href="{{ route('audit.trail') }}" class="block px-4 py-2 rounded hover:bg-slate-700">
        Audit Trail
    </a>

    <a href="{{ route('admin') }}" class="block px-4 py-2 rounded hover:bg-slate-700">
        Admin
    </a>

</nav>

<!-- LOGOUT BUTTON -->
<div class="p-4 border-t border-slate-700">
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="w-full bg-red-500 hover:bg-red-600 text-white py-2 rounded-lg">
            Logout
        </button>
    </form>
</div>