<?php

namespace App\Http\Controllers;

use App\EmpColMap;
use Illuminate\Http\Request;
use App\Office;
use App\EmployeeMaster;
use App\Helpers\PermissionHelper;
use App\PayrollProcess;
use App\PayrollProcessComp;
use App\PayrollStatusLogic;
use App\SalaryCompany;
use Illuminate\Support\Facades\Schema;

class ReportController extends Controller
{

	public function __construct()
	{
		ini_set("memory_limit", "-1");
		ini_set('max_execution_time', 0);
		ini_set("pcre.backtrack_limit", "50000000");
	}

	/**
	 * employee report
	 */
	public function employeeView(Request $request)
	{
		PermissionHelper::check(["reports-employee"]);
		$data['header_title'] = 'Employee Report';
		$data['emp_cols'] = EmpColMap::all();
		$data['employee'] = $this->doFilter($request);

		return view('report.employee', $data);
	}

	/**
	 * filter
	 */
	private function doFilter(Request $request)
	{
		if (empty($request->all())) {
			return [];
		}
		$data = EmployeeMaster::with(['office', 'designation', 'salary_group']);

		if (isset($request->employee_uniq_id) && $request->employee_uniq_id != null) {
			$data = $data->where('employee_uniq_id', $request->employee_uniq_id);
		}

		if (isset($request->salary_group) && $request->salary_group != null) {
			$data = $data->where('salary_group_id', $request->salary_group);
		}
		if (isset($request->office_id) && $request->office_id != null) {
			$data = $data->where('office_id', $request->office_id);
		}
		if (isset($request->desig_id) && $request->desig_id != null) {
			$data = $data->where('desig_id', $request->desig_id);
		}
		$data = $data->get();
		return $data;
	}

	/**
	 * payroll report
	 */
	public function payrollView(Request $request)
	{
		PermissionHelper::check(["reports-payroll"]);
		$data['header_title'] = 'Payroll Report';
		$data['status_data'] = ['Remitted', 'Bounce', 'Remittance Pending', 'Zero Salary', 'Hold'];

		$data['employee'] = $this->doPayrollFilter($request);
		//dd($data['employee']->toArray());

		if (isset($request->salary_all) && $request->salary_all != null) {
			$data['salary_comps'] = SalaryCompany::all();
		} else {
			$data['salary_comps'] = isset($request->salary_component) && $request->salary_component != null  ?
				SalaryCompany::whereIn('comp_id', $request->salary_component)->get() : [];
		}
		return view('report.payroll_report', $data);
	}

