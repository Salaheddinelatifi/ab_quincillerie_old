<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function search(Request $request)
    {
        $q = $request->q;

        return Client::where('name', 'like', "%$q%")
            ->orWhere('tel', 'like', "%$q%")
            ->limit(10)
            ->get();
    }
}
