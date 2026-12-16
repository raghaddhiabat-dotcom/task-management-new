<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaskCategory extends Model
{
   protected $fillable = [
    'company_id',
    'name',
    'description',
];

public function company()
{
    return $this->belongsTo(Company::class);
}

public function tasks()
{
    return $this->belongsToMany(
        Task::class,
        'task_category_assignments'
    );
}
}
