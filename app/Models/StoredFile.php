<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StoredFile extends Model
{
    use HasFactory;

    protected $fillable = [
        'document_id',
        'box_id',
        'status',
    ];

    /**
     * Quan hệ: Thuộc về một tài liệu
     */
    public function document():belongsTo
    {
        return $this->belongsTo(Document::class);
    }

    /**
     * Quan hệ: Thuộc về một hộp lưu trữ
     */
    public function box():belongsTo
    {
        return $this->belongsTo(StorageBox::class);
    }
}
