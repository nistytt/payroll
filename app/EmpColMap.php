<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class EmpColMap extends Model
{
    protected $table = 'tbl_emp_col_map';
    protected $fillable = ['emp_master_name', 'name'];
}
