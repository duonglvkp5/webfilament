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
        'file_path', 'file_type', 'file_size'
    ];

    /**
     * Quan hệ: Thuộc về một tài liệu
     */
    public function document():BelongsTo
    {
        return $this->belongsTo(Document::class,'document_id');
    }

    /**
     * Quan hệ: Thuộc về một hộp lưu trữ
     */
    public function box():BelongsTo
    {
        return $this->belongsTo(StorageBox::class,'box_id');
    }
}
