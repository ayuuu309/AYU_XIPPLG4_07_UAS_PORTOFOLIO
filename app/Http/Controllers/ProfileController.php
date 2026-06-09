<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\profile;

class ProfileController extends Controller
{
    public function index()
    {
         $profile = profile::first();

        return view('profile', compact('profile'));
    }

    public function store(Request $request)
    {
        profiles::create([
            'user_id' => 1,
            'username' => $request->username,
            'short_bio' => $request->short_bio,
            'professional_vision' => $request->professional_vision,
            'mission' => $request->mission,
            'location' => $request->location,
            'date_of_birth' => $request->date_of_birth,
        ]);

        return redirect('/profile')
            ->with('success', 'Data profile berhasil disimpan');
    }
}