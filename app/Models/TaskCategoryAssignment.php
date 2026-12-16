<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaskCategoryAssignment extends Model
{
   protected $fillable = [
    'task_id',
    'task_category_id',
];

public function task()
{
    return $this->belongsTo(Task::class);
}

public function taskCategory()
{
    return $this->belongsTo(TaskCategory::class);
}
}
