<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    //
    public function users() {
    return view('welcome',[
        'users'=>User::with('comments')->get(),
        'comments' => collect() // Empty collection for initial load
    ]);}

    public function comments() {
    $userId = request('user_id');
    $selectedUser = User::with('comments')->find($userId);
    
    return view('welcome', [
        'users' => User::with('comments')->get(),
        'comments' => $selectedUser ? $selectedUser->comments : collect()
    ]);}
}
