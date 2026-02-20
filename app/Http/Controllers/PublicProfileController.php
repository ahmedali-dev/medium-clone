<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class PublicProfileController extends Controller
{
    public function show(Request $request, User $user)
    {
        // dd($user->followers());
        $posts = $user->post()->latest()->paginate(10);
        return view("profile.show", [
            "user" => $user,
            'posts' => $posts
        ]);
    }
}
