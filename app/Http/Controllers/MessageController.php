<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Message;

class MessageController extends Controller
{
    public function store(Request $request)
    {
        Message::create($request->all());
        return back()->with('success', 'Message envoyé');
    }

    public function index()
    {
        $messages = Message::latest()->get();
        return view('messages.index', compact('messages'));
    }
}
