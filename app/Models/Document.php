<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Document extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'category_id',
        'retention_policy_id',
        'document_number_id',
    ];

    /**
     * Quan hệ: Tài liệu thuộc 1 danh mục
     */
    public function category(): belongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Quan hệ: Tài liệu có thể gắn với 1 chính sách lưu trữ
     */
    public function retentionPolicy(): belongsTo
    {
        return $this->belongsTo(RetentionPolicy::class);
    }

    /**
     * Quan hệ: Tài liệu có thể có số hiệu
     */
    public function documentNumber():belongsTo
    {
        return $this->belongsTo(DocumentNumber::class);
    }

    /**
     * Quan hệ: Tài liệu có nhiều phiếu tin
     */
    public function informationCards():hasMany
    {
        return $this->hasMany(InformationCard::class);
    }

    /**
     * Quan hệ: Tài liệu có nhiều mục lục
     */
    public function tableOfContents():hasMany
    {
        return $this->hasMany(TableOfContent::class);
    }

    /**
     * Quan hệ: Tài liệu có thể được lưu trữ trong nhiều hộp
     */
    public function storedFiles(): hasMany
    {
        return $this->hasMany(StoredFile::class);
    }

    /**
     * Quan hệ: Tài liệu có thể nằm trong nhiều lượt mượn
     */
    public function borrowedItems():hasMany
    {
        return $this->hasMany(BorrowedItem::class);
    }
}