<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    //
    public function users() {
    return view('welcome',[
        'users'=>User::with('comments')->get(),
        'comments' => Comment::all() 
       ]);



    }


    public function index(){
        $us=User::all();
        $comments=Comment::all();
        $data=[
            'status'=>200,
            'users'=>$us,
            'comments'=>$comments
        ];

        return response()->json($data,200);
    }


    public function store(Request $request){
        $validator=Validator::make($request->all(),[
            'uname'   => 'required|string|max:255',
            'uemail'  => 'required|email|unique:users,email',
            'upass'   => 'required|string|min:6',
            'comment' => 'nullable|string'
        ]);
        if($validator->fails()){
            $data=[
                'status'=>422,
                'message'=>$validator->errors()
            ];
            return response()->json($data,422);
        }
        else{
            $user= new User;
            $user->name=$request->uname;
            $user->email=$request->uemail;
            $user->password=Hash::make($request->upass);
            $user->save();

            $comment= new Comment;
            $comment->content=$request->comment;
            $comment->user_id=$user->id;
            $comment->save();

            $data=[
                'status'=>200,
                'message'=>'added succesfully'
            ];
            return response()->json($data,200);
        }
    }
    public function show($id){
        $user=User::find($id);
        $data=[
            'status'=>200,
            'user'=>$user,
            'comments'=>$user->comments
        ];
        return response()->json($data,200);
    }

    public function comments() {
    $userId = request('user_id');
    $selectedUser = User::with('comments')->find($userId);
    
    return view('welcome', [
        'users' => User::with('comments')->get(),
        'comments' => $selectedUser ? $selectedUser->comments : collect()
    ]);}




    public function update($id,Request $request){
        $user=User::find($id);
        
        $validator=Validator::make($request->all(),[
            'uname'   => 'required|string|max:255',
            'uemail'  => 'required|email|unique:users,email',
            'upass'   => 'required|string|min:6',
        ]);
        if($validator->fails()){
            $data=[
                'status'=>422,
                'message'=>$validator->errors()
            ];
            return response()->json($data,422);
        }
        else{
            $user->name=$request->uname;
            $user->email=$request->uemail;
            $user->password=Hash::make($request->upass);
            $user->save();

            $data=[
                'status'=>200,
                'message'=>'added succesfully'
            ];
            return response()->json($data,200);
        }
    }

    public function destroy($id){
        $user=User::find($id);
        $user->delete();
        $data=[
            'status'=>200,
            'message'=>'added succesfully'
        ];
        return response()->json($data,200);
    }
}
