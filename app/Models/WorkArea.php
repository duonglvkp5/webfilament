<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WorkArea extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
    ];

    /**
     * Quan hệ: Một WorkArea có nhiều Categories
     */
    public function categories():hasMany
    {
        return $this->hasMany(Category::class);
    }
}