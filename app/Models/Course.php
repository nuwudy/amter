<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Course extends Model
{
    use HasFactory;

    protected $guarded = []; // Allows mass assignment for all fields

    public function modules(): HasMany
    {
        return $this->hasMany(Module::class)->orderBy('sort_order');
    }

    public function courseSessions(): \Illuminate\Database\Eloquent\Relations\HasManyThrough
    {
        return $this->hasManyThrough(CourseSession::class, Module::class);
    }

    public function units(): \Illuminate\Database\Eloquent\Relations\HasManyThrough
    {
        return $this->hasManyThrough(Unit::class, CourseSession::class, 'module_id', 'course_session_id', 'id', 'id');
    }

    public function enrolledUsers(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(User::class)->withPivot(['starts_at', 'ends_at', 'expires_at', 'payment_status'])->withTimestamps();
    }

    public static function getEnglishCourse(): ?self
    {
        return static::query()
            ->where(function ($query) {
                $query->where('slug', 'like', '%english%')
                    ->orWhere('title', 'like', '%english%');
            })
            ->orderBy('id')
            ->first()
            ?? static::query()->orderBy('id')->first();
    }
}