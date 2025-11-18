<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    //
    protected $fillable = [
        'name',
        'type',
    ];

    public function divisions(){
        return $this->hasOne(division::class);
    }

    public function stores(){
        return $this->hasOne(store::class);
    }

    public function detail(){
        return $this->type === 'store'
            ? $this->stores()
            : $this->divisions();
    }
}
