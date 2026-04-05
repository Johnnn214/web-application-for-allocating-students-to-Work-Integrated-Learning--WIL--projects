<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project; 
use App\Models\Student;
use App\Models\ProjectApplication; 
use App\Models\User;
use App\Http\Requests\ProjectApplicationRequest;

class ProjectApplicationController extends Controller{

    // link to application form
    public function applyForm(string $id){
        $project = Project::find($id);
        $student = auth()->user()->student;
         // checking if student already applied for this
        $existingApplication = $student->projectApplications()->where('project_id', $project->id)->first();
         if ($existingApplication) {
         return redirect()->back()
         ->with('error', 'You have already applied for this project.');
         }
        // Check if the student already has three applications
        if ($student->projectApplications()->count() >= 3) {
            return redirect()->back()
                ->with('error', 'You can only apply for a maximum of 3 projects.');
        }
        return view('apply_form', compact('project'));
    }
    // storing apllication form
    public function store(ProjectApplicationRequest $request)
    {
        $student = auth()->user()->student;
        $project = Project::find($request->input('project_id'));
    
        if (!$project) {
            return redirect()->back()
                ->with('error', 'Project not found.');
        }
        // Creating project application
        $application = new ProjectApplication([
            'project_id' => $project->id,
            'student_id' => $student->id,
            'justification' => $request->input('justification'),
        ]);
    
        $application->save();
    
        return redirect()->route('project_details', $project->id);
    }
}


