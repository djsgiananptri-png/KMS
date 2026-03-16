<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProjectWorkPlan;

class ProjectWorkPlanController extends Controller
{
    public function create()
    {
        return view('project-work-plan');
    }

    public function store(Request $request)
    {
        // Check if required fields are empty
        if (
            empty($request->program) ||
            empty($request->project_title) ||
            empty($request->objectives) ||
            empty($request->activities)
        ) {
            return redirect()->back()->with('error','Fields cannot be empty.');
        }

        ProjectWorkPlan::create([
            'program' => $request->program,
            'project_title' => $request->project_title,

            'objectives' => $request->objectives,
            'activities' => $request->activities,
            'target' => $request->target,
            'accomplishments' => $request->accomplishments,

            'jan' => $request->has('jan'),
            'feb' => $request->has('feb'),
            'mar' => $request->has('mar'),
            'apr' => $request->has('apr'),
            'may' => $request->has('may'),
            'jun' => $request->has('jun'),
            'jul' => $request->has('jul'),
            'aug' => $request->has('aug'),
            'sep' => $request->has('sep'),
            'oct' => $request->has('oct'),
            'nov' => $request->has('nov'),
            'dec' => $request->has('dec'),

            'publications' => $request->publications,
            'patents' => $request->patents,
            'products' => $request->products,
            'people_services' => $request->people_services,
            'partnerships' => $request->partnerships,
            'policy' => $request->policy
        ]);

        return redirect()->back()->with('success','Work Plan Saved Successfully');
    }
}