<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Category extends Model
{
    //
     use HasFactory;
    protected $fillable = [
        "user_id",
        "name",
        "description",
        "status",
    ];
   public function user():BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    public function tasks():HasMany
    {
            return $this->hasMany(Category::class);
    }
    public function casts()
    {
        return[
            'status'=>'boolean'
        ];
    }
}
