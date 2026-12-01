<?php

namespace App\Http\Controllers\Chat;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ChatController extends Controller
{
    public function index()
    {
        $authUser = auth()->user();

        if ($authUser) {
            return Inertia::render('chat/index', [
                'history' => $authUser->chatHistory()->latest()->get(),
            ]);
        }

        return Inertia::render('chat/index');
    }

    public function create_history(Request $request)
    {
        $request->validate([
            'message' => 'required|string',
        ]);

        //
    }

    public function post_message(Request $request)
    {
        $url = 'https://nonutilized-unceremonially-keli.ngrok-free.dev/generate-sql';
        
        $request->validate([
            'question' => 'required|string',
            'evidence' => 'required|string',
            'schema' => 'required|string',
        ]);

        //n
    }
}
