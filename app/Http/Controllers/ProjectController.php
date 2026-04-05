<?php

namespace App\Http\Controllers;
use App\Models\Project;
use App\Models\ProjectApplication;
use App\Models\IndustryPartner;
use App\Models\User;
use App\Http\Requests\CreateProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use Illuminate\Http\Request;

class ProjectController extends Controller
{   
    // view for the project detais
    public function show(string $id){
        $project = Project::with('industryPartner')->findOrFail($id);
        return view('project_details', compact('project'));
    }
    // link to project form
    public function create(){
        $user = auth()->user();
        if ($user->usertype === 'Industry Partner') {
            return view('project_create', compact('user'));
        } else {
            return redirect()->route('inp_details')->with('error', 'You are not authorized to create a project.');
        }
    }
    // storing new project
    public function store(CreateProjectRequest $request){
        $validatedData = $request->validated();

        $validatedData['industry_partner_id'] = auth()->user()->industryPartner->id;
        $validatedData['files.*'] = 'nullable|mimes:jpeg,jpg,png,pdf|max:2048';
        
        //create project
        $project = Project::create($validatedData);

        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $fileName = $file->getClientOriginalName();

                $fileType = $file->getClientOriginalExtension();

                if (in_array($fileType, ['pdf'])) {
                    $project_files = 'project_files/pdf'; 
                } elseif (in_array($fileType, ['jpg', 'jpeg', 'png', 'gif'])) {
                    $project_files = 'project_files/image'; 
                }
                $filePath = $file->store( $project_files, 'public');
                // Create a record in the project_files table
                $project->projectFiles()->create([
                    'file_name' => $fileName,
                    'file_path' => $filePath,
                ]);
            }
        }
        return redirect()->route('project_details', $project->id);
    }
    // link to edit form of project
    public function edit($id){
        $project = Project::findOrFail($id);
        if (auth()->user()->id !== $project->industryPartner->user_id) {
            return redirect()->route('project_details', $id)->with('error', 'You do not have permission to edit this project.');
        }
        return view('project_edit', compact('project'));
    }
    // updating project
    public function update(UpdateProjectRequest $request, $id){

        $project = Project::findOrFail($id);
        if (auth()->user()->id !== $project->industryPartner->user_id) {
            return redirect()->route('project_details', $id)->with('error', 'You do not have permission to edit this project.');
        }
        $validatedData = $request->validated();
        $project->update($validatedData);
        return redirect()->route('project_details', $id);
    }

    // deleting project
    public function destroy($id){
        $project = Project::findOrFail($id);
        $user = auth()->user();
        // check if user is a inp
        if ($user->id !== $project->industryPartner->user_id) {
            return redirect()->route('project_details', $id)->with('error', 'You do not have permission to delete this project.');
        }
        // checking if students have applied
        if ($project->projectApplications()->count() > 0) {
            return redirect()->route('project_details', $id)->with('error', 'This project cannot be deleted because students are applied to it.');
        }
        // Delete the project
        $project->delete();
        return view('inp_details')->with('user', $user);
    }
    // list of projects 
    public function projectsList(){
        $projects = Project::orderBy('year', 'desc')
            ->orderBy('trimester', 'desc')
            ->get()
            ->groupBy(['year', 'trimester']);
           // dd($projects);
        return view('projects_list')->with('projects', $projects);
    }

}
