@extends('layouts.app')

@section('title', 'Categories')

@section('content')

<div class="bg-white p-6 rounded-xl shadow-sm">

    <!-- Success Message -->
    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <!-- Top Section -->
    <div class="flex justify-between items-center mb-6">

        <!-- <h3 class="text-lg font-semibold text-gray-700">
            Categories
        </h3> -->

        <!-- Add Category Button -->
        <button type="button" onclick="openModal()" 
        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
            + Add Category
        </button>

    </div>

    <!-- Categories List -->
    <div class="space-y-3">

        <!-- 1 Project Proposal -->
        <div class="border p-4 rounded-lg hover:bg-gray-50">
            <a href="{{ route('proposal.form') }}" class="text-blue-600 hover:underline">
                Project Proposal
            </a>
        </div>

        <!-- 2 Project Workplan -->
        <div class="border p-4 rounded-lg hover:bg-gray-50">
            <a href="{{ route('workplan.form') }}" class="text-blue-600 hover:underline">
                Project Workplan
            </a>
        </div>

        <!-- 3 Quarterly -->
        <div class="border p-4 rounded-lg hover:bg-gray-50">
            <a href="{{ route('quarterly.form') }}" class="text-blue-600 hover:underline">
                Project Quarterly Accomplishments
            </a>
        </div>

        <!-- 4 Terminal / Annual -->
        <div class="border p-4 rounded-lg hover:bg-gray-50">
            Project Terminal / Annual Reports
        </div>

        <!-- 5 Product Process -->
        <div class="border p-4 rounded-lg hover:bg-gray-50">
            Product / Process Developed
        </div>

        <!-- 6 Technical Papers -->
        <div class="border p-4 rounded-lg hover:bg-gray-50">
            Technical Papers
        </div>

        <!-- 7 People Trained -->
        <div class="border p-4 rounded-lg hover:bg-gray-50">
            People Trained
        </div>

        <!-- 8 Intellectual Property -->
        <div class="border p-4 rounded-lg hover:bg-gray-50">
        <a href="{{ route('ip.index') }}" class="text-blue-600 hover:underline">
        Intellectual Property
        </a>
        </div>

        <!-- 9 Line Item Budget -->
        <div class="border p-4 rounded-lg hover:bg-gray-50">
            Line-Item Budget
        </div>

        <!-- 10 Financial Status -->
        <div class="border p-4 rounded-lg hover:bg-gray-50">
            Financial Status
        </div>

        <!-- 11 Policy -->
        <div class="border p-4 rounded-lg hover:bg-gray-50">
            Policy
        </div>

    </div>

</div>


<!-- ADD CATEGORY MODAL -->
<div id="categoryModal" class="fixed inset-0 bg-black bg-opacity-40 hidden items-center justify-center">

    <div class="bg-white p-6 rounded-lg w-96">

        <h2 class="text-lg font-semibold mb-4">Add Category</h2>

        <form action="{{ route('categories.store') }}" method="POST">
            @csrf

            <input 
                type="text"
                name="name"
                placeholder="Category Name"
                class="w-full border p-2 rounded mb-4"
                required
            >

            <div class="flex justify-end gap-2">

                <button type="button" onclick="closeModal()" 
                class="px-3 py-2 bg-gray-400 text-white rounded">
                    Cancel
                </button>

                <button type="submit" 
                class="px-3 py-2 bg-blue-600 text-white rounded">
                    Save
                </button>

            </div>

        </form>

    </div>

</div>


<script>

function openModal() {
    let modal = document.getElementById('categoryModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeModal() {
    let modal = document.getElementById('categoryModal');
    modal.classList.remove('flex');
    modal.classList.add('hidden');
}

</script>

@endsection