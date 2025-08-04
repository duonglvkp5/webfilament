<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class WorkArea extends Model
{
    use HasFactory;

    protected $primaryKey = 'work_area_id';

    protected $fillable = [
        'name',
        'code',
    ];

    /**
     * Quan hệ: Một WorkArea có nhiều Categories
     */
    public function categories()
    {
        return $this->hasMany(Category::class, 'work_area_id');
    }
}