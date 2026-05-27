<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Unit extends Model
{
    protected $fillable = ['unit_name', 'parent_id', 'level'];

    // Quan hệ đệ quy: Đơn vị cấp trên
    public function parent()
    {
        return $this->belongsTo(Unit::class, 'parent_id');
    }

    // Quan hệ đệ quy: Các đơn vị cấp dưới
    public function children()
    {
        return $this->hasMany(Unit::class, 'parent_id');
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function childrenRecursive()
    {
        return $this->children()->with('childrenRecursive');
    }

    // Hàm lấy tất cả ID của đơn vị hiện tại và tất cả các đơn vị con (để tính điểm/tiến độ)
    public function getAllChildIds()
    {
        $ids = [$this->id];
        foreach ($this->childrenRecursive as $child) {
            $ids = array_merge($ids, $child->getAllChildIds());
        }
        return $ids;
    }

    // Scope tìm kiếm theo cấp độ
    public function scopeOfLevel($query, $level)
    {
        return $query->where('level', $level);
    }
}
