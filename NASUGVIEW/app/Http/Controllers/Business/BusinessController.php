<?php

namespace App\Http\Controllers\Business;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BusinessOwnerAccount;

class BusinessController extends Controller
{
    public function index(Request $request)
    {
        // default 10 per page (you can override via ?rows=10)
        $rows = (int) $request->input('rows', 10);
        $rows = max(1, min(100, $rows)); // safety clamp

        $businesses = BusinessOwnerAccount::orderByDesc('business_id')
            ->paginate($rows)
            ->withQueryString();

        return view('negosyo.business', compact('businesses', 'rows'));
    }
}
