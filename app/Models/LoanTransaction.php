<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LoanTransaction extends Model
{
    use HasFactory;

    protected $primaryKey = 'loan_id';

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
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Quan hệ: một lượt mượn có thể chứa nhiều mục chi tiết
     */
    public function borrowedItems()
    {
        return $this->hasMany(BorrowedItem::class, 'loan_id');
    }
}
