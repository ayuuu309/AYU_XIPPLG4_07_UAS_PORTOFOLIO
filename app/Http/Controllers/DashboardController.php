<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Menampilkan dashboard portfolio
     */
    public function index()
    {
        $profile = Profile::first();

        return view('dashboard', compact('profile'));
    }
}