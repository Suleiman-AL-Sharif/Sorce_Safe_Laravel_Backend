<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class Invite extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'user_id',
        'group_id',
        'permission',
        'groupName'

    ];

    public function user():BelongsTo
    {
        return $this->belongsTo('users');
    }

    public function group():BelongsTo
    {
        return $this->belongsTo('groups');
    }

}
