<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NegosyoCenter;
use App\Models\Municipality;
use Illuminate\Http\Request;

class NegosyoCenterController extends Controller
{
    /** List all centers for a municipality */
    public function index($municipalityId)
    {
        $municipality = Municipality::findOrFail($municipalityId);

        $centers = NegosyoCenter::where('municipality_id', $municipalityId)
            ->orderBy('center_name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.negosyocenter', compact('centers', 'municipality'));
    }

    /** View a single center — fields shown disabled; update via modal */
    public function show($id)
    {
        $center = NegosyoCenter::with('municipality')->findOrFail($id);
        return view('admin.negosyocenter', compact('center'));
    }

    /** Handle the update from the modal */
   public function update(Request $request, $id)
{
    $data = $request->validate([
        'center_name'         => 'nullable|string|max:255', // optional name edit
        'address'             => 'required|string|max:255',
        'business_councilors' => 'nullable|string|max:255',
        'provincial_director' => 'nullable|string|max:255',
        'contact_number'      => 'nullable|string|max:50',
        'email_address'       => 'required|email|max:255',
    ]);

    $center = NegosyoCenter::findOrFail($id);

    $center->update([
        'center_name'         => $data['center_name'] ?? $center->center_name,
        'address'             => $data['address'],
        'business_councilors' => $data['business_councilors'] ?? null,
        'provincial_director' => $data['provincial_director'] ?? null,
        'contact_number'      => $data['contact_number'] ?? null,
        'email_address'       => $data['email_address'],
    ]);

    return redirect()
        ->route('admin.negosyo-centers.show', $id)
        ->with('success', 'Negosyo Center updated successfully!');
}

}
