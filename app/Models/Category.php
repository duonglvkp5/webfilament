<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Category extends Model
{
    use HasFactory;

    protected $primaryKey = 'category_id';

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
    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    /**
     * Quan hệ: Danh mục thuộc một mảng công việc
     */
    public function workArea()
    {
        return $this->belongsTo(WorkArea::class, 'work_area_id');
    }

    /**
     * Quan hệ: Danh mục áp dụng một chính sách lưu trữ
     */
    public function retentionPolicy()
    {
        return $this->belongsTo(RetentionPolicy::class, 'retention_policy_id');
    }

    /**
     * Quan hệ: Một danh mục có nhiều tài liệu
     */
    public function documents()
    {
        return $this->hasMany(Document::class, 'category_id');
    }
}