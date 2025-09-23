<?php

namespace App\Http\Controllers;

use App\AccChangeLogs;
use App\BankMaster;
use Illuminate\Http\Request;
use App\Helpers\PermissionHelper;
use App\PayrollProcess;

class BankMasterController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        PermissionHelper::check([
            'bank-master-list-view',
            'bank-master-list-edit',
            'bank-master-list-deactive'
        ]);
        $header_title = 'Bank List';
        $bank_lists = BankMaster::all();

        return view('bank.bank_list', compact('bank_lists', 'header_title'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        PermissionHelper::check(["bank-master-create"]);
        $header_title = 'Bank Create';
        return view('bank.bank_create', compact('header_title'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        PermissionHelper::check(["bank-master-create"]);
        $validatedData = $request->validate([
            'bank_name' => 'required',
            'bank_account_number' => 'required',
            'bank_ifsc_code' => 'required',
            // 'bank_address' => 'required',
        ]);

        $bank_dtl = new BankMaster();
        $bank_dtl->bank_name = $request->bank_name;
        $bank_dtl->bank_account_number = $request->bank_account_number;
        $bank_dtl->bank_ifsc_code = $request->bank_ifsc_code;
        $bank_dtl->bank_uploaded_code = $request->bank_uploaded_code;
        $bank_dtl->bank_address = $request->bank_address;
        $bank_dtl->save();

        return redirect()->route('bank.index')->with('success', 'Bank saved successfully!');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        PermissionHelper::check(["bank-master-list-view"]);
        $header_title = 'Bank Details';
        $bank_dtl = BankMaster::find($id);
        return view('bank.bank_view', compact('bank_dtl', 'header_title'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        PermissionHelper::check(["bank-master-list-edit"]);
        $header_title = 'Bank Update';
        $bank_dtl = BankMaster::find($id);
        return view('bank.bank_create', compact('bank_dtl', 'header_title'));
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
        PermissionHelper::check(["bank-master-list-edit"]);
        $validatedData = $request->validate([
            'bank_name' => 'required|string|max:191',
        ]);

        $bank_dtl = BankMaster::find($id);
        $bank_dtl->bank_name = $request->bank_name;
        $bank_dtl->bank_account_number = $request->bank_account_number;
        $bank_dtl->bank_ifsc_code = $request->bank_ifsc_code;
        $bank_dtl->bank_uploaded_code = $request->bank_uploaded_code;
        $bank_dtl->bank_address = $request->bank_address;
        $bank_dtl->save();

        return redirect()->route('bank.index')->with('success', 'Bank updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $bank = BankMaster::find($id);
        $bank->delete();

        return redirect()->route('bank.index')->with('success', 'Bank deactivated successfully!');
    }

    /**
     * Employee acc change
     */
    public function empAccountChange()
    {
        PermissionHelper::check(['bank-master-list-view']);
        $header_title = 'Employee Account Change Log';
        $employees = AccChangeLogs::orderBy('id', 'desc')->get();
        // dd($employees->toArray());
        return view('bank.emp_acc_change', compact('employees', 'header_title'));
    }

    /**
     * Employee acc change delete
     */
    public function empAccountDelete($id)
    {
        AccChangeLogs::find($id)->delete();
        return redirect()->route('bank.empAccountChange')->with('success', 'Successfully Deleted!');
    }

    /**
     * Employee payslip view
     */
    public function empPayslip()
    {
        PermissionHelper::check(['reports-payslip']);
        $header_title = 'Employee Payslip';
        $employees = AccChangeLogs::orderBy('id', 'desc')->get();
        // dd($employees->toArray());
        return view('bank.emp_pay_slip', compact('employees', 'header_title'));
    }

    /**
     * Employee payslip download
     */
    public function empPayslipDownload(Request $request)
    {
        // dd($request->all());
        ini_set("memory_limit", "-1");
        ini_set('max_execution_time', 0);
        ini_set("pcre.backtrack_limit", "50000000");

        $data = PayrollProcess::with([
            'employee_master.designation',
            'employee_master.office',
            'process_comp.salary_comp'
        ])->where('status', 'paid');
        
        $data = $data->wherehas('employee_master', function ($query) use ($request) {
            if (isset($request->payroll_id) && $request->payroll_id != null) {
                $query->where('employee_uniq_id', $request->payroll_id);
            }
            if (isset($request->emp_office_id) && $request->emp_office_id != null) {
                $query->where('office_id', $request->emp_office_id);
            }
        });


        if (isset($request->salary_group) && $request->salary_group != null) {
            $data = $data->where('salary_group_id', $request->salary_group);
        }
        if (isset($request->pay_year) && $request->pay_year != null) {
            $data = $data->where('emp_payyear', $request->pay_year);
        }
        if (isset($request->pay_month) && $request->pay_month != null) {
            $data = $data->whereIn('emp_paymonth', $request->pay_month);
        }

        $data = $data->get();

        $view = \View::make('bank.pdf.payslip_pdf', [
            'title' => 'Payslip Report',
            'data' => $data,
        ]);
        $mpdf = new \Mpdf\Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'default_font_size' => 10,
            'margin_left' => 5,
            'margin_right' => 5,
            'margin_top' => 10,
            'margin_bottom' => 15,
            'margin_header' => 9,
            'margin_footer' => 9,
            'orientation' => 'P',
        ]);
        $mpdf->WriteHTML($view->render());
        $mpdf->Output("payslip-" . implode('-', $request->pay_month ?? []) . '-' . $request->pay_year . '-' . time() . ".pdf", 'D');
        $mpdf->Output();
        exit();
    }
    // payslip for bcits 
    public function empPayslip_bcits()
    {
        PermissionHelper::check(['reports-payslip']);
        $header_title = 'Employee Payslip';
        $employees = AccChangeLogs::orderBy('id', 'desc')->get();
        // dd($employees->toArray());
        return view('bank.emp_pay_slip_bcits', compact('employees', 'header_title'));
    }

    /**
     * Employee payslip download
     */
    public function empPayslipDownload_bcits(Request $request)
    {
        // dd($request->all());
        ini_set("memory_limit", "-1");
        ini_set('max_execution_time', 0);
        ini_set("pcre.backtrack_limit", "50000000");

        $data = PayrollProcess::with([
            'employee_master.designation',
            'employee_master.office',
            'process_comp.salary_comp'
        ])->where('status', 'paid');
        
        $data = $data->wherehas('employee_master', function ($query) use ($request) {
            if (isset($request->payroll_id) && $request->payroll_id != null) {
                $query->where('employee_uniq_id', $request->payroll_id);
            }
            if (isset($request->emp_office_id) && $request->emp_office_id != null) {
                $query->where('office_id', $request->emp_office_id);
            }
        });


        if (isset($request->salary_group) && $request->salary_group != null) {
            $data = $data->where('salary_group_id', $request->salary_group);
        }
        if (isset($request->pay_year) && $request->pay_year != null) {
            $data = $data->where('emp_payyear', $request->pay_year);
        }
        if (isset($request->pay_month) && $request->pay_month != null) {
            $data = $data->whereIn('emp_paymonth', $request->pay_month);
        }

        $data = $data->get();

        // return view('bank.pdf.payslip_pdf_bcits', [
        //     'title' => 'Payslip Report','data' => $data,
        // ]);
        $view = \View::make('bank.pdf.payslip_pdf_bcits', [
            'title' => 'Payslip Report',
            'data' => $data,
        ]);
        $mpdf = new \Mpdf\Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'default_font_size' => 10,
            'margin_left' => 5,
            'margin_right' => 5,
            'margin_top' => 10,
            'margin_bottom' => 15,
            'margin_header' => 9,
            'margin_footer' => 9,
            'orientation' => 'P',
        ]);
        $mpdf->WriteHTML($view->render());
        $mpdf->Output("payslip-123.pdf", 'D');
        $mpdf->Output();
        exit();
    }
}
