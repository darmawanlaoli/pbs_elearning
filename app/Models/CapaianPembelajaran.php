<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CapaianPembelajaran extends Model
{
    protected $table = 'capaian_pembelajaran';

    protected $fillable = [
        'id_teacher',
        'academic_year',
        'term',
        'subject',
        'class',
        'cp',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

}
