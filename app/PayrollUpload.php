<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PayrollUpload extends Model
{
    protected $table = 'tbl_payroll_upload';

    protected $fillable = [
        'pay_upload_id', 'emp_paymonth', 'emp_payyear', 'uploaded_by', 'uploded_date', 'project',
        'salary_group', 'salary_group_id', 'error_file', 'uploaded_file', 'status', 'total_amount_uploaded', 'total_amount_to_be_paid',
        'total_amount_uploaded_to_bank', 'data_json', 'count_start', 'count_end', 'action', 'bank_status', 'recon_sbi_file',
        'recon_non_sbi_file', 'approved_by'
    ];

    /**
     * uploaded_by
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
    /**
     * approved_by
     */
    public function approved()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * project
     */
    // public function project()
    // {
    //     return $this->belongsTo('App\SalaryCompany', 'emp_sal_comp_id', 'comp_id');
    // }

    /**
     * salary group
     */
    public function salary_group_data()
    {
        return $this->belongsTo(SalaryGroup::class, 'salary_group', 'group_name');
    }
}
