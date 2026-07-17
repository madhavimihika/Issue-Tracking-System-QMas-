<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PMG extends Model
{
    protected $fillable = ['name', 'title', 'email', 'phone'];

    public function isPMG()
{
    return $this->role === 'pmg';
}
}