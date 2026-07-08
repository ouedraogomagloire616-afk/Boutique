<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class conversations extends Model
{
    protected $fillable = [
        'participant_1','participant_2',
        'last_message','last_message_at','unread_p1','unread_p2',
    ];
    protected function casts(): array {
        return ['last_message_at'=>'datetime'];
    }

    public function p1()      { return $this->belongsTo(User::class, 'participant_1'); }
    public function p2()      { return $this->belongsTo(User::class, 'participant_2'); }
    public function messages(){ return $this->hasMany(Message::class)->orderBy('created_at'); }

    // Retourne l'interlocuteur pour un utilisateur donné
    public function otherUser(int $userId): User {
        return $this->participant_1 === $userId ? $this->p2 : $this->p1;
    }

    // Nombre de non-lus pour un utilisateur
    public function unreadFor(int $userId): int {
        return $this->participant_1 === $userId ? $this->unread_p1 : $this->unread_p2;
    }
}
