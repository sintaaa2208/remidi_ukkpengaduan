<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display user dashboard.
     */
    public function dashboard()
    {
        return view('user.dashboard');
    }

    /**
     * Display user profile page.
     */
    public function profile()
    {
        return view('user.profile');
    }
}
