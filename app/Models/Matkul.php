<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Matkul extends Model
{
    use HasFactory;

    protected $table = 'matkuls';
    
    // guarded kebalikan dari fillable
    // guarded dengan array kosong berarti semua kita bisa mengisi seluruh kolom pada model
    protected $guarded = [];
}
