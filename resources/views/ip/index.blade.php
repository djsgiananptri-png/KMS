@extends('layouts.app')

@section('content')

<div class="p-6">

<h2 class="text-2xl font-bold mb-6">Intellectual Property</h2>

<div class="grid grid-cols-2 gap-4 max-w-xl">

<a href="{{ route('ip.patent') }}"
class="block bg-white border border-gray-300 hover:bg-gray-100 text-gray-800 text-center py-4 rounded-lg shadow">
Patent
</a>

<a href="{{ route('ip.um') }}"
class="block bg-white border border-gray-300 hover:bg-gray-100 text-gray-800 text-center py-4 rounded-lg shadow">
Utility Model
</a>

<a href="{{ route('ip.tm') }}"
class="block bg-white border border-gray-300 hover:bg-gray-100 text-gray-800 text-center py-4 rounded-lg shadow">
Trademark
</a>

<a href="{{ route('ip.id') }}"
class="block bg-white border border-gray-300 hover:bg-gray-100 text-gray-800 text-center py-4 rounded-lg shadow">
Industrial Design
</a>

<a href="{{ route('ip.copyright') }}"
class="block bg-white border border-gray-300 hover:bg-gray-100 text-gray-800 text-center py-4 rounded-lg shadow col-span-2">
Copyright
</a>

</div>

</div>

@endsection