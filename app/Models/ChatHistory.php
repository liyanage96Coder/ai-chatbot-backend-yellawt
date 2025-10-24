<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChatHistory extends Model
{
    protected $fillable = ['client_id', 'question', 'answer'];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }
}
