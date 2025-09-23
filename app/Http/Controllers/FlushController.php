<?php

namespace App\Http\Controllers;

use App\EmployeeMaster;
use App\EmployeeMasterChecklist;
use App\Office;
use App\PaymentFixation;
use App\PayrollProcess;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FlushController extends Controller
{
    /**
     * flush meter or employee
     */
    public function flushMeterEmploye($id)
    {


        try {
            DB::beginTransaction();
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');

            if ($id == 3) {
                /**
                 * office delete
                 */
                Office::truncate();
            } else {

                $employee = EmployeeMaster::withTrashed()->where('emp_flag', $id)->get();
                $em_ids = array_column($employee->toArray(), 'emp_id');
                
                EmployeeMasterChecklist::whereIn('emp_id', $em_ids)->delete();
                PayrollProcess::whereIn('emp_id', $em_ids)->delete();
                PaymentFixation::whereIn('emp_id', $em_ids)->delete();
                EmployeeMaster::where('emp_flag', $id)->forceDelete();
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', $e->getMessage() . 'Something went wrong.');
        }
        return redirect()->back()->with('success', 'Deleted successfully.');
    }
}
