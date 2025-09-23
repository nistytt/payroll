<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

use App\EmployeeMaster;
use App\Helpers\Helper;
use App\PayrollProcess;
use App\PayrollUpload;
use App\SalaryCompany;
use Illuminate\Support\Facades\DB;

Route::get('/', function () {
    // return view('welcome');
    return redirect()->route('login');
});
Route::get('succeess', function () {
    return view('succesJoining');
});


Auth::routes();

Route::get('/home', 'HomeController@index')->name('home');

Route::get('/mail', function () {
    Mail::to('saquib.rizwan@sdf.com')->send(new MailMe);
    return view('emails.mailme');
});

Route::middleware(['auth'])->get('index', function () {
    return view('front_page');
})->name('front_page');

/**
 * ExcelController
 */
Route::get('sample_payroll/{office_id}/{salary_group}/{pay_month}/{payYear}', 'ExcelController@samplePayroll');
Route::post('upload_payroll', 'ExcelController@uploadPayroll');

/**
 * for increment or decrement the position of excel all type comment out
 */
Route::get('incrementpos/{var}', 'ExcelController@component_position_calculation');

/**
 * view file
 */
Route::get('meter_reader_make_permanent/{meter_reader}', 'MeterReaderJoiningController@makePermanent')->name('meter_reader.make_permanent');
Route::put('meter_reader_make_permanent/{employee_master}', 'EmployeeMasterController@makePermanent')->name('employee.makePermanent');


Route::get('meter_reader_details/{var}', 'MeterReaderJoiningController@detailsJson');

Route::post('emp_list_pagi', 'EmployeeMasterController@serverSideEmployee')->name('allemp');
Route::post('mr_list_pagi', 'MeterReaderJoiningController@serverSideMR')->name('allmr');
Route::post('employee_master_active/{var}', 'EmployeeMasterController@activeEmployeeMaster');
Route::post('meter_reader_active/{var}', 'MeterReaderJoiningController@activeMeterReader');
Route::post('meter_reader/store', 'MeterReaderJoiningController@store');
Route::post('meter_reader/{id}/update', 'MeterReaderJoiningController@update');
Route::post('meter_reader/{id}/aadharCheck', 'MeterReaderJoiningController@aadharCheck');
Route::get('meter_reader/successTohome/{status}/{msg}', 'MeterReaderJoiningController@successTohome');
Route::resources([
    'office' => 'OfficeMasterController',
    'bank_master' => 'Bank_Master_Controller',
    'payout' => 'PayoutMasterController',
    'balance_adjustment' => 'BankAdjustmentController',
    'expend' => 'ExpenditureMasterController',
    'payroll' => 'PayrollProcessController',
    'bankReconcilation' => 'BankReconcilationController',
    'designation' => 'DesignationController',
    'salary_group' => 'SalaryGroupController',
    'meter_reader' => 'MeterReaderJoiningController',
    'employee_master' => 'EmployeeMasterController',
    'component' => 'ComponentController',
    'payfixation' => 'PayFixationController',
    'bank' => 'BankMasterController',
]);

/**
 * payroll approve interface
 */
Route::post('adjustment_openClose/', 'BankAdjustmentController@fetchOpeningClose')->name('fetchOpeningClose');
Route::post('/getSubCatList','PayoutMasterController@getSubCatList')->name('getSubCatList');
Route::post('subcat-expend/', 'ExpenditureMasterController@subCatstore')->name('expendSubCat');
Route::get('subcatedit/{id}', 'ExpenditureMasterController@subCatedit')->name('subCatedit');
Route::post('subcatupdate/{id}', 'ExpenditureMasterController@subCatupdate')->name('subCatupdate');
Route::get('subcatview/{id}', 'ExpenditureMasterController@subCatview')->name('subCatview');
Route::post('subcatdelete/{id}', 'ExpenditureMasterController@subCatdestroy')->name('subCatdestroy');
Route::get('payroll/upload/approve', 'PayrollProcessController@approveView')->name('payroll.approve');
Route::get('payroll/doApprove/{id}', 'PayrollProcessController@approveTobankUpload')->name('payroll.doApprove');
Route::get('payroll/reject/{id}', 'PayrollProcessController@rejectApprove')->name('payroll.reject');
Route::get('payroll/process/loadPayrollProcess', 'PayrollProcessController@loadPayrollProcess')->name('payroll.loadPayrollProcess');
Route::get('canDelete', 'PayrollProcessController@canDelete')->name('payroll.canDelete');

