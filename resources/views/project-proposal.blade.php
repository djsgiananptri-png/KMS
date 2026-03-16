@extends('layouts.app')

@section('title', 'Project Proposal')

@section('content')

<div class="bg-white p-8 rounded-xl shadow-sm w-full">

<h1 class="text-2xl font-bold mb-6 text-gray-800">Project Proposal</h1>

{{-- ERROR MESSAGE --}}
@if(session('error'))
<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
    {{ session('error') }}
</div>
@endif

{{-- SUCCESS MESSAGE --}}
@if(session('success'))
<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
    {{ session('success') }}
</div>
@endif

<form action="{{ route('proposal.store') }}" method="POST" class="space-y-6" enctype="multipart/form-data">
@csrf

<div class="grid grid-cols-2 gap-6">

<div>
<label class="block font-medium text-gray-700 mb-1">Program Name</label>
<input type="text" name="program_name" class="border w-full p-2 rounded-lg">
</div>

<div>
<label class="block font-medium text-gray-700 mb-1">Project Title</label>
<input type="text" name="project_title" class="border w-full p-2 rounded-lg">
</div>

</div>


<div class="grid grid-cols-2 gap-6">

<div>
<label class="block font-medium text-gray-700 mb-1">Project Leader</label>
<input type="text" name="project_leader" class="border w-full p-2 rounded-lg">
</div>

<div>
<label class="block font-medium text-gray-700 mb-1">Prepared By</label>
<input type="text" name="prepared_by" class="border w-full p-2 rounded-lg">
</div>

</div>


<div>
<label class="block font-medium text-gray-700 mb-1">Project Staff</label>
<textarea name="project_staff" rows="3" class="border w-full p-2 rounded-lg"></textarea>
</div>


<div class="grid grid-cols-2 gap-6">

<div>
<label class="block font-medium text-gray-700 mb-1">Start Date</label>
<input type="date" name="start_date" class="border w-full p-2 rounded-lg">
</div>

<div>
<label class="block font-medium text-gray-700 mb-1">Completion Date</label>
<input type="date" name="completion_date" class="border w-full p-2 rounded-lg">
</div>

</div>


<div>
<label class="block font-medium text-gray-700 mb-1">Project Description</label>
<textarea name="description" rows="4" class="border w-full p-2 rounded-lg"></textarea>
</div>


<div>
<label class="block font-medium text-gray-700 mb-1">Objectives</label>
<textarea name="objectives" rows="4" class="border w-full p-2 rounded-lg"></textarea>
</div>


<div>
<label class="block font-medium text-gray-700 mb-1">Methodologies</label>
<textarea name="methodologies" rows="4" class="border w-full p-2 rounded-lg"></textarea>
</div>

{{-- FILE ATTACHMENT --}}
<div>
<label class="block font-medium text-gray-700 mb-1">Attachment</label>
<input type="file" name="attachment" class="border w-full p-2 rounded-lg">
</div>


<div class="pt-4">
<button class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-lg">
Submit Proposal
</button>
</div>

</form>

</div>

@endsection