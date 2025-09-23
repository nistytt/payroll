<?php

namespace App\Http\Controllers;

use App\Helpers\PermissionHelper;
use App\PayrollProcess;
use App\PayrollUpload;
use App\SalaryGroup;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * management View
     */
    public function managementView(Request $request)
    {
        PermissionHelper::check(["dashboard-management"]);
        if (isset($request->financial_year) && $request->financial_year != null) {
            $data = $this->managementReport($request);
        }
        $data['header_title'] = "Management Dashboard";
        return view('dashboard.management', $data);
    }

    /**
     * employee View
     */
    public function employeeView(Request $request)
    {
        PermissionHelper::check(["dashboard-employee"]);
        if (isset($request->financial_year) && $request->financial_year != null) {
            $data = $this->managementReport($request);
        }
        $data['header_title'] = "Bank Reconcilation Dashboard";
        return view('dashboard.employee', $data);
    }

    /**
     * revised Upload
     */
    public function revisedUpload(Request $request)
    {
        PermissionHelper::check(["dashboard-upload"]);
        if (isset($request->financial_year) && $request->financial_year != null) {
            $data = $this->uploadReport($request);
        }
        $data['header_title'] = "Upload Dashboard";
        return view('dashboard.revisedupload', $data);
    }

    /**
     * Upload report
     */
    private function uploadReport(Request $request)
    {
        $year = explode('-', $request->financial_year);
        $start_year = $year[0];
        $end_year = $year[1];
        $salary_group = '';
        $month_year = [];
        if (isset($request->salary_group_id) && $request->salary_group_id != null) {
            $salary_group = SalaryGroup::findOrFail($request->salary_group_id)->toArray();
            $salary_group = $salary_group['group_name'];
        }
        $start_months = ['April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
        $end_months = ['January', 'February', 'March'];

        foreach($start_months as $curr_month) {
            array_push($month_year , ['Month'=>$curr_month,'Year'=>$start_year,'FullYear'=>$request->financial_year]);
        }
        foreach($end_months as $curr_month) {
            array_push($month_year , ['Month'=>$curr_month,'Year'=>$end_year,'FullYear'=>$request->financial_year]);
        }

        $payroll_start = PayrollUpload::where('emp_payyear', $start_year)
            ->whereIn('emp_paymonth', $start_months);
        if ($salary_group!='') {
            $payroll_start = $payroll_start->where('salary_group', $salary_group);
        }
        $payroll_start = $payroll_start->get()->toArray();

        $payroll_end = PayrollUpload::where('emp_payyear', $end_year)
            ->whereIn('emp_paymonth', $end_months);
        if ($salary_group!='') {
            $payroll_end = $payroll_end->where('salary_group', $salary_group);
        }
        $payroll_end = $payroll_end->get()->toArray();
        
        /**
         * get data by pay month
         */
        
        $total_data = collect(array_merge($payroll_start, $payroll_end))->groupBy('salary_group')->toArray();
        
        foreach ($total_data as $key => $value) {
            $total_data[$key] = collect($value)->groupBy('emp_paymonth')->toArray();
        }

        // dd(
        //     $request->all(),
        //     $total_data['azamgarh_permanent'],
        //     // $payroll_start,
        //     // $payroll_end
        // );

        $data['total_data'] = $total_data;
        $data['month_year'] = $month_year;
        $data['month_list'] = array_merge($start_months, $end_months);
        return $data;
    }
    /**
     * management report
     */
    private function managementReport(Request $request)
    {
        $year = explode('-', $request->financial_year);
        $start_year = $year[0];
        $end_year = $year[1];
        $month_year = [];
      

        $start_months = ['April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
        $end_months = ['January', 'February', 'March'];

        $payroll_start = PayrollProcess::where('emp_payyear', $start_year)
            ->whereIn('emp_paymonth', $start_months);
      
          if (isset($request->salary_group_id) && $request->salary_group_id != null) {
         
            $payroll_start = $payroll_start->where('salary_group_id', $request->salary_group_id);
        }
        $payroll_start = $payroll_start->get()->toArray();
        foreach($start_months as $curr_month) {
            array_push($month_year , ['Month'=>$curr_month,'Year'=>$start_year,'FullYear'=>$request->financial_year]);
        }
        foreach($end_months as $curr_month) {
            array_push($month_year , ['Month'=>$curr_month,'Year'=>$end_year,'FullYear'=>$request->financial_year]);
        }

        $payroll_end = PayrollProcess::where('emp_payyear', $end_year)
            ->whereIn('emp_paymonth', $end_months);
        if (isset($request->salary_group_id) && $request->salary_group_id != null) {
            $payroll_end = $payroll_end->where('salary_group_id', $request->salary_group_id);
        }
        $payroll_end = $payroll_end->get()->toArray();

        /**
         * get data by pay month
         */
        $total_data = collect(array_merge($payroll_start, $payroll_end))->groupBy('salary_group_name')->toArray();

        foreach ($total_data as $key => $value) {
            $total_data[$key] = collect($value)->groupBy('emp_paymonth')->toArray();
        }

        // dd(
        //     $request->all(),
        //     $total_data['azamgarh_permanent'],
        //     // $payroll_start,
        //     // $payroll_end
        // );

        $data['total_data'] = $total_data;
        $data['month_year'] = $month_year;
        $data['month_list'] = array_merge($start_months, $end_months);
        return $data;
        // dd($data);
    }
}
