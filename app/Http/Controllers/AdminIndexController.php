<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\AdminModel;

class AdminIndexController extends Controller
{
    public function AdminIndex()
    {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.main');
        }
        return view('admin.index');
    }

    public function AdminLogin(Request $request)
    {
        $username = $request->username;
        $password = $request->password;

        $admin = AdminModel::where('username', $username)->first(); 

        if ($admin) {
            if ($password === $admin->password) {
                Auth::guard('admin')->login($admin);
                return redirect()->route('admin.main');
            }
        }
        return redirect()->route('admin.index')->with('error', 'Invalid credentials');
    }

    public function AdminLogout()
    {
        Auth::guard('admin')->logout();
        return redirect()->route('admin.index');
    }

}
