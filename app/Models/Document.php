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
        'main_file_path', 'main_file_type',
        'category_id',
        'retention_policy_id',
        'document_number_id',
    ];

    public function files():HasMany
    {
        return $this->hasMany(DocumentFile::class);
    }

    /**
     * Quan hệ: Tài liệu thuộc 1 danh mục
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class,'category_id');
    }

    /**
     * Quan hệ: Tài liệu có thể gắn với 1 chính sách lưu trữ
     */
    public function retentionPolicy(): BelongsTo
    {
        return $this->belongsTo(RetentionPolicy::class,'retention_policy_id');
    }

    /**
     * Quan hệ: Tài liệu có thể có số hiệu
     */
    public function documentNumber():BelongsTo
    {
        return $this->belongsTo(DocumentNumber::class,'document_number_id');
    }

    /**
     * Quan hệ: Tài liệu có nhiều phiếu tin
     */
    public function informationCards():HasMany
    {
        return $this->hasMany(InformationCard::class);
    }

    /**
     * Quan hệ: Tài liệu có nhiều mục lục
     */
    public function tableOfContents():HasMany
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