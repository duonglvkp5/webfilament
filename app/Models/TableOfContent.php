<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TableOfContent extends Model
{
    use HasFactory;

    protected $primaryKey = 'toc_id';

    protected $fillable = [
        'document_id',
        'section_title',
        'page_number',
    ];

    /**
     * Quan hệ: Mỗi mục lục thuộc một tài liệu
     */
    public function document()
    {
        return $this->belongsTo(Document::class, 'document_id');
    }
}