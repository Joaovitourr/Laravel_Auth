<?php 

namespace App\Services;

use App\Models\Post;


class PostServices{

    public function deletePost($id){


        $post = Post::where('id', $id)->first();

        if(!$post){
            abort(404);
        }

        $post->delete();

        return redirect()->back();
         
    


    }

}