<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function send(Request $request)
    {
        Message::create([
            'name' => $request->name,
            'email' => $request->email,
            'message' => $request->message,
        ]);

        return back()->with('success', 'Message envoyé avec succès');
    }

    public function messages()
    {
        $messages = Message::latest()->get();
        return view('admin.messages.index', compact('messages'));
    }
}