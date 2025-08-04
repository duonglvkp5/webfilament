<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RetentionPolicy extends Model
{
    use HasFactory;

    protected $primaryKey = 'retention_policy_id';

    protected $fillable = [
        'duration',
        'expiration_date',
        'policy_type',
    ];

    /**
     * Quan hệ: Một chính sách bảo quản có thể áp dụng cho nhiều Category
     */
    public function categories()
    {
        return $this->hasMany(Category::class, 'retention_policy_id');
    }

    /**
     * Quan hệ: Một chính sách bảo quản có thể áp dụng cho nhiều Document
     */
    public function documents()
    {
        return $this->hasMany(Document::class, 'retention_policy_id');
    }
}