<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Events\WebRTCSignal;

class WebRTCController extends Controller
{
    public function sendSignal(Request $request)
    {
        // Validasi request
        $request->validate([
            'signal' => 'required|array',
            'receiver_id' => 'required|integer',
        ]);

        // Broadcast sinyal ke receiver
        broadcast(new WebRTCSignal(
            auth()->id(),           // sender_id
            $request->receiver_id,  // target
            $request->signal        // isi signal (offer/answer/candidate)
        ))->toOthers();

        return response()->json(['status' => 'ok']);
    }
}
