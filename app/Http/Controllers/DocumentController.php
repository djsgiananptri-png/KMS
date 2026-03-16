<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Document;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    // Display all documents with search and filter
    public function index(Request $request)
    {
        $query = Document::query();

        // Search by title
        if ($request->has('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        // Filter by category
        if ($request->has('category') && $request->category != '') {
            $query->where('category', $request->category);
        }

        $documents = $query->latest()->get();
        return view('documents.index', compact('documents'));
    }

    // Show form to upload new document
    public function create()
    {
        return view('documents.create');
    }

    // Store document in storage and DB
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string',
            'file' => 'required|file|max:10240',
        ]);

        $filePath = $request->file('file')->store('documents');

        Document::create([
            'title' => $request->title,
            'category' => $request->category,
            'file_path' => $filePath,
            'user_id' => auth()->id(),
        ]);

        return redirect()->route('documents.index')->with('success', 'Document uploaded successfully.');
    }

    // Download document
    public function show(Document $document)
    {
        return Storage::download($document->file_path, $document->title);
    }

    // Edit document
    public function edit(Document $document)
    {
        return view('documents.edit', compact('document'));
    }

    // Update document details (and optionally file)
    public function update(Request $request, Document $document)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string',
            'file' => 'nullable|file|max:10240',
        ]);

        if ($request->hasFile('file')) {
            // Delete old file
            Storage::delete($document->file_path);
            $document->file_path = $request->file('file')->store('documents');
        }

        $document->title = $request->title;
        $document->category = $request->category;
        $document->save();

        return redirect()->route('documents.index')->with('success', 'Document updated successfully.');
    }

    // Delete document
    public function destroy(Document $document)
    {
        Storage::delete($document->file_path);
        $document->delete();

        return redirect()->route('documents.index')->with('success', 'Document deleted.');
    }
}