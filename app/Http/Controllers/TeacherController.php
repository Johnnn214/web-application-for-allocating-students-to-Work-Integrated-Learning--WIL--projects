<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class TeacherController extends Controller
{   // aproving inps
    public function approveInP($id)
    {
        // Find the InP by ID
        $user = User::findOrFail($id);
        // Check if the user is an InP
        if ($user->usertype === 'Industry Partner') {
            // Update the approved status to true
            $user->industryPartner()->update(['approved' => true]);

            return redirect()->back()->with('success', 'InP approved successfully.');
        } else {
            return redirect()->back()->with('error', 'Invalid user type.');
        }
    }
    // link to student list
    public function studentlist(){
        // Retrieve all students with the 'Students' usertype
        $users = User::where('usertype', 'Student')->paginate(10); // Use get() to execute the query
        return view('student_list', compact('users'));
    }
    // link to student details
    public function studentdetails(string $id){
        $user = User::find($id);
        if ($user->usertype === 'Student') {
            return view('student_details')->with('user', $user);
        }
    }

}
