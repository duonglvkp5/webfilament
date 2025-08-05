<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BorrowedItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'loan_id',
        'document_id',
        'condition_before',
        'condition_after',
    ];

    /**
     * Quan hệ: Mỗi mục thuộc một lượt mượn
     */
    public function loanTransaction() : belongsTo
    {
        return $this->belongsTo(LoanTransaction::class);
    }

    /**
     * Quan hệ: Mỗi mục liên quan đến một tài liệu
     */
    public function document() : belongsTo
    {
        return $this->belongsTo(Document::class);
    }
}

