<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Admin;
use App\Models\Produit;
use App\Models\Commande;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class AdminController extends Controller
{
    // 🟢 عرض dashboard
    public function dashboard()
    {
        $produits = Produit::all();
        $commandes = Commande::all();

        $totalProduits = $produits->count();
        $totalCommandes = $commandes->count();

        $totalStock = $produits->sum('stock');

        return view('admin.dashboard', compact(
            'produits',
            'commandes',
            'totalProduits',
            'totalCommandes',
            'totalStock'
        ));
    }

    // 🔑 Login admin
    public function loginForm()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        $admin = Admin::where('username', $request->username)->first();

        if ($admin && Hash::check($request->password, $admin->password)) {
            Session::put('admin_id', $admin->id);
            return redirect()->route('admin.dashboard');
        }

        return back()->with('error', 'Nom d’utilisateur ou mot de passe incorrect');
    }

    // 🔓 Logout
    public function logout()
    {
        Session::forget('admin_id');
        return redirect()->route('admin.login');
    }
}

