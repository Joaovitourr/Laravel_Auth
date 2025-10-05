<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    
    public function dashboard(){
       echo "<a href='http://127.0.0.1:8000/post'> Posts </a> <br>";
      echo "<a href='http://127.0.0.1:8000/logout'> logout </a>";

    }
}
