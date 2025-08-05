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
    public function department() : belongsTo
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * Quan hệ: Danh mục thuộc một mảng công việc
     */
    public function workArea(): belongsTo
    {
        return $this->belongsTo(WorkArea::class);
    }

    /**
     * Quan hệ: Danh mục áp dụng một chính sách lưu trữ
     */
    public function retentionPolicy(): belongsTo
    {
        return $this->belongsTo(RetentionPolicy::class);
    }

    /**
     * Quan hệ: Một danh mục có nhiều tài liệu
     */
    public function documents():hasMany
    {
        return $this->hasMany(Document::class);
    }
}