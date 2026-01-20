<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class File extends Model
{
    use HasFactory , SoftDeletes;

    protected $fillable = [
        'name',
        'content',
        'path',
        'user_id',
        'group_id',
        'file_owner',
        'reserved_at',
        'reserve',
        'translatedText'
    ];



    public function group():BelongsTo
    {
        return $this->belongsTo('groups');
    }


    public function report():HasMany
    {
        return $this->HasMany('reports');
    }
}
