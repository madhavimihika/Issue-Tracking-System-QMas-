<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dpmg extends Model
{
    protected $table = 'dpmgs';
    protected $fillable = ['name'];

    public function divsuprtnds()
    {
        return $this->hasMany(Divsuprtnd::class, 'dpmg_id');
    }
}