/**
 * payroll upload delete
 */
Route::get('parrollUploadDelete/{id}', 'PayrollProcessController@parrollUploadDelete')->name('parrollUploadDelete');

/**
 * bank upload interface
 */
Route::get('payroll/upload/bankUpload', 'PayrollProcessController@bankUpload')->name('payroll.bankUpload');
Route::get('payroll/bankUploadGenerate/{id}', 'PayrollProcessController@bankUploadGenerate')->name('payroll.bankUploadGenerate');
Route::get('payroll/downloadBankGen/{id}/{is_sbi}', 'PayrollProcessController@downloadBankGen')->name('payroll.downloadBankGen');
Route::get('payroll/downloadBankGenExcel/{id}', 'PayrollProcessController@downloadBankGenExcel')->name('payroll.downloadBankGenExcel');
Route::get('payroll/downloadICICIBankGenExcel/{id}', 'PayrollProcessController@downloadICICIBankGenExcel')->name('payroll.downloadICICIBankGenExcel');

/**
 * reconcile Upload
 */
Route::get('payroll/upload/reconcile', 'PayrollProcessController@reconcile')->name('payroll.reconcile');
Route::post('payroll/upload/reconcileUpload/{id}/{is_sbi}', 'PayrollProcessController@reconcileUpload')->name('payroll.reconcileUpload');


/**
 * view recon
 */
Route::get('payroll/upload/viewReconcile/{id}/{is_sbi}', 'PayrollProcessController@viewReconcile')->name('payroll.viewReconcile');
Route::get('payroll/upload/viewSalary/{id}', 'PayrollProcessController@viewSalary')->name('payroll.viewSalary');

/**
 * employee master csv upload
 */
Route::get('sample_emp_list', 'EmployeeMasterCsvController@sampleEmployeeMaster');
Route::get('employee_csv_upload', 'EmployeeMasterCsvController@create');
Route::post('employee_csv_upload_p', 'EmployeeMasterCsvController@store');

//Meter reader joining csv upload
Route::get('sample_mr_list', 'MRCsvController@sampleDownload');
Route::get('mr_csv_upload', 'MRCsvController@create');
Route::post('mr_csv_upload_p', 'MRCsvController@store');

/**
 * office csv upload
 */
Route::get('office_csv_upload', 'OfficeCsvController@create');
Route::get('sample_office_list', 'OfficeCsvController@sampleDownload');
Route::post('office_csv_upload_p', 'OfficeCsvController@store');

/**
 * bank csv upload
 */
Route::get('bank_csv_upload', 'BankCsvController@create');
Route::get('sample_bank_list', 'BankCsvController@sampleDownload');
Route::post('bank_csv_upload_p', 'BankCsvController@store');

//ajax
Route::post('get-zone', 'AjaxController@getZone');
Route::post('get-circle', 'AjaxController@getCircle');
Route::post('get-division', 'AjaxController@getDivision');
Route::post('get-sub-division', 'AjaxController@getSubDivision');
Route::post('get-office', 'AjaxController@getOffice');

//for excel entry A field
Route::post('circle-insert', 'PayrollProcessController@circleInsert');
Route::post('zone-insert', 'PayrollProcessController@zoneInsert');
Route::post('division-insert', 'PayrollProcessController@divisionInsert');
Route::post('office-insert', 'PayrollProcessController@officeMasterEntry');
Route::post('office-insert-up', 'PayrollProcessController@officeMasterEntryUP');

