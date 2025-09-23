<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Mail\MeterReaderJoined;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use App\Office;
use App\DesignationMaster;
use App\EmployeeMaster;
use App\EmployeeMasterChecklist;
use App\Helpers\Helper;
use App\Helpers\PermissionHelper;
use App\PayrollProcess;
use App\Project;
use App\SalaryGroup;
use Storage;
use DB;

class MeterReaderJoiningController extends Controller
{
    protected $validator;
    protected $employee;

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        PermissionHelper::check([
            'meter-reader-list-view',
            'meter-reader-list-edit',
            'meter-reader-list-make-permanet',
            'meter-reader-list-deactive'
        ]);

        $office_lists = Office::select('emp_office_id', 'emp_office_name')->pluck('emp_office_name', 'emp_office_id')->toArray();
        $designation_lists = DesignationMaster::select('desig_id', 'desig_name')->pluck('desig_name', 'desig_id')->toArray();
        $emp_lists = EmployeeMaster::select('emp_id', 'employee_uniq_id', 'desig_id', 'office_id', 'desig_id', 'emp_name', 'emp_aadhar_number', 'emp_pan_number', 'emp_contact_number')->where('emp_flag', 0)->get();
        $header_title = 'Meter Reader List';
        $mr_count = $this->mRCount();

