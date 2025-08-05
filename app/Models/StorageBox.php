<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StorageBox extends Model
{
    use HasFactory;

    protected $primaryKey = 'box_id';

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
    public function shelf()
    {
        return $this->belongsTo(Shelf::class, 'shelf_id');
    }

    /**
     * Quan hệ: Hộp chứa nhiều hồ sơ
     */
    public function storedFiles()
    {
        return $this->hasMany(StoredFile::class, 'box_id');
    }
}
