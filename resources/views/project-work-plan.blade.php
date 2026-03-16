@extends('layouts.app')

@section('title', 'Project Work Plan')

@section('content')

<div class="bg-white p-6 rounded-xl shadow-sm">

<h2 class="text-xl font-semibold mb-6 text-center">
PROJECT WORKPLAN
</h2>

{{-- SINGLE ERROR MESSAGE --}}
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

<form method="POST" action="{{ route('workplan.store') }}">
@csrf

<!-- Program Title -->
<div class="mb-4">
<label class="block font-medium">Program Title</label>
<input type="text" name="program" class="w-full border rounded p-2">
</div>

<!-- Project Title -->
<div class="mb-6">
<label class="block font-medium">Project Title</label>
<input type="text" name="project_title" class="w-full border rounded p-2">
</div>

<div class="overflow-x-auto">

<table class="w-full border border-gray-400 text-sm">

<thead>
<tr class="bg-gray-100">

<th class="border p-2">Objectives</th>
<th class="border p-2">Activities</th>
<th class="border p-2">Target</th>
<th class="border p-2">Accomplishments</th>

<th class="border">Jan</th>
<th class="border">Feb</th>
<th class="border">Mar</th>
<th class="border">Apr</th>
<th class="border">May</th>
<th class="border">Jun</th>
<th class="border">Jul</th>
<th class="border">Aug</th>
<th class="border">Sep</th>
<th class="border">Oct</th>
<th class="border">Nov</th>
<th class="border">Dec</th>

</tr>
</thead>

<tbody>

<tr>

<td class="border p-2">
<textarea name="objectives" class="w-full"></textarea>
</td>

<td class="border p-2">
<textarea name="activities" class="w-full"></textarea>
</td>

<td class="border p-2">
<textarea name="target" class="w-full"></textarea>
</td>

<td class="border p-2">
<textarea name="accomplishments" class="w-full"></textarea>
</td>

<td class="border text-center"><input type="checkbox" name="jan"></td>
<td class="border text-center"><input type="checkbox" name="feb"></td>
<td class="border text-center"><input type="checkbox" name="mar"></td>
<td class="border text-center"><input type="checkbox" name="apr"></td>
<td class="border text-center"><input type="checkbox" name="may"></td>
<td class="border text-center"><input type="checkbox" name="jun"></td>
<td class="border text-center"><input type="checkbox" name="jul"></td>
<td class="border text-center"><input type="checkbox" name="aug"></td>
<td class="border text-center"><input type="checkbox" name="sep"></td>
<td class="border text-center"><input type="checkbox" name="oct"></td>
<td class="border text-center"><input type="checkbox" name="nov"></td>
<td class="border text-center"><input type="checkbox" name="dec"></td>

</tr>

</tbody>

</table>

</div>

<h3 class="text-lg font-semibold mt-8 mb-4">
Expected Outputs
</h3>

<table class="w-full border border-gray-400 text-sm">

<tr>
<th class="border p-2">Category</th>
<th class="border p-2">Details</th>
</tr>

<tr>
<td class="border p-2">Publications</td>
<td class="border p-2"><input type="text" name="publications" class="w-full"></td>
</tr>

<tr>
<td class="border p-2">Patents / IP</td>
<td class="border p-2"><input type="text" name="patents" class="w-full"></td>
</tr>

<tr>
<td class="border p-2">Products</td>
<td class="border p-2"><input type="text" name="products" class="w-full"></td>
</tr>

<tr>
<td class="border p-2">People Services</td>
<td class="border p-2"><input type="text" name="people_services" class="w-full"></td>
</tr>

<tr>
<td class="border p-2">Places and Partnerships</td>
<td class="border p-2"><input type="text" name="partnerships" class="w-full"></td>
</tr>

<tr>
<td class="border p-2">Policy</td>
<td class="border p-2"><input type="text" name="policy" class="w-full"></td>
</tr>

</table>

<div class="mt-6">
<button class="bg-blue-600 text-white px-6 py-2 rounded-lg">
Submit Work Plan
</button>
</div>

</form>

</div>

@endsection