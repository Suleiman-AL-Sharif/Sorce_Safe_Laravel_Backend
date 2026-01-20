<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class WaitFile extends Model
{
    use HasFactory;

    protected $fillable = [
        'group_id',
        'name',
        'reason',
        'file_owner',
        'content',
        'groupName'
    ];

    public function groups():BelongsTo
    {
        return $this->belongsTo('users');
    }
}
