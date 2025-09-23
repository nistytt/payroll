<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
// use Spatie\Activitylog\Traits\LogsActivity;

class Office extends Model
{
    use SoftDeletes;
    // LogsActivity


    protected $table = 'tbl_office';
    protected $primaryKey = 'emp_office_id';
    protected $fillable = [
        "emp_office_id",
        "emp_office_name",
        "emp_salary_group",
        "emp_proj_name",
        "emp_office_add",
        "emp_office_number"
    ];

    // protected static $logAttributes = ['emp_office_name', 'emp_salary_group', 'emp_proj_name'];
}
