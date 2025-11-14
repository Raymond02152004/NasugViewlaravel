<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Region;
use App\Models\NegosyoCenter;
use Illuminate\Http\Request;

class SystemConfigController extends Controller
{
    /**
     * Show the Region System Config page
     */
    public function index(Request $request)
    {
        $rows = (int) $request->input('rows', 10);
        $q    = trim((string) $request->input('q', ''));

        $regions = Region::when($q, function ($query) use ($q) {
                $query->where('region_name', 'like', "%{$q}%")
                      ->orWhere('region_code', 'like', "%{$q}%");
            })
            ->orderBy('region_id')
            ->paginate($rows)
            ->withQueryString();

        return view('admin.systemconfig', compact('regions', 'q', 'rows'));
    }

    /**
     * Store a new Negosyo Center (from the Add Negosyo Center modal).
     */
    public function storeNegosyoCenter(Request $request)
    {
        $data = $request->validate([
            'municipality_id' => ['nullable','integer'],
            'center_name'     => ['required','string','max:255'],
            'address'         => ['required','string','max:255'],
            // UI label = "Negosyo Center Business Councilors"
            'contact_person'  => ['nullable','string','max:255'],
            'contact_number'  => ['nullable','string','max:255'],
            'email_address'   => ['nullable','email','max:255'],
        ]);

        NegosyoCenter::create($data);

        return back()->with('success', 'Negosyo Center added successfully!')
                     ->with('added', true);
    }

    /**
     * Show a single Negosyo Center
     */
    public function showNegosyoCenter($id)
    {
        $center = NegosyoCenter::findOrFail($id);
        return view('admin.negosyo-centers.show', compact('center'));
    }
}
