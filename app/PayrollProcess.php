<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PayrollProcess extends Model
{
    //for given db
    protected $table = 'tbl_payroll_process';
    protected $appends = ['salary_group_name'];

    protected $fillable = [
        'salary_group_id', 'emp_id', 'emp_paymonth', 'emp_payyear', 'emp_sal_comp_id',
        'emp_sal_value', 'emp_no_days_present', 'salary_process_date', 'status', 'project_id',
        'Payroll_upload_id', 'Payroll_upload_emp_count_range', 'Payroll_upload_status', 'emp_name',
        'emp_net_pay', 'Company_bank_account_number', 'Company_bank_IFSC_code', 'employee_bank_number',
        'employee_bank_IFSC_code', 'Upload_Sys_date', 'Net_amount', 'employee_upload_serial_number',
        'emp_corp_refnumber', 'employee_salary_group_id', 'Is_SBI', 'Is_Non_sbi', 'Remarks', 'epay_order_number',
        'isepay_emp_serialnumber_match', 'isnetpay_amount_match', 'is_account_number_match',
        'bank_trans_status', 'bank_trans_date', 'bank_trans_time', 'UTR_status',
        'UTR_status_description', 'UTR_number', 'UTR_posted_date', 'authoriser_id', 'Maker_id',
        'payroll_status', 'bank_debit_amount', 'bank_creadit_amount', 'emp_billed_qty'
    ];

    function getSalaryGroupNameAttribute()
    {
        return SalaryGroup::where('salary_id', $this->attributes['salary_group_id'])->first()->group_name;
    }

    public function employee_master()
    {
        return $this->belongsTo(EmployeeMaster::class, 'emp_id', 'emp_id');
    }
    

    public function employee_master2()
    {
        return $this->belongsTo(EmployeeMaster::class, 'emp_id', 'emp_id')->withTrashed();
    }

    public function salary_group()
    {
        return $this->belongsTo(SalaryGroup::class, 'salary_group_id', 'salary_id');
    }

    public function process_comp()
    {
        return $this->hasMany(PayrollProcessComp::class, 'process_id', 'id');
    }

    public function payroll_upload()
    {
        return $this->hasOne(PayrollUpload::class, 'pay_upload_id', 'Payroll_upload_id');
    }
}