/*
*history report data
*/
Route::get('employee-master-salary-history', 'SalaryHistoryController@index');
Route::post('employee_search', 'SalaryHistoryController@history_data');
Route::get('meter-reader-salary-history', 'SalaryHistoryController@mRIndex');
Route::post('employer_search', 'SalaryHistoryController@history_data_mR');

//employee search
Route::get('employee-search', 'EmployeeSearchController@index');

//employee and mr view page salary history
Route::post('employee-mr-wise-search', 'SalaryHistoryController@employee_MR_wise_history_data');

/*
* employee server side pagination test
*/
Route::get('test-employee-list', 'EmployeeMasterController@emp_list_test');
Route::post('test-employee', 'EmployeeMasterController@emp_list');


//paroll download upload histry
Route::get('get_download_data', 'AjaxController@download_data');
Route::get('get_upload_data', 'AjaxController@upload_data');

Route::middleware(['auth'])->group(function () {
    /**
     * role permission
     */
    Route::get('role/create', 'RoleController@create')->name('role.create'); // view
    Route::get('role/show', 'RoleController@show')->name('role.show'); // view
    Route::get('role/edit/{id}', 'RoleController@edit')->name('role.edit'); // view
    Route::post('role/store', 'RoleController@store')->name('role.store'); // store
    Route::post('role/update', 'RoleController@update')->name('role.update'); // update
    Route::get('role/destroy/{id}', 'RoleController@destroy')->name('role.destroy'); // delete


    /**
     * user role permission assign
     */
    Route::get('user/create', 'UserController@create')->name('user.create'); // view
    Route::get('user/show', 'UserController@show')->name('user.show'); // view
    Route::get('user/edit/{id}', 'UserController@edit')->name('user.edit'); // view
    Route::post('user/store', 'UserController@store')->name('user.store'); // store
    Route::post('user/update', 'UserController@update')->name('user.update'); // update
    Route::get('user/destroy/{id}', 'UserController@destroy')->name('user.destroy'); // delete

    /**
     * delete meter or employee
     */
    Route::get('flushMeterEmploye/{id}', 'FlushController@flushMeterEmploye')->name('flushMeterEmploye');

    /**
     * dashboard management
     */
    Route::get('dashboard/management', 'DashboardController@managementView')->name('dashboard.management');

    /**
     * Show data of employee
     */
    Route::get('show_details/employee/{month}/{year}/{salary_group}/{type}', 'ShowDetailsController@showEmployees')->name('show_details.employee');
    Route::get('show_details/reconcilation/{month}/{year}/{salary_group}/{type}', 'ShowDetailsController@showReconcilation')->name('show_details.reconcilation');
    /**
     * dashboard employee
     */
    Route::get('dashboard/employee', 'DashboardController@employeeView')->name('dashboard.employee');

    /**
     * dashboard employee
     */
    Route::get('dashboard/revisedupload', 'DashboardController@revisedUpload')->name('dashboard.revisedupload');

    /**
     * get management Report
     */
    Route::get('dashboard/managementReport', 'DashboardController@managementReport')->name('dashboard.managementReport');

    /**
     * employee report
     */
    Route::get('report/employeeView', 'ReportController@employeeView')->name('report.employeeView');
    Route::get('report/payrollView', 'ReportController@payrollView')->name('report.payrollView');
    Route::get('report/annualView', 'ReportController@annualView')->name('report.annualView');
    Route::get('report/wageCard', 'ReportController@wageCard')->name('report.wageCard');
    Route::get('report/wageCardDownload', 'ReportController@wageCardDownload')->name('report.wageCardDownload');




    /**
     * employee bank change track
     */
    Route::get('bank/emp/account/change', 'BankMasterController@empAccountChange')->name('bank.empAccountChange');
    Route::delete('bank/emp/account/delete/{id}', 'BankMasterController@empAccountDelete')->name('bank.empAccountDelete');

    /**
     * employee payslip
     */
    
    Route::get('report/emp/payslip/View', 'BankMasterController@empPayslip')->name('bank.empPayslip');
    Route::get('bank/emp/payslip/download', 'BankMasterController@empPayslipDownload')->name('bank.empPayslipDownload');

    Route::get('report/emp/payslip/View_bcits', 'BankMasterController@empPayslip_bcits')->name('bank.empPayslip_bcits');
    Route::get('bank/emp/payslip/download_bcits', 'BankMasterController@empPayslipDownload_bcits')->name('bank.empPayslipDownload_bcits');

    /**
     * change pass
     */
    Route::get('changePass', 'UserController@changePass')->name('changePass');
    Route::post('doChangePass', 'UserController@doChangePass')->name('doChangePass');














    /** temp process payroll */
    Route::get('payroll/upload/tempProcessReconcileUpload', 'PayrollProcessController@tempProcessReconcileUpload')->name('payroll.tempProcessReconcileUpload');
});




