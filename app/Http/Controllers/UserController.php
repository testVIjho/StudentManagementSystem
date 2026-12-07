<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::with('profile')->get();
        dd($users);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {   
        $a = "Enter Create Function";
        return $a;
       return view('student.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request){
     $validated = $request->validate([
        'name'=>'required',
        'email'=>'required|email',
        'password'=>'required'
     ]);
    User::create($validated);
   
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        $user = User::findOrFail($id);
        $profile = $user->profile;
        dd($profile);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
