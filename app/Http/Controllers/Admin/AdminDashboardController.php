<?php

namespace App\Http\Controllers\Admin;
use App\Models\dates;
use App\Models\Price;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
   public function index()
    {
    $dates = DB::table('dates')->orderBy('created_at', 'desc')->get();
    $price = DB::table('prices')->orderBy('created_at', 'desc')->get();
        return view('dashboard', compact('dates','price'));
    }

    //update
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255'
        ]);

        DB::table('dates')->insert([
            'name' => $request->name,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return redirect()->back()->with('success', 'Booking date added successfully.');
    }

    //price range
    

public function destroy($id)
    {
        $item = dates::find($id);

        if (!$item) {
            return redirect()->back()->withErrors('Item not found.');
        }

        $item->delete();

        return redirect()->back()->with('success', 'Date deleted successfully.');
    }

    
}
