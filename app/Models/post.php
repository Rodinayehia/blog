<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
//use App\Models\HasFactory;

class post extends Model
{
    //use HasFactory;

    protected $fillable = [
        'title',
        'content',
        'user_id',
        'is_published',
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    protected $casts = [
        'is_published'=>'boolean',
        'published_at'=>'datetime',
    ];
}
