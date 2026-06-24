<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class OfficeSpace extends Model
{
    use SoftDeletes;
    protected $guarded  = ['id'];

    public function setNameAttribute($value)
    {
        $this->attributes['name'] = $value;
        $this->attributes['slug'] = Str::slug($value);
    }

    public function city()
    {
        return $this->belongsTo(City::class);
    
    }

    public function photos()
    {
        return $this->hasMany(OfficeSpacePhoto::class);
    }

    public function benefits()
    {
        return $this->hasMany(OfficeSpaceBenefit::class);
    }

    public function transactions()
    {
        return $this->hasMany(BookingTransaction::class);
    }
}
