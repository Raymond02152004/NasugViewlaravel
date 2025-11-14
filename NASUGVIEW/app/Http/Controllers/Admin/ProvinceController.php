<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Province;
use App\Models\Region;   // ✅ Import Region model
use Illuminate\Http\Request;

class ProvinceController extends Controller
{
    /**
     * List all Provinces filtered by Region
     */
    public function index(Request $request)
    {
        // Get region_id from query string
        $regionId = $request->input('region_id');

        // Find region (throw 404 if not found)
        $region = Region::findOrFail($regionId);

        // Provinces under this region
        $provinces = Province::where('region_id', $regionId)
            ->orderBy('province_name')
            ->paginate(10)
            ->withQueryString();

        // Pass both $region and $provinces to blade
        return view('admin.province', compact('provinces', 'region'));
    }

    public function apiByRegion(Request $request)
    {
        $regionId = (int) $request->query('region_id', 0);
        if ($regionId <= 0) return response()->json([]);

        $provinces = Province::where('region_id', $regionId)
            ->orderBy('province_name')
            ->get(['province_id','province_name']);

        return response()->json($provinces);
    }
}
