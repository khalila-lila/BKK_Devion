<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'role',
        'nis',
        'name',
        'major_id',
        'year_entry', 
        'year_released',
        'email',
        'email_verified_at',
        'company_name',
        'company_logo',
        'business_field',
        'address',
        'location',
        'telephone',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // Relasi: user punya satu major (untuk student)
    public function major()
    {
        return $this->belongsTo(Major::class, 'major_id');
    }

    // Relasi: company punya banyak jobs
    public function jobs()
    {
        return $this->hasMany(Job::class, 'user_id');
    }

    // Cek apakah user adalah student
    public function isStudent()
    {
        return $this->role === 'student';
    }

    // Cek apakah user adalah company
    public function isCompany()
    {
        return $this->role === 'company';
    }
}