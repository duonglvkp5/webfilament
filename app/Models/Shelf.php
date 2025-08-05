<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Shelf extends Model
{
    use HasFactory;

    protected $primaryKey = 'shelf_id';

    protected $fillable = [
        'warehouse_id',
        'label',
        'position',
        'capacity',
    ];

    /**
     * Quan hệ: Giá/kệ thuộc về một kho
     */
    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class, 'warehouse_id');
    }

    /**
     * Quan hệ: Một kệ có nhiều hộp lưu trữ
     */
    public function storageBoxes()
    {
        return $this->hasMany(StorageBox::class, 'shelf_id');
    }
}
