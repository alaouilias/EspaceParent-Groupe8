<?php

namespace App\Http\Controllers;

use App\Models\ParentModel;
use App\Models\Message;
use App\Services\ParentCommunication;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index(ParentCommunication $communication)
    {
        $parent = ParentModel::findOrFail(session('parent_id'));
        $messages = Message::with('enseignant')
            ->where('id_parent', $parent->id_parent)
            ->orderByDesc('date_envoi')->get();
        $enseignants = $communication->enseignants($parent);
        return view('messages.index', compact('messages', 'enseignants'));
    }

    public function store(Request $request, ParentCommunication $communication)
    {
        $parent = ParentModel::findOrFail(session('parent_id'));
        $data = $request->validate(ParentCommunication::rules());
        $communication->envoyer($parent, $data);
        return redirect('/messages')->with('succes', 'Message envoyé.');
    }
}
