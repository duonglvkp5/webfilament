<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany; 

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'project_name',
        'work_area_id',
        'department_id',
        'retention_policy_id',
    ];

    /**
     * Quan hệ: Danh mục thuộc một phòng ban
     */
    public function department() : BelongsTo
    {
        return $this->belongsTo(Department::class,'department_id');
    }

    /**
     * Quan hệ: Danh mục thuộc một mảng công việc
     */
    public function workArea(): BelongsTo
    {
        return $this->belongsTo(WorkArea::class,'work_area_id');
    }

    /**
     * Quan hệ: Danh mục áp dụng một chính sách lưu trữ
     */
    public function retentionPolicy(): BelongsTo
    {
        return $this->belongsTo(RetentionPolicy::class,'retention_policy_id');
    }

    /**
     * Quan hệ: Một danh mục có nhiều tài liệu
     */
    public function documents():HasMany
    {
        return $this->hasMany(Document::class);
    }
}