<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Department extends Model
{
    use HasFactory;

    protected $primaryKey = 'department_id';

    protected $fillable = [
        'name',
        'code',
        'location',
    ];

    /**
     * Quan hệ: Một phòng ban có nhiều người dùng
     */
    public function users()
    {
        return $this->hasMany(User::class, 'department_id');
    }

    /**
     * Quan hệ: Một phòng ban có nhiều danh mục (category)
     */
    public function categories()
    {
        return $this->hasMany(Category::class, 'department_id');
    }
}