<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Warehouse extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'location',
        'capacity',
        'type',
    ];

    /**
     * Quan hệ: Một kho có nhiều giá/kệ
     */
    public function shelves():hasMany
    {
        return $this->hasMany(Shelf::class);
    }
}