<?php

namespace App\Http\Controllers;

use App\Models\Claps;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ClapsController extends Controller
{
    public function clapAndUnClap(Post $post)
    {
        if (auth()->user()->hasClapped($post)) {
            $post->claps()->where('user_id', auth()->id())->delete();
        } else {
            $post->claps()->create([
                'user_id' => auth()->id(),
            ]);
        }
        return Response()->json([
            'message' => 'success',
            'count' => $post->claps->count(),
        ]);
    }
}
