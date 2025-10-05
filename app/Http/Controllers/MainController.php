<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class MainController extends Controller
{
   

    public function index(){
        return view('welcome');
    }

    public function post(){

        $posts = Post::paginate(7);
        $totalPosts = count(Post::all());

        return view('post', compact('posts', 'totalPosts'));
    }
}
