<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produit;

class ProduitController extends Controller
{
    // Dashboard admin
    public function indexAdmin()
    {
        $produits = Produit::all();
        return view('admin.dashboard', compact('produits'));
    }

    // Page produits client
    public function index()
    {
        $produits = Produit::all();
        return view('products', compact('produits'));
    }

    // Form ajout produit
    public function create()
    {
        return view('admin.produits.create');
    }

    // Store produit
    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required',
            'stock' => 'required|integer',
            'price' => 'required|numeric',
            'image' => 'nullable|image|max:2048'
        ]);

        $data = $request->only('name','stock','price');

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time().'.'.$file->getClientOriginalExtension();
            $file->move(public_path('img/produits'), $filename);
            $data['image'] = $filename;
        }

        Produit::create($data);

        return redirect()->route('admin.dashboard')->with('success','Produit ajouté');
    }
}
