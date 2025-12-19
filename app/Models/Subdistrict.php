<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subdistrict extends Model
{
    protected $table = 'subdistricts';

    protected $fillable = ['district_id', 'name'];

    public $timestamps = false;

    public function district()
    {
        return $this->belongsTo(District::class);
    }
}
