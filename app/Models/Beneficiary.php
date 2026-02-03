<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Project;
use App\Models\Camp;

class Beneficiary extends Model
{
    use HasFactory;
    protected $fillable = [
        'HEAD_OF_FAMILY_NAME',
        'ID_NUM',
        'DATE_OF_BIRTH',
        'PHONE_NUMBER',
        'NUMBER_OF_MEMBERS',
        'EMAIL',
        'GENDER',
        'ADDRESS',
        'MARITAL_STATUS',
        'BENFICIARY_STATUS',
        'WIFE_NAME',
        'WIFE_ID_NUM',
        'NOTES',
        'camp_id',
        'CREATED_BY',
        'UPDATED_BY',
        'IS_HIDDEN',

    ];
    public function camp()
    {
        return $this->belongsTo(Camp::class);
    }

    public function projects()
    {
        return $this->belongsToMany(Project::class, 'project_beneficiaries')
            ->withPivot('camp_id')
            ->withTimestamps();
    }
}
