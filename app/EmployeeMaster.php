<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EmployeeMaster extends Model
{
    use SoftDeletes;

    protected $table = 'tbl_employee_master';
    protected $primaryKey = 'emp_id';

    public function empMasterCheckLists()
    {
        return $this->hasMany('App\EmployeeMasterChecklist', 'emp_id', 'emp_id');
    }

    public function payrollProcesses()
    {
        return $this->hasMany('App\PayrollProcess', 'emp_id', 'emp_id');
    }

    public function paymentFixations()
    {
        return $this->hasMany('App\PaymentFixation', 'emp_id', 'emp_id');
    }

    public function office()
    {
        return $this->belongsTo('App\Office', 'office_id', 'emp_office_id');
    }

    public function designation()
    {
        return $this->belongsTo('App\DesignationMaster', 'desig_id', 'desig_id');
    }

    public function salary_group()
    {
        return $this->belongsTo(SalaryGroup::class, 'salary_group_id');
    }
}
