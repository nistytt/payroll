<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SalaryGroup extends Model
{
    use SoftDeletes;

    protected $table = 'tbl_salary_group';
    protected $primaryKey = 'salary_id';

    function bank_master()
    {
        return $this->belongsTo(BankMaster::class, 'bank_id');
    }
}
