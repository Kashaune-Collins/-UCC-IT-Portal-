<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public const HOD_EMAIL_ADDRESS = 'ithod@ucc.edu.jm';

    public function create()
    {
        return view('messages.create', [
            'hodEmail' => self::HOD_EMAIL_ADDRESS,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'subject' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string', 'max:5000'],
        ]);

        Message::create($validated);

        return redirect()
            ->route('messages.create')
            ->with('status', 'Your message has been sent and saved to the portal.');
    }
}
