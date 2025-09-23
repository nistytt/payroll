<?php

namespace App\Http\Controllers;

use App\Helpers\PermissionHelper;
use App\PayrollProcess;
use App\PayrollUpload;
use App\EmployeeMaster;
use App\SalaryGroup;
use Illuminate\Http\Request;

class ShowDetailsController extends Controller
{
    public function showEmployees($month,$year,$salary_group,$type)
    {
        PermissionHelper::check(["dashboard-management"]);
        $data = [];
        if ($month != null && $year != null && $salary_group != null && $type != null) {
            $data = $this->manageDetails($month,$year,$salary_group,$type,'Employee');
        }
        //dd($month,$year,$salary_group,$type);
        $header_title = "Employee Details";
        return view('dashboard.employee_show', compact('header_title', 'data'));
    }
    public function showReconcilation($month,$year,$salary_group,$type)
    {
        PermissionHelper::check(["dashboard-management"]);
        $data = [];
        if ($month != null && $year != null && $salary_group != null && $type != null) {
            $data = $this->manageDetails($month,$year,$salary_group,$type,'Reconcilation');
        }
        //dd($month,$year,$salary_group,$type);
        $header_title = "Bank Reconcilation Details";
        return view('dashboard.employee_show', compact('header_title', 'data'));
    }
    private function manageDetails($month,$year,$salary_group,$type,$mode)
    {
        $sal_id =SalaryGroup::where('group_name',$salary_group)->first()->salary_id ;
        $data = PayrollProcess::with('employee_master','payroll_upload')->where('emp_payyear', $year)
                                        ->where('emp_paymonth', $month)
                                        ->where('salary_group_id',  $sal_id);
        if($mode == 'Employee') {
            if($type=='Employee_Paid') {
                $data = $data->where('status', 'paid');
            }
            if($type=='Zero_pay') {
                $data = $data->where('status', 'zero');
            }
            if($type=='Employee_Pending') {
                $data = $data->whereIn('status', ['hold','not_remmited']);
            }
            if($type=='On_Hold') {
                $data = $data->where('status', 'hold');
            }
            if($type=='Not_Remmited') {
                $data = $data->where('status', 'not_remmited');
            }
            if($type=='Yet_to_reconcile_Count') {
                $data = $data->whereIn('payroll_status', ['Bounce','Remittance Pending']);
            }
        } else if($mode == 'Reconcilation') {
            if($type=='Total_Uploaded_To_Bank') {
                $data = $data->whereNotIn('status',['hold','zero']);
            }
            if($type=='Remitted') {
                $data = $data->where('status','paid');
            }
            if($type=='Bounced') {
                $data = $data->where('payroll_status', 'Bounce');
            }
            if($type=='Funds_setteled_by_RBI') {
                $data = $data->where('UTR_status', 'Fund settled by RBI with beneficiary Bank');
            }
            if($type=='Yet_to_reconcile_Count') {
                $data = $data->whereIn('payroll_status', ['Bounce','Remittance Pending']);
            }
        }
        return $data->get();
    }
}
