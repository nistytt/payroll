<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PayrollStatusLogic extends Model
{
    protected $table = 'tbl_payroll_status_logic';
    protected $fillable = ['transaction_status', 'status_description', 'utr_status', 'result'];
}
