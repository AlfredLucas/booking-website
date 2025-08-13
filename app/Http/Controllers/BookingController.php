<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\BookingDetailsMail;
class BookingController extends Controller
{
    //
    public function store(Request $request)
{
      
    $validated = $request->validate([
        'name'         => 'required|string|max:255',
        'email'        => 'required|email|max:255',
        'Country'         => 'required|string|max:255',
        'booking_date' => 'required|string|max:255',
        'pricing_range' => 'required|string|max:255',
    ]);

    // Send mail to your desired recipient
    Mail::to('your-email@example.com')->send(new BookingDetailsMail($validated));

    return redirect()->back()->with('success', 'Booking submitted successfully! You will be contacted by the management.');
}
}
