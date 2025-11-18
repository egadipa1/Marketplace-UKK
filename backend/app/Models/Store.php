<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Store extends Model
{
    protected $fillable = [
        'team_id',
        'description',
        'slug',
        'email',
        'phone',
        'address',
        'logo',
    ];

    public function team(){
        return $this->belongsTo(Team::class);
    }
}
