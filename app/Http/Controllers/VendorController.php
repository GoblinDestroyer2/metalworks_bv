<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use Illuminate\Http\Request;

class VendorController extends Controller
{
    public function index()
    {
        $vendors = Vendor::all();
        return view('vendors.index', compact('vendors'));
    }

    public function create()
    {
        return view('vendors.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'bedrijfsnaam' => 'required|string|max:255',
            'contactpersoon' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'telefoonnummer' => 'nullable|string|max:50',
            'adres' => 'nullable|string|max:255',
            'postcode' => 'nullable|string|max:20',
            'plaats' => 'nullable|string|max:100',
            'land' => 'nullable|string|max:100',
            'kvk_nummer' => 'nullable|string|max:50',
            'btw_nummer' => 'nullable|string|max:50',
            'bankrekening' => 'nullable|string|max:50',
        ]);

        Vendor::create($request->all());

        return redirect()->route('vendors.index')->with('success', 'Leverancier toegevoegd.');
    }
}