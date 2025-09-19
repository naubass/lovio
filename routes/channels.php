<?php

use App\Models\ChatSession;
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('webrtc.{receiverId}', function ($user, $receiverId) {
    return (int) $user->id === (int) $receiverId;
});



