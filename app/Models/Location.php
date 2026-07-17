<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    protected $table = 'locations';
    protected $primaryKey = 'location_id';
    protected $fillable = ['name','type', 'postal_code', 'shortcode', 'location_type', 'class', 'divsup_id'];

    public function division()
{
    return $this->belongsTo(Divsuprtnd::class, 'divsup_id', 'id');

    }
    
    public function dpmg()
    {
        return $this->belongsTo(Dpmg::class, 'dpmg_id');
    }
}
