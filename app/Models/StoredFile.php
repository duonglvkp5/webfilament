<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StoredFile extends Model
{
    use HasFactory;

    protected $primaryKey = 'stored_file_id';

    protected $fillable = [
        'document_id',
        'box_id',
        'status',
    ];

    /**
     * Quan hệ: Thuộc về một tài liệu
     */
    public function document()
    {
        return $this->belongsTo(Document::class, 'document_id');
    }

    /**
     * Quan hệ: Thuộc về một hộp lưu trữ
     */
    public function box()
    {
        return $this->belongsTo(StorageBox::class, 'box_id');
    }
}
