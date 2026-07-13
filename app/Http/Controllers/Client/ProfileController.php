<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function show(Request $request): View
    {
        return view('client.profile.show', [
            'title' => 'My Profile',
            'user' => $request->user(),
        ]);
    }
}
