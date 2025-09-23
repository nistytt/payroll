<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\PaymentFixation;
use App\SalaryCompany;
use App\EmployeeMaster;
use App\Helpers\PermissionHelper;

class PayFixationController extends Controller
{
    public function __construct()
    {
    	$this->middleware('auth');
    }

    public function index()
    {
        PermissionHelper::check(["pay-fixation-list-edit"]);
    	$header_title = 'Employee Pay Fixation List';
        $pay_fixation_lists = PaymentFixation::
        						join('tbl_employee_master','tbl_employee_master.emp_id','=','tbl_pay_fixation.emp_id')
        						->join('tbl_salary_comp','tbl_salary_comp.comp_id','=','tbl_pay_fixation.sal_comp_id')
        						->select('tbl_employee_master.employee_uniq_id','tbl_pay_fixation.cont_type','tbl_pay_fixation.value','tbl_pay_fixation.id','tbl_salary_comp.comp_name')
        						->get();

        return view('employee_pay_fixation.list',compact('pay_fixation_lists','header_title'));
    }

    public function create()
    {
        PermissionHelper::check(["pay-fixation-create"]);
    	$component_lists = SalaryCompany::all();
    	$employee_lists = EmployeeMaster::select('employee_uniq_id','emp_id')->get();
    	$header_title = "Create employee pay fixation";
        return view('employee_pay_fixation.create_edit', compact('component_lists','header_title','employee_lists'));
    }

    public function store(Request $request)
    {
        PermissionHelper::check(["pay-fixation-list-create"]);
    	$payfixation = new PaymentFixation;
    	$array = explode('|',$request->comp_type);
    	$payfixation->sal_comp_id = $array[0];
    	$payfixation->cont_type = $array[1];
    	$payfixation->emp_id = $request->emp_id;
    	$payfixation->value = intval($request->value);
    	$payfixation->save();
    	return redirect()->route('payfixation.index')->with('success','Employee Payment Fixation saved successfully!');
    }

   	public function edit($id)
   	{
        PermissionHelper::check(["pay-fixation-list-edit"]);
   		$payfixation_dtl = PaymentFixation::find($id);
   		$component_lists = SalaryCompany::all();
    	$employee_lists = EmployeeMaster::select('employee_uniq_id','emp_id')->get();
    	$header_title = "Edit employee pay fixation";
        return view('employee_pay_fixation.create_edit', compact('component_lists','header_title','employee_lists','payfixation_dtl'));
   	}

   	public function update(Request $request, $id)
   	{
        PermissionHelper::check(["pay-fixation-list-edit"]);
   		$payfixation = PaymentFixation::find($id);
    	$array = explode('|',$request->comp_type);

    	$payfixation->sal_comp_id = $array[0];
    	$payfixation->cont_type = $array[1];
    	$payfixation->emp_id = $request->emp_id;
    	$payfixation->value = intval($request->value);
    	$payfixation->save();
    	return redirect()->route('payfixation.index')->with('success','Employee Payment Fixation updated successfully!');
   	}

   	public function show($id)
   	{
   		# code...
   	}

   	public function destroy($id)
   	{
   		# code...
   	}
}
