<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Divsuprtnd extends Model
{
    protected $table = 'divsuprtnds';
    protected $fillable = ['name', 'dpmg_id', 'regact_id'];

    public function dpmg()
    {
        return $this->belongsTo(Dpmg::class, 'dpmg_id');
    }

    public function locations()
    {
        return $this->hasMany(Location::class, 'divsup_id');
    }
}
