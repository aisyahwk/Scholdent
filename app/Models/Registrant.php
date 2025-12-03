<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Registrant extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'scholarship_id',
        'name',
        'email',
        'address',
        'nik',
        'age',
        'city',
        'province',
        'postal_code',
        'school_origin',
        'phone',
        'document_ijazah',
        'document_kk',
        'status',
    ];

    // Relasi ke user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke scholarship
    public function scholarship()
    {
        return $this->belongsTo(Scholarship::class);
    }
}
