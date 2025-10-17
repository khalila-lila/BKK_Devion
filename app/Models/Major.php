<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Major extends Model
{
    use HasFactory;

    // Kolom yang boleh diisi (mass assignment)
    protected $fillable = ['name'];

    // Relasi: 1 major punya banyak students
    public function students()
    {
        return $this->hasMany(User::class, 'major_id')->where('role', 'student');
    }

    // Relasi: 1 major punya banyak jobs
    public function jobs()
    {
        return $this->hasMany(Job::class, 'major_id');
    }
}