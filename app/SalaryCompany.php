<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SalaryCompany extends Model
{
    use SoftDeletes;

    protected $table = 'tbl_salary_comp';
    protected $primaryKey = 'comp_id';
    protected $fillable = [
        'comp_type', 'comp_name', 'comp_position', 'slug'
    ];
}
