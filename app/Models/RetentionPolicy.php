<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RetentionPolicy extends Model
{
    use HasFactory;

    protected $fillable = [
        'duration',
        'expiration_date',
        'policy_type',
    ];

    /**
     * Quan hệ: Một chính sách bảo quản có thể áp dụng cho nhiều Category
     */
    public function categories():HasMany
    {
        return $this->hasMany(Category::class);
    }

    /**
     * Quan hệ: Một chính sách bảo quản có thể áp dụng cho nhiều Document
     */
    public function documents():HasMany
    {
        return $this->hasMany(Document::class);
    }
}