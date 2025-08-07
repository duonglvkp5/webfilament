<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InforCard extends Model
{
    use HasFactory;

    protected $fillable = [
        'document_id',
        'summary',
        'keywords',
        'created_by',
    ];

    /**
     * Quan hệ: Phiếu tin thuộc về một tài liệu
     */
    public function document():BelongsTo
    {
        return $this->belongsTo(Document::class,'document_id');
    }

    /**
     * Quan hệ: Người tạo phiếu tin
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
