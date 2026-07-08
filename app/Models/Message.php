<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    public $timestamps = false;
    const CREATED_AT = 'created_at';
    protected $fillable = ['conversation_id','sender_id','body','is_read','read_at'];
    protected function casts(): array {
        return ['is_read'=>'boolean','created_at'=>'datetime'];
    }
    public function conversation() { return $this->belongsTo(Conversation::class); }
    public function sender()       { return $this->belongsTo(User::class, 'sender_id'); }
}
 
