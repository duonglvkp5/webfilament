<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DocumentNumber extends Model
{
    use HasFactory;

    protected $primaryKey = 'document_number_id';

    protected $fillable = [
        'number_code',
        'rule_id',
        'generated_at',
    ];

    /**
     * Quan hệ: Mỗi số hiệu thuộc một quy tắc đánh số
     */
    public function numberingRule()
    {
        return $this->belongsTo(NumberingRule::class, 'rule_id');
    }

    /**
     * Quan hệ: Một số hiệu có thể gắn với một tài liệu
     */
    public function document()
    {
        return $this->hasOne(Document::class, 'document_number_id');
    }
}