/**
 * temporary work
 */
Route::get('salary-comp-fixer', function () {
    // $get = SalaryCompany::first();
    // $position = Helper::alpha2num($get->comp_position);

    // foreach (SalaryCompany::all() as $key => $value) {
    //     SalaryCompany::where('comp_id', $value->comp_id)->update([
    //         'comp_position' => Helper::num2alpha($position + $key + 1),
    //     ]);
    // }
    // dd($get->toArray(), $position);
});
Route::get('testUp', function () {
    return view('testFunctions');
});

Route::post('testUpload', 'UserController@testUpload'); // view
// Route::post('testUpload12', function () {
//     dd('ok');
// });
Route::get('test', function () {

    // $data = PayrollUpload::orderBy('id', 'desc')->get();
    // // $data = PayrollUpload::orderBy('id', 'asc')->get();
    // foreach ($data as $key => $value1) {
    //     $sheet_data = json_decode($value1->data_json, true);

    //     foreach ($sheet_data as $key => $value) {
    //         $value['AG'] = strtolower(trim($value['AG']));
    //         $value['C'] = trim($value['C']);
    //         $sheet_data[$key]['AG'] = $value['AG'];
    //         $sheet_data[$key]['C'] = $value['C'];
    //     }
    //     /**
    //      * total pay able
    //      */
    //     $only_paid = array_sum(array_column(collect($sheet_data)->where('AG', 'p')->toArray(), 'AF'));

    //     /**
    //      * total pay able sbi and non sbi
    //      */
    //     $all_ids = array_column(collect($sheet_data)->where('AG', 'p')->toArray(), 'C');

    //     $sbi_paid_ids = EmployeeMaster::whereIn('employee_uniq_id', $all_ids)->where('is_sbi_account', 'yes')->pluck('employee_uniq_id');
    //     $only_sbi_paid = array_sum(array_column(collect($sheet_data)->whereIn('C', $sbi_paid_ids)->toArray(), 'AF'));

    //     $non_sbi_paid_ids = EmployeeMaster::whereIn('employee_uniq_id', $all_ids)->where('is_sbi_account', 'no')->pluck('employee_uniq_id');
    //     $only_non_sbi_paid = array_sum(array_column(collect($sheet_data)->whereIn('C', $non_sbi_paid_ids)->toArray(), 'AF'));

    //     PayrollUpload::where('id', $value1->id)->update([
    //         'data_json' => json_encode($sheet_data, true),
    //         'total_amount_to_be_paid' => round($only_paid, 2),
    //         'total_amount_uploaded_to_bank' => json_encode(['only_sbi_paid' => round($only_sbi_paid, 2), 'only_non_sbi_paid' => round($only_non_sbi_paid, 2)], true),
    //     ]);
    // }
    // return 'success';
});
/**
 * end ******
 */