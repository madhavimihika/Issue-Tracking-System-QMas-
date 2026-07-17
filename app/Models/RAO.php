<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RAO extends Model
{
    protected $fillable = ['name', 'region', 'email', 'phone'];
    
    public function dpmg()
    {
        return $this->belongsTo(Dpmg::class);
    }
}