<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Task extends Model
{
    use hasFactory;
    protected $fillable = ['title', 'description', 'status_id', 'user_id'];

    public function user() : BelongsTo
    {
        return $this->belongsTo(User::class);
    }


    public function status() : BelongsTo
    {
        return $this->belongsTo(Status::class);
    }

    public function tags() : BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }
}
