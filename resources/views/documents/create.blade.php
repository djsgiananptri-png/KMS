@extends('layouts.app')

@section('title', 'Upload Document')

@section('content')
<h1>Upload Document</h1>

@if($errors->any())
    <ul>
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form action="{{ route('documents.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <label>Title:</label>
    <input type="text" name="title" value="{{ old('title') }}" required><br>

    <label>Category:</label>
    <input type="text" name="category" value="{{ old('category') }}" required><br>

    <label>File:</label>
    <input type="file" name="file" required><br>

    <button type="submit">Upload</button>
</form>
@endsection