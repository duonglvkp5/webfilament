<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StorageBox extends Model
{
    use HasFactory;

    protected $fillable = [
        'shelf_id',
        'box_code',
        'box_type',
        'document_count',
        'page_count',
    ];

    /**
     * Quan hệ: Hộp thuộc một kệ
     */
    public function shelf():BelongsTo
    {
        return $this->belongsTo(Shelf::class,'shelf_id');
    }

    /**
     * Quan hệ: Hộp chứa nhiều hồ sơ
     */
    public function storedFiles():HasMany
    {
        return $this->hasMany(StoredFile::class);
    }
}
