<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\QuarterlyReport;

class QuarterlyAccomplishmentController extends Controller
{

    public function create()
    {
        return view('quarterly_accomplishment_form');
    }

    public function store(Request $request)
    {

        // Check if required fields are empty
        if (
            empty($request->project_title) ||
            empty($request->project_leader) ||
            empty($request->highlights) ||
            empty($request->prepared_by) ||
            empty($request->date)
        ) {
            return redirect()->back()->with('error','Fields cannot be empty');
        }

        QuarterlyReport::create([
            'project_title' => $request->project_title,
            'project_leader' => $request->project_leader,
            'highlights' => $request->highlights,
            'originality' => $request->originality,
            'problems' => $request->problems,
            'solutions' => $request->solutions,
            'prepared_by' => $request->prepared_by,
            'date' => $request->date,
        ]);

        return redirect()->back()
        ->with('success','Report saved successfully');

    }

}