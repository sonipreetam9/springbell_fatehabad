<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdminMandatoryDisclosureContentModel extends Model
{
    use HasFactory;

    protected $table = 'mandatory_disclosure_content';

    protected $fillable = [
        'mandatory_heading_id',
        'title',
        'details',
        'pdf',
        'pdf_link',
    ];

    public function heading()
    {
        return $this->belongsTo(MandatoryDisclosureModel::class, 'mandatory_heading_id');
    }


}
