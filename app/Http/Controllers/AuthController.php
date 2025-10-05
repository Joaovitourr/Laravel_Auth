<?php

namespace App\Http\Controllers;

use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{


     public function login(){

     
        if(auth()->check()){

            $role = auth()->user()->role;
           
            return redirect()->route("$role.dashboard");
        }
        

        return view('login');
    }


    public function authLogin(Request $request){



  

        try{

                    $email = $request->email;
        $password = $request->password;
         
     $request->validate([
    'email' => 'required|email',
    'password' => 'required'
]);

                // option 1
                // $auth = User::where('email', $email)->findOrFail();

                // option 2
            $auth = User::where('email', $email)->first();

            if(!$auth){
              return response()->json(['error' => $auth], 404);
            }

            if(Hash::check($password, $auth->password)){          
                $role = $auth->role;
                Auth::login($auth);

                if($role === 'admin'){
                    return redirect()->route('admin.dashboard');
                }else{
                    return redirect()->route('user.dashboard');
                }
            
            } else {
                // status code 401 Unauthorized
                return response()->json(['error' => 'Senha incorreta'], 401);
            }

        }catch(Exception $e){
            // Log::error('Error', $e->getMessage());
            return response()->json(['error' => $e->getMessage()]);
        }   
       
         
    }



    public function logout(){
        Auth::logout();
        
        return redirect()->route('login');
    }
}
