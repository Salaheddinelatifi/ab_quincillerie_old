<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produit;
use App\Models\Client;
use App\Models\Commande;
use App\Models\CommandeItem;
use Barryvdh\DomPDF\Facade\Pdf;

class CommandeController extends Controller
{
    // صفحة إنشاء commande
    public function create()
    {
        $produits = Produit::all();
        $clients  = Client::all();

        return view('admin.commandes.create', compact('produits','clients'));
    }

    // تخزين commande
    public function store(Request $request)
    {
        $request->validate([
            'client_tel'  => 'required',
            'client_name' => 'required',
        ]);

        // البحث عن العميل أو إنشاء جديد
        $client = Client::firstOrCreate(
            ['telephone' => $request->client_tel],
            ['nom' => $request->client_name]
        );

        // إنشاء commande جديدة
        $commande = Commande::create([
            'client_id' => $client->id,
            'tva'       => $request->has('tva'),
            'total'     => 0,
        ]);

        $subtotal = 0;

        // تخزين العناصر
        foreach ($request->items ?? [] as $item) {
            if (!isset($item['selected'])) continue;

            $produit = Produit::find($item['produit_id']);
            if (!$produit) continue;

            $quantity = max(1, (int)$item['quantity']);

            if ($produit->stock < $quantity) {
                return back()->with('error', "Stock insuffisant pour {$produit->name}");
            }

            $produit->decrement('stock', $quantity);

            CommandeItem::create([
                'commande_id'   => $commande->id,
                'produit_id'    => $produit->id,
                'quantite'      => $quantity,
                'prix_unitaire' => $produit->price,
            ]);

            $subtotal += $produit->price * $quantity;
        }

        // TVA
        $tax = $request->has('tva') ? $subtotal * 0.2 : 0;
        $total = $subtotal + $tax;

        // تحديث total في commande
        $commande->update(['total' => $total]);

        return redirect()->route('admin.commandes.facture', $commande->id);
    }

    // عرض / توليد فاتورة PDF
    public function facture($id)
    {
        $commande = Commande::with(['items.produit','client'])
            ->findOrFail($id);

        // حسابات الفاتورة
        $subtotal = 0;
        foreach ($commande->items as $item) {
            $subtotal += $item->quantite * $item->prix_unitaire;
        }

        $tax = $commande->tva ? $subtotal * 0.2 : 0;
        $total = $subtotal + $tax;

        return view('admin.commandes.facture', compact('commande','subtotal','tax','total'));
        // لو تحب PDF:
         $pdf = Pdf::loadView('admin.commandes.facture', compact('commande','subtotal','tax','total'));
         return $pdf->stream('facture_'.$commande->id.'.pdf');
    }
}
