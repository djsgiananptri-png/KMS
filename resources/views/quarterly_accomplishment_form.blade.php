@extends('layouts.app')

@section('title', 'Project Quarterly Accomplishment')

@section('content')

<div class="bg-white p-8 rounded-xl shadow-sm">

{{-- ERROR MESSAGE --}}
@if(session('error'))
<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
    {{ session('error') }}
</div>
@endif

{{-- SUCCESS MESSAGE --}}
@if(session('success'))
<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
    {{ session('success') }}
</div>
@endif

<form action="{{ route('quarterly.store') }}" method="POST">
@csrf

<!-- Project Info -->
<div class="grid grid-cols-2 gap-8 mb-8">

    <div>
        <label class="text-sm font-semibold">Project Title</label>
        <input type="text" name="project_title"
        class="w-full border-0 border-b-2 border-black focus:ring-0 focus:outline-none bg-transparent">
    </div>

    <div>
        <label class="text-sm font-semibold">Project Leader</label>
        <input type="text" name="project_leader"
        class="w-full border-0 border-b-2 border-black focus:ring-0 focus:outline-none bg-transparent">
    </div>

</div>


<!-- A -->
<h2 class="font-bold mt-6 mb-2">A. Highlights of Accomplishments</h2>

<textarea name="highlights"
rows="3"
class="w-full border border-gray-300 rounded p-3 mb-6"></textarea>


<!-- B -->
<h2 class="font-bold mb-2">B. Originality Report</h2>

<textarea name="originality"
rows="3"
class="w-full border border-gray-300 rounded p-3 mb-6"></textarea>


<!-- C -->
<h2 class="font-bold mb-2">C. Major Problems Encountered</h2>

<textarea name="problems"
rows="3"
class="w-full border border-gray-300 rounded p-3 mb-6"></textarea>


<!-- D -->
<h2 class="font-bold mb-2">D. Proposed Solutions</h2>

<textarea name="solutions"
rows="3"
class="w-full border border-gray-300 rounded p-3 mb-6"></textarea>


<!-- E -->
<h2 class="font-bold mb-3">E. Activities / Deliverables</h2>

<table class="w-full border border-gray-400 mb-8">

<thead class="bg-gray-100">
<tr>
<th class="border p-2">Activity</th>
<th class="border p-2">Target</th>
<th class="border p-2">Accomplishment</th>
<th class="border p-2">Remarks</th>
</tr>
</thead>

<tbody>

<tr>
<td class="border p-2"><input type="text" class="w-full outline-none"></td>
<td class="border p-2"><input type="text" class="w-full outline-none"></td>
<td class="border p-2"><input type="text" class="w-full outline-none"></td>
<td class="border p-2"><input type="text" class="w-full outline-none"></td>
</tr>

<tr>
<td class="border p-2"><input type="text" class="w-full outline-none"></td>
<td class="border p-2"><input type="text" class="w-full outline-none"></td>
<td class="border p-2"><input type="text" class="w-full outline-none"></td>
<td class="border p-2"><input type="text" class="w-full outline-none"></td>
</tr>

</tbody>

</table>


<!-- F -->
<div class="grid grid-cols-2 gap-8 mt-10">

<div>
<label class="text-sm font-semibold">Prepared By</label>
<input type="text" name="prepared_by"
class="w-full border-0 border-b-2 border-black focus:ring-0 focus:outline-none bg-transparent">
</div>

<div>
<label class="text-sm font-semibold">Date</label>
<input type="date" name="date"
class="w-full border-0 border-b-2 border-black focus:ring-0 focus:outline-none bg-transparent">
</div>

</div>


<!-- Submit -->
<div class="mt-10">
<button type="submit"
class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg">
Submit Report
</button>
</div>

</form>

</div>

@endsection