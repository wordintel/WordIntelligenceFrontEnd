<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{

    public function index()
    {
        $users = User::paginate(20);
        return view('admin.users', compact('users'));
    }


    public function deleteUser($id)
    {
        $comment = User::findOrFail($id);
        $comment->delete();

        return redirect()->route('admin.users')->with('success', 'Comment deleted successfully.');
    }


}
