<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;


class AuthController extends Controller
{
    //
     public function register(Request $request){
         $val=Validator::make($request->all(),[
             'name'=>'required|',
             'email'=>'required|email|unique:users',
             'password'=>'required'
             ]
         );
         if($val->fails()){
             $data=[
                 'status'=>'422',
                 'comment'=>$val->errors()
             ];
             return response()->json($data,422); 
         }
         $user= User::create([
             'name' => $request->name,
             'email' => $request->email,
             'password' => Hash::make($request->password)] );
         $token=$user->createToken($user->name);
         $data=[
             'status'=>'200',
             'user'=>$user,
             'token'=>$token
         ];
         return response()->json($data,200);
     }
    
    
    
    // deepseek
    // public function register(Request $request){
    //     $validator = Validator::make($request->all(), [
    //         'name' => 'required|string|max:255',
    //         'email' => 'required|email|unique:users',
    //         'password' => 'required|min:8|confirmed' // Add password confirmation
    //     ]);
        
    //     if($validator->fails()){
    //         return response()->json([
    //             'status' => '422',
    //             'message' => 'Validation failed',
    //             'errors' => $validator->errors()
    //         ], 422); 
    //     }
        
    //     $user = User::create([
    //         'name' => $request->name,
    //         'email' => $request->email,
    //         'password' => Hash::make($request->password) // Hash the password
    //     ]);
        
    //     return response()->json([
    //         'status' => '200',
    //         'message' => 'User registered successfully',
    //         'user' => $user
    //     ], 200);
    // }


    public function login(Request $request){
        $val=Validator::make($request->all(),[
            'email'=>'required|email|exists:users',
            'password'=>'required|'
        ]);
        $user=User::where('email',$request->email)->first();
        if(!$user || !Hash::check( $request->password,$user->password)){
            $data=[
                'status'=>'400',
                'message'=>'your data is not complet'
            ];
        }
        $token=$user->createToken($user->name);
        $data=[
            'status'=>'200',
            'user'=>$user,
            'token'=>$token
        ];
        return response()->json($data,200);    }



    public function logout(Request $request){
        $request->user()->tokens()->delete();
        return 'you are loged out';
    }
}
