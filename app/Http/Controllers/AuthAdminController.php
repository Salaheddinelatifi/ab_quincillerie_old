<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthAdminController extends Controller
{
    public function showLogin()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $admin = DB::table('admins')
            ->where('username', $request->username)
            ->first();

        if ($admin && Hash::check($request->password, $admin->password)) {
            session(['admin' => $admin->id]);
            return redirect('/admin');
        }

        return back()->with('error', 'Login incorrect');
    }

    public function logout()
    {
        session()->forget('admin');
        return redirect('/admin/login');
    }
}
