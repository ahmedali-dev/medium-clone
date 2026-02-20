<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class FollowerController extends Controller
{
    public function followAndUnfollow(User $user)
    {
        $user->followers()->toggle(auth()->user());
        return Response()->json([
            "status" => "success",
            "followers" => $user->followers()->count()
        ]);
    }
}
