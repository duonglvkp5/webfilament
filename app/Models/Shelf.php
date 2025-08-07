<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Shelf extends Model
{
    use HasFactory;

    protected $fillable = [
        'warehouse_id',
        'label',
        'position',
        'capacity',
    ];

    /**
     * Quan hệ: Giá/kệ thuộc về một kho
     */
    public function warehouse():BelongsTo
    {
        return $this->belongsTo(Warehouse::class,'warehouse_id');
    }

    /**
     * Quan hệ: Một kệ có nhiều hộp lưu trữ
     */
    public function storageBoxes():HasMany
    {
        return $this->hasMany(StorageBox::class);
    }
}
