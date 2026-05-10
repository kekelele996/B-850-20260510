<?php

namespace App\Models\Eloquent;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $table = 'messages';
    
    protected $fillable = [
        'content',
        'user_id',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // 关联：留言所属用户
    public function user()
    {
        return $this->belongsTo(\App\Models\Eloquent\User::class, 'user_id');
    }
}
