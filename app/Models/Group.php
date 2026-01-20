<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

use Illuminate\Database\Eloquent\Model;

class Group extends Model
{
    use HasFactory;


    protected $fillable = [
        'name',
        'description',

    ];

    public function group_users():HasMany
    {
        return $this->HasMany('group_users');
    }

    public function file():HasMany
    {
        return $this->HasMany('files');
    }

    public function wait_files():HasMany
    {
        return $this->HasMany('wait_files');
    }

}
