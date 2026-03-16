<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProjectProposal;

class ProjectProposalController extends Controller
{

    public function create()
    {
        return view('project-proposal');
    }

    public function store(Request $request)
    {
        // Check if important fields are empty
        if (
            empty($request->program_name) ||
            empty($request->project_title) ||
            empty($request->project_leader) ||
            empty($request->description)
        ) {
            return redirect()->back()->with('error','Fields cannot be empty');
        }

        $filePath = null;

        // File Upload
        if ($request->hasFile('attachment')) {
            $filePath = $request->file('attachment')->store('proposals', 'public');
        }

        // Save proposal
        ProjectProposal::create([
            'program_name' => $request->program_name,
            'project_title' => $request->project_title,
            'project_leader' => $request->project_leader,
            'project_staff' => $request->project_staff,
            'start_date' => $request->start_date,
            'completion_date' => $request->completion_date,
            'description' => $request->description,
            'objectives' => $request->objectives,
            'methodologies' => $request->methodologies,
            'prepared_by' => $request->prepared_by,
            'attachment' => $filePath
        ]);

        return redirect()->back()->with('success', 'Project Proposal Saved Successfully');
    }

}