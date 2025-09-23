<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class EmployeePaymentStatus extends Model
{
    protected $table = 'employee_payment_status';
    protected $fillable = ['emp_id', 'pay_month', 'pay_year', 'status', 'created_at'];
}
