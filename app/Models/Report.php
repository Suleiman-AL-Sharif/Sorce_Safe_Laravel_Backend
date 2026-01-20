<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    use HasFactory;
    protected $fillable = [
        'file_id',       
        'fileName',
        'user_id',
        'name',
        'group',
        'previous_content',
        'new_content',
        'modified_at'

    ];

    public function group():BelongsTo
    {
        return $this->belongsTo('groups');
    }

    public function user():BelongsTo
    {
        return $this->belongsTo('users');
    }
}