	/**
	 * get ids by financial year
	 */
	private function getIds(Request $request)
	{
		$start_months = ['April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
		$end_months = ['January', 'February', 'March'];
		$year = explode('-', $request->financial_year); //emp_payyear

		return PayrollProcess::where(function ($query) use ($year, $start_months) {
			$query->where('emp_payyear', $year[0]);
			$query->whereIn('emp_paymonth', $start_months);
		})
			->orWhere(function ($query) use ($year, $end_months) {
				$query->where('emp_payyear', $year[1]);
				$query->whereIn('emp_paymonth', $end_months);
			})->pluck('id');
	}

	/**
	 * payroll filter
	 */
	private function doPayrollFilter(Request $request)
	{

		if (empty($request->all())) {
			return [];
		}
		$payroll_ids = $this->getIds($request);
		if (empty($payroll_ids)) {
			return [];
		}

		$payroll = PayrollProcess::with([
			'employee_master2.office',
			'process_comp',
		])->whereIn('id', $payroll_ids);

		if (isset($request->pay_month) && $request->pay_month != null) {
			$payroll = $payroll->where('emp_paymonth', $request->pay_month);
		}


		if (isset($request->status) && $request->status != null) {
			$payroll = $payroll->whereIn('payroll_status', $request->status);
		}

		if (isset($request->employee_uniq_id) && $request->employee_uniq_id != null) {
			$payroll = $payroll->whereHas('employee_master', function ($query) use ($request) {
				$query->where('employee_uniq_id', $request->employee_uniq_id);
			});
		}
		if (isset($request->salary_group) && $request->salary_group != null) {
			$payroll = $payroll->whereIn('salary_group_id', $request->salary_group);
		}

// 		dd($payroll->get()->toArray()[0]);
		$payroll = $payroll->get()->groupBy('salary_group_name');

		return $payroll;
	}

	/**
	 * employee report
	 */
	public function annualView(Request $request)
	{
		PermissionHelper::check(["reports-annual"]);
		$data['header_title'] = 'Annual Report';
		// $data['status_data'] = PayrollStatusLogic::select('result')->distinct()->get();

		$data['salary_comps'] = isset($request->salary_component) && $request->salary_component != null  ?
			SalaryCompany::whereIn('comp_id', $request->salary_component)->get() : [];

		$get_data = $this->doAnnualFilter($request);
		$data['month_list'] = $get_data['month_list'] ?? [];
		$data['total_data'] = $get_data['total_data'] ?? [];

		return view('report.annual_report', $data);
	}



	private function doAnnualFilter(Request $request)
	{
		if (empty($request->all())) {
			return [];
		}
		$payroll_ids = $this->getIds($request);
		if (empty($payroll_ids)) {
			return [];
		}

		$payroll = PayrollProcess::with([
			'employee_master',
			'process_comp',
		])->whereIn('id', $payroll_ids);


		if (isset($request->salary_group) && $request->salary_group != null) {
			$payroll = $payroll->whereIn('salary_group_id', $request->salary_group);
		}
		$payroll = $payroll->get()->groupBy('salary_group_name')->toArray();

		$total_data = [];
		foreach ($payroll as $key => $value) {
			$months_data = collect($value)->groupBy('emp_paymonth')->toArray();
			foreach ($months_data as $key1 => $value1) {
				foreach (SalaryCompany::find($request->salary_component) as $key2 => $salary_comp) {
					$sum = PayrollProcessComp::whereIn('process_id', array_column($value1, 'id'))
						->where('comp_id', $salary_comp->comp_id)->sum('value');
					$total_data[$key][$key1][$salary_comp->comp_name] = $sum;
				}
			}
		}
		$start_months = ['April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
		$end_months = ['January', 'February', 'March'];
		$data['month_list'] = array_merge($start_months, $end_months);
		$data['total_data'] = $total_data;
		return $data;
	}


	/**
	 * employee wage card report
	 */
	public function wageCard(Request $request)
	{
		PermissionHelper::check(["reports-wage-card"]);
		$data['header_title'] = 'Wage Card Report';
		return view('report.wage_card_report', $data);
	}


	/**
	 * Employee payslip download
	 */
	public function wageCardDownload(Request $request)
	{


		$data = EmployeeMaster::with([
			'office',
			'designation',
			'salary_group',
		]);


		if (isset($request->employee_uniq_id) && $request->employee_uniq_id != null) {
			$data = $data->where('employee_uniq_id', $request->employee_uniq_id);
		}

		if (isset($request->salary_group) && $request->salary_group != null) {
			$data = $data->where('salary_group_id', $request->salary_group);
		}

		if (isset($request->office_id) && $request->office_id != null) {
			$data = $data->where('office_id', $request->office_id);
		}

		if (isset($request->desig_id) && $request->desig_id != null) {
			$data = $data->where('desig_id', $request->desig_id);
		}

		$data = $data->get();
		// dd(
		// 	$request->all(),
		// 	$data->toArray()[0],
		// );

		$view = \View::make('report/pdf/wage_pdf', [
			'title' => 'Wage Report',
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
		$mpdf->Output("Wage-" . $request->salary_group . '-' . time() . ".pdf", 'D');
		// $mpdf->Output();
		exit();
	}
}
