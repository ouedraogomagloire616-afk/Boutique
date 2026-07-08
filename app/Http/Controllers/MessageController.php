<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\Conversation;
use App\Models\Notification;
use App\Models\Connecteurs;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class MessageController extends Controller
{
    // GET /api/messages
    public function conversations(Request $request): JsonResponse {
        $uid = $request->user()->id;

        $conversations = Conversation::with(['p1:id,first_name,last_name,initials,role,avatar_url',
                                             'p2:id,first_name,last_name,initials,role,avatar_url'])
            ->where('participant_1', $uid)->orWhere('participant_2', $uid)
            ->orderByDesc('last_message_at')
            ->limit(50)->get()
            ->map(function($c) use ($uid) {
                $other = $c->otherUser($uid);
                return [
                    'id'           => $c->id,
                    'other_user'   => $other,
                    'last_message' => $c->last_message,
                    'last_at'      => $c->last_message_at,
                    'unread'       => $c->unreadFor($uid),
                ];
            });

        return $this->success(['conversations' => $conversations]);
    }

    // GET /api/messages/{conversation}
    public function show(Request $request, Conversation $conversation): JsonResponse {
        $uid = $request->user()->id;
        abort_unless($conversation->participant_1==$uid || $conversation->participant_2==$uid, 403,'Non autorisé.');

        $messages = $conversation->messages()
            ->with('sender:id,first_name,initials')
            ->orderBy('created_at','desc')
            ->paginate($request->get('limit',50));

        // Marquer comme lus
        $col = $conversation->participant_1 == $uid ? 'unread_p1' : 'unread_p2';
        $conversation->update([$col => 0]);
        Message::where('conversation_id',$conversation->id)
            ->where('sender_id','!=',$uid)->where('is_read',false)
            ->update(['is_read'=>true,'read_at'=>now()]);

        return $this->success(['messages' => array_reverse($messages->items())]);
    }

    // POST /api/messages
    public function send(Request $request): JsonResponse {
        $data = $request->validate([
            'recipient_id' => 'required|integer|exists:users,id',
            'body'         => 'required|string|max:2000',
        ]);

        $uid  = $request->user()->id;
        $rid  = (int)$data['recipient_id'];
        abort_if($uid === $rid, 422, 'Vous ne pouvez pas vous écrire à vous-même.');

        $p1 = min($uid, $rid);
        $p2 = max($uid, $rid);

        $conv = Conversation::firstOrCreate(
            ['participant_1'=>$p1,'participant_2'=>$p2],
            ['last_message'=>mb_substr($data['body'],0,100),'last_message_at'=>now()]
        );

        $message = Message::create([
            'conversation_id' => $conv->id,
            'sender_id'       => $uid,
            'body'            => $data['body'],
        ]);

        $unreadCol = ($p1 == $rid) ? 'unread_p1' : 'unread_p2';
        $conv->update([
            'last_message'    => mb_substr($data['body'],0,100),
            'last_message_at' => now(),
            $unreadCol        => DB::raw("$unreadCol + 1"),
        ]);

        Notification::create([
            'user_id' => $rid,
            'type'    => 'message',
            'title'   => 'Nouveau message de '.$request->user()->first_name,
            'body'    => mb_substr($data['body'],0,120),
        ]);

        return $this->success(['message_id'=>$message->id,'conversation_id'=>$conv->id], 'Message envoyé.', 201);
    }

    // PUT /api/messages/{conversation}/read
    public function markRead(Request $request, Conversation $conversation): JsonResponse {
        $uid = $request->user()->id;
        abort_unless($conversation->participant_1==$uid || $conversation->participant_2==$uid, 403,'Non autorisé.');

        $col = $conversation->participant_1 == $uid ? 'unread_p1' : 'unread_p2';
        $conversation->update([$col=>0]);
        Message::where('conversation_id',$conversation->id)
            ->where('sender_id','!=',$uid)->where('is_read',false)
            ->update(['is_read'=>true,'read_at'=>now()]);

        return $this->success(null, 'Messages marqués comme lus.');
    }
}
