<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class NumberingRule extends Model
{
    use HasFactory;

    protected $fillable = [
        'rule_name',
        'pattern',
        'description',
    ];

    /**
     * Quan hệ: Một quy tắc đánh số có nhiều số hiệu tài liệu
     */
    public function documentNumbers():hasMany
    {
        return $this->hasMany(DocumentNumber::class);
    }
}
