<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\IntellectualProperty;

class IntellectualPropertyController extends Controller
{

    public function index()
    {
        return view('ip.index');
    }

    public function patent()
    {
        return view('ip.patent');
    }

    public function storePatent(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
        ]);

        IntellectualProperty::create([
            'type' => 'Patent',
            'title' => $request->title,
            'owner' => $request->owner,
            'registration_number' => $request->registration_number,
            'description' => $request->description
        ]);

        return redirect()->back()->with('success','Patent submitted successfully.');
    }

}