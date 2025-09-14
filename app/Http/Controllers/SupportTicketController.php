<?php

namespace App\Http\Controllers;

use App\Models\SupportTicket;
use Illuminate\Http\Request;

class SupportTicketController extends Controller
{
    
    public function store(Request $request)
    {
        // Validation
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255',
            'subject'  => 'required|string|max:255',
            'category' => 'required|string',
            'message'  => 'required|string',
        ]);

        // Save ticket
        SupportTicket::create($request->all());

        return back()->with('success', '🎉 Dein Ticket wurde erfolgreich gesendet!');
    }
}
