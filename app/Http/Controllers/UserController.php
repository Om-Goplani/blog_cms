<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {

        $users = User::withCount('blogs')->paginate(20);
        return view('admin.users.index', compact('users'));
    }

    public function approve(User $user)
    {
        if($user->role = 'admin' || 'super_admin')
        {
            $user->role = 'admin';
            $user->save();
            return redirect()->back()->withSuccess('Role Updated Sucessfully!');
        }
        abort(401);
    }

    public function revoke(User $user)
    {
        $user->role = 'author';
        $user->save();
        return redirect()->back()->withSuccess('Role Revoked Sucessfully!');
    }
}
