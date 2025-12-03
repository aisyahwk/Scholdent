<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
    'user_id',
    'scholarship_id',
    'name',
    'email',
    'password',
    'nik',
    'birth_place',
    'birth_date',
    'age',
    'address',
    'city',
    'province',
    'postal_code',
    'school_origin',
    'phone',
    'document_ijazah',
    'document_kk',
    'status'
    ];
}
