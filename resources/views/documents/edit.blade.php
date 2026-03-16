@extends('layouts.app')

@section('title', 'Edit Document')

@section('content')
<h1>Edit Document</h1>

@if($errors->any())
    <ul>
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form action="{{ route('documents.update', $document) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <label>Title:</label>
    <input type="text" name="title" value="{{ old('title', $document->title) }}" required><br>

    <label>Category:</label>
    <input type="text" name="category" value="{{ old('category', $document->category) }}" required><br>

    <label>Replace File (optional):</label>
    <input type="file" name="file"><br>

    <button type="submit">Update</button>
</form>
@endsection