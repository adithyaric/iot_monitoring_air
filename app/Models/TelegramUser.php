<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TelegramUser extends Model
{
    use HasFactory;
    use SoftDeletes;

    public const STATUS_JOIN = 'join';
    public const STATUS_LEAVE = 'leave';

    protected $fillable = [
        'user_id',
        'chat_id',
        'status'
    ];
}
