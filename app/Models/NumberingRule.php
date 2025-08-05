<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class NumberingRule extends Model
{
    use HasFactory;

    protected $primaryKey = 'rule_id';

    protected $fillable = [
        'rule_name',
        'pattern',
        'description',
    ];

    /**
     * Quan hệ: Một quy tắc đánh số có nhiều số hiệu tài liệu
     */
    public function documentNumbers()
    {
        return $this->hasMany(DocumentNumber::class, 'rule_id');
    }
}
