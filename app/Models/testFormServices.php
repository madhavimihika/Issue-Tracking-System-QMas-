<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class testFormServices extends Model
{
    /** @use HasFactory<\Database\Factories\TestFormServicesFactory> */
    use HasFactory;

    protected $fillable=[
           'sevice_name',
           'service_description',
           'service_type'
    ];
}
