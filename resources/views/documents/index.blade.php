@extends('layouts.app')

@section('title', 'Documents')

@section('content')
<div class="container mx-auto py-6">

    <div class="flex justify-between items-center mb-4">
        <!-- Heading -->
        
        <!-- Upload Button -->
        <a href="{{ route('documents.create') }}"
           class="inline-block px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
           Upload New Document
        </a>
    </div>

    {{-- Success message --}}
    @if(session('success'))
        <div class="mb-4 px-4 py-2 bg-green-100 text-green-800 rounded">
            {{ session('success') }}
        </div>
    @endif

    {{-- Search & Filter aligned with table columns --}}
    <form method="GET" class="grid grid-cols-5 gap-4 mb-4">

        {{-- Search aligned with Title --}}
        <input type="text" name="search" placeholder="Search..." value="{{ request('search') }}"
            class="border rounded px-3 py-2 w-full focus:outline-none focus:ring-2 focus:ring-blue-400">

        {{-- Category filter aligned with Category --}}
        <select name="category"
            class="border rounded px-3 py-2 w-full focus:outline-none focus:ring-2 focus:ring-blue-400">
            <option value="">All Categories</option>
            <option value="Report" {{ request('category')=='Report' ? 'selected' : '' }}>Report</option>
            <option value="Project Plan" {{ request('category')=='Project Plan' ? 'selected' : '' }}>Project Plan</option>
            <option value="Policy Manual" {{ request('category')=='Policy Manual' ? 'selected' : '' }}>Policy Manual</option>
        </select>

        {{-- Empty spaces to align with Uploaded By, Date --}}
        <div></div>
        <div></div>

        {{-- Filter button aligned with Actions --}}
        <button type="submit"
            class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition w-full">
            Filter
        </button>
    </form>


    {{-- Documents Table --}}
    <div class="overflow-x-auto">
        <table class="min-w-full bg-white border rounded shadow">
            <thead class="bg-gray-100 text-left">
                <tr>
                    <th class="px-4 py-2 border-b">Title</th>
                    <th class="px-4 py-2 border-b">Category</th>
                    <th class="px-4 py-2 border-b">Uploaded By</th>
                    <th class="px-4 py-2 border-b">Date</th>
                    <th class="px-4 py-2 border-b">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($documents as $doc)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-2 border-b">{{ $doc->title }}</td>
                        <td class="px-4 py-2 border-b">{{ $doc->category }}</td>
                        <td class="px-4 py-2 border-b">{{ $doc->user->name }}</td>
                        <td class="px-4 py-2 border-b">{{ $doc->created_at->format('Y-m-d') }}</td>
                        <td class="px-4 py-2 border-b flex gap-2">
                            <a href="{{ route('documents.show', $doc) }}"
                                class="text-blue-600 hover:underline">Open</a>

                            <a href="{{ route('documents.edit', $doc) }}"
                                class="text-yellow-600 hover:underline">Edit</a>

                            <form action="{{ route('documents.destroy', $doc) }}" method="POST"
                                onsubmit="return confirm('Delete this document?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="text-red-600 hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-2 text-center text-gray-500">
                            No documents found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection