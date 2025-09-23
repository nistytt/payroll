<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PayrollProcessComp extends Model
{
    protected $table = 'tbl_payroll_process_comp';

    protected $fillable = [
        'process_id', 'comp_id', 'value'
    ];

    public function salary_comp()
    {
        return $this->belongsTo('App\SalaryCompany', 'comp_id', 'comp_id');
    }
}
