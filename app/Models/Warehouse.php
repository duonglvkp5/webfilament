<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Warehouse extends Model
{
    use HasFactory;

    protected $primaryKey = 'warehouse_id';

    protected $fillable = [
        'name',
        'location',
        'capacity',
        'type',
    ];

    /**
     * Quan hệ: Một kho có nhiều giá/kệ
     */
    public function shelves()
    {
        return $this->hasMany(Shelf::class, 'warehouse_id');
    }
}