<?php
// app/Models/Service.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $table = 'services';

    protected $fillable = [
        'service_code',
        'service_name',
        'category',
        'icon_class',
        'description',
        'sub_services',
        'is_active',
        'priority',
        'provider',
        'contact_number',
        'website_url',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'priority' => 'integer',
        'sub_services' => 'array',
    ];

    // Relationships
    public function categories()
    {
        return $this->hasMany(Category::class, 'service_id');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('priority', 'asc')->orderBy('service_name', 'asc');
    }

    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }
}