@extends('layouts.app')

@section('content')

<div class="p-6">

<h2 class="text-xl font-bold mb-4">Patent Form</h2>

@if(session('success'))
<div class="bg-green-200 p-3 mb-4">
    {{ session('success') }}
</div>
@endif

<form method="POST" action="{{ route('ip.patent.store') }}">
@csrf

<div class="mb-4">
<label class="block">Title</label>
<input type="text" name="title" class="border p-2 w-full">
</div>

<div class="mb-4">
<label class="block">Owner</label>
<input type="text" name="owner" class="border p-2 w-full">
</div>

<div class="mb-4">
<label class="block">Registration Number</label>
<input type="text" name="registration_number" class="border p-2 w-full">
</div>

<div class="mb-4">
<label class="block">Description</label>
<textarea name="description" class="border p-2 w-full"></textarea>
</div>

<button class="bg-blue-500 text-white px-4 py-2 rounded">
Submit
</button>

</form>

</div>

@endsection