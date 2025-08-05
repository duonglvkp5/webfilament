<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BorrowedItem extends Model
{
    use HasFactory;

    protected $primaryKey = 'loan_item_id';

    protected $fillable = [
        'loan_id',
        'document_id',
        'condition_before',
        'condition_after',
    ];

    /**
     * Quan hệ: Mỗi mục thuộc một lượt mượn
     */
    public function loanTransaction()
    {
        return $this->belongsTo(LoanTransaction::class, 'loan_id');
    }

    /**
     * Quan hệ: Mỗi mục liên quan đến một tài liệu
     */
    public function document()
    {
        return $this->belongsTo(Document::class, 'document_id');
    }
}

