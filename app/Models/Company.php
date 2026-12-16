<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
   protected $fillable = [
    'name',
    'email',
    'phone',
    'address',
];

public function departments()
{
    return $this->hasMany(Department::class);
}

public function taskCategories()
{
    return $this->hasMany(TaskCategory::class);
}
}
