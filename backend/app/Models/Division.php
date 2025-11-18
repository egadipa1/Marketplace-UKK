<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Division extends Model
{
    //

    protected $fillable = [
        'team_id',
        'description',
    ];
    public function team(){
        return $this->belongsTo(Team::class);
    }
}
