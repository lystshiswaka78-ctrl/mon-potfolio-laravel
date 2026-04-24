<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message; // Assurez-vous que le modèle Message existe

class ContactController extends Controller
{
    public function store(Request $request)
{
    // 1. On valide
    $request->validate([
        'nom' => 'required',
        'email' => 'required|email',
        'message' => 'required',
    ]);

    // 2. On crée l'objet manuellement pour contourner l'erreur NOT NULL
    $nouveauMessage = new \App\Models\Message();
    $nouveauMessage->nom = $request->input('nom');
    $nouveauMessage->email = $request->input('email');
    $nouveauMessage->message = $request->input('message');
    
    // 3. On sauvegarde
    $nouveauMessage->save();

    return back()->with('success', 'Votre message a bien été envoyé !');
}
       
    public function index()
    {
    $messages = \App\Models\Message::latest()->get(); // Récupère les messages du plus récent au plus ancien
    return view('admin', compact('messages'));
    }

    public function destroy($id)
{
    // On cherche le message par son ID
    $message = \App\Models\Message::findOrFail($id);
    
    // On le supprime
    $message->delete();

    // On redirige vers la page admin avec un petit message de confirmation
    return redirect()->back()->with('success', 'Message supprimé avec succès !');
}
}
