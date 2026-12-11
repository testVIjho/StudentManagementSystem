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
        return view('user.index',compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    { 
       return view('user.create');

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
    $user = User::create($validated);
    $user->profile()->create([
        'phone' => $request->phone,
        'date_of_birth'=> $request->date_of_birth
    ]);
    return redirect()->route('user.index')->with('success','User Created Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        // http://localhost/dashboard/firstwebsite/public/user/9  
        $user = User::findOrFail($id);
        $profile = $user->profile;
        dd($profile);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id)
    {
        $user = User::findOrFail($id);
        return view('user.edit',compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
       $validated = $request->validate([
        'name'=>'required',
        'email'=>'required|email',
        'password'=>'nullable|min:5'
       ]);
       $user = User::findOrFail($id);
       $user->update($validated);
       $user->profile()->updateOrCreate([],[
       'phone'=>$request->phone,
       'date_of_birth'=>$request->date_of_birth ?? null
       ]);
       if(!empty($validated['password'])){
        $user->update([
            'password'=>$validated['password']
        ]);
       }
       
       return redirect()->route('user.index')->with('success','Student updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        $user = User::findOrFail($id);
        $user->profile()->delete();
        $user->delete();
        return redirect()->route('user.index')->with('success','User Deleted Successfully');
    }
}
