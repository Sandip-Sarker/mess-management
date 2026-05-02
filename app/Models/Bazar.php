<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bazar extends Model
{
    protected $fillable = ['user_id', 'date', 'amount', 'description'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
