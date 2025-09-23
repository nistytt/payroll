<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Database\Query\Builder;
use App\EmployeeMaster;
use App\Office;
use App\DesignationMaster;
use App\Helpers\Helper;
use App\Helpers\PermissionHelper;
use App\PayrollProcess;
use App\SalaryGroup;
use DB;
use Illuminate\Support\Facades\Validator;

class EmployeeMasterController extends Controller
{

    private $employee;

    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     *   employee-master
     */
    public function index()
    {
        PermissionHelper::check([
            'employee-master-list-view',
            'employee-master-list-edit',
            'employee-master-list-deactive'
        ]);
        $header_title = 'Employee Master List';
        $office_lists = Office::select('emp_office_id', 'emp_office_name')->pluck('emp_office_name', 'emp_office_id')->toArray();
        $designation_lists = DesignationMaster::select('desig_id', 'desig_name')->pluck('desig_name', 'desig_id')->toArray();
        $emp_count = $this->employeeMasterCount();
        // $emp_lists = EmployeeMaster::select('emp_id','employee_uniq_id','office_id','emp_name','desig_id','emp_aadhar_number','emp_pan_number','emp_contact_number')->where('emp_flag',1)->get();
        // dd($office_lists);
        return view('employee_master.employee_master_list', compact('header_title', 'emp_count', 'office_lists', 'designation_lists'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        PermissionHelper::check(["employee-master-create"]);
        $header_title = 'Employee Master';
        // $emp_lists = EmployeeMaster::select('emp_id','emp_name')->where('emp_flag',0)->get();//meter reader
        $project_lists = Office::select('emp_proj_name')->groupBy('emp_proj_name')->get();
        $designation_lists = DesignationMaster::all();
        $salary_group = SalaryGroup::all();
        $payroll_id = EmployeeMaster::where('emp_flag', 1)->orderBy('emp_id', 'DESC')->first()->employee_uniq_id;

        return view('employee_master.employee_master_a', compact('header_title', 'salary_group', 'project_lists', 'designation_lists', 'payroll_id'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        PermissionHelper::check(["employee-master-create"]);
        // $validatedData = $request->validate([
        //     'emp_name' => 'required',
        // ]);
        //error_log(json_encode($request->all()));
        $this->check($request);
        if ($this->validator->fails()) {
            //error_log('Inside check');
            $input = $request->all();
            $errors = $this->validator->errors()->all();
            $check = EmployeeMaster::where(function ($query) use ($request) {
                $query->where('employee_uniq_id', $request->employee_uniq_id);
                $query->orWhere('emp_aadhar_number', $request->emp_aadhar_number);
            })
            ->first();
            //return redirect()->back()->withErrors($this->validator)->withInput()->with(['emp_id' => $check != null ? $check->emp_id : null]);

            return redirect()->back()->withInput()->with(['error_arr' => $errors, 'emp_id' => $check != null ? $check->emp_id : null]);
        }
        //error_log('Out side check');
        $this->employee = new EmployeeMaster;
        $this->employeeData($request);
        $this->employee->save();

        return redirect()->route('employee_master.index')->with('success', 'Employee added Successfully!');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        PermissionHelper::check(["employee-master-list-view"]);
        $header_title = 'Employee Master Details';
        $emp_dtl = EmployeeMaster::with('office', 'salary_group', 'designation')->withTrashed()->find($id);
        $data = PayrollProcess::with('employee_master', 'process_comp.salary_comp')->where('emp_id', $id)->get();

        // dd($emp_dtl->toArray());
        return view('employee_master.employee_master_view', compact('header_title', 'emp_dtl', 'data'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        PermissionHelper::check(["employee-master-list-edit"]);
        $header_title = 'Employee Master Update';
        $emp_dtl = EmployeeMaster::withTrashed()->find($id);
        $project_lists = Office::select('emp_proj_name')->groupBy('emp_proj_name')->get();
        $designation_lists = DesignationMaster::all();
        $salary_group = SalaryGroup::all();
        $payroll_id = EmployeeMaster::where('emp_flag', 1)->orderBy('emp_id', 'DESC')->first()->employee_uniq_id;

        return view('employee_master.employee_master_a', compact('header_title', 'salary_group', 'emp_dtl', 'designation_lists', 'project_lists', 'payroll_id'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        PermissionHelper::check(["employee-master-list-edit"]);
        try {
            DB::beginTransaction();
            $this->checkUpdate($request, $id);
            if ($this->validator->fails()) {
                $input = $request->all();
                // $errors = $this->validator->errors()->all();
                $check = EmployeeMaster::where('emp_id', '!=', $id)
                    ->where(function ($query) use ($request) {
                        $query->where('employee_uniq_id', $request->employee_uniq_id);
                        $query->orWhere('emp_aadhar_number', $request->emp_aadhar_number);
                    })
                    ->first();
                // dd($id, $request->employee_uniq_id, $request->emp_aadhar_number, $check->toArray());
                // return redirect()->back()->withInput()->with(['error_arr' => $errors, 'emp_id' => $check != null ? $check->emp_id : null]);
                return redirect()->back()->withErrors($this->validator)->withInput()->with(['emp_id' => $check != null ? $check->emp_id : null]);
            }
            $this->employee = EmployeeMaster::withTrashed()->find($id);
            Helper::emp_account_change($request, $id);
            $this->employeeData($request);
            $this->employee->save();
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            return redirect()->route('employee_master.index')->with('error', 'Unable to update!');
        }
        return redirect()->route('employee_master.index')->with('success', 'Employee update Successfully!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $office = EmployeeMaster::find($id);
        $office->delete();
        $data_count = $this->employeeMasterCount();
        // return redirect()->route('employee_master.index')->with('success', 'Employee deactivated successfully!');
        return response()->json([
            'success' => 'Employee deactivated successfully!', 'data_count' => $data_count
        ]);
    }

    /**
     * Check incoming form data
     *
     * @param Request $request
     */
    private function check(Request $request)
    {
        $rules = [
            'employee_uniq_id' => ['required'],
            'emp_contact_number' => ['required', 'numeric'],
            'emp_name' => ['required', 'string'],
            'emp_pan_number' => 'required|unique:tbl_employee_master,emp_pan_number',
            'emp_aadhar_number' => 'required|unique:tbl_employee_master,emp_aadhar_number',
        ];
        $messages = [
            'required' => 'Employee :attribute is required.',
            'unique' => 'Employee :attribute  is already in the database.'
        ];
        $customAttributes = [
            'employee_uniq_id' => 'Payroll Id',
            'emp_name' => 'Name',
            'emp_pan_number' => 'Pan Number',
            'emp_aadhar_number' => 'Aadhar Number',
            'emp_contact_number' => 'Contact Number',
        ];
        $this->validator = Validator::make($request->all(), $rules, $messages, $customAttributes);
        return $this;
    }

    /**
     * Check incoming form data
     *
     * @param Request $request
     */
    private function checkUpdate(Request $request, $id)
    {
        $rules = [
            'employee_uniq_id' => ['required'],
            'emp_name' => ['required', 'string'],
            // 'emp_pan_number' => 'required|unique:tbl_employee_master,emp_pan_number,' . $id . ',emp_id',
            // 'emp_aadhar_number' => 'required|unique:tbl_employee_master,emp_aadhar_number,' . $id . ',emp_id',
        ];
        $messages = [
            'required' => 'Employee :attribute is required.',
            'unique' => 'Employee :attribute  is already in the database.'
        ];
        $customAttributes = [
            'employee_uniq_id' => 'Payroll Id',
            'emp_name' => 'Name',
            'emp_pan_number' => 'Pan Number',
            'emp_aadhar_number' => 'Aadhar Number',
        ];
        $this->validator = Validator::make($request->all(), $rules, $messages, $customAttributes);
        return $this;
    }

    /**
     * Activate the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function activeEmployeeMaster($id)
    {
        $office = EmployeeMaster::onlyTrashed()->find($id);
        $office->restore();
        $data_count = $this->employeeMasterCount();
        // return redirect()->route('employee_master.index')->with('success', 'Employee deactivated successfully!');
        return response()->json([
            'success' => 'Employee Activated successfully!', 'data_count' => $data_count
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function makePermanent(Request $request, $id)
    {
        $this->employee = EmployeeMaster::find($id);
        $this->employeeData($request);
        $this->employee->save();

        return redirect()->route('employee_master.index')->with('success', 'Employee saved permanently in employee master');
    }


    /**
     * Server Side datatable ajax pagination for Employee master.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function serverSideEmployee(Request $request)
    {

        $columns = array(
            0 => 'emp_id',
            1 => 'employee_uniq_id',
            2 => 'emp_name',
            3 => 'desig_id',
            4 => 'office_id',
            5 => 'emp_aadhar_number',
            6 => 'emp_pan_number',
            7 => 'emp_contact_number',
            8 => 'emp_id',
            9 => 'salary_group_id',
            10 => 'emp_bank_acc_number',
        );
        if ($request->input('del_data') == 2) {
            # code...
            $totalData = EmployeeMaster::where('emp_flag', 1)->count();
        } else {
            $totalData = EmployeeMaster::onlyTrashed()->where('emp_flag', 1)->count();
        }

        $totalFiltered = $totalData;

        $limit = $request->input('length');
        $start = $request->input('start');
        $order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir');


        if (empty($request->input('search.value'))) {
            // $posts = EmployeeMaster::where('emp_flag',1)->offset($start)
            //              ->limit($limit)
            //              ->orderBy($order,$dir)
            //              ->get();
            $posts = DB::table('tbl_employee_master')
                ->leftjoin('tbl_office', 'tbl_employee_master.office_id', '=', 'tbl_office.emp_office_id')
                ->leftjoin('tbl_desig_master', 'tbl_employee_master.desig_id', '=', 'tbl_desig_master.desig_id')
                ->leftjoin('tbl_salary_group', 'tbl_employee_master.salary_group_id', '=', 'tbl_salary_group.salary_id')
                ->select(
                    'tbl_employee_master.emp_id',
                    'tbl_employee_master.employee_uniq_id',
                    'tbl_employee_master.emp_name',
                    'tbl_employee_master.emp_aadhar_number',
                    'tbl_employee_master.emp_pan_number',
                    'tbl_employee_master.emp_bank_acc_number',
                    'tbl_employee_master.emp_contact_number',
                    'tbl_salary_group.group_name',
                    'tbl_office.emp_office_name',
                    'tbl_desig_master.desig_name'
                )
                ->where('tbl_employee_master.emp_flag', 1);
            if ($request->input('del_data') == 2) {
                $posts = $posts->whereNull('tbl_employee_master.deleted_at');
            } else {
                $posts = $posts->whereNotNull('tbl_employee_master.deleted_at');
            }
            $posts = $posts
                ->offset($start)
                ->limit($limit)
                ->orderBy($order, $dir)
                ->get();
        } else {
            $search = $request->input('search.value');

            $posts = DB::table('tbl_employee_master')
                ->leftjoin('tbl_office', 'tbl_employee_master.office_id', '=', 'tbl_office.emp_office_id')
                ->leftjoin('tbl_desig_master', 'tbl_employee_master.desig_id', '=', 'tbl_desig_master.desig_id')
                ->leftjoin('tbl_salary_group', 'tbl_employee_master.salary_group_id', '=', 'tbl_salary_group.salary_id')
                ->select(
                    'tbl_employee_master.emp_id',
                    'tbl_employee_master.employee_uniq_id',
                    'tbl_employee_master.emp_name',
                    'tbl_employee_master.emp_aadhar_number',
                    'tbl_employee_master.emp_pan_number',
                    'tbl_employee_master.emp_bank_acc_number',
                    'tbl_employee_master.emp_contact_number',
                    'tbl_salary_group.group_name',
                    'tbl_office.emp_office_name',
                    'tbl_desig_master.desig_name'
                )
                ->where('tbl_employee_master.emp_flag', 1);
            if ($request->input('del_data') == 2) {
                $posts = $posts->whereNull('tbl_employee_master.deleted_at');
            } else {
                $posts = $posts->whereNotNull('tbl_employee_master.deleted_at');
            }
            // ->whereNull('tbl_employee_master.deleted_at')
            $posts = $posts->where(function (Builder $query) use ($search) {
                return $query
                    // ->where('tbl_employee_master.emp_pan_number', 'LIKE', "%{$search}%")
                    ->where('tbl_salary_group.group_name', 'LIKE', "%{$search}%")
                    ->orWhere('tbl_employee_master.emp_name', 'LIKE', "%{$search}%")
                    ->orWhere('tbl_desig_master.desig_name', 'LIKE', "%{$search}%")
                    ->orWhere('tbl_office.emp_office_name', 'LIKE', "%{$search}%")
                    ->orWhere('tbl_employee_master.employee_uniq_id', 'LIKE', "%{$search}%")
                    ->orWhere('tbl_employee_master.emp_aadhar_number', 'LIKE', "%{$search}%")
                    ->orWhere('tbl_employee_master.emp_contact_number', 'LIKE', "%{$search}%")
                    ->orWhere('tbl_employee_master.emp_bank_acc_number', 'LIKE', "%{$search}%");
            })
                ->offset($start)
                ->limit($limit)
                ->orderBy($order, $dir)
                ->get();
            // dd($posts);

            // $totalFiltered = EmployeeMaster::where('emp_flag',1)->where('emp_id','LIKE',"%{$search}%")
            //                  ->orWhere('emp_name', 'LIKE',"%{$search}%")
            //                  ->count();
            $totalFiltered = DB::table('tbl_employee_master')
                ->leftjoin('tbl_office', 'tbl_employee_master.office_id', '=', 'tbl_office.emp_office_id')
                ->leftjoin('tbl_desig_master', 'tbl_employee_master.desig_id', '=', 'tbl_desig_master.desig_id')
                ->leftjoin('tbl_salary_group', 'tbl_employee_master.salary_group_id', '=', 'tbl_salary_group.salary_id')
                ->where('tbl_employee_master.emp_flag', 1);
            if ($request->input('del_data') == 2) {
                $totalFiltered = $totalFiltered->whereNull('tbl_employee_master.deleted_at');
            } else {
                $totalFiltered = $totalFiltered->whereNotNull('tbl_employee_master.deleted_at');
            }
            // ->whereNull('tbl_employee_master.deleted_at')
            $totalFiltered = $totalFiltered->where(function (Builder $query) use ($search) {
                return $query
                    // ->where('tbl_employee_master.emp_pan_number', 'LIKE', "%{$search}%")
                    ->where('tbl_salary_group.group_name', 'LIKE', "%{$search}%")
                    ->orWhere('tbl_employee_master.emp_name', 'LIKE', "%{$search}%")
                    ->orWhere('tbl_desig_master.desig_name', 'LIKE', "%{$search}%")
                    ->orWhere('tbl_office.emp_office_name', 'LIKE', "%{$search}%")
                    ->orWhere('tbl_employee_master.employee_uniq_id', 'LIKE', "%{$search}%")
                    ->orWhere('tbl_employee_master.emp_aadhar_number', 'LIKE', "%{$search}%")
                    ->orWhere('tbl_employee_master.emp_contact_number', 'LIKE', "%{$search}%")
                    ->orWhere('tbl_employee_master.emp_bank_acc_number', 'LIKE', "%{$search}%");
            })
                ->count();
        }
        // $office_lists = Office::select('emp_office_id','emp_office_name')->pluck('emp_office_name','emp_office_id')->toArray();
        // $designation_lists = DesignationMaster::select('desig_id','desig_name')->pluck('desig_name','desig_id')->toArray();

        $data = array();
        if (!empty($posts)) {
            foreach ($posts as $post) {
                $show =  route('employee_master.show', $post->emp_id);
                $edit =  route('employee_master.edit', $post->emp_id);
                $delete =  route('employee_master.destroy', $post->emp_id);

                // 1 =>'employee_uniq_id',
                // 2=> 'emp_name',
                // 3=> 'desig_id',
                // 4=> 'office_id',
                // 5=> 'emp_aadhar_number',
                // 6=> 'emp_pan_number',
                // 7=> 'emp_contact_number',
                // 8=> 'id',

                $nestedData['emp_id'] = $post->emp_id;
                $nestedData['employee_uniq_id'] = $post->employee_uniq_id;
                $nestedData['emp_name'] = $post->emp_name;
                $nestedData['desig_id'] = $post->desig_name;
                $nestedData['office_id'] = $post->emp_office_name;
                $nestedData['emp_aadhar_number'] = $post->emp_aadhar_number;
                $nestedData['emp_pan_number'] = $post->emp_pan_number;
                $nestedData['emp_contact_number'] = $post->emp_contact_number;
                $nestedData['emp_bank_acc_number'] = $post->emp_bank_acc_number;
                $nestedData['salary_group_name'] = $post->group_name;
                // $nestedData['created_at'] = date('j M Y h:i a',strtotime($post->created_at));
                $str = "&emsp;<div class='_btn-group'>";

                if (PermissionHelper::check(['employee-master-list-edit'], false)) {
                    $str =  $str . "<a href='{$edit}' class='btn btn-warning btn-sm' title='EDIT'>Edit</a>";
                }

                if (PermissionHelper::check(['employee-master-list-view'], false)) {
                    $str =  $str . "<a href='{$show}' title='SHOW' class='btn btn-info btn-sm'>View</a>";
                }

                if (PermissionHelper::check(['employee-master-list-deactive'], false)) {

                    if ($request->input('del_data') == 2) {
                        $str = $str . "<button class='deleteProduct btn btn-danger btn-sm' data-id = '{$post->emp_id}' onclick='confirmation({$post->emp_id});'>Deactivate</button>
                                              </div>";
                    } else {
                        $str = $str . "<button class='activeProduct btn btn-success btn-sm' data-id = '{$post->emp_id}' onclick='confirmation_active({$post->emp_id});'>Activate</button>
                                              </div>";
                    }
                }
                $nestedData['options'] = $str;
                $data[] = $nestedData;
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
    /**
     * Csv file upload for employee master.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function uploadCsvData(Request $request)
    {
        $this->employee = EmployeeMaster::find($id);
        $this->employeeData($request);
        $this->employee->save();

        return redirect()->route('employee_master.index')->with('success', 'Employee saved permanently in employee master');
    }

    /**
     * employee master entry
     *
     * @param  \Illuminate\Http\Request  $request
     */
    private function employeeData(Request $request)
    {
        $this->employee->desig_id = $request->desig_id;
        $this->employee->salary_group_id = $request->salary_group_id;
        $this->employee->employee_uniq_id = $request->employee_uniq_id;
        $this->employee->office_id = $request->office_id;
        $this->employee->emp_code = $request->emp_code;

        $this->employee->emp_doj = $request->emp_doj;
        $this->employee->emp_contact_number = $request->emp_contact_number;
        $this->employee->emp_name = $request->emp_name;
        $this->employee->emp_mail_id = $request->emp_mail_id;
        $this->employee->emp_dob = $request->emp_dob;
        $this->employee->emp_gender = $request->emp_gender;
        $this->employee->emp_blood_group = $request->emp_blood_group;
        $this->employee->emp_marital_status = $request->emp_marital_status;
        $this->employee->emp_aadhar_number = $request->emp_aadhar_number;
        $this->employee->emp_pan_number = $request->emp_pan_number;
        $this->employee->emp_add_line_one = $request->emp_add_line_one;
        $this->employee->emp_add_line_two = $request->emp_add_line_two;
        $this->employee->emp_father_name = $request->emp_father_name;
        $this->employee->emp_mother_name = $request->emp_mother_name;
        $this->employee->is_sbi_account = $request->is_sbi_account;
        $this->employee->emp_bank_acc_number = $request->emp_bank_acc_number;
        $this->employee->emp_bank_ifsc_code = $request->emp_bank_ifsc_code;
        $this->employee->emp_bank_branch_name = $request->emp_bank_branch_name;
        $this->employee->emp_emerg_name = $request->emp_emerg_name;
        $this->employee->emp_first_emp_status = $request->emp_first_emp_status;
        $this->employee->emp_prev_org_name = $request->emp_prev_org_name;
        $this->employee->emp_years_exp = $request->emp_years_exp;
        $this->employee->emp_last_drwn_salary = $request->emp_last_drwn_salary;
        $this->employee->emp_uan_no = $request->emp_uan_no;
        $this->employee->emp_esic_no = $request->emp_esic_no;
        $this->employee->emp_trou_sz = $request->emp_trou_sz;

        $this->employee->emp_shrt_sz = $request->emp_shrt_sz;
        $this->employee->emp_shoe_sz = $request->emp_shoe_sz;
        $this->employee->emp_date_cesation = $request->emp_date_cesation;
        $this->employee->emp_status = $request->emp_status;
        $this->employee->emp_flag = 1;
        return $this;
    }

    private function employeeMasterCount()
    {
        $employee_master_active_count = EmployeeMaster::where('emp_flag', 1)->count();
        $employee_master_inactive_count = EmployeeMaster::onlyTrashed()->where('emp_flag', 1)->count();
        return ['active_employee_master' => $employee_master_active_count, 'inactive_employee_master' => $employee_master_inactive_count];
    }
}
