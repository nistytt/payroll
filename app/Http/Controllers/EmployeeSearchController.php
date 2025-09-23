<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\EmployeeMaster;
use App\Helpers\PermissionHelper;
use App\Office;
use App\PayrollProcess;
use App\SalaryCompany;
use DB;
use Illuminate\Database\Query\Builder;
use App\DesignationMaster;
use App\Helpers\Helper;
use App\SalaryGroup;
use Illuminate\Support\Facades\Validator;


class EmployeeSearchController extends Controller
{
    private $data;

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        PermissionHelper::check(["employee-search"]);
        $header_title = 'Employee Search';
        $project_lists = Office::select('emp_proj_name')->groupBy('emp_proj_name')->get();
        if ((isset($request->emp_name) || isset($request->emp_unique_id) || isset($request->salary_group) || isset($request->office_name) || isset($request->designation) || isset($request->emp_bank_acc_number))) {
            $data = $this->populateEmployee($request);
            //dd($data->toArray());
        } else {
            $data = [];
        }
        
        return view('employee_search.employee_search', compact('header_title', 'project_lists', 'data'));
    }

    /**
     * pagination for Employee master.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function populateEmployee(Request $request)
    {     
        $posts = EmployeeMaster::withTrashed()->with('office','designation','salary_group');
        if($request->salary_group) {
            $posts = $posts->where('salary_group_id', $request->salary_group);
        }
        if($request->emp_name) {
            $posts = $posts->where('emp_name', 'LIKE', "%{$request->emp_name}%");
        }
        if($request->designation) {
            $posts = $posts->where('desig_id', $request->designation);
        }
        if($request->office_name) {
            $posts = $posts->where('office_id', $request->office_name);
        }
        if($request->emp_unique_id) {
            $posts = $posts->where('employee_uniq_id', $request->emp_unique_id);
        }
        if($request->emp_bank_acc_number) {
            $posts = $posts->where('emp_bank_acc_number', $request->emp_bank_acc_number);
        }
        $posts = $posts->get();
        return $posts;
    }
}
