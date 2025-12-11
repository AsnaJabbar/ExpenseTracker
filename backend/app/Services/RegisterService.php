<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class RegisterService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }
    public function registerUser(Request $request)
    {
        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password =Hash::make($request->password);
        $user->save();

        return $user;
    }
    // public function login(array $credentials)
    // {
    //     if (Auth::attempt($credentials)) {
    //         $user = Auth::user();
           

            

    //         return [
    //             'success' => true,
    //             'message' => 'Login successful',
                
    //         ];
    //     } else {
            
    //         Log::warning("Login failed with credentials: " . json_encode($credentials));

    //         return [        
    //             "success"=> false,
    //             "message"=> 'email/password incorrect',
                
    //             ];
    //     }
    // }
}

