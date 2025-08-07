<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LoanTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'loan_date',
        'return_date',
        'purpose',
        'status',
    ];

    /**
     * Quan hệ: lượt mượn thuộc về một người dùng
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class,'user_id');
    }

    /**
     * Quan hệ: một lượt mượn có thể chứa nhiều mục chi tiết
     */
    public function borrowedItems():HasMany
    {
        return $this->hasMany(BorrowedItem::class);
    }
}
