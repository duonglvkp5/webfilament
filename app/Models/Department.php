<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany; 

class Department extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'location',
    ];

    /**
     * Quan hệ: Một phòng ban có nhiều người dùng
     */
    public function users(): hasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * Quan hệ: Một phòng ban có nhiều danh mục (category)
     */
    public function categories(): hasMany
    {
        return $this->hasMany(Category::class);
    }
}