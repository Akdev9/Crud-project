<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\session;

class AuthController extends Controller
{
    //registeration
    public function register(Request $request){
        //  echo "<h1>work</h1>";
        if($request->isMethod("post")){ 
            // echo"form submitted";

            $request->validate([

                "name" => "required|string",
                "email" => "required|email|unique:users",
                "phone" => "required",
                "password" => "required"
            ]);
            
            User::create([
                "name" => $request->name,
                "email" => $request->email,
                "password" => bcrypt ($request->password),
                "phone" => $request->phone
            ]);

            // if(Auth::attempt([
            //     "email" => $request->email,
            //     "password"=>$request->password
            // ])){
            //     return to_route('login');
            //     // return to_route('autht/login');
            // }else{
            //     return to_route('register');
            // }
             return redirect()->route('login')->with('success', 'Registration successful. Please login.');
          
        }

        return view("auth.register");   

    }

    // login///////
    public function login(Request $request)
{
    if ($request->isMethod("post")) {

        $request->validate([
            "email" => "required|email",
            "password" => "required",
        ]);

        if (Auth::attempt([
            "email" => $request->email,
            "password" => $request->password
        ])) {
            return to_route("dashboard");
        } else {
            return to_route("login")->with("error", "invalid Credentials");
        }
    }

    return view("auth.login");
}


    // public function login(Request $request){
    //     // echo "<h1>work</h1>";
    //     if($request->isMethod("post"){

    //         $request->validate([
    //             "email"=> "required|email",
    //             "password"=> "required",
    //     ]);

    //         if(Auth::attempt([
    //             "email"=>$request->email,
    //             "password"=>$request->password
    //         ])){
    //             return to_route("dashboard");
    //         }else{
    //             return to_route("login")->with("error" , "invalid Credentials");
    //         }
    //     })

    //        return view("auth.login");
    // };

    // Dashboard
    public function dashboard(){
        return view("dashboard");
    }
    // Profile
    public function profile(){
        return view("profile");
    }

    // logout
    public function logout(){
        Session::flush();

        Auth::logout();

        return to_route("login")->with("success" , "logged Out!");
    }
}
