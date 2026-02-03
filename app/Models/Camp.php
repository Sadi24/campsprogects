<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Beneficiary;

class Camp extends Model
{
    use HasFactory;
    protected $fillable = [
        'CAMP_NAME',
        'CAMP_REPRESENTATOR',
        'CAMP_REPRESENTATOR_PHONE',
        'SECOND_CAMP_REPRESENTATOR_PHONE',
        'CAMP_ADRESS',
        'CAMP_LOCATION',
        'NOTES',

    ];

    public function beneficiaries()
    {
        return $this->hasMany(Beneficiary::class);
    }
     public function projects()
    {
         return $this->belongsToMany(Project::class)
                ->withPivot('quantity')
                ->withTimestamps();
    }
}
