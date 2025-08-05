<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Document extends Model
{
    use HasFactory;

    protected $primaryKey = 'document_id';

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
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    /**
     * Quan hệ: Tài liệu có thể gắn với 1 chính sách lưu trữ
     */
    public function retentionPolicy()
    {
        return $this->belongsTo(RetentionPolicy::class, 'retention_policy_id');
    }

    /**
     * Quan hệ: Tài liệu có thể có số hiệu
     */
    public function documentNumber()
    {
        return $this->belongsTo(DocumentNumber::class, 'document_number_id');
    }

    /**
     * Quan hệ: Tài liệu có nhiều phiếu tin
     */
    public function informationCards()
    {
        return $this->hasMany(InformationCard::class, 'document_id');
    }

    /**
     * Quan hệ: Tài liệu có nhiều mục lục
     */
    public function tableOfContents()
    {
        return $this->hasMany(TableOfContent::class, 'document_id');
    }

    /**
     * Quan hệ: Tài liệu có thể được lưu trữ trong nhiều hộp
     */
    public function storedFiles()
    {
        return $this->hasMany(StoredFile::class, 'document_id');
    }

    /**
     * Quan hệ: Tài liệu có thể nằm trong nhiều lượt mượn
     */
    public function borrowedItems()
    {
        return $this->hasMany(BorrowedItem::class, 'document_id');
    }
}