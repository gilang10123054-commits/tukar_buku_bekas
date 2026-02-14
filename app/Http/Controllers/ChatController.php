<?php

namespace App\Http\Controllers;

use App\Models\Chat;
use App\Models\ChatMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Carbon\Carbon;


class ChatController extends Controller
{

    // ============================
    // START CHAT
    // ============================
    public function startChat($receiverId, Request $request)
    {
        $userId = Auth::id();
    
        $chat = Chat::where(function ($q) use ($userId, $receiverId) {
            $q->where('user_id', $userId)->where('receiver_id', $receiverId);
        })->orWhere(function ($q) use ($userId, $receiverId) {
            $q->where('user_id', $receiverId)->where('receiver_id', $userId);
        })->first();
    
        if (!$chat) {
            $chat = Chat::create([
                'user_id' => $userId,
                'receiver_id' => $receiverId
            ]);
        }
    
        $message = ChatMessage::create([
            'chat_id' => $chat->id,
            'sender_id' => $userId,
            'receiver_id' => $receiverId,
            'message' => $request->message
        ]);
    
        return response()->json([
            "status" => "success",
            "chat_id" => $chat->id,
            "message" => [
                "message" => $message->message,
                "time" => $message->created_at->format("d M Y, H:i")
            ]
        ]);
        return redirect()->route('chat.show', $chat->id);
    }



    // ============================
    // SEND MESSAGE
    // ============================
    public function sendMessage(Request $request, Chat $chat)
    {

        $request->validate([
            'message' => 'required|string'
        ]);

        $msg = ChatMessage::create([
            'chat_id' => $chat->id,
            'sender_id' => auth()->id(),
            'message' => $request->message,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => [
                'id'        => $msg->id,
                'sender_id' => auth()->id(),
                'is_sender' => true,
                'message'   => $msg->message,
                'time' => $msg->created_at
                    ->timezone('Asia/Jakarta')
                    ->format('d M Y H:i'),
            ]
        ]);

    }

    public function historyList()
    {
        $userId = Auth::id();

        $chats = Chat::where(function ($q) use ($userId) {
            $q->where('user_id', $userId)
              ->orWhere('receiver_id', $userId);
        })
        ->whereHas('messages')
        ->with(['messages' => function($q){ $q->latest(); }, 'user', 'receiver'])
        ->get();

        $list = [];
        foreach ($chats as $chat) {
            $otherUser = $chat->user_id == $userId ? $chat->receiver : $chat->user;
        
            if (!$otherUser) continue;
            if (isset($list[$otherUser->id])) continue;
        
            $lastMessage = $chat->messages->first();
        
            $avatarPath = $otherUser->profile_photo_url;

            if ($avatarPath) {
                // Kalau ternyata sudah mengandung "storage/profile_photos/"
                $avatarPath = str_replace('storage/profile_photos/', '', $avatarPath);
            }
            
            $list[$otherUser->id] = [
                'chat_id' => $chat->id,
                'other_user' => $otherUser->id,
                'name' => $otherUser->name,
                'avatar' => $avatarPath
                    ? asset('storage/profile_photos/' . $avatarPath)
                    : asset('storage/profile_photos/default-avatar.png'),
                'last_message' => $lastMessage->message ?? '',
                'time' => $lastMessage
                    ? $lastMessage->created_at->timezone('Asia/Jakarta')->format('d M Y H:i')
                    : '',
            ];
        }

        return response()->json(array_values($list));
    }

    public function historySidebar($chatId)
    {
        $chat = Chat::find($chatId);

        if (!$chat) {
            return response()->json([
                'messages' => [],
            ]);
        }

        $messages = ChatMessage::where('chat_id', $chatId)
                    ->orderBy('created_at', 'asc')
                    ->get()
                    ->map(function ($m) {
                        return [
                            'id'        => $m->id,
                            'sender_id' => $m->sender_id,
                            'is_sender' => $m->sender_id == auth()->id(),
                            'message'   => $m->message,
                            'time' => $m->created_at
                                ->timezone('Asia/Jakarta')
                                ->format('d M Y H:i'),
                            'time_full' => $m->created_at->format('d M Y, H:i'),
                        ];
                    });

        return response()->json([
            'messages' => $messages,
        ]);
    }



}
