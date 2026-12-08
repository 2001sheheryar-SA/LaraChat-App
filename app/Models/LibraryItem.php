<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class LibraryItem extends Model
{   use SoftDeletes;

    protected $fillable = [
        'user_id', 'message_id', 'title', 'type',
        'content', 'attachment', 'model', 'notes',  
        'mime_type' ,'size',
    ];

    // protected function casts()
    // {
    //     return ['attachments' => 'array'];
    // }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function message(): BelongsTo
    {
        return $this->belongsTo(Message::class);
    }
}