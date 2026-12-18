<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Task extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'department_id',
        'user_id',
        'created_by',
        'assigned_to',
        'title',
        'description',
        'status',
        'priority',
        'due_date',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'due_date' => 'date',
            'completed_at' => 'datetime',
        ];
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function comments()
    {
        return $this->hasMany(TaskComment::class);
    }

    public function activities()
    {
        return $this->hasMany(TaskActivity::class);
    }

    // Previous project relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function attachments()
    {
        return $this->hasMany(TaskAttachment::class);
    }

    public function categories()
    {
        return $this->belongsToMany(
            TaskCategory::class,
            'task_category_assignments'
        );
    }

    /**
     * Show only tasks visible to the given user.
     */
    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        // Inactive users cannot view tasks.
        if (! $user->is_active) {
            return $query->whereRaw('1 = 0');
        }

        // Admin can view all tasks.
        if ($user->isAdmin()) {
            return $query;
        }

        // Manager can view tasks in their department.
        if ($user->isManager()) {
            return $query->where(
                'department_id',
                $user->department_id
            );
        }

        // Employee can view assigned or self-created tasks.
        if ($user->isEmployee()) {
            return $query->where(function (Builder $q) use ($user) {
                $q->where('assigned_to', $user->id)
                  ->orWhere('created_by', $user->id);
            });
        }

        // Unknown roles cannot view any tasks.
        return $query->whereRaw('1 = 0');
    }
}
