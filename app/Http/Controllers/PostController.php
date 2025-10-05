<?php

namespace App\Http\Controllers;

use App\Services\PostServices;
use Illuminate\Http\Request;

class PostController extends Controller
{

          protected $postService;

        public function __construct(PostServices $postService) {
            $this->postService = $postService;
        }



    public function deletePost(Request $request){
              
        $id = $request->id;
       return $this->postService->deletePost($id);        

    } 


}
