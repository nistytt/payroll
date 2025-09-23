<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\PayrollProcess;
use App\Office;
use App\Circle;
use App\Zone;
use App\Division;
use App\SalaryCompany;
use App\EmployeeMaster;
use App\Helpers\Helper;
use App\Helpers\PermissionHelper;
use App\PayrollProcessComp;
use App\payrollProcessHistory;
use App\PayrollStatusLogic;
use App\PayrollUpload;
use App\SalaryGroup;
// use App\EmployeePaymentStatus;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Writer\Xls;
use DB;
use Auth;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use Validator;

class PayrollProcessController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        ini_set("memory_limit", "-1");
        ini_set('max_execution_time', 0);
        ini_set("pcre.backtrack_limit", "50000000");
    }

    private function payrollFilter(Request $request)
    {
        $start_months = ['April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
        $end_months = ['January', 'February', 'March'];
        $payroll = PayrollUpload::orderBy('id', 'desc');

        // if (isset($request->date_from) && $request->date_from != null) {
        //     $payroll = $payroll->whereDate('created_at', '>=', $request->date_from);
        // }

        // if (isset($request->date_to) && $request->date_to != null) {
        //     $payroll = $payroll->whereDate('created_at', '<=', $request->date_to);
        // }

        if (isset($request->salary_group) && $request->salary_group != null) {
            $payroll = $payroll->where('salary_group_id', $request->salary_group);
        }

        if (isset($request->pay_year) && $request->pay_year != null) {
            $year = explode('-', $request->pay_year); //emp_payyear
            $payroll = $payroll->where(function ($query) use ($year, $start_months) {
                $query->where('emp_payyear', $year[0]);
                $query->whereIn('emp_paymonth', $start_months);
            })
                ->orWhere(function ($query) use ($year, $end_months) {
                    $query->where('emp_payyear', $year[1]);
                    $query->whereIn('emp_paymonth', $end_months);
                });
        }

        if (isset($request->pay_month) && $request->pay_month != null) {
            $payroll = PayrollUpload::whereIn('id', $payroll->get()->pluck('id')->toArray())->where('emp_paymonth', $request->pay_month);
        }
        return $payroll;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        PermissionHelper::check(["payroll-submit"]);
        $ids = $this->payrollFilter($request)->get()->pluck('id')->toArray();
        $payroll = PayrollUpload::with(['user'])->whereIn('id', $ids)->whereNull('action')->get();
        return view('payroll_process.payroll_pro_list', compact('payroll'));
    }

    /**
     * Display a listing of the approveView.
     *
     * @return \Illuminate\Http\Response
     */
    public function approveView(Request $request)
    {
        PermissionHelper::check(["payroll-approve-payroll"]);
        $ids = $this->payrollFilter($request)->get()->pluck('id')->toArray();
        $payroll = PayrollUpload::with(['user'])->whereIn('id', $ids)->whereNotNull('action')->whereNull('bank_status')->orderBy('id', 'desc')->get();
        return view('payroll_process.payroll_pro_list_approve', compact('payroll'));
    }

    /**
     * reject request
     */
    public function rejectApprove($id)
    {
        PayrollUpload::where('id', $id)->update([
            'action' => 'R'
        ]);
        return redirect()->back()->with('success', 'Reject status successfully Updated.');
    }

    /**
     * Approve request for bank Upload
     */
    public function approveTobankUpload($id)
    {
        PayrollUpload::where('id', $id)->update([
            'bank_status' => 1,
            'approved_by' => Auth::user()->id
        ]);
        return redirect()->back()->with('success', 'Approved Successfully.');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        PermissionHelper::check(["payroll-upload"]);
        $office_lists = Office::all();
        $salary_groups = SalaryGroup::all()->toArray();
        foreach ($salary_groups as $key => $value) {
            $salary_groups[$key]['emp_active'] = EmployeeMaster::where('salary_group_id', $value['salary_id'])->count();
            $salary_groups[$key]['emp_deactive'] = EmployeeMaster::onlyTrashed()->where('salary_group_id', $value['salary_id'])->count();
        }

        $project_lists = Office::select('emp_proj_name')->groupBy('emp_proj_name')->get();
        $data = $this->upload_download_count();
        $header_title = "Payroll Process";
        return view('payroll_process.payroll_pro_create', compact('office_lists', 'project_lists', 'salary_groups', 'header_title', 'data'));
    }

    /**
     * load to db
     */
    public function loadPayrollProcess(Request $request)
    {
        try {

            DB::commit();
        } catch (\Illuminate\Database\QueryException $e) {
            DB::rollBack();
            return response()->json(['errors' => $e->getMessage()]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['errors' => $e->getMessage()]);
        }
        return redirect()->back()->with('success', 'Data successfully Updated.');
    }

    /**
     * Store a newly created resource in sto
     */
    public function store(Request $request)
    {
        $project_nm = '';
        // PermissionHelper::check(["payroll-process"]);
        try {

            $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
            $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($request->upload_file);
            $sheet_data = $spreadsheet->getActiveSheet()->toArray(null, true, true, true);
            $writer_sheet = $spreadsheet->getActiveSheet();
            $status = 'U';
            $check_error = false;

            array_shift($sheet_data);
            array_shift($sheet_data);
            $raw_data = $sheet_data;

            $salary_groups = SalaryGroup::all();
            $supply_office = Office::all();
            /**
             * all validation goes here
             */
            foreach ($sheet_data as $key => $value) {
                $value['AG'] = strtolower(trim($value['AG']));
                $value['C'] = trim($value['C']);
                $sheet_data[$key]['AG'] = $value['AG'];
                $sheet_data[$key]['C'] = $value['C'];
                if ($value['A'] == null && $value['B'] == null && $value['C'] == null) {
                    continue;
                }
                /**
                 * salary group verify
                 */
                $salary_groups_id = $salary_groups->where('group_name', $value['B'])->where('salary_id', $request->salary_group_id)->first();
                if (empty($salary_groups_id)) {
                    $this->processUploadHistory($project_nm, 'f');
                    return response()->json(['errors' =>  'Salary group missmatch', 'u_d_count' => $this->upload_download_count()], 400);
                }
                /**
                 * suppy office verify
                 */
                $supply_office_id = $supply_office->where('emp_office_name', $value['D'])->first();

                /**
                 * salary group verify
                 */
                $emp_check = EmployeeMaster::withTrashed()->where([
                    ['employee_uniq_id', $value['C']],
                    // ['emp_name', $value['E']],
                    // ['emp_aadhar_number', $value['H']],
                    // ['emp_uan_no', $value['I']],
                    // ['emp_esic_no', $value['J']],
                ])->first();

                /**
                 * if employee error
                 */
                if (!empty($emp_check)) {
                    /**
                     * Employee Name error
                     */
                    if ($emp_check->emp_name != $value['E']) {
                        $check_error = true;
                        $writer_sheet->getStyle('E' . ($key + 3))
                            ->getFill()
                            ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                            ->getStartColor()->setARGB('FFFF0000');
                    }

                    /**
                     * Employee Aadher no error
                     */
                    if ($emp_check->emp_aadhar_number != $value['H']) {
                        $check_error = true;
                        $writer_sheet->getStyle('H' . ($key + 3))
                            ->getFill()
                            ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                            ->getStartColor()->setARGB('FFFF0000');
                    }

                    /**
                     * Employee status
                     */
                    if (!isset($value['AG']) || $value['AG'] == null) {
                        $check_error = true;
                        $writer_sheet->getStyle('AG' . ($key + 3))
                            ->getFill()
                            ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                            ->getStartColor()->setARGB('FFFF0000');
                    }

                    /**
                     * net pay ammount
                     */
                    if (!isset($value['AF']) || $value['AF'] < 0) {
                        $check_error = true;
                        $writer_sheet->getStyle('AF' . ($key + 3))
                            ->getFill()
                            ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                            ->getStartColor()->setARGB('FFFF0000');
                    }

                    /**
                     * Employee status
                     */
                    if (isset($value['AG']) && isset($value['AF']) && $value['AG'] == 'z' && (int) $value['AF'] > 0) {
                        $check_error = true;
                        $writer_sheet->getStyle('AF' . ($key + 3) . ':AG' . ($key + 3))
                            ->getFill()
                            ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                            ->getStartColor()->setARGB('FFFF0000');
                    }

                    /**
                     * Employee EPF error
                     */
                    // if ($emp_check->emp_uan_no != $value['I']) {
                    //     $check_error = true;
                    //     $writer_sheet->getStyle('I' . ($key + 3))
                    //         ->getFill()
                    //         ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                    //         ->getStartColor()->setARGB('FFFF0000');
                    // }

                    /**
                     * Employee ESIC error
                     */
                    // if ($emp_check->emp_esic_no != $value['J']) {
                    //     $check_error = true;
                    //     $writer_sheet->getStyle('J' . ($key + 3))
                    //         ->getFill()
                    //         ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                    //         ->getStartColor()->setARGB('FFFF0000');
                    // }

                    /**
                     * Employee bank acc no error
                     */
                    // if ($emp_check->emp_bank_acc_number != $value['K']) {
                    //     $check_error = true;
                    //     $writer_sheet->getStyle('K' . ($key + 3))
                    //         ->getFont()->getColor()->setARGB(\PhpOffice\PhpSpreadsheet\Style\Color::COLOR_RED);
                    // ->getFill()
                    //         ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                    //         ->getStartColor()->setARGB('FFFF0000');
                    // }

                    /**
                     * if salary error
                     */
                    // if (empty($salary_groups_id) || $emp_check->salary_group_id != $salary_groups_id->salary_id) {
                    //     $check_error = true;
                    //     $writer_sheet->getStyle('B' . ($key + 3))
                    //         ->getFont()->getColor()->setARGB(\PhpOffice\PhpSpreadsheet\Style\Color::COLOR_RED);
                    // ->getFill()
                    //         ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                    //         ->getStartColor()->setARGB('FFFF0000');
                    // }

                    /**
                     * if office error
                     */
                    if (empty($supply_office_id) || $emp_check->office_id != $supply_office_id->emp_office_id) {
                        $check_error = true;
                        $writer_sheet->getStyle('D' . ($key + 3))
                            ->getFill()
                            ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                            ->getStartColor()->setARGB('FFFF0000');
                    }
                } else {
                    $check_error = true;
                    $writer_sheet->getStyle('C' . ($key + 3))
                        ->getFill()
                        ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                        ->getStartColor()->setARGB('FFFF0000');
                }
            }


            /**
             * error excel generation
             */
            if ($check_error == true) {
                $status = 'E';
                $writer = new Xlsx($spreadsheet);

                ob_start();
                $writer->save('php://output');
                $content = ob_get_contents();
                ob_end_clean();

                $path = 'excels/' . time() . '.xlsx';
                Storage::disk('public')->put($path, $content);
                $error_file_path = 'public/' . $path;
                // return Storage::download($error_file_path);
            } else {
                $error_file_path = null;
            }


            /**
             * pay_upload_id gen
             */
            $pay_upload_id = 1;
            $pay_id = PayrollUpload::orderBy('id', 'desc')->first();
            if (!empty($pay_id)) {
                $pay_upload_id = $pay_id->pay_upload_id + 1;
            }

            /**
             * project name
             */
            $project_nm = $raw_data[0]['B'];

            /**
             * total pay able
             */
            $only_paid = array_sum(array_column(collect($sheet_data)->where('AG', 'p')->toArray(), 'AF'));

            /**
             * total pay able sbi and non sbi
             */
            $all_ids = array_column(collect($sheet_data)->where('AG', 'p')->where('AG', 'p')->toArray(), 'C');

            $sbi_paid_ids = EmployeeMaster::whereIn('employee_uniq_id', $all_ids)->where('is_sbi_account', 'yes')->pluck('employee_uniq_id');
            $only_sbi_paid = array_sum(array_column(collect($sheet_data)->whereIn('C', $sbi_paid_ids)->toArray(), 'AF'));

            $non_sbi_paid_ids = EmployeeMaster::whereIn('employee_uniq_id', $all_ids)->where('is_sbi_account', 'no')->pluck('employee_uniq_id');
            $only_non_sbi_paid = array_sum(array_column(collect($sheet_data)->whereIn('C', $non_sbi_paid_ids)->toArray(), 'AF'));


            DB::beginTransaction();
            PayrollUpload::create([
                'pay_upload_id' => $pay_upload_id,
                'emp_paymonth' => $request->emp_paymonth,
                'emp_payyear' => $request->emp_payyear,
                'uploaded_by' => Auth::user()->id,
                'uploded_date' => date("d-m-Y H:i:s"),
                'project' => !empty($supply_office_id) ? $supply_office_id->emp_proj_name : 'error',
                'salary_group' => $raw_data[0]['B'],
                'salary_group_id' => $request->salary_group_id,
                'error_file' => $error_file_path,
                'uploaded_file' => $request->file('upload_file')->storeAs('public/excels', time() . $request->file('upload_file')->getClientOriginalName()),
                'status' => $status,
                'total_amount_to_be_paid' => $only_paid,
                'total_amount_uploaded_to_bank' => json_encode(['only_sbi_paid' => $only_sbi_paid, 'only_non_sbi_paid' => $only_non_sbi_paid], true),
                'total_amount_uploaded' => array_sum(array_column($sheet_data, 'AF')),
                'data_json' => json_encode($sheet_data, true),
                'action' => null
            ]);

            if ($check_error == true) {
                $this->processUploadHistory($project_nm, 'f');
                DB::commit();
                return response()->json(['errors' => 'Faild to Upload. Please check.', 'u_d_count' => $this->upload_download_count()], 400);
            } else {
                $this->processUploadHistory($project_nm, 's');
            }

            DB::commit();
            return response()->json(['success' => 'Payroll saved successfully!', 'u_d_count' => $this->upload_download_count()], 200);
        } catch (\Illuminate\Database\QueryException $e) {
            DB::rollBack();
            $this->processUploadHistory($project_nm, 'f');
            return response()->json(['errors' => $e->getMessage() . 'Something Went wrong Unable to upload', 'u_d_count' => $this->upload_download_count()], 400);
        } catch (\Exception $e) {
            DB::rollBack();
            $this->processUploadHistory($project_nm, 'f');
            return response()->json(['errors' => $e->getMessage() . 'Something Went wrong Unable to upload', 'u_d_count' => $this->upload_download_count()], 400);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        PayrollUpload::where('id', $id)->update([
            'action' => 'S'
        ]);
        return redirect()->back()->with('success', 'Submitted successfully.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        PayrollUpload::destroy($id);
        return redirect()->back()->with('success', 'Deleted successfully.');
    }

    /**
     * payroll upload destroy
     */
    public function parrollUploadDelete($id)
    {
        PayrollUpload::destroy($id);
        return redirect()->back()->with('success', 'Deleted successfully.');
    }

    private function processUploadHistory($proj_name, $status)
    {
        $pay_roll_process = new payrollProcessHistory;
        $pay_roll_process->project_name = $proj_name;
        $pay_roll_process->download_upload = 'u';
        $pay_roll_process->status = $status;
        $pay_roll_process->insert_timestamp = date('Y-m-d H:i:s');
        $pay_roll_process->user_id = Auth::user()->id;
        $pay_roll_process->save();
    }

    private function upload_download_count()
    {
        $download_count = payrollProcessHistory::where('download_upload', 'd')->count();
        $upload_count = payrollProcessHistory::where('download_upload', 'u')->count();
        return $data = array('download_count' => $download_count, 'upload_count' => $upload_count);
    }

    /**
     * Display a listing of the bankUpload.
     *
     * @return \Illuminate\Http\Response
     */
    public function bankUpload(Request $request)
    {
        PermissionHelper::check(["payroll-bank-upload-generation"]);
        $ids = $this->payrollFilter($request)->get()->pluck('id')->toArray();
        $payroll = PayrollUpload::with(['user', 'approved'])->whereIn('id', $ids)->whereNotNull('bank_status')->orderBy('id', 'desc')->get();
        return view('payroll_process.bank_upload', compact('payroll'));
    }

    /**
     * bank Upload Generate
     * set count start and count end.  from data json feild
     */
    public function bankUploadGenerate($id)
    {
        PermissionHelper::check(["payroll-bank-upload-generation"]);
        try {
            $last_count = PayrollUpload::where([['bank_status', 2]])->max('count_end') ?? 0;
            // dd($last_count);
            /**
             * input serial no
             */
            $raw_data = json_decode(PayrollUpload::where('id', $id)->first()->data_json, true);
            $employee_payroll_ids = array_column($raw_data, 'C');

            $totalCountData = count(Arr::where($raw_data, function ($value1, $key1) {
                return strtolower($value1['AG']) == 'p';
            }));


            PayrollUpload::where('id', $id)->update([
                'bank_status' => 2,
                'count_start' => $last_count + 1,
                'count_end' => $last_count + $totalCountData,
            ]);

            /**
             * search for employee
             */
            $emp_data = EmployeeMaster::withTrashed()->whereIn('employee_uniq_id', $employee_payroll_ids)
                ->get()
                ->groupBy('is_sbi_account');
            $counter = $last_count + 1;
            $main_data = [];

            foreach (isset($emp_data['yes']) ? $emp_data['yes'] : [] as $key => $value) {
                $filtered = array_values(Arr::where($raw_data, function ($value1, $key1) use ($value) {
                    return $value->employee_uniq_id == $value1['C'];
                }));

                if (trim(strtolower($filtered[0]['AG'])) == 'p') {
                    $filtered[0]['serial_no'] = $counter;
                    $main_data[] = $filtered[0];
                    $counter++;
                } else {
                    $main_data[] = $filtered[0];
                }
            }

            foreach (isset($emp_data['no']) ? $emp_data['no'] : [] as $key => $value) {
                $filtered = array_values(Arr::where($raw_data, function ($value1, $key1) use ($value) {
                    return $value->employee_uniq_id == $value1['C'];
                }));
                if (trim(strtolower($filtered[0]['AG'])) == 'p') {
                    $filtered[0]['serial_no'] = $counter;
                    $main_data[] = $filtered[0];
                    $counter++;
                } else {
                    $main_data[] = $filtered[0];
                }
            }

            DB::beginTransaction();
            PayrollUpload::where('id', $id)->update([
                // 'bank_status' => 2,
                // 'count_start' => $last_count + 1,
                // 'count_end' => $counter - 1,
                'data_json' => json_encode($main_data, true)
            ]);

            $this->uploadHoldAndZerosalary($id);
            DB::commit();
        } catch (\Illuminate\Database\QueryException $e) {
            DB::rollBack();
            PayrollUpload::where('id', $id)->update([
                'bank_status' => 1,
                'count_start' => null,
                'count_end' => null,
            ]);
            return redirect()->back()->with('error', 'Please Try Again.');
        } catch (\Exception $e) {
            DB::rollBack();
            PayrollUpload::where('id', $id)->update([
                'bank_status' => 1,
                'count_start' => null,
                'count_end' => null,
            ]);
            return redirect()->back()->with('error', 'Failed.');
        }
        return redirect()->back()->with('success', 'Successfully Generated.');
    }

    private function uploadHoldAndZerosalary($id)
    {
        $payroll_data = PayrollUpload::with('salary_group_data.bank_master')->where('id', $id)->first();
        $data = json_decode($payroll_data->data_json, true);

        $data_pay_ids = array_column($data, 'C');
        $data_acc_nocs = array_column($data, 'K');

        $employee = EmployeeMaster::withTrashed()->whereIn('employee_uniq_id', $data_pay_ids)->get();
        $process_status = PayrollStatusLogic::all();
        $comp_data = SalaryCompany::all();
        /**
         * process for others like hold and 0 salary
         */
        $data_oth = array_values(Arr::where($data, function ($value1, $key1) {
            return trim(strtolower($value1['AG'])) != 'p';
        }));
        foreach ($data_oth as $key => $value) {

            $status = 'paid';
            $status2 = 'Remitted';
            if (isset($value['AG']) && trim(strtolower($value['AG'])) == 'h') {
                $status = 'hold';
                $status2 = 'Hold';
            } elseif (isset($value['AG']) && trim(strtolower($value['AG'])) == 'z') {
                $status = 'zero';
                $status2 = 'Zero Salary';
            } elseif (isset($value['AG']) && trim(strtolower($value['AG'])) == 'a') {
                $status = 'accounts';
                $status2 = 'ACCOUNTS';
            }

            $employee_details =  $employee->where('employee_uniq_id', $value['C'])->first();
            $payrollProcess = PayrollProcess::updateOrCreate(
                [
                    'salary_group_id' => $payroll_data->salary_group_data->salary_id,
                    'emp_id' => $employee_details->emp_id,
                    'emp_paymonth' => $payroll_data->emp_paymonth,
                    'emp_payyear' => $payroll_data->emp_payyear,
                ],
                [
                    'salary_group_id' => $payroll_data->salary_group_data->salary_id,
                    'emp_id' => $employee_details->emp_id,
                    'emp_paymonth' => $payroll_data->emp_paymonth,
                    'emp_payyear' => $payroll_data->emp_payyear,
                    'salary_process_date' => $payroll_data->uploded_date,
                    'emp_billed_qty' => $value['F'],
                    'emp_no_days_present' => $value['G'],

                    /**
                     * status
                     */
                    'status' => $status,

                    'Payroll_upload_id' => $payroll_data->pay_upload_id,
                    // 'Payroll_upload_status' => 'Bank Reconciled',
                    'emp_name' => $value['E'],
                    'emp_net_pay' => $value['AF'],
                    'employee_bank_number' => $employee_details->emp_bank_acc_number,
                    'employee_bank_IFSC_code' => $employee_details->emp_bank_ifsc_code,
                    'Upload_Sys_date' => $payroll_data->uploded_date,
                    'Net_amount' => $value['AF'],

                    'employee_salary_group_id' => $payroll_data->salary_group_data->salary_id,
                    'Is_SBI' => $employee_details->is_sbi_account == 'yes' ? 'yes' : null,
                    'Is_Non_sbi' => $employee_details->is_sbi_account == 'no' ? 'Yes' : null,

                    'payroll_status' => $status2,
                ]
            );

            /**
             * payroll process comp data store
             */
            $process_id = $payrollProcess->id;

            foreach ($comp_data as $key => $value_comp) {
                PayrollProcessComp::updateOrCreate(
                    [
                        'process_id' => $process_id,
                        'comp_id' => $value_comp->comp_id,
                    ],
                    [
                        'process_id' => $process_id,
                        'comp_id' => $value_comp->comp_id,
                        'value' => $value[$value_comp->comp_position] ?? null,
                    ]
                );
            }
        }
    }

    /**
     * bank Upload sbi, non sbi download
     */
    public function downloadBankGen($id, $is_sbi)
    {
        $txt = null;
        $data = PayrollUpload::where('id', $id)->firstOrFail();
        $salary_group = $data->salary_group;
        $bank_details = SalaryGroup::with('bank_master')->where('group_name', $salary_group)->first();
        // dd($bank_details);
        if (!isset($bank_details->bank_master->bank_account_number)) {
            return redirect()->back()->with('error', 'Bank not selected for ' . $salary_group);
        }
        $employee_data = json_decode($data->data_json, true);
        // dd($employee_data);
        $employee_payroll_ids = array_column($employee_data, 'C');
        // dd($employee_payroll_ids);
        /**
         * search for employee
         */
        $emp_data = EmployeeMaster::withTrashed()->whereIn('employee_uniq_id', $employee_payroll_ids)
            ->get()
            ->groupBy('is_sbi_account');

        /**
         * check sbi or not
         */
        $check_sbi = null;
        if ($is_sbi == 'yes') {
            $emp_data = isset($emp_data['yes']) ? $emp_data['yes'] : [];
        } else {
            $check_sbi = 'NEFT';
            $emp_data = isset($emp_data['no']) ? $emp_data['no'] : [];
        }
        $date = date('d/m/Y');
        // dd($emp_data);
        $tot_amount = 0;
        $raw_slno = 0;
        foreach ($emp_data as $key => $value) {
            $filtered = array_values(Arr::where($employee_data, function ($value1, $key1) use ($value) {
                return $value->employee_uniq_id == $value1['C'];
            }));

            if (trim(strtolower($filtered[0]['AG'])) != 'p') {
                continue;
            }

            $amount = $filtered[0]['AF'] ?? 0;
            $tot_amount = $tot_amount + $amount;
            if ($raw_slno == 0) {
                $raw_slno = $filtered[0]['serial_no'];
            }
            // $comp_bank = $bank_details->bank_master->bank_account_number . "#" .
            //     $bank_details->bank_master->bank_uploaded_code . "#" .
            //     $date . "#" .
            //     $amount . "##" .
            //     $filtered[0]['serial_no'] . "#" .
            //     $bank_details->group_name . "_" . strtoupper(date('M')) . date('y') . "#" . $check_sbi . "\n";

            $emp_bank = $value->emp_bank_acc_number . "#" .
                ($is_sbi == 'yes' ? Helper::ifscTrim($value->emp_bank_ifsc_code) : $value->emp_bank_ifsc_code) . "#" .
                $date . "##" .
                $amount . "#" .
                $filtered[0]['serial_no'] . "#" .
                $bank_details->group_name . "_" . strtoupper(date('M')) . date('y') . "#" . $check_sbi . "\n";

            // $txt = $txt . $comp_bank . $emp_bank;
            $txt = $txt . $emp_bank;
        }
        $comp_bank = $bank_details->bank_master->bank_account_number . "#" .
            $bank_details->bank_master->bank_uploaded_code . "#" .
            $date . "#" .
            $tot_amount . "##" .
            $raw_slno . "#" .
            $bank_details->group_name . "_" . strtoupper(date('M')) . date('y') . "#" . $check_sbi . "\n";


        $txt = $comp_bank . $txt;

        $name = ($is_sbi == 'yes' ? 'sb' : 'nsb') . '_pid_' . $data->pay_upload_id . '_' . $bank_details->group_name . "_" . $data->emp_paymonth . "_" . $data->emp_payyear;
        $this->downloadTxt($txt, $name);
    }

    /**
     * download txt file
     */
    private function downloadTxt($data, $name)
    {
        $file = $name . '.txt';
        $destinationPath = public_path() . "/storage/bank_uploads/";
        if (!is_dir($destinationPath)) {
            mkdir($destinationPath, 0777, true);
        }
        File::put($destinationPath . $file, $data);
        response()->download($destinationPath . $file)->send();
        exit();
    }

    /**
     * bank Upload sbi, non sbi download
     */
    public function downloadBankGenExcel($id)
    {
        $txt = null;
        $data = PayrollUpload::where('id', $id)->firstOrFail();
        $salary_group = $data->salary_group;
        $bank_details = SalaryGroup::with('bank_master')->where('group_name', $salary_group)->first();

        if (!isset($bank_details->bank_master->bank_account_number)) {
            return redirect()->back()->with('error', 'Bank not selected for ' . $salary_group);
        }
        $employee_data = json_decode($data->data_json, true);
        $employee_payroll_ids = array_column($employee_data, 'C');

        /**
         * search for employee
         */
        $emp_data = EmployeeMaster::withTrashed()->whereIn('employee_uniq_id', $employee_payroll_ids)
            ->get();
        $date = date('d/m/Y');

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setCellValue('A1', 'Sl No');
        $sheet->setCellValue('B1', 'Payroll Id');
        $sheet->setCellValue('C1', 'Name');
        $sheet->setCellValue('D1', 'Bank serial No');
        $sheet->setCellValue('E1', 'Account No');
        $sheet->setCellValue('F1', 'Net Amount Pay');
        $count = 2;
        $counter = 1;
        foreach ($emp_data as $key => $value) {
            $filtered = array_values(Arr::where($employee_data, function ($value1, $key1) use ($value) {
                return $value->employee_uniq_id == $value1['C'];
            }));
            if (trim(strtolower($filtered[0]['AG'])) != 'p') {
                continue;
            }

            $sheet->setCellValue('A' . $count, $counter);
            $sheet->setCellValue('B' . $count, $value->employee_uniq_id);
            $sheet->setCellValue('C' . $count, $value->emp_name);
            $sheet->setCellValue('D' . $count, $filtered[0]['serial_no']);
            $sheet->setCellValue('E' . $count, $value->emp_bank_acc_number);
            $sheet->setCellValue('F' . $count, $filtered[0]['AF']);
            $count++;
            $counter++;
        }
        $filename = 'sbi_nsbi_pid_' . $data->pay_upload_id . '_' . $bank_details->group_name . "_" . $data->emp_paymonth . "_" . $data->emp_payyear . '.Xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename=' . $filename);
        header('Cache-Control: max-age=0');
        header('Cache-Control: max-age=1');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit();
    }

    public function downloadICICIBankGenExcel($id) {
        $txt = null;
        $data = PayrollUpload::where('id', $id)->firstOrFail();
        $salary_group = $data->salary_group;
        $bank_details = SalaryGroup::with('bank_master')->where('group_name', $salary_group)->first();

        if (!isset($bank_details->bank_master->bank_account_number)) {
            return redirect()->back()->with('error', 'Bank not selected for ' . $salary_group);
        }
        $employee_data = json_decode($data->data_json, true);
        $employee_payroll_ids = array_column($employee_data, 'C');

        $emp_data = EmployeeMaster::withTrashed()->whereIn('employee_uniq_id', $employee_payroll_ids)
            ->get();
        $date = strtoupper(date('d-M-Y'));

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setCellValue('A1', 'Debit Ac No ( In text)');
        $sheet->setCellValue('B1', 'Beneficiary Ac No ( In text)');
        $sheet->setCellValue('C1', 'Beneficiary Name ( In text)');
        $sheet->setCellValue('D1', 'Amt (In Number decimal place 2)');
        $sheet->setCellValue('E1', 'Pay Mod( In text)');
        $sheet->setCellValue('F1', 'Date( In text)');
        $sheet->setCellValue('G1', 'IFSC( In text)');
        $sheet->setCellValue('H1', 'Payable Location( In text)');
        $sheet->setCellValue('I1', 'Print Location( In text)');
        $sheet->setCellValue('J1', 'Bene Mobile No.( In text)');
        $sheet->setCellValue('K1', 'Bene Email ID( In text)');
        $sheet->setCellValue('L1', 'Bene add1( In text)');
        $sheet->setCellValue('M1', 'Bene add2( In text)');
        $sheet->setCellValue('N1', 'Bene add3( In text)');
        $sheet->setCellValue('O1', 'Bene add4( In text)');
        $sheet->setCellValue('P1', 'Add Details 1( In text)');
        $sheet->setCellValue('Q1', 'Add Details 2( In text)');
        $sheet->setCellValue('R1', 'Add Details 3( In text)');
        $sheet->setCellValue('S1', 'Add Details 4( In text)');
        $sheet->setCellValue('T1', 'Add Details 5( In text)');
        $sheet->setCellValue('U1', 'Remarks( In text)');
        $spreadsheet->getActiveSheet()->getStyle("A1:U1")->getFont()->setBold( true );
        $remark = $data['salary_group'] ."_". $data['emp_paymonth'] ."_SALARY_". $data['emp_payyear'];
        $count = 2;
        $counter = 1;
        foreach ($emp_data as $key => $value) {
            $filtered = array_values(Arr::where($employee_data, function ($value1, $key1) use ($value) {
                return $value->employee_uniq_id == $value1['C'];
            }));
            if (trim(strtolower($filtered[0]['AG'])) != 'p') {
                continue;
            }
            $sheet->setCellValueExplicit('A' . $count, '234005002195',\PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheet->setCellValueExplicit('B' . $count, $value->emp_bank_acc_number,\PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheet->setCellValue('C' . $count, strtoupper($value->emp_name));
            $sheet->setCellValue('D' . $count, $filtered[0]['AF']);
            $sheet->setCellValue('E' . $count, (preg_match("/ICIC/", $filtered[0]['L'])>0)? "I": "N");
            $sheet->setCellValue('F' . $count, $date);
            $sheet->setCellValue('G' . $count, $filtered[0]['L']);
            $sheet->setCellValue('H' . $count, '');
            $sheet->setCellValue('I' . $count, '');
            $sheet->setCellValue('J' . $count, '');
            $sheet->setCellValue('K' . $count, '');
            $sheet->setCellValue('L' . $count, '');
            $sheet->setCellValue('M' . $count, '');
            $sheet->setCellValue('N' . $count, '');
            $sheet->setCellValue('O' . $count, '');
            $sheet->setCellValue('P' . $count, '');
            $sheet->setCellValue('Q' . $count, '');
            $sheet->setCellValue('R' . $count, '');
            $sheet->setCellValue('S' . $count, '');
            $sheet->setCellValue('T' . $count, '');
            $sheet->setCellValue('U' . $count, strtoupper($remark));

            $count++;
            $counter++;
        }
        $filename = 'ICICI_pid_' . $data->pay_upload_id . '_' . $bank_details->group_name . "_" . $data->emp_paymonth . "_" . $data->emp_payyear;
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename=' . str_replace(" ", "", $filename) . '.xls');
        header('Cache-Control: max-age=0');
        header('Cache-Control: max-age=1');
        $writer = new Xls($spreadsheet);
        $writer->save('php://output');
        exit();
    }


    /**
     * Display a listing for recon
     *
     * @return \Illuminate\Http\Response
     */
    public function reconcile(Request $request)
    {
        PermissionHelper::check(["payroll-bank-Reconciliation"]);
        if (isset($request->payroll_upload_id) && $request->payroll_upload_id != null) {
            $payroll = PayrollUpload::with(['user'])->where('pay_upload_id', $request->payroll_upload_id)->orderBy('id', 'desc')->get();
        } else {
            $ids = $this->payrollFilter($request)->get()->pluck('id')->toArray();
            $payroll = PayrollUpload::with(['user'])->whereIn('id', $ids)->whereNotNull('bank_status')->where('bank_status', 2)->orderBy('id', 'desc')->get();
        }
        return view('payroll_process.bank_reconcile', compact('payroll'));
    }

    /**
     *  Reconcile upload
     */
    public function reconcileUpload(Request $request, $id, $is_sbi)
    {
        // "A" => "Record Type"
        // "B" => "Corporte Id"
        // "C" => "e-PayOrder No."
        // "D" => "Account Number"
        // "E" => "Branch Code"
        // "F" => "MMID"
        // "G" => "Mobile Number"
        // "H" => "Debit Amount"
        // "I" => "Credit Amount"
        // "J" => "Corporate Reference Number"
        // "K" => "Description"
        // "L" => "Payment Type"
        // "M" => "Transaction Status"
        // "N" => "Transaction Date"
        // "O" => "Transaction Time"
        // "P" => "Status Description"
        // "Q" => "UTR Number"
        // "R" => "UTR Posted Date"
        // "S" => "UTR Status"
        // "T" => "Maker"
        // "U" => "Authorizer1"
        // "V" => "Authorizer1 Date"
        // "W" => "Authorizer2"
        // "X" => "Authorizer2 Date"
        $validator = Validator::make($request->all(), [
            'upload_file' => ['required', 'mimes:xlsx'],
        ]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 401);
        }

        try {
            /**
             * start transc mode
             */
            DB::beginTransaction();
            /**
             * store reconsile file
             */
            if ($is_sbi == 'yes') {
                PayrollUpload::where('id', $id)->update([
                    'recon_sbi_file' => $request->file('upload_file')->storeAs('public/excels/reconcile', time() . $request->file('upload_file')->getClientOriginalName())
                ]);
            } else {
                PayrollUpload::where('id', $id)->update([
                    'recon_non_sbi_file' => $request->file('upload_file')->storeAs('public/excels/reconcile', time() . $request->file('upload_file')->getClientOriginalName())
                ]);
            }

            /**
             * read file
             */
            $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($request->upload_file->getPathname());
            $sheet_data = $spreadsheet->getActiveSheet()->toArray(null, true, true, true);
            array_shift($sheet_data);
            // $sheet_data = collect($sheet_data)->groupBy('J')->toArray();
            // $sheet_data = collect($sheet_data)->groupBy('J')->toArray();
            $debit_leg = $sheet_data[0];
            array_shift($sheet_data);

            // dd($debit_leg, $sheet_data);


            /**
             * old uploaded data
             */
            $payroll_data = PayrollUpload::with('salary_group_data.bank_master')->where('id', $id)->first();
            $data = json_decode($payroll_data->data_json, true);

            // dd($data);

            $data_pay_ids = array_column($data, 'C');
            $data_acc_nocsTS = array_column($data, 'K');
            $data_acc_nocs = [];

            foreach ($data_acc_nocsTS as $key => $valueK) {
                $data_acc_nocs[] = (int) Helper::ifscTrim($valueK);
            }

            $employee = EmployeeMaster::withTrashed()->whereIn('employee_uniq_id', $data_pay_ids)->get();
            $process_status = PayrollStatusLogic::all();
            $comp_data = SalaryCompany::all();

            /**
             * process for the reconcile employee
             */
            foreach ($sheet_data as $key => $value) {
                $acc_no = (int) Helper::ifscTrim($value['D']);
                // dd($acc_no, $data_acc_nocs);
                if (in_array($acc_no, $data_acc_nocs)) {
                    /**
                     * find data from array
                     */
                    // $data_details = collect($data)->where('serial_no', $key)->first();
                    $data_details = collect($data)->where('serial_no', Helper::rmCot($value['J']))->first();
                    // dd($value, $data_details);

                    $employee_details =  $employee->where('employee_uniq_id', $data_details['C'])->first();
                    if (strtolower($data_details['AG']) != 'p') {
                        continue;
                    }

                    /**
                     * status form tabl
                     */
                    $get_status = $process_status
                        ->where('transaction_status', Helper::rmAll($value['M']))
                        ->where('status_description', Helper::rmAll($value['P']))
                        ->where('utr_status', Helper::rmAll($value['S']))
                        ->first();
                    // dd($is_sbi);

                    /**
                     * create in payroll process
                     */
                    $payrollProcess = PayrollProcess::updateOrCreate(
                        [
                            'salary_group_id' => $payroll_data->salary_group_data->salary_id,
                            'emp_id' => $employee_details->emp_id,
                            'emp_paymonth' => $payroll_data->emp_paymonth,
                            'emp_payyear' => $payroll_data->emp_payyear,
                        ],
                        [
                            'salary_group_id' => $payroll_data->salary_group_data->salary_id,
                            'emp_id' => $employee_details->emp_id,
                            'emp_paymonth' => $payroll_data->emp_paymonth,
                            'emp_payyear' => $payroll_data->emp_payyear,
                            // 'emp_sal_comp_id' => $data,
                            // 'emp_sal_value' => $data,
                            'emp_billed_qty' => $data_details['F'],
                            'emp_no_days_present' => $data_details['G'],
                            'salary_process_date' => $payroll_data->uploded_date,

                            /**
                             * status
                             */
                            'status' => !empty($get_status) && $get_status->result == 'Remitted' ? 'paid' : 'not_remmited',

                            // 'project_id' => null,
                            'Payroll_upload_id' => $payroll_data->pay_upload_id,
                            'Payroll_upload_emp_count_range' => Helper::rmCot($value['J']),
                            'Payroll_upload_status' => 'Bank Reconciled',
                            'emp_name' => $data_details['E'],
                            'emp_net_pay' => Helper::rmCot($value['I']),
                            'Company_bank_account_number' => $payroll_data->salary_group_data->bank_master->bank_account_number,
                            'Company_bank_IFSC_code' => $payroll_data->salary_group_data->bank_master->bank_ifsc_code,
                            'employee_bank_number' => $employee_details->emp_bank_acc_number,
                            'employee_bank_IFSC_code' => $employee_details->emp_bank_ifsc_code,
                            'Upload_Sys_date' => $payroll_data->uploded_date,
                            'Net_amount' => Helper::rmCot($value['I']),

                            'employee_upload_serial_number' => $data_details['serial_no'],
                            'emp_corp_refnumber' => Helper::rmCot($value['J']),
                            'employee_salary_group_id' => $payroll_data->salary_group_data->salary_id,
                            'Is_SBI' => $is_sbi == 'yes' ? 'yes' : null,
                            'Is_Non_sbi' => $is_sbi == 'no' ? 'yes' : null,
                            'Remarks' => Helper::rmCot($value['K']),
                            'epay_order_number' => Helper::rmCot($value['C']),
                            'isepay_emp_serialnumber_match' => Helper::rmCot($value['J']) ==  $data_details['serial_no'] ? 'yes' : 'no',
                            'isnetpay_amount_match' => Helper::rmCot($value['I']) ==  $data_details['AF'] ? 'yes' : 'no',
                            'is_account_number_match' => $acc_no ==  $data_details['K'] ? 'yes' : 'no',

                            'bank_trans_status' => Helper::rmCot($value['M']),
                            'bank_trans_date' => Helper::rmCot($value['N']),
                            'bank_trans_time' => Helper::rmCot($value['O']),
                            'bank_creadit_amount' => Helper::rmCot($value['I']),
                            'bank_debit_amount' => Helper::rmCot($debit_leg['H']),
                            'UTR_status' => Helper::rmCot($value['S']),
                            'UTR_status_description' => Helper::rmCot($value['P']),
                            'UTR_number' => Helper::rmCot($value['Q']),
                            'UTR_posted_date' => Helper::rmCot($value['R']),
                            'authoriser_id' => Helper::rmCot($debit_leg['U']),
                            'Maker_id' => Helper::rmCot($debit_leg['T']),
                            'payroll_status' => !empty($get_status) ? $get_status->result : 'Remittance Pending',
                        ]
                    );
                    /**
                     * payroll process comp data store
                     */
                    $process_id = $payrollProcess->id;

                    foreach ($comp_data as $key => $value) {
                        PayrollProcessComp::updateOrCreate(
                            [
                                'process_id' => $process_id,
                                'comp_id' => $value->comp_id,
                            ],
                            [
                                'process_id' => $process_id,
                                'comp_id' => $value->comp_id,
                                'value' => $data_details[$value->comp_position] ?? null,
                            ]
                        );
                    }
                } //ifelse
            } //foreach
            DB::commit();
        } catch (\Illuminate\Database\QueryException $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Unable To Upload.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', $e->getMessage() . 'Unable To Upload.');
        }

        return redirect()->back()->with('success', 'File Uploaded Successfully.');
    }

    /**
     *  Reconcile upload
     */
    public function tempProcessReconcileUpload()
    {
        try {
            /**
             * start transc mode
             */
            $payrollUploadId = 216;
            DB::beginTransaction();
            PayrollUpload::orderBy('id', 'asc')
                ->where('id', $payrollUploadId)
                ->update([
                    'recon_sbi_file' => 'null',
                    'recon_non_sbi_file' => 'null',
                ]);

            $comp_data = SalaryCompany::all();
            $SalaryGroup = SalaryGroup::all();
            /**
             * old uploaded data
             */
            $payroll_datas = PayrollUpload::with('salary_group_data.bank_master')->where('id', $payrollUploadId)->get();
            // dd($payroll_datas->toArray());
            foreach ($payroll_datas as $key123 => $payroll_data) {


                $data = json_decode($payroll_data->data_json, true);
                $data_pay_ids = array_column($data, 'C');
                $employee = EmployeeMaster::withTrashed()->whereIn('employee_uniq_id', $data_pay_ids)->get();
                // dd($data);
                foreach ($data as $key => $value) {


                    $Salary_Group = $SalaryGroup->where('group_name', $value['B'])->first();
                    $status = 'paid';
                    $status2 = 'Remitted';
                    if (isset($value['AG']) && trim(strtolower($value['AG'])) == 'h') {
                        $status = 'hold';
                        $status2 = 'Hold';
                    } elseif (isset($value['AG']) && trim(strtolower($value['AG'])) == 'z') {
                        $status = 'zero';
                        $status2 = 'Zero Salary';
                    }

                    $employee_details =  $employee->where('employee_uniq_id', $value['C'])->first();

                    $payrollProcess = PayrollProcess::updateOrCreate(
                        [
                            'salary_group_id' => !empty($Salary_Group) ? $Salary_Group->salary_id : $payroll_data->salary_group_data->salary_id,
                            'emp_id' => $employee_details->emp_id,
                            'emp_paymonth' => $payroll_data->emp_paymonth,
                            'emp_payyear' => $payroll_data->emp_payyear,
                        ],
                        [
                            'salary_group_id' => !empty($Salary_Group) ? $Salary_Group->salary_id : $payroll_data->salary_group_data->salary_id,
                            'emp_id' => $employee_details->emp_id,
                            'emp_paymonth' => $payroll_data->emp_paymonth,
                            'emp_payyear' => $payroll_data->emp_payyear,
                            'emp_billed_qty' => $value['F'],
                            'emp_no_days_present' => $value['G'],
                            'salary_process_date' => $payroll_data->uploded_date,


                            /**
                             * status
                             */
                            'status' => $status,

                            'Payroll_upload_id' => $payroll_data->pay_upload_id,
                            'Payroll_upload_emp_count_range' => $value['serial_no'] ?? null,
                            'Payroll_upload_status' => 'Bank Reconciled',
                            'emp_name' => $value['E'],
                            'emp_net_pay' => $value['AF'],
                            'Company_bank_account_number' => $payroll_data->salary_group_data->bank_master->bank_account_number,
                            'Company_bank_IFSC_code' => $payroll_data->salary_group_data->bank_master->bank_ifsc_code,
                            'employee_bank_number' => $employee_details->emp_bank_acc_number,
                            'employee_bank_IFSC_code' => $employee_details->emp_bank_ifsc_code,
                            'Upload_Sys_date' => $payroll_data->uploded_date,
                            'Net_amount' => $value['AF'],

                            'employee_salary_group_id' => !empty($Salary_Group) ? $Salary_Group->salary_id : $payroll_data->salary_group_data->salary_id,
                            'Is_SBI' => $employee_details->is_sbi_account == 'yes' ? 'yes' : null,
                            'Is_Non_sbi' => $employee_details->is_sbi_account == 'no' ? 'Yes' : null,

                            'employee_upload_serial_number' => $value['serial_no'] ?? null,
                            'isepay_emp_serialnumber_match' => 'yes',
                            'isnetpay_amount_match' => 'yes',
                            'is_account_number_match' => 'yes',
                            'bank_trans_status' => 'success',
                            'UTR_status' => 'completed successfully',
                            'UTR_status_description' => 'credited to beneficiary account',
                            'payroll_status' => $status2,
                        ]
                    );

                    /**
                     * payroll process comp data store
                     */
                    $process_id = $payrollProcess->id;

                    foreach ($comp_data as $key => $value_comp) {
                        PayrollProcessComp::updateOrCreate(
                            [
                                'process_id' => $process_id,
                                'comp_id' => $value_comp->comp_id,
                            ],
                            [
                                'process_id' => $process_id,
                                'comp_id' => $value_comp->comp_id,
                                'value' => $value[$value_comp->comp_position] ?? null,
                            ]
                        );
                    }
                }
            }
            DB::commit();
            // DB::rollBack();
        } catch (\Illuminate\Database\QueryException $e) {
            DB::rollBack();
            return redirect()->back()->with('error', $e->getMessage() . 'Unable To Upload.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', $e->getMessage() . 'Unable To Upload.');
        }

        return redirect()->route('payroll.reconcile')->with('success', 'File Uploaded Successfully.');
    }

    /**
     * view reconcile
     */
    public function viewReconcile($id, $is_sbi)
    {
        $payroll = PayrollProcess::with(['employee_master' => function ($query) {
            $query->withTrashed();
        }])->where([
            ['Payroll_upload_id', $id],
            ['status', '!=', 'zero'],
            ['status', '!=', 'hold'],
        ]);
        if ($is_sbi == 'yes') {
            $payroll = $payroll->where('Is_SBI', 'yes');
        } else {
            $payroll = $payroll->where('Is_Non_sbi', 'yes');
        }
        $payroll = $payroll->get();
        return view('payroll_process.bank_reconcile_view', compact('payroll', 'is_sbi'));
    }

    /**
     * view salary report
     */
    public function viewSalary($id)
    {
        $payroll = PayrollProcess::with(['employee_master' => function ($query) {
            $query->withTrashed();
        }])->where('Payroll_upload_id', $id)->get();

        $data['payroll'] = $payroll;
        $data['grand_total'] = $payroll->count();
        $data['total'] = $payroll->whereNotIn('status', ['zero', 'hold'])->count();
        $data['zero'] = $payroll->where('status', 'zero')->count();
        $data['hold'] = $payroll->where('status', 'hold')->count();
        $data['paid'] = $payroll->where('status', 'paid')->count();
        $data['not_remmited'] = $payroll->where('status', 'not_remmited')->count();

        return view('payroll_process.bank_salary_view', $data);
    }

    public function canDelete()
    {
        PermissionHelper::check(["payroll-upload-Delete"]);
        return view('payroll_process.payroll_list_delete', ['payroll' => PayrollUpload::orderBy('id', 'desc')->get()]);
    }
}
