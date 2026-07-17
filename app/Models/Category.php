<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $table = 'categories';

    protected $fillable = [
        'service_id',
        'category_name',
        'slug',
        'sla_hours',
        'require_refund',
        'created_at',
        'updated_at',
    ];

    // Relationships
    public function service()
    {
        return $this->belongsTo(Service::class, 'service_id');
    }

    // Scope to get categories by service
    public function scopeByService($query, $serviceId)
    {
        return $query->where('service_id', $serviceId);
    }
}