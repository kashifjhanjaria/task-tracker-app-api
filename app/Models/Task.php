<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Task extends Model
{
    //
    use HasFactory;
    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'description',
        'is_recurring',
        'task_date',
        'completed_at'
    ];
    protected function casts():array
    {
        return[
            'is_recurring' => 'boolean',
            'task_date' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }
    public function category():BelongsTo
    {

        return $this->belongsTo(Category::class);
    }
    public function user():BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