        return view('meter_reader.meter_reader_list', compact('office_lists', 'emp_lists', 'header_title', 'designation_lists', 'mr_count'));
    }

    public function create()
    {
        PermissionHelper::check(["meter-reader-joining"]);
        $office_lists = Office::all();
        $header_title = 'Meter Reader Joining';
        $project_lists = Office::select('emp_proj_name')->groupBy('emp_proj_name')->get();
        $designation_lists = DesignationMaster::all();
        $salary_group = SalaryGroup::all();
        $emp_list = [];
        //$emp_list = EmployeeMaster::find(46264);
        $emp_chklist_details = [];
        //$emp_chklist_details = $emp_list->empMasterCheckLists;
        $payroll_id = EmployeeMaster::where('emp_flag', 0)->orderBy('emp_id', 'DESC')->first()->employee_uniq_id;
        
        return view('meter_reader.meter_reader_joining', compact('office_lists', 'emp_list', 'emp_chklist_details', 'designation_lists', 'header_title', 'salary_group', 'project_lists', 'payroll_id'));
    }

    public function store(Request $request)
    {
        PermissionHelper::check(["meter-reader-joining"]);
        $this->check($request);
        //echo json_encode($request->office_id);die();
        if ($this->validator->fails()) {
            $input = $request->all();
            $errors = $this->validator->errors()->all();
            $check = EmployeeMaster::where(function ($query) use ($request) {
                $query->where('employee_uniq_id', $request->employee_uniq_id);
                //$query->orWhere('emp_aadhar_number', $request->emp_aadhar_number);
            })
            ->first();
            die(json_encode(['status'=> 0, 'error_arr' => $errors, 'emp_id' => $check != null ? $check->emp_id : null]));
        }

        $this->employee = new EmployeeMaster();

        $this->personalDetails($request)
            ->personalEmergencyDetails($request)
            ->bankDetails($request)
            ->familyDetails($request)
            ->academicDetails($request)
            ->experienceDetails($request)
            ->professionalReferances($request);

        if ($request->emp_passbook_image) {
            $extension = explode('.',$request->emp_passbook_image['Name']);
            $extension = end($extension);

            $file = explode(';base64,',$request->emp_passbook_image['File']);
            $file = end($file);
            $file = base64_decode($file);

            $filename = preg_replace('/[^A-Za-z0-9]/', '', uniqid(strtotime(date('Y-m-d H:i:s')),TRUE));
            $path = 'passbook/'.$filename.'.'.$extension;
            Storage::disk('public')->put($path, $file);
            $this->employee->emp_passbook_image = $path;
            //$this->employee->emp_passbook_image = $request->emp_passbook_image->store('passbook', 'public');
        }
        $employee_save = $this->employee->save();

        // $this->fileUpload($request, $this->employee->emp_id);
        // $this->sendMail();
        $this->doc_chk_list($request, $this->employee->emp_id);

        //return redirect()->route('meter_reader.index')->with('success', 'Employee save successfully!');
        die(json_encode(['status'=> 1]));
    }
    public function successTohome($status, $msg) {
        return redirect()->route('meter_reader.index')->with($status, str_replace('_',' ',$msg));
    }
    /**
    * Display the specified resource.
    *
    * @param  int  $id
    * @return \Illuminate\Http\Response
    */

    public function show($id)
    {
        PermissionHelper::check(["meter-reader-list-view"]);

        $header_title = 'Meter Reader Details';
        $emp_dtls = EmployeeMaster::withTrashed()->find($id);
        $emp_chklist_details = $emp_dtls->empMasterCheckLists;
        $office_nm = Office::where('emp_office_id', $emp_dtls->office_id)->value('emp_office_name');
        $desig_name = DesignationMaster::where('desig_id', $emp_dtls->desig_id)->value('desig_name');
        $data = PayrollProcess::with('employee_master', 'process_comp.salary_comp')->where('emp_id', $id)->get();
        // dd($data->toArray());
        return view('meter_reader.meter_reader_view', compact('header_title', 'data', 'emp_dtls', 'office_nm', 'desig_name', 'emp_chklist_details'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        PermissionHelper::check(["meter-reader-list-edit"]);

        $header_title = 'Meter Reader Joining';
        $office_lists = Office::all();
        $designation_lists = DesignationMaster::all();
        $project_lists = Office::select('emp_proj_name')->groupBy('emp_proj_name')->get();
        $emp_list = EmployeeMaster::withTrashed()->find($id);
        $emp_chklist_details = $emp_list->empMasterCheckLists;
        $salary_group = SalaryGroup::all();
        $payroll_id = EmployeeMaster::where('emp_flag', 0)->orderBy('emp_id', 'DESC')->first()->employee_uniq_id;
        //dd($emp_chklist_details);
        return view('meter_reader.meter_reader_joining', compact('office_lists', 'salary_group', 'designation_lists', 'header_title', 'emp_list', 'emp_chklist_details', 'project_lists', 'payroll_id'));
    }
    public function aadharCheck(Request $request, $id)
    {
        $check = EmployeeMaster::where([ ['emp_id', '!=', $id],['emp_aadhar_number', '=', $request->emp_aadhar_number] ])->first();
        if($check) {
            die(json_encode(['status'=> 0]));
        } else {
            die(json_encode(['status'=> 1]));
        }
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
        PermissionHelper::check(["meter-reader-list-edit"]);
        //echo json_encode(['id'=>substr($request->emp_dob,0,15),'data'=>date('d-m-Y',strtotime(substr($request->emp_dob,0,15)))]);die();
        try {
            $this->checkUpdate($request, $id);
            if ($this->validator->fails()) {
                $input = $request->all();
                $errors = $this->validator->errors()->all();
                $check = EmployeeMaster::where('emp_id', '!=', $id)
                    ->where(function ($query) use ($request) {
                        $query->where('employee_uniq_id', $request->employee_uniq_id);
                        //$query->orWhere('emp_aadhar_number', $request->emp_aadhar_number);
                    })
                    ->first();
                die(json_encode(['status'=> 0, 'error_arr' => $errors, 'emp_id' => $check != null ? $check->emp_id : null]));
                //return back()->with(['error_arr' => $errors, 'emp_id' => $check != null ? $check->emp_id : null]);
            }
            Helper::emp_account_change($request, $id);
            $this->employee = EmployeeMaster::withTrashed()->find($id);
            $this->personalDetails($request)
                ->personalEmergencyDetails($request)
                ->bankDetails($request)
                ->familyDetails($request)
                ->academicDetails($request)
                ->experienceDetails($request)
                ->professionalReferances($request);

            if (is_array($request->emp_passbook_image)) {
                $extension = explode('.',$request->emp_passbook_image['Name']);
                $extension = end($extension);

                $file = explode(';base64,',$request->emp_passbook_image['File']);
                $file = end($file);
                $file = base64_decode($file);

                $filename = preg_replace('/[^A-Za-z0-9]/', '', uniqid(strtotime(date('Y-m-d H:i:s')),TRUE));
                $path = 'passbook/'.$filename.'.'.$extension;
                Storage::disk('public')->put($path, $file);
                $this->employee->emp_passbook_image = $path;
                //$this->employee->emp_passbook_image = $request->emp_passbook_image->store('passbook', 'public');
            }
            $employee_chk_list = $this->employee->empMasterCheckLists;

            // $this->fileUpload($request, $this->employee->emp_id);
            $this->doc_chk_list($request, $this->employee->emp_id);
            $this->employee->save();

            $this->doc_chk_list_delete($request, $employee_chk_list);
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            //return redirect()->route('meter_reader.index')->with('error', 'Unable to update!');
            die(json_encode(['status'=> 2]));
        }
        die(json_encode(['status'=> 1]));
        //return redirect()->route('meter_reader.index')->with('success', 'Meter reader Updated Successfully');
    }

    /**
     * Inactive the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        // PermissionHelper::check(["meter-reader-list-deactive"]);
        $office = EmployeeMaster::find($id);
        $office->delete();
        $data_count = $this->mRCount();

        // return redirect()->route('meter_reader.index')->with('success', 'Meter reader deactivated successfully!');
        return response()->json([
            'success' => 'Employee Activated successfully!', 'data_count' => $data_count
        ]);
    }

    /**
     * active the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function activeMeterReader($id)
    {
        $office = EmployeeMaster::onlyTrashed()->find($id);
        $office->restore();
        $data_count = $this->mRCount();

        // return redirect()->route('meter_reader.index')->with('success', 'Meter reader deactivated successfully!');
        return response()->json([
            'success' => 'Employee Activated successfully!', 'data_count' => $data_count
        ]);
    }

    public function serverSideMR(Request $request)
    {
        // $emp_flag = 0 ;
       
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
            $totalData = EmployeeMaster::whereIn('emp_flag', [1, 0])
            ->whereIn('desig_id', [1, 16])
            ->count();
        } else {
            $totalData = EmployeeMaster::onlyTrashed()->where('emp_flag', [1, 0])
            ->whereIn('desig_id', [1, 16])
            ->count();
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
                ->whereIn('tbl_employee_master.emp_flag', [1, 0])
                ->whereIn('tbl_employee_master.desig_id', [1,16]);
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
            // dd($order);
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
                ->whereIn('tbl_employee_master.emp_flag', [1,0])
                ->whereIn('tbl_employee_master.desig_id', [1,16]);
            if ($request->input('del_data') == 2) {
                $posts = $posts->whereNull('tbl_employee_master.deleted_at');
            } else {
                $posts = $posts->whereNotNull('tbl_employee_master.deleted_at');
            }
            // ->whereNull('tbl_employee_master.deleted_at')
            $posts = $posts->where(function ($query) use ($search) {
                return $query
                    // ->where('tbl_employee_master.emp_pan_number', 'LIKE', "%{$search}%")
                    ->where('tbl_salary_group.group_name', 'LIKE', "%{$search}%")
                    ->orWhere('tbl_employee_master.emp_name', 'LIKE', "%{$search}%")
                    ->orWhere('tbl_employee_master.employee_uniq_id', 'LIKE', "%{$search}%")
                    ->orWhere('tbl_desig_master.desig_name', 'LIKE', "%{$search}%")
                    ->orWhere('tbl_office.emp_office_name', 'LIKE', "%{$search}%")
                    ->orWhere('tbl_employee_master.emp_aadhar_number', 'LIKE', "%{$search}%")
                    ->orWhere('tbl_employee_master.emp_contact_number', 'LIKE', "%{$search}%")
                    ->orWhere('tbl_employee_master.emp_bank_acc_number', 'LIKE', "%{$search}%");
            })
                ->offset($start)
                ->limit($limit)
                ->orderBy($order, $dir)
                ->get();
            // dd($posts);

            $totalFiltered = DB::table('tbl_employee_master')
                ->leftjoin('tbl_office', 'tbl_employee_master.office_id', '=', 'tbl_office.emp_office_id')
                ->leftjoin('tbl_desig_master', 'tbl_employee_master.desig_id', '=', 'tbl_desig_master.desig_id')
                ->leftjoin('tbl_salary_group', 'tbl_employee_master.salary_group_id', '=', 'tbl_salary_group.salary_id')
                ->whereIn('tbl_employee_master.emp_flag', [1,0])
                ->whereIn('tbl_employee_master.desig_id', [1,16]);
            if ($request->input('del_data') == 2) {
                $totalFiltered = $totalFiltered->whereNull('tbl_employee_master.deleted_at');
            } else {
                $totalFiltered = $totalFiltered->whereNotNull('tbl_employee_master.deleted_at');
            }
            // ->whereNull('tbl_employee_master.deleted_at')
            $totalFiltered = $totalFiltered->where(function ($query) use ($search) {
                return $query
                    // ->where('tbl_employee_master.emp_pan_number', 'LIKE', "%{$search}%")
                    ->where('tbl_salary_group.group_name', 'LIKE', "%{$search}%")
                    ->orWhere('tbl_employee_master.emp_name', 'LIKE', "%{$search}%")
                    ->orWhere('tbl_employee_master.employee_uniq_id', 'LIKE', "%{$search}%")
                    ->orWhere('tbl_desig_master.desig_name', 'LIKE', "%{$search}%")
                    ->orWhere('tbl_office.emp_office_name', 'LIKE', "%{$search}%")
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
                $show =  route('meter_reader.show', $post->emp_id);
                $edit =  route('meter_reader.edit', $post->emp_id);
                $delete =  route('meter_reader.destroy', $post->emp_id);
                $make_permanent = route('meter_reader.make_permanent', $post->emp_id);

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
                $nestedData['salary_group_name'] = $post->group_name;
                /*if(strlen($post->emp_contact_number)==10) {
                    $nestedData['emp_contact_number'] = '(+91) '.substr($post->emp_contact_number,0,5).'-'.substr($post->emp_contact_number,5);
                } else if(strlen($post->emp_contact_number)>10) {
                    $nestedData['emp_contact_number'] = '(+'.substr($post->emp_contact_number,0,2).') '.substr($post->emp_contact_number,2,5).'-'.substr($post->emp_contact_number,7,5);
                } else {
                    $nestedData['emp_contact_number'] = '';
                }*/
                $nestedData['emp_contact_number'] = $post->emp_contact_number;
                $nestedData['emp_bank_acc_number'] = $post->emp_bank_acc_number;

                // $nestedData['created_at'] = date('j M Y h:i a',strtotime($post->created_at));
                $str = "&emsp;<div class='_btn-group'>";

                // PermissionHelper::check([
                //     'meter-reader-list-view',
                //     'meter-reader-list-edit',
                //     'meter-reader-list-make-permanet',
                //     'meter-reader-list-deactive'
                // ]);
                // PermissionHelper::check(['meter-reader-list-make-permanet']);
                // dd(PermissionHelper::check(['meter-reader-list-make-permanet'], false));
                
                if ($request->input('del_data') == 2 && PermissionHelper::check(['meter-reader-list-make-permanet'], false)) {
                    $str = $str . "<a href='{$make_permanent}' class='btn btn-success btn-sm'>Make Permanent</a>";
                }
                // $str = $str . "<a href='{$edit}' class='btn btn-warning btn-sm' title='EDIT'>Edit</a>
                //             <a href='{$show}' title='SHOW' class='btn btn-info btn-sm'>View</a>";

                if (PermissionHelper::check(['meter-reader-list-edit'], false)) {
                    $str = $str . "<a href='{$edit}' class='btn btn-warning btn-sm' title='EDIT'>Edit</a>";
                }
                if (PermissionHelper::check(['meter-reader-list-view'], false)) {
                    $str = $str . "<a href='{$show}' title='SHOW' class='btn btn-info btn-sm'>View</a>";
                }

                if (PermissionHelper::check(['meter-reader-list-deactive'], false)) {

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

        return json_encode($json_data, true);
    }

    /**
     * open employee master form
     */
    public function makePermanent($id)
    {
        $header_title = 'Employee master';
        $designation_lists = DesignationMaster::all();
        $emp_dtl = EmployeeMaster::where('emp_id', $id)->first();
        return view('employee_master.employee_master', compact('emp_dtl', 'designation_lists', 'header_title'));
    }

    /**
     * meter reader details
     */
    public function detailsJson($id)
    {
        $emp_list = EmployeeMaster::find($id);
        return response()->json($emp_list, 200);
    }

    /**
     * Check incoming form data
     *
     * @param Request $request
     */
    private function check(Request $request)
    {
        $rules = [
            'employee_uniq_id' => 'required|unique:tbl_employee_master,employee_uniq_id',
            'emp_contact_number' => ['required', 'numeric'],
            'emp_name' => ['required', 'string'],
            'emp_bank_acc_number' => 'required|unique:tbl_employee_master,emp_bank_acc_number',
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
            'emp_name' => ['required', 'string'],
            // 'employee_uniq_id' => ['required', 'unique:tbl_employee_master,employee_uniq_id,' . $id . ',emp_id'],
            // 'emp_bank_acc_number' => ['required', 'unique:tbl_employee_master,emp_bank_acc_number,' . $id . ',emp_id'],
            // 'emp_pan_number' => ['required', 'unique:tbl_employee_master,emp_pan_number,' . $id . ',emp_id'],
            // 'emp_aadhar_number' => ['required', 'unique:tbl_employee_master,emp_aadhar_number,' . $id . ',emp_id']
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
     * Upload file
     *
     * @param Request $request, $emp_id
     */

    private function fileUpload(Request $request, $emp_id)
    {

        if ($request->hasFile('resume')) {

            $em_mast_chk_list = new EmployeeMasterChecklist();
            $em_mast_chk_list->emp_id = $emp_id;
            $em_mast_chk_list->emp_doc_name = 'resume';
            $em_mast_chk_list->doc_path = $request->resume->store('resume', 'public');
            $em_mast_chk_list->emp_check_list_status = $request->resume_chk;
            $em_mast_chk_list->save();
        } elseif ($request->resume_chk == 1) {

            $em_mast_chk_list = new EmployeeMasterChecklist();
            $em_mast_chk_list->emp_id = $emp_id;
            $em_mast_chk_list->emp_doc_name = 'resume';
            $em_mast_chk_list->emp_check_list_status = $request->resume_chk;
            $em_mast_chk_list->save();
        }

        if ($request->hasFile('addr_proff')) {
            foreach ($request->addr_proff as $key => $value) {
                $em_mast_chk_list = new EmployeeMasterChecklist();
                $em_mast_chk_list->emp_id = $emp_id;
                $em_mast_chk_list->emp_doc_name = 'address proof';
                $em_mast_chk_list->doc_path = $value->store('address_proof', 'public');
                $em_mast_chk_list->emp_check_list_status = $request->add_chk;
                $em_mast_chk_list->save();
            }
        } elseif ($request->add_chk == 1) {
            $em_mast_chk_list = new EmployeeMasterChecklist();
            $em_mast_chk_list->emp_id = $emp_id;
            $em_mast_chk_list->emp_doc_name = 'address proof';
            $em_mast_chk_list->emp_check_list_status = $request->add_chk;
            $em_mast_chk_list->save();
        }

        if ($request->hasFile('pan_driving_card')) {
            $em_mast_chk_list = new EmployeeMasterChecklist();
            $em_mast_chk_list->emp_id = $emp_id;
            $em_mast_chk_list->emp_doc_name = 'pan/driving card';
            $em_mast_chk_list->doc_path = $request->pan_driving_card->store('photo_id', 'public');
            $em_mast_chk_list->emp_check_list_status = $request->pan_chk;
            $em_mast_chk_list->save();
        } elseif ($request->pan_chk == 1) {

            $em_mast_chk_list = new EmployeeMasterChecklist();
            $em_mast_chk_list->emp_id = $emp_id;
            $em_mast_chk_list->emp_doc_name = 'pan/driving card';
            $em_mast_chk_list->emp_check_list_status = $request->pan_chk;
            $em_mast_chk_list->save();
        }

        if ($request->hasFile('aadhar_card')) {
            $em_mast_chk_list = new EmployeeMasterChecklist();
            $em_mast_chk_list->emp_id = $emp_id;
            $em_mast_chk_list->emp_doc_name = 'aadhar card';
            $em_mast_chk_list->doc_path = $request->aadhar_card->store('aadhar_card', 'public');
            $em_mast_chk_list->emp_check_list_status = $request->aadahar_chk;
            $em_mast_chk_list->save();
        } elseif ($request->aadahar_chk == 1) {

            $em_mast_chk_list = new EmployeeMasterChecklist();
            $em_mast_chk_list->emp_id = $emp_id;
            $em_mast_chk_list->emp_doc_name = 'aadhar card';
            $em_mast_chk_list->emp_check_list_status = $request->aadahar_chk;
            $em_mast_chk_list->save();
        }


        if ($request->hasFile('academic_mark_sheet')) {
            foreach ($request->academic_mark_sheet as $key => $value) {
                $em_mast_chk_list = new EmployeeMasterChecklist();
                $em_mast_chk_list->emp_id = $emp_id;
                $em_mast_chk_list->emp_doc_name = 'academic mark sheet';
                $em_mast_chk_list->doc_path = $value->store('mark_sheet', 'public');
                $em_mast_chk_list->emp_check_list_status = $request->mk_sheet_chk;
                $em_mast_chk_list->save();
            }
        } elseif ($request->mk_sheet_chk == 1) {
            $em_mast_chk_list = new EmployeeMasterChecklist();
            $em_mast_chk_list->emp_id = $emp_id;
            $em_mast_chk_list->emp_doc_name = 'academic mark sheet';
            $em_mast_chk_list->emp_check_list_status = $request->mk_sheet_chk;
            $em_mast_chk_list->save();
        }




        if ($request->hasFile('uan_card')) {
            $em_mast_chk_list = new EmployeeMasterChecklist();
            $em_mast_chk_list->emp_id = $emp_id;
            $em_mast_chk_list->emp_doc_name = 'uan card';
            $em_mast_chk_list->doc_path = $request->uan_card->store('uan_card', 'public');
            $em_mast_chk_list->emp_check_list_status = $request->uan_chk;
            $em_mast_chk_list->save();
        } elseif ($request->uan_chk == 1) {

            $em_mast_chk_list = new EmployeeMasterChecklist();
            $em_mast_chk_list->emp_id = $emp_id;
            $em_mast_chk_list->emp_doc_name = 'uan card';
            $em_mast_chk_list->emp_check_list_status = $request->uan_chk;
            $em_mast_chk_list->save();
        }


        if ($request->hasFile('offer_realese_letter')) {
            foreach ($request->offer_realese_letter as $key => $off_rel_lat) {
                $em_mast_chk_list = new EmployeeMasterChecklist();
                $em_mast_chk_list->emp_id = $emp_id;
                $em_mast_chk_list->emp_doc_name = 'offer';
                $em_mast_chk_list->doc_path = $off_rel_lat->store('offer_release_letter', 'public');
                $em_mast_chk_list->emp_check_list_status = $request->offer_lealese;
                $em_mast_chk_list->save();
            }
        } elseif ($request->offer_lealese == 1) {
            $em_mast_chk_list = new EmployeeMasterChecklist();
            $em_mast_chk_list->emp_id = $emp_id;
            $em_mast_chk_list->emp_doc_name = 'offer';
            $em_mast_chk_list->emp_check_list_status = $request->offer_lealese;
            $em_mast_chk_list->save();
        }

        if ($request->hasFile('payslip')) {
            foreach ($request->payslip as $key => $payslip) {
                $em_mast_chk_list = new EmployeeMasterChecklist();
                $em_mast_chk_list->emp_id = $emp_id;
                $em_mast_chk_list->emp_doc_name = 'pay sleep';
                $em_mast_chk_list->doc_path = $payslip->store('pay_sleep', 'public');
                $em_mast_chk_list->emp_check_list_status = $request->payslip_chk;
                $em_mast_chk_list->save();
            }
        } elseif ($request->payslip_chk == 1) {
            $em_mast_chk_list = new EmployeeMasterChecklist();
            $em_mast_chk_list->emp_id = $emp_id;
            $em_mast_chk_list->emp_doc_name = 'pay sleep';
            $em_mast_chk_list->emp_check_list_status = $request->payslip_chk;
            $em_mast_chk_list->save();
        }




        if ($request->hasFile('esi_form_1')) {
            $em_mast_chk_list = new EmployeeMasterChecklist();
            $em_mast_chk_list->emp_id = $emp_id;
            $em_mast_chk_list->emp_doc_name = 'esi form 1';
            $em_mast_chk_list->doc_path = $request->esi_form_1->store('esi_form_1', 'public');
            $em_mast_chk_list->emp_check_list_status = $request->from_1_chk;
            $em_mast_chk_list->save();
        } elseif ($request->from_1_chk == 1) {

            $em_mast_chk_list = new EmployeeMasterChecklist();
            $em_mast_chk_list->emp_id = $emp_id;
            $em_mast_chk_list->emp_doc_name = 'esi form 1';
            $em_mast_chk_list->emp_check_list_status = $request->from_1_chk;
            $em_mast_chk_list->save();
        }




        if ($request->hasFile('epf_form_2')) {
            $em_mast_chk_list = new EmployeeMasterChecklist();
            $em_mast_chk_list->emp_id = $emp_id;
            $em_mast_chk_list->emp_doc_name = 'epf form 2';
            $em_mast_chk_list->doc_path = $request->epf_form_2->store('epf_form_2', 'public');
            $em_mast_chk_list->emp_check_list_status = $request->from_2_chk;
            $em_mast_chk_list->save();
        } elseif ($request->from_2_chk == 1) {

            $em_mast_chk_list = new EmployeeMasterChecklist();
            $em_mast_chk_list->emp_id = $emp_id;
            $em_mast_chk_list->emp_doc_name = 'epf form 2';
            $em_mast_chk_list->emp_check_list_status = $request->from_2_chk;
            $em_mast_chk_list->save();
        }



        if ($request->hasFile('epf_form_11')) {
            $em_mast_chk_list = new EmployeeMasterChecklist();
            $em_mast_chk_list->emp_id = $emp_id;
            $em_mast_chk_list->emp_doc_name = 'epf form 11';

            $em_mast_chk_list->doc_path = $request->epf_form_11->store('epf_form_11', 'public');
            $em_mast_chk_list->emp_check_list_status = $request->from_11_chk;
            $em_mast_chk_list->save();
        } elseif ($request->from_11_chk == 1) {

            $em_mast_chk_list = new EmployeeMasterChecklist();
            $em_mast_chk_list->emp_id = $emp_id;
            $em_mast_chk_list->emp_doc_name = 'epf form 11';
            $em_mast_chk_list->emp_check_list_status = $request->from_11_chk;
            $em_mast_chk_list->save();
        }


        if ($request->hasFile('Character_certificate')) {
            $em_mast_chk_list = new EmployeeMasterChecklist();
            $em_mast_chk_list->emp_id = $emp_id;
            $em_mast_chk_list->emp_doc_name = 'Character certificate';
            $em_mast_chk_list->doc_path = $request->Character_certificate->store('Character_certificate', 'public');
            $em_mast_chk_list->emp_check_list_status = $request->char_cert_chk;
            $em_mast_chk_list->save();
        } elseif ($request->char_cert_chk == 1) {

            $em_mast_chk_list = new EmployeeMasterChecklist();
            $em_mast_chk_list->emp_id = $emp_id;
            $em_mast_chk_list->emp_doc_name = 'Character certificate';
            $em_mast_chk_list->emp_check_list_status = $request->char_cert_chk;
            $em_mast_chk_list->save();
        }

        if ($request->hasFile('photograph')) {
            $em_mast_chk_list = new EmployeeMasterChecklist();
            $em_mast_chk_list->emp_id = $emp_id;
            $em_mast_chk_list->emp_doc_name = 'photograph';
            $em_mast_chk_list->doc_path = $request->photograph->store('photograph', 'public');
            $em_mast_chk_list->emp_check_list_status = $request->photo_chk;
            $em_mast_chk_list->save();
        } elseif ($request->photo_chk == 1) {

            $em_mast_chk_list = new EmployeeMasterChecklist();
            $em_mast_chk_list->emp_id = $emp_id;
            $em_mast_chk_list->emp_doc_name = 'photograph';
            $em_mast_chk_list->emp_check_list_status = $request->photo_chk;
            $em_mast_chk_list->save();
        }
    }

    /**
     *check file for update meter-reader
     *
     */
    private function chkFileInTableAndDelete(Request $request, $emp_master_chk_list = null)
    {
        if ($emp_master_chk_list != null) {
            $emp_chklist_details = collect($emp_master_chk_list);
            $doc_resume = $emp_chklist_details->where('emp_doc_name', 'resume')->first();
            $doc_address_proof = $emp_chklist_details->where('emp_doc_name', 'address proof')->all();
            $doc_photograph = $emp_chklist_details->where('emp_doc_name', 'photograph')->first();
            $doc_pan = $emp_chklist_details->where('emp_doc_name', 'pan/driving card')->first();
            $doc_uan = $emp_chklist_details->where('emp_doc_name', 'uan card')->first();

            $doc_offer = $emp_chklist_details->where('emp_doc_name', 'offer')->all();
            $doc_pay_sleep = $emp_chklist_details->where('emp_doc_name', 'pay sleep')->all();

            $doc_esi_form_1 = $emp_chklist_details->where('emp_doc_name', 'esi form 1')->first();
            $doc_epf_form_2 = $emp_chklist_details->where('emp_doc_name', 'epf form 2')->first();
            $doc_epf_form_11 = $emp_chklist_details->where('emp_doc_name', 'epf form 11')->first();
            $doc_Character_certificate = $emp_chklist_details->where('emp_doc_name', 'Character certificate')->first();
            $doc_aadhar_card = $emp_chklist_details->where('emp_doc_name', 'aadhar card')->first();
            $doc_academic_mark_sheet = $emp_chklist_details->where('emp_doc_name', 'academic mark sheet')->all();
            //delete all employee docx
            //$emp_master_chk_list_id

            //delete resume
            if ($request->hasFile('resume') && isset($doc_resume)) {
                $this->deleteFile($doc_resume);
                // $list[] = $doc_resume->id;
                $list[] = $doc_resume->id;
            }

            //delete addr_proff
            if ($request->hasFile('addr_proff') && isset($doc_address_proof)) {
                foreach ($doc_address_proof as $key => $item) {
                    $this->deleteFile($item);
                    $list[] = $item->id;
                }
            }

            //delete pan_driving_card
            if ($request->hasFile('pan_driving_card') && isset($doc_pan)) {
                $this->deleteFile($doc_pan);
                $list[] = $doc_pan->id;
            }

            //delete uan_card
            if ($request->hasFile('uan_card') && isset($doc_uan)) {
                $this->deleteFile($doc_uan);
                $list[] = $doc_uan->id;
            }

            //delete offer_realese_letter
            if ($request->hasFile('offer_realese_letter') && isset($doc_offer)) {
                foreach ($doc_offer as $key => $item) {
                    $this->deleteFile($item);
                    $list[] = $item->id;
                }
            }

            //delete payslip
            if ($request->hasFile('payslip') && isset($doc_pay_sleep)) {
                foreach ($doc_pay_sleep as $key => $item) {
                    $this->deleteFile($item);
                    $list[] = $item->id;
                }
            }

            //delete esi_form_1
            if ($request->hasFile('esi_form_1') && isset($doc_esi_form_1)) {
                $this->deleteFile($doc_esi_form_1);
                $list[] = $doc_esi_form_1->id;
            }

            //delete epf_form_2
            if ($request->hasFile('epf_form_2') && isset($doc_epf_form_2)) {
                $this->deleteFile($doc_epf_form_2);
                $list[] = $doc_epf_form_2->id;
            }

            //delete epf_form_11
            if ($request->hasFile('epf_form_11') && isset($doc_epf_form_11)) {
                $this->deleteFile($doc_epf_form_11);
                $list[] = $doc_epf_form_11->id;
            }

            //delete Character_certificate
            if ($request->hasFile('Character_certificate') && isset($doc_Character_certificate)) {
                $this->deleteFile($doc_Character_certificate);
                $list[] = $doc_Character_certificate->id;
            }

            //delete photograph
            if ($request->hasFile('photograph') && isset($doc_photograph)) {
                $this->deleteFile($doc_photograph);
                $list[] = $doc_photograph->id;
            }

            //delete aadhar_card
            if ($request->hasFile('aadhar_card') && isset($doc_aadhar_card)) {
                $this->deleteFile($doc_aadhar_card);
                $list[] = $doc_aadhar_card->id;
            }

            //delete academic_mark_sheet
            if ($request->hasFile('academic_mark_sheet') && isset($doc_academic_mark_sheet)) {
                foreach ($doc_academic_mark_sheet as $key => $item) {
                    $this->deleteFile($item);
                    $list[] = $item->id;
                }
            }
            if (isset($list)) {

                //dd($emp_master_chk_list_id);
                // dd($list);
                EmployeeMasterChecklist::destroy($list);
            }
        }
    }

    private function deleteFile($param)
    {
        Storage::disk('public')->delete($param->doc_path);
        // return $this;
    }

    /**
     * send mail to admin
     */
    private function sendMail()
    {
        $objDemo = new \stdClass();
        $objDemo->demo_one = 'Demo One Value';
        $objDemo->demo_two = 'Demo Two Value';
        $objDemo->sender = 'Sujanix IT Department';
        $objDemo->receiver = 'ReceiverUserName';

        Mail::to("admin@sujanix.com")->send(new MeterReaderJoined($objDemo));
    }

    /**
     * create office name
     *
     * @param Request $request
     */
    private function createOfficeName(Request $request)
    {
        $this->employee->office_name = $request->proj_name . '-' . $request->zone_name . '-' . $request->circle_name . '-' . $request->division_name . '-' . $request->sub_division_name;
        return $this;
    }
    /**
     * add personal details from meter reader
     *
     * @param Request $request
     */
    private function personalDetails(Request $request)
    {
        // dd($request->all());
        $this->employee->office_id = $request->office_id;
        $this->employee->desig_id = $request->desig_id;
        $this->employee->salary_group_id = $request->salary_group_id;
        $this->employee->employee_uniq_id = $request->employee_uniq_id;
        $this->employee->emp_code = $request->emp_code;
        $this->employee->emp_name = $request->emp_name;
        $this->employee->emp_gender = $request->emp_gender;
        $this->employee->emp_doj = date('d-m-Y',strtotime(substr($request->emp_doj,0,15)));

        $this->employee->emp_aadhar_number = $request->emp_aadhar_number;
        $this->employee->emp_pan_number = $request->emp_pan_number;
        $this->employee->emp_dob = date('d-m-Y',strtotime(substr($request->emp_dob,0,15)));
        $this->employee->emp_add_line_one = $request->emp_add_line_one;
        $this->employee->emp_add_line_two = $request->emp_add_line_two;
        return $this;
    }

    /**
     * add contact no, blood group, EmailId
     *
     * @param Request $request
     */
    private function personalEmergencyDetails(Request $request)
    {
        // dd($request->all());
        $this->employee->emp_contact_number = $request->emp_contact_number;
        $this->employee->emp_blood_group = $request->emp_blood_group;
        $this->employee->emp_mail_id = $request->emp_mail_id;
        return $this;
    }

    /**
     * add bank details
     *
     * @param Request $request
     */
    private function bankDetails(Request $request)
    {
        $this->employee->is_sbi_account = $request->is_sbi_account;
        // $this->employee->emp_passbook_image = $request->emp_passbook_image;
        $this->employee->emp_bank_acc_number = $request->emp_bank_acc_number;
        $this->employee->emp_bank_ifsc_code = $request->emp_bank_ifsc_code;
        $this->employee->emp_bank_branch_name = $request->emp_bank_branch_name;
        $this->employee->emp_ref_name = $request->emp_ref_name;
        $this->employee->emp_ref_number = $request->emp_ref_number;
        return $this;
    }

    /**
     * add bank details
     *
     * @param Request $request
     */
    private function familyDetails(Request $request)
    {
        $this->employee->emp_father_name = $request->emp_father_name;
        $this->employee->emp_father_occupation = $request->emp_father_occupation;
        $this->employee->emp_father_number = $request->emp_father_number;

        $this->employee->emp_mother_name = $request->emp_mother_name;
        $this->employee->emp_mother_occupation = $request->emp_mother_occupation;
        $this->employee->emp_mother_number = $request->emp_mother_number;

        $this->employee->emp_emerg_name = $request->emp_emerg_name;
        $this->employee->emp_emerg_number = $request->emp_emerg_number;
        $this->employee->emp_emerg_rship = $request->emp_emerg_rship;
        $this->employee->emp_emerg_email = $request->emp_emerg_email;
        return $this;
    }

    /**
     * add academic details
     *
     * @param Request $request
     */
    private function academicDetails(Request $request)
    {
        $this->employee->emp_tenth_regular = $request->emp_tenth_regular;
        $this->employee->emp_tenth_inst = $request->emp_tenth_inst;
        $this->employee->emp_tenth_year = $request->emp_tenth_year;
        $this->employee->emp_tenth_percent = $request->emp_tenth_percent;

        $this->employee->emp_twelth_regular = $request->emp_twelth_regular;
        $this->employee->emp_twelth_inst = $request->emp_twelth_inst;
        $this->employee->emp_twelth_year = $request->emp_twelth_year;
        $this->employee->emp_twelth_percent = $request->emp_twelth_percent;

        $this->employee->emp_degree_regular = $request->emp_degree_regular;
        $this->employee->emp_degree_inst = $request->emp_degree_inst;
        $this->employee->emp_degree_year = $request->emp_degree_year;
        $this->employee->emp_degree_percent = $request->emp_degree_percent;
        $this->employee->emp_addnl_qual = $request->emp_addnl_qual;
        return $this;
    }

    /**
     * add experience details
     *
     * @param Request $request
     */
    private function experienceDetails(Request $request)
    {
        $this->employee->emp_exp_org_name = $request->emp_exp_org_name;
        $this->employee->emp_exp_org_exp = $request->emp_exp_org_exp;
        $this->employee->emp_exp_desg = $request->emp_exp_desg;
        $this->employee->emp_exp_years = $request->emp_exp_years;
        return $this;
    }

    /**
     * add Professional Referances
     *
     * @param Request $request
     */
    private function professionalReferances(Request $request)
    {
        $this->employee->emp_prof_ref_name = $request->emp_prof_ref_name;
        $this->employee->emp_prof_ref_number = $request->emp_prof_ref_number;
        $this->employee->emp_prof_ref_occup = $request->emp_prof_ref_occup;
        return $this;
    }

    /**
     * add document collection check list 1
     *
     * @param Request $request
     */
    private function doc_chk_list(Request $request, $emp_id)
    {
        // dd($request->all());
        if ($request->resume_chk == 'true') {

            $em_mast_chk_list = new EmployeeMasterChecklist();
            $em_mast_chk_list->emp_id = $emp_id;
            $em_mast_chk_list->emp_doc_name = 'resume';
            $em_mast_chk_list->emp_check_list_status = $request->resume_chk;
            $em_mast_chk_list->save();
        }

        if ($request->add_chk == 'true') {
            $em_mast_chk_list = new EmployeeMasterChecklist();
            $em_mast_chk_list->emp_id = $emp_id;
            $em_mast_chk_list->emp_doc_name = 'address proof';
            $em_mast_chk_list->emp_check_list_status = $request->add_chk;
            $em_mast_chk_list->save();
        }

        if ($request->pan_chk == 'true') {

            $em_mast_chk_list = new EmployeeMasterChecklist();
            $em_mast_chk_list->emp_id = $emp_id;
            $em_mast_chk_list->emp_doc_name = 'pan/driving card';
            $em_mast_chk_list->emp_check_list_status = $request->pan_chk;
            $em_mast_chk_list->save();
        }

        if ($request->aadahar_chk == 'true') {

            $em_mast_chk_list = new EmployeeMasterChecklist();
            $em_mast_chk_list->emp_id = $emp_id;
            $em_mast_chk_list->emp_doc_name = 'aadhar card';
            $em_mast_chk_list->emp_check_list_status = $request->aadahar_chk;
            $em_mast_chk_list->save();
        }


        if ($request->mk_sheet_chk == 'true') {
            $em_mast_chk_list = new EmployeeMasterChecklist();
            $em_mast_chk_list->emp_id = $emp_id;
            $em_mast_chk_list->emp_doc_name = 'academic mark sheet';
            $em_mast_chk_list->emp_check_list_status = $request->mk_sheet_chk;
            $em_mast_chk_list->save();
        }

        if ($request->uan_chk == 'true') {

            $em_mast_chk_list = new EmployeeMasterChecklist();
            $em_mast_chk_list->emp_id = $emp_id;
            $em_mast_chk_list->emp_doc_name = 'uan card';
            $em_mast_chk_list->emp_check_list_status = $request->uan_chk;
            $em_mast_chk_list->save();
        }

        if ($request->offer_lealese == 'true') {
            $em_mast_chk_list = new EmployeeMasterChecklist();
            $em_mast_chk_list->emp_id = $emp_id;
            $em_mast_chk_list->emp_doc_name = 'offer';
            $em_mast_chk_list->emp_check_list_status = $request->offer_lealese;
            $em_mast_chk_list->save();
        }

        if ($request->payslip_chk == 'true') {
            $em_mast_chk_list = new EmployeeMasterChecklist();
            $em_mast_chk_list->emp_id = $emp_id;
            $em_mast_chk_list->emp_doc_name = 'pay sleep';
            $em_mast_chk_list->emp_check_list_status = $request->payslip_chk;
            $em_mast_chk_list->save();
        }

        if ($request->from_1_chk == 'true') {

            $em_mast_chk_list = new EmployeeMasterChecklist();
            $em_mast_chk_list->emp_id = $emp_id;
            $em_mast_chk_list->emp_doc_name = 'esi form 1';
            $em_mast_chk_list->emp_check_list_status = $request->from_1_chk;
            $em_mast_chk_list->save();
        }

        if ($request->from_2_chk == 'true') {

            $em_mast_chk_list = new EmployeeMasterChecklist();
            $em_mast_chk_list->emp_id = $emp_id;
            $em_mast_chk_list->emp_doc_name = 'epf form 2';
            $em_mast_chk_list->emp_check_list_status = $request->from_2_chk;
            $em_mast_chk_list->save();
        }

        if ($request->from_11_chk == 'true') {

            $em_mast_chk_list = new EmployeeMasterChecklist();
            $em_mast_chk_list->emp_id = $emp_id;
            $em_mast_chk_list->emp_doc_name = 'epf form 11';
            $em_mast_chk_list->emp_check_list_status = $request->from_11_chk;
            $em_mast_chk_list->save();
        }

        if ($request->char_cert_chk == 'true') {

            $em_mast_chk_list = new EmployeeMasterChecklist();
            $em_mast_chk_list->emp_id = $emp_id;
            $em_mast_chk_list->emp_doc_name = 'Character certificate';
            $em_mast_chk_list->emp_check_list_status = $request->char_cert_chk;
            $em_mast_chk_list->save();
        }

        if ($request->photo_chk == 'true') {

            $em_mast_chk_list = new EmployeeMasterChecklist();
            $em_mast_chk_list->emp_id = $emp_id;
            $em_mast_chk_list->emp_doc_name = 'photograph';
            $em_mast_chk_list->emp_check_list_status = $request->photo_chk;
            $em_mast_chk_list->save();
        }
    }

    /**
     * add document collection check list delete
     *
     * @param Request $request
     */
    private function doc_chk_list_delete(Request $request, $emp_master_chk_list = null)
    {
        foreach ($emp_master_chk_list as $key => $value) {
            $list[] = $value->id;
        }
        if (isset($list)) {
            EmployeeMasterChecklist::destroy($list);
        }
    }

    private function mRCount()
    {
        $mr_active_count = EmployeeMaster::where('emp_flag', 0)->count();
        $mr_inactive_count = EmployeeMaster::onlyTrashed()->where('emp_flag', 0)->count();
        return ['active_mr' => $mr_active_count, 'inactive_mr' => $mr_inactive_count];
    }
}
