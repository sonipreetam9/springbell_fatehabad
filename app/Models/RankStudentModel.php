<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RankStudentModel extends Model
{
    use HasFactory;
    protected $table = 'rank_student';

    protected $fillable = [
        'type',
        'title',
        'percentage',
        'class',
        'image',
        'description'
    ];
}
