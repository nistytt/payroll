<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\EmployeeMaster;
use App\Helpers\PermissionHelper;
use App\Office;
use App\PayrollProcess;
use App\SalaryCompany;
use DB;

class SalaryHistoryController extends Controller
{
    private $data;

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        PermissionHelper::check(["employee-master-salary-history"]);
        $header_title = 'Employee Master Salary History';
        $project_lists = Office::select('emp_proj_name')->groupBy('emp_proj_name')->get();

        $data = isset($request->emp_name) ||
            isset($request->emp_unique_id) ||
            isset($request->salary_group) ||
            isset($request->pay_month) ||
            isset($request->pay_year)
            ? $this->salaryHistory($request, 1) : [];

        return view('employee_master.employee_master_salary_history', compact('header_title', 'project_lists', 'data'));
    }

    public function mRIndex(Request $request)
    {
        PermissionHelper::check(["meter-reader-salary-history"]);
        $header_title = 'Meter Reader Salary History';
        $project_lists = Office::select('emp_proj_name')->groupBy('emp_proj_name')->get();
        $data = isset($request->emp_name) ||
            isset($request->emp_unique_id) ||
            isset($request->salary_group) ||
            isset($request->pay_month) ||
            isset($request->pay_year)
            ? $this->salaryHistory($request, 0) : [];
        return view('meter_reader.meter_reader_salary_history', compact('header_title', 'project_lists', 'data'));
    }

    /**
     * $type == is parmanent employee or meter reader
     */
    protected function salaryHistory(Request $request, $type)
    {
        $payroll = PayrollProcess::with('employee_master', 'process_comp.salary_comp')
            ->whereHas('employee_master', function ($query) use ($type) {
                $query->where('emp_flag', $type);
            });

        /**
         * emp name
         */
        if (isset($request->emp_name) && $request->emp_name != null) {
            $payroll = $payroll->whereHas('employee_master', function ($query) use ($request) {
                $query->where('emp_name', "like", "%" . $request->emp_name . "%");
            });
        }

        /**
         * emp pay roll id
         */
        if (isset($request->emp_unique_id) && $request->emp_unique_id != null) {
            $payroll = $payroll->whereHas('employee_master', function ($query) use ($request) {
                $query->where('employee_uniq_id', $request->emp_unique_id);
            });
        }

        /**
         * emp salary group
         */
        if (isset($request->salary_group) && $request->salary_group != null) {
            $payroll = $payroll->where('salary_group_id', $request->salary_group);
        }

        /**
         * emp pay month
         */
        if (isset($request->pay_month) && $request->pay_month != null) {
            $payroll = $payroll->where('emp_paymonth', $request->pay_month);
            // dd($request->pay_month, $payroll->get()->toarray());
        }

        /**
         * emp pay year
         */
        if (isset($request->pay_year) && $request->pay_year != null) {
            $payroll = $payroll->where('emp_payyear', $request->pay_year);
        }


        $payroll = $payroll->get();
        return $payroll;
    }

    /*
    *employee wise history in view page for MR joining and employee master
    **/
    public function employee_MR_wise_history_data(Request $request)
    {
        $emp_id = $request->emp_id;
        $columns = $this->data_table_column();

        $limit = $request->input('length');
        $start = $request->input('start');
        $order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir');

        $component_lists = $this->componentList();
        $totalData = $this->employeeMRwiseTotalData($emp_id);
        // dd(count($totalData));
        $nestedData_idol = $this->create_ideal_array($component_lists);

        $posts_all = $this->employeeMRwiseBodyData($request, $emp_id, $start, $limit, $order, $dir);
        $posts = $posts_all[0];
        $totalFiltered = $posts_all[1];

        $data = array();
        if (!empty($posts)) {
            foreach ($posts as $post) {

                $nestedData = $this->data_history($request, $post->emp_id, $post->emp_paymonth, $post->emp_payyear);

                $nestedData['total_employee_cont'] =  $this->findTotalEmployeeContribution($nestedData);

                $nestedData['total_employer_cont'] =  $this->findTotalEmployerContribution($nestedData);

                // $nestedData['CTC'] = $this->findCTC($nestedData);

                $data[] = array_merge($nestedData_idol, $nestedData);
            }
        }
        $json_data = array(
            "draw"            => intval($request->input('draw')),
            "recordsTotal"    => intval($totalData),
            "recordsFiltered" => intval($totalFiltered),
            "data"            => $data
        );

        return json_encode($json_data);
    }

    public function history_data(Request $request)
    {
        // dd($request->all());
        $emp_flag = 1;
        $columns = $this->data_table_column();

        $limit = $request->input('length');
        $start = $request->input('start');
        $order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir');

        $component_lists = $this->componentList();

        $totalData = $this->total_data($emp_flag);
        // dd(count($totalData));
        $nestedData_idol = $this->create_ideal_array($component_lists);

        $posts_all = $this->body_data($request, $emp_flag, $limit, $start, $order, $dir);
        $posts = $posts_all[0];
        $totalFiltered = $posts_all[1];

        $data = array();
        if (!empty($posts)) {
            foreach ($posts as $post) {

                $nestedData = $this->data_history($request, $post->emp_id, $post->emp_paymonth, $post->emp_payyear);

                $nestedData['total_employee_cont'] =  $this->findTotalEmployeeContribution($nestedData);

                $nestedData['total_employer_cont'] =  $this->findTotalEmployerContribution($nestedData);

                // $nestedData['CTC'] = $this->findCTC($nestedData);

                $data[] = array_merge($nestedData_idol, $nestedData);
            }
        }


        $json_data = array(
            "draw"            => intval($request->input('draw')),
            "recordsTotal"    => intval($totalData),
            "recordsFiltered" => intval($totalFiltered),
            "data"            => $data
        );

        return json_encode($json_data);
    }

    public function history_data_mR(Request $request)
    {
        $emp_flag = 0;
        $columns = $this->data_table_column();

        $limit = $request->input('length');
        $start = $request->input('start');
        $order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir');

        $component_lists = $this->componentList();

        $totalData = $this->total_data($emp_flag);
        // dd(count($totalData));
        $nestedData_idol = $this->create_ideal_array($component_lists);

        $posts_all = $this->body_data($request, $emp_flag, $limit, $start, $order, $dir);
        $posts = $posts_all[0];
        $totalFiltered = $posts_all[1];

        $data = array();
        if (!empty($posts)) {
            foreach ($posts as $post) {

                $nestedData = $this->data_history($request, $post->emp_id, $post->emp_paymonth, $post->emp_payyear);

                $nestedData['total_employee_cont'] =  $this->findTotalEmployeeContribution($nestedData);

                $nestedData['total_employer_cont'] =  $this->findTotalEmployerContribution($nestedData);

                // $nestedData['CTC'] = $this->findCTC($nestedData);

                $data[] = array_merge($nestedData_idol, $nestedData);
            }
        }

        $json_data = array(
            "draw"            => intval($request->input('draw')),
            "recordsTotal"    => intval($totalData),
            "recordsFiltered" => intval($totalFiltered),
            "data"            => $data
        );

        return json_encode($json_data);
    }

    private function data_history(Request $request, $emp_id, $emp_paymonth, $emp_payyear)
    {
        // dd($send_obj);
        $component_lists = $this->componentList();
        // SalaryCompany::whereNotNull('comp_position')->select('comp_id','comp_name','comp_type')->get();

        $posts_data = DB::table('tbl_employee_master')
            ->rightjoin('tbl_payroll_process', 'tbl_payroll_process.emp_id', '=', 'tbl_employee_master.emp_id')
            ->leftjoin('tbl_office', 'tbl_employee_master.office_id', '=', 'tbl_office.emp_office_id')
            ->leftjoin('tbl_desig_master', 'tbl_employee_master.desig_id', '=', 'tbl_desig_master.desig_id')

            // ->where('tbl_employee_master.emp_flag',1)
            ->whereNull('tbl_employee_master.deleted_at');
        // dd($posts_data->get());

        if ($request->emp_name) {
            // $posts_data = $posts_data->where('tbl_employee_master.emp_name',$request->emp_name);
            $posts_data = $posts_data->where('tbl_employee_master.emp_name', 'like', '%' . $request->emp_name . '%');
        }

        if ($request->emp_unique_id) {
            $posts_data = $posts_data->where('tbl_employee_master.employee_uniq_id', $request->emp_unique_id);
        }

        if ($request->proj_name) {
            $posts_data = $posts_data->where('tbl_office.emp_proj_name', $request->proj_name);
        }

        if ($request->office_id) {
            $posts_data = $posts_data->where('tbl_employee_master.office_id', $request->office_id);
        }

        if ($request->pay_month) {
            $posts_data = $posts_data->where('tbl_payroll_process.emp_paymonth', $request->pay_month);
        }

        if ($request->pay_year) {
            $posts_data = $posts_data->where('tbl_payroll_process.emp_payyear', $request->pay_year);
        }

        $result = $posts_data->select(
            'tbl_employee_master.emp_id',
            'tbl_employee_master.employee_uniq_id',
            'tbl_employee_master.emp_name',
            'tbl_employee_master.emp_aadhar_number',
            'tbl_employee_master.emp_pan_number',
            'tbl_employee_master.emp_contact_number',
            'tbl_office.emp_office_name',
            'tbl_desig_master.desig_name',
            'tbl_payroll_process.emp_paymonth',
            'tbl_payroll_process.emp_payyear',
            'tbl_payroll_process.emp_payyear',
            'tbl_payroll_process.emp_sal_comp_id',
            'tbl_payroll_process.emp_sal_value'
        )
            ->where('tbl_payroll_process.emp_id', $emp_id)
            ->where('tbl_payroll_process.emp_paymonth', $emp_paymonth)
            ->where('tbl_payroll_process.emp_payyear', $emp_payyear)
            ->get();
        // dd($result);
        // die;
        foreach ($result as $key => $value) {
            // dd($value);
            $nestedData['emp_name'] = $value->emp_name;
            $nestedData['emp_paymonth'] = $value->emp_paymonth;
            $nestedData['emp_payyear'] = $value->emp_payyear;
            $nestedData['employee_uniq_id'] = $value->employee_uniq_id;
            foreach ($component_lists as $key => $value_l) {
                # code...
                if ($value_l->comp_id == $value->emp_sal_comp_id) {
                    # code...
                    $nestedData[$value_l->comp_name . '_' . str_word_count($value_l->comp_type, 1)[0]] = $value->emp_sal_value;
                }
            }
        }

        return $nestedData;
    }

    private function data_table_column()
    {
        $columns = array(
            0 => 'tbl_payroll_process.emp_id',
            1 => 'tbl_payroll_process.emp_payyear',
            2 => 'tbl_payroll_process.emp_paymonth',
            3 => 'tbl_employee_master.employee_uniq_id',
            4 => 'tbl_employee_master.emp_name',
            5 => '',
            6 => '',
            7 => '',
            8 => '',
            9 => '',
            10 => '',
            11 => '',
            12 => '',
            13 => '',
            14 => '',
            15 => '',
            16 => '',
            17 => '',
            18 => '',
            19 => '',
            20 => '',
            21 => '',
            22 => '',
            23 => '',
            24 => '',
            25 => '',
        );
        return $columns;
    }
    private function componentList()
    {
        return SalaryCompany::whereNotNull('comp_position')->select('comp_id', 'comp_name', 'comp_type')->get();
    }

    private function total_data($emp_flag)
    {
        $totalData = DB::table('tbl_employee_master')
            ->rightjoin('tbl_payroll_process', 'tbl_payroll_process.emp_id', '=', 'tbl_employee_master.emp_id')
            ->leftjoin('tbl_office', 'tbl_employee_master.office_id', '=', 'tbl_office.emp_office_id')
            ->leftjoin('tbl_desig_master', 'tbl_employee_master.desig_id', '=', 'tbl_desig_master.desig_id')
            ->select('tbl_payroll_process.emp_id')
            ->where('tbl_employee_master.emp_flag', $emp_flag)
            ->whereNull('tbl_employee_master.deleted_at')
            ->groupBy('tbl_payroll_process.emp_id', 'tbl_payroll_process.emp_paymonth', 'tbl_payroll_process.emp_payyear')
            ->get();
        return count($totalData);
    }

    private function body_data(Request $request, $emp_flag, $limit, $start, $order, $dir)
    {
        $posts_data = DB::table('tbl_employee_master')
            ->rightjoin('tbl_payroll_process', 'tbl_payroll_process.emp_id', '=', 'tbl_employee_master.emp_id')
            ->leftjoin('tbl_office', 'tbl_employee_master.office_id', '=', 'tbl_office.emp_office_id')
            ->leftjoin('tbl_desig_master', 'tbl_employee_master.desig_id', '=', 'tbl_desig_master.desig_id')

            ->where('tbl_employee_master.emp_flag', $emp_flag)
            ->whereNull('tbl_employee_master.deleted_at');
        // dd($posts_data->get());

        if ($request->emp_name) {
            $posts_data = $posts_data->where('tbl_employee_master.emp_name', 'like', '%' . $request->emp_name . '%');
        }

        if ($request->emp_unique_id) {
            $posts_data = $posts_data->where('tbl_employee_master.employee_uniq_id', $request->emp_unique_id);
        }

        if ($request->proj_name) {
            $posts_data = $posts_data->where('tbl_office.emp_proj_name', $request->proj_name);
        }

        if ($request->office_id) {
            $posts_data = $posts_data->where('tbl_employee_master.office_id', $request->office_id);
        }

        if ($request->pay_month) {
            $posts_data = $posts_data->where('tbl_payroll_process.emp_paymonth', $request->pay_month);
        }

        if ($request->pay_year) {
            $posts_data = $posts_data->where('tbl_payroll_process.emp_payyear', $request->pay_year);
        }

        $posts_data = $posts_data
            ->select('tbl_payroll_process.emp_id', 'tbl_payroll_process.emp_paymonth', 'tbl_payroll_process.emp_payyear')
            // ->offset($start)
            // ->limit($limit)
            // ->orderBy($order, $dir)
            ->groupBy('tbl_payroll_process.emp_id', 'tbl_payroll_process.emp_paymonth', 'tbl_payroll_process.emp_payyear');
        $totalFiltered = $posts_data
            ->get();
        $posts = $posts_data
            ->offset($start)
            ->limit($limit)
            // ->orderBy($order, $dir)
            ->get();

        $data = array();
        array_push($data, $posts);
        array_push($data, count($totalFiltered));
        return $data;
        // return $posts;
    }
    //create ideal array to merge actual array
    private function create_ideal_array($component_lists)
    {
        $nestedData_idol['emp_name'] = 0;
        $nestedData_idol['emp_paymonth'] = 0;
        $nestedData_idol['emp_payyear'] = 0;
        foreach ($component_lists as $key => $value_l) {
            # code...
            $nestedData_idol[$value_l->comp_name . '_' . str_word_count($value_l->comp_type, 1)[0]] = 0;
        }
        return $nestedData_idol;
    }

    private function findTotalEmployeeContribution($nestedData)
    {
        $emp_data = 0;
        if (isset($nestedData['EPF_Employee'])) {
            $emp_data = $emp_data + $nestedData['EPF_Employee'];
        }
        if (isset($nestedData['ESI_Employee'])) {
            $emp_data = $emp_data + $nestedData['ESI_Employee'];
        }
        if (isset($nestedData['Mediclaim_Employee'])) {
            $emp_data = $emp_data + $nestedData['Mediclaim_Employee'];
        }
        return $emp_data;
    }

    private function findTotalEmployerContribution($nestedData)
    {
        $employeer_data = 0;
        if (isset($nestedData['EPF_Employer'])) {
            $employeer_data = $employeer_data + $nestedData['EPF_Employer'];
        }
        if (isset($nestedData['ESI_Employer'])) {
            $employeer_data = $employeer_data + $nestedData['ESI_Employer'];
        }
        if (isset($nestedData['Mediclaim_Employer'])) {
            $employeer_data = $employeer_data + $nestedData['Mediclaim_Employer'];
        }
        if (isset($nestedData['Bonus Accumulated_other'])) {
            $employeer_data = $employeer_data + $nestedData['Bonus Accumulated_other'];
        }
        return $employeer_data;
    }

    private function findCTC($nestedData)
    {
        // $nestedData['CTC'] =  $this->findCTC($nestedData);
        $employeer_data = 0;
        $employeer_data = $employeer_data + $nestedData['total_employer_cont'] + $nestedData['Gross_Amount'] + $nestedData['Food Allowance_other'] + $nestedData['Incentive_other'];
        return $employeer_data;
    }

    private function employeeMRwiseTotalData($emp_id)
    {
        $totalData = DB::table('tbl_employee_master')
            ->rightjoin('tbl_payroll_process', 'tbl_payroll_process.emp_id', '=', 'tbl_employee_master.emp_id')
            ->leftjoin('tbl_office', 'tbl_employee_master.office_id', '=', 'tbl_office.emp_office_id')
            ->leftjoin('tbl_desig_master', 'tbl_employee_master.desig_id', '=', 'tbl_desig_master.desig_id')
            ->select('tbl_payroll_process.emp_id')
            ->where('tbl_payroll_process.emp_id', $emp_id)
            ->groupBy('tbl_payroll_process.emp_id', 'tbl_payroll_process.emp_paymonth', 'tbl_payroll_process.emp_payyear')
            ->get();
        return count($totalData);
    }

    private function employeeMRwiseBodyData(Request $request, $emp_id, $start, $limit, $order, $dir)
    {
        $posts_data = DB::table('tbl_employee_master')
            ->rightjoin('tbl_payroll_process', 'tbl_payroll_process.emp_id', '=', 'tbl_employee_master.emp_id')
            ->leftjoin('tbl_office', 'tbl_employee_master.office_id', '=', 'tbl_office.emp_office_id')
            ->leftjoin('tbl_desig_master', 'tbl_employee_master.desig_id', '=', 'tbl_desig_master.desig_id')

            ->where('tbl_payroll_process.emp_id', $emp_id);

        $posts_data = $posts_data
            ->select('tbl_payroll_process.emp_id', 'tbl_payroll_process.emp_paymonth', 'tbl_payroll_process.emp_payyear')
            ->groupBy('tbl_payroll_process.emp_id', 'tbl_payroll_process.emp_paymonth', 'tbl_payroll_process.emp_payyear');
        $totalFiltered = $posts_data
            ->get();
        $posts = $posts_data
            ->offset($start)
            ->limit($limit)
            // ->orderBy($order, $dir)
            ->get();

        $data = array();
        array_push($data, $posts);
        array_push($data, count($totalFiltered));
        return $data;
        // return $posts;
    }

    private function data_table_columnForEmpMrWise()
    {
        $columns = array(
            0 => 'tbl_payroll_process.emp_id',
            1 => 'tbl_payroll_process.emp_payyear',
            2 => 'tbl_payroll_process.emp_paymonth',
            3 => 'tbl_employee_master.employee_uniq_id',
            4 => 'tbl_employee_master.emp_name',
            5 => '',
            6 => '',
            7 => '',
            8 => '',
            9 => '',
            10 => '',
            11 => '',
            12 => '',
            13 => '',
            14 => '',
            15 => '',
            16 => '',
            17 => '',
            18 => '',
            19 => '',
            20 => '',
            21 => '',
            22 => '',
            23 => '',
            24 => '',
            25 => '',
        );
        return $columns;
    }
}
