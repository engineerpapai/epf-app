<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'employer_id',
        'uan',
        'first_name',
        'last_name',
        'gross_salary',
        'epf_amt',
        'eps_amt',
        'edli_amt',
        'ee_amt',
        'er_amt',
        'ncr_days',
        'refunds',
        'calculate_eps_amt',
    ];

    public function employer()
    {
        return $this->belongsTo(Employer::class, 'employer_id');
    }
}
