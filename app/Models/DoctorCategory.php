<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DoctorCategory extends Model
{
    protected $table = 'doctor_categories';

    protected $primaryKey = 'id';

    public $timestamps = false;

    protected $fillable = [
        'category_name',
        'description',
        'is_active',
    ];
}