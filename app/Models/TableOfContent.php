<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TableOfContent extends Model
{
    use HasFactory;

    protected $fillable = [
        'document_id',
        'section_title',
        'page_number',
    ];

    /**
     * Quan hệ: Mỗi mục lục thuộc một tài liệu
     */
    public function document():belongsTo
    {
        return $this->belongsTo(Document::class);
    }
}