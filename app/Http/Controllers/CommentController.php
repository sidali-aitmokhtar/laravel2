<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Validator;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Routing\Controllers\HasMiddleware;

class CommentController extends Controller implements HasMiddleware
{
    public static function middleware()
    {
        return [new Middleware('auth:sanctum',except:['index','show'])];
    }


    //
    public function del($id){
        $comment=Comment::find($id);
        $comment->delete();
        $data=[
            'status'=>200,
            'message'=>'succesful'
        ];
        return response()->json($data,200);
    }

    //
    public function index(){
        $comment=Comment::all();
        $data=[
            'status'=>200,
            'comment'=>$comment
        ];
        return response()->json($data,200);
    }

    //
    public function update(Comment $comment,Request $request){
        
        Gate::authorize('forceDelete',$comment);
        
        $validator=Validator::make($request->all(),[
            'content'   => 'required|string|max:255'
        ]);
        if($validator->fails()){
            $data=[
                'status'=>422,
                'message'=>$validator->errors()
            ];
            return response()->json($data,422);
        }
        
            $comment->update(['content'=>$request->content]);

            $data=[
                'status'=>200,
                'message'=>'added succesfully'
            ];
            return response()->json($data,200);
        
    }

    //
    public function show($id){
        $comment=Comment::find($id);
        $data=[
            'status'=>200,
            'comment'=>$comment
        ];
        return response()->json($data,200);
    }

    //
    public function store(Request $request){
        $val=Validator::make($request->all(),[
        'content'=>'required'
        ]);
        $comment=$request->user()->comments()->create(['content'=>$request->content]);
        $data=[
            'status'=>200,
            'comment'=>$comment
        ];
        
        return response()->json($data,200); 
        
    }

    //
    public function destroy(Comment $comment){
        Gate::authorize('forceDelete',$comment);
        // $comment=Comment::find($id);
        $comment->delete();
        return 'gooooooooooooooood';
    }
    
}
