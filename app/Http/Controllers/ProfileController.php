<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Profile;
class ProfileController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(int $userId)
    {
        $user = User::findOrFail($userId);
        $profile = $user->profile()->create([
            'phone'=>'7894563212',
            'gender'=>'Female'
        ]);
        return $profile;

    }

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        $profile = Profile::findOrFail($id);
        $user = $profile->user;
        dd($user);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(int $id)
    {
        $profile = Profile::findOrFail($id);
        $profile->update([
            'phone'=>'1234567894',
            'address'=>'coimbatore'
        ]);
        return $profile;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
