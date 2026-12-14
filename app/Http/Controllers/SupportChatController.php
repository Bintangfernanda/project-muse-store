<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SupportChatController extends Controller
{
    public function index(Request $request): View
    {
        return view('chat.index', [
            'messages' => $request->session()->get('support_chat_messages', []),
        ]);
    }

    public function send(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:1000'],
        ]);

        $messages = $request->session()->get('support_chat_messages', []);
        $messages[] = [
            'sender' => 'visitor',
            'message' => trim($validated['message']),
            'time' => now()->format('H:i'),
        ];
        $messages[] = [
            'sender' => 'simulation',
            'message' => 'Terima kasih sudah bertanya. Ini balasan otomatis simulasi; admin belum terhubung dan belum menerima pesanmu.',
            'time' => now()->format('H:i'),
        ];

        $request->session()->put('support_chat_messages', $messages);

        return redirect()->route('chat.index');
    }
}
