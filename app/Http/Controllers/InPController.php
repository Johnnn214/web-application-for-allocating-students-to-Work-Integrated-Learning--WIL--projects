<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\IndustryPartner;
use App\Models\Project;
use Illuminate\Http\Request;


class InPController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    // function for industry partner list
    public function index()
    {
        $users = User::where('usertype', 'Industry Partner')->paginate(5);
        //dd($users);
        return view('inp_list')->with('users', $users);
    }

    //funtion for returning the login industry partner's details
    public function get(){
            $user = auth()->user(); 
        if ($user->usertype === 'Industry Partner') {
            return view('inp_details')->with('user', $user);
        }
    }

    // function for industry partner's details
    public function show(string $id){   
        $user = User::find($id);
        if ($user->usertype === 'Industry Partner') {
            return view('inp_details')->with('user', $user);
        }
    }


}
