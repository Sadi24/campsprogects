<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Beneficiary;

class Project extends Model
{
    use HasFactory;
    protected $fillable = [
        'PROJECT_NAME',
        'PROJECT_STATUS',
        'STARTIND_DATE',
        'ENDING_DATE',
        'PROJECT_DESC',
        'TOTAL_QUANTITY',
        'CREATED_BY',
        'UPDATED_BY',
        'IS_HIDDEN',

    ];
    public function beneficiaries()
    {
        return $this->belongsToMany(Beneficiary::class, 'project_beneficiaries')
            ->withPivot('camp_id') // أي أعمدة إضافية في pivot
            ->withTimestamps();
    }
    public function camps()
    {
        return $this->belongsToMany(Camp::class)
            ->withPivot('quantity');
            // ->withTimestamps();
    }
}
