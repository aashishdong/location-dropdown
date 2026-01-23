<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Form extends Model
{
    protected $fillable = ['province_id',
    'district_id',
    'municipality_id',
    ];
    public function province()
    {
        return $this->belongsTo(Province::class);
    }
    public function district()
    {
        return $this->belongsTo(District::class);
    }
    public function municipality()
    {
        return $this->belongsTo(Municipality::class);
    }
}
