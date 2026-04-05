<?php

namespace App\Http\Controllers;
use App\Models\User;

use Illuminate\Http\Request;

class StudentController extends Controller
{   // link to student details
    public function studentdetails(string $id){
        $user = User::find($id);
        if ($user->usertype === 'Student') {
            return view('student_details')->with('user', $user);
        }
    }
    // edit form
    public function edit($id){
        
    }
    // update function
    public function update(UpdateProjectRequest $request, $id){

    
    }

}
