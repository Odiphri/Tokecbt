<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
        'class_id',
        'profile_picture',
        'status',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Relationships
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function class()
    {
        return $this->belongsTo(ClassRoom::class, 'class_id');
    }

    public function subjects()
    {
        return $this->belongsToMany(Subject::class, 'student_subjects');
    }

    public function taughtSubjects()
    {
        return $this->belongsToMany(Subject::class, 'teacher_subjects', 'teacher_id');
    }

    public function attempts()
    {
        return $this->hasMany(Attempt::class, 'student_id');
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class, 'student_id');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class, 'student_id');
    }

    public function overrides()
    {
        return $this->hasMany(Override::class, 'student_id');
    }

    public function changeRequests()
    {
        return $this->hasMany(ChangeRequest::class, 'student_id');
    }

    // Helper methods
    public function hasPermission($permissionSlug)
    {
        if (!$this->role) {
            return false;
        }

        return $this->role->permissions()->where('slug', $permissionSlug)->exists();
    }

    public function hasAnyPermission($permissionSlugs)
    {
        if (!$this->role) {
            return false;
        }

        return $this->role->permissions()->whereIn('slug', $permissionSlugs)->exists();
    }

    public function hasAllPermissions($permissionSlugs)
    {
        if (!$this->role) {
            return false;
        }

        return count($permissionSlugs) == $this->role->permissions()->whereIn('slug', $permissionSlugs)->count();
    }
}
