<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Price;
class PriceController extends Controller
{
    //
     public function store(Request $request)
    {
        $validated=$request->validate([
            'price'=>'required|string|max:256',
        ]);
        price::create($validated);
        return redirect()->back()->with('success', 'Pricing added successfully.');
    }

    public function destroy($id)
    {
        $price=Price::findOrFail($id);
        $price->delete();
        return redirect()->back()->with('success', 'Pricing deletd successfully.');
    }
}
