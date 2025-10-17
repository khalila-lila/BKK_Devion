<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class JobApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_lengkap',
        'nis',
        'email',
        'no_hp', 
        'jurusan',
        'cv',
        'sertifikat',
        'job_id', 
        'user_id', 
    ];
    public function job()
    {
        return $this->belongsTo(Job::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getCvUrlAttribute()
    {
        return $this->cv ? Storage::url($this->cv) : null;
    }

    public function getSertifikatUrlAttribute()
    {
        return $this->sertifikat ? Storage::url($this->sertifikat) : null;
    }

    public function getStatusLabelAttribute()
    {
        return 'Menunggu Review';
    }
}
