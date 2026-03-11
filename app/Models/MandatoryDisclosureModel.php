<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MandatoryDisclosureModel extends Model
{
    use HasFactory;

    protected $table = 'mandatory_heading';

    protected $fillable = [
        'id',
        'title',
    ];

    public function contents()
    {
        return $this->hasMany(AdminMandatoryDisclosureContentModel::class, 'mandatory_heading_id');
    }

}
