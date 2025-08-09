<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'description','contact_mobile_number', 'user_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
