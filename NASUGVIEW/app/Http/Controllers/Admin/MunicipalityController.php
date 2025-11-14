<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Municipality;
use App\Models\Province;
use Illuminate\Http\Request;

class MunicipalityController extends Controller
{
    /**
     * List municipalities, optionally filtered by province.
     *
     * Example URLs:
     *   /admin/municipalities
     *   /admin/municipalities?province_id=123
     */
    public function index(Request $request)
    {
        $provinceId = $request->input('province_id'); // galing sa Province page
        $province   = null;

        if (!empty($provinceId)) {
            $province = Province::findOrFail((int) $provinceId);
        }

        $municipalities = Municipality::query()
            ->when($provinceId, fn($q) => $q->where('province_id', (int) $provinceId))
            ->orderBy('municipality_name')
            ->paginate(10)          // 🔒 10 per page
            ->withQueryString();    // keep ?province_id=... on pagination links

        return view('admin.municipality', compact('municipalities', 'province'));
    }


    public function apiByProvince(Request $request)
    {
        $provinceId = (int) $request->query('province_id', 0);
        if ($provinceId <= 0) return response()->json([]);

        $municipalities = Municipality::where('province_id', $provinceId)
            ->orderBy('municipality_name')
            ->get(['municipality_id','municipality_name']);

        return response()->json($municipalities);
    }
    
}
