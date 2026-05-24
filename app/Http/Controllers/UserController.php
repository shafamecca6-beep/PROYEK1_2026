<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
   public function index()
    {
        // Ambil semua data user
        $users = User::all(); 
        
        // Kirim ke view user.index
        return view('user.index', compact('users'));
    }
}
