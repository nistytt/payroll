<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use App\PayrollProcess;
use App\SalaryCompany;
use App\EmployeeMaster;
use App\payrollProcessHistory;
use Auth;

class ExcelController extends Controller
{
    public function samplePayroll_per($proj_name, $salary_group, $pay_month, $pay_year)
    {
        $emp_data = EmployeeMaster::with('office', 'designation', 'salary_group')
            // ->whereHas('office', function ($query) use ($proj_name) {
            //     $query->where('emp_proj_name', $proj_name);
            // })
            ->where([['salary_group_id', $salary_group]])->get();
        $proj_name = $emp_data[0]->salary_group->group_name;

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->mergeCells('A1:A2');
        $sheet->setCellValue('A1', 'Sl No');
        $sheet->mergeCells('B1:B2');
        $sheet->setCellValue('B1', 'Salary group');
        $sheet->mergeCells('C1:C2');
        $sheet->setCellValue('C1', 'Payroll id');
        $sheet->mergeCells('D1:D2');
        $sheet->setCellValue('D1', 'Supply Office');
        $sheet->mergeCells('E1:E2');
        $sheet->setCellValue('E1', 'Name of Employee');
        $sheet->mergeCells('F1:F2');
        $sheet->setCellValue('F1', 'Billed Quantity');
        $sheet->mergeCells('G1:G2');
        $sheet->setCellValue('G1', 'No of days present');
        $sheet->mergeCells('H1:H2');
        $sheet->setCellValue('H1', 'Aadhar No');
        $sheet->mergeCells('I1:I2');
        $sheet->setCellValue('I1', 'EPF No');
        $sheet->mergeCells('J1:J2');
        $sheet->setCellValue('J1', 'ESIC No');
        $sheet->mergeCells('K1:K2');
        $sheet->setCellValue('K1', 'Bank Account No');
        $sheet->mergeCells('L1:L2');
        $sheet->setCellValue('L1', 'CTC');

        $sheet->mergeCells('M1:R1');
        $sheet->setCellValue('M1', 'Amount of Wages Earned');
        $sheet->setCellValue('M2', 'Basic');
        $sheet->setCellValue('N2', 'HRA');
        $sheet->setCellValue('O2', 'Conveyance');
        $sheet->setCellValue('P2', 'Medical Allowance');
        $sheet->setCellValue('Q2', 'Incentive');
        $sheet->setCellValue('R2', 'Gross');

        $sheet->mergeCells('S1:U1');
        $sheet->setCellValue('S1', 'Employee Contribution');
        $sheet->setCellValue('S2', 'EPF');
        $sheet->setCellValue('T2', 'ESI');
        $sheet->setCellValue('U2', 'Mediclaim');
        $sheet->mergeCells('V1:V2');
        $sheet->setCellValue('V1', 'Total Employee Contribution');

        $sheet->mergeCells('W1:Z1');
        $sheet->setCellValue('W1', 'Employer Contribution');
        $sheet->setCellValue('X2', 'EPF');
        $sheet->setCellValue('Y2', 'ESI');
        $sheet->setCellValue('Z2', 'Mediclaim');
        $sheet->mergeCells('AA1:AA2');
        $sheet->setCellValue('AA1', 'Total Employer Contribution');

        $sheet->mergeCells('AA1:AA2');
        $sheet->setCellValue('AA1', 'Bonus Accumulated');
        $sheet->mergeCells('AB1:AB2');
        $sheet->setCellValue('AB1', 'Amount Payable');
        $sheet->mergeCells('AC1:AC2');
        $sheet->setCellValue('AC1', 'Food Allowance');
        $sheet->mergeCells('AD1:AD2');
        $sheet->setCellValue('AD1', 'Incentive');
        $sheet->mergeCells('AE1:AE2');
        $sheet->setCellValue('AE1', 'Deduction');
        $sheet->mergeCells('AF1:AF2');
        $sheet->setCellValue('AF1', 'Net Amount Payable');
        $sheet->mergeCells('AG1:AG2');
        $sheet->setCellValue('AG1', 'Payment status(p-paid/h-hold/z-zero)');



        foreach ($emp_data as $key => $data) {
            $cell_num = $key + 3;
            $sheet->setCellValue('A' . $cell_num, $key + 1);
            $sheet->setCellValue('B' . $cell_num, $data->salary_group->group_name);
            $sheet->setCellValue('C' . $cell_num, $data->employee_uniq_id);
            $sheet->setCellValue('D' . $cell_num, $data->office->emp_office_name);
            $sheet->setCellValue('E' . $cell_num, $data->emp_name);
            $sheet->setCellValue('F' . $cell_num, '');
            $sheet->setCellValue('G' . $cell_num, '');
            $sheet->setCellValue('H' . $cell_num, $data->emp_aadhar_number);
            $sheet->setCellValue('I' . $cell_num, $data->emp_uan_no);
            $sheet->setCellValue('J' . $cell_num, $data->emp_esic_no);
            $sheet->setCellValue('K' . $cell_num, $data->emp_bank_acc_number);
        }

        $nmonth = date("m", strtotime($pay_month));
        if ($nmonth > 3) {
            $f_year = $pay_year . '-' . ($pay_year + 1);
        } else {
            $f_year = ($pay_year - 1) . '-' . $pay_year;
        }

        $filename = $nmonth . '/' . $f_year . '/Payroll Wages Template.Xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename=' . $filename);
        header('Cache-Control: max-age=0');
        header('Cache-Control: max-age=1');



        $pay_roll_process = new payrollProcessHistory;
        $pay_roll_process->project_name = $proj_name;
        $pay_roll_process->download_upload = 'd';
        $pay_roll_process->status = 's';
        $pay_roll_process->insert_timestamp = date('Y-m-d H:i:s');
        $pay_roll_process->user_id = Auth::user()->id;
        $pay_roll_process->save();

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit();
    }

    public function samplePayroll($proj_name, $salary_group, $pay_month, $pay_year)
    {
        $emp_data = EmployeeMaster::with('office', 'designation', 'salary_group')
            // ->whereHas('office', function ($query) use ($proj_name) {
            //     $query->where('emp_proj_name', $proj_name);
            // })
            ->where([['salary_group_id', $salary_group]])->get();
        $proj_name = $emp_data[0]->salary_group->group_name;

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->mergeCells('A1:A2');
        $sheet->setCellValue('A1', 'Sl No');
        $sheet->mergeCells('B1:B2');
        $sheet->setCellValue('B1', 'Salary group');
        $sheet->mergeCells('C1:C2');
        $sheet->setCellValue('C1', 'Payroll id');
        $sheet->mergeCells('D1:D2');
        $sheet->setCellValue('D1', 'Supply Office');
        $sheet->mergeCells('E1:E2');
        $sheet->setCellValue('E1', 'Name of Employee');
        $sheet->mergeCells('F1:F2');
        $sheet->setCellValue('F1', 'Billed Quantity');
        $sheet->mergeCells('G1:G2');
        $sheet->setCellValue('G1', 'No of days present');
        $sheet->mergeCells('H1:H2');
        $sheet->setCellValue('H1', 'Aadhar No');
        $sheet->mergeCells('I1:I2');
        $sheet->setCellValue('I1', 'EPF No');
        $sheet->mergeCells('J1:J2');
        $sheet->setCellValue('J1', 'ESIC No');
        $sheet->mergeCells('K1:K2');
        $sheet->setCellValue('K1', 'Bank Account No');
        $sheet->mergeCells('L1:L2');
        $sheet->setCellValue('L1', 'Bank Ifsc');

        $all_comp = SalaryCompany::all();
        $group_by_comp_count = $all_comp->groupBy('comp_type')->map->count();
        $group_by_comp = $all_comp->groupBy('comp_type');

        foreach ($group_by_comp as $key => $comp_types) {
            $comp_start = 0;
            $comp_head_end = 0;
            if ($key != 'other') {
                $comp_head_start = $this->alpha2num($comp_types[0]->comp_position);
                $comp_head_end = $comp_head_start + $group_by_comp_count[$key] - 1;
                $sheet->mergeCells($this->num2alpha($comp_head_start) . '1:' . $this->num2alpha($comp_head_end) . '1');
                $sheet->setCellValue($this->num2alpha($comp_head_start) . '1', $key);
                $comp_start = $comp_head_start;
                foreach ($comp_types as $key_comp => $comp) {
                    $sheet->setCellValue($comp->comp_position . '2', $comp->comp_name);
                    $comp_start = $comp_start + 1;
                }
            } else {
                foreach ($comp_types as $key_comp => $comp) {
                    $sheet->mergeCells($comp->comp_position . '1:' . $comp->comp_position . '2');
                    $sheet->setCellValue($comp->comp_position . '1', $comp->comp_name);
                    $comp_start = $comp_start + 1;
                }
            }

            if ($key == 'Employee Contribution') {
                $sheet->mergeCells($this->num2alpha($comp_head_end + 1) . '1:' . $this->num2alpha($comp_head_end + 1) . '2');
                $sheet->setCellValue($this->num2alpha($comp_head_end + 1) . '1', 'Total ' . $key);
                $comp_head_start = $comp_head_end;
            } elseif ($key == 'Employer Contribution') {
                $sheet->mergeCells($this->num2alpha($comp_head_end + 2) . '1:' . $this->num2alpha($comp_head_end + 2) . '2');
                $sheet->setCellValue($this->num2alpha($comp_head_end + 2) . '1', 'Total ' . $key);
                $comp_head_start = $comp_head_end;
            } else {
                $comp_head_start = $comp_head_end;
            }
        }


        foreach ($emp_data as $key => $data) {
            // dd(strlen($data->emp_bank_acc_number));
            $cell_num = $key + 3;
            $sheet->setCellValue('A' . $cell_num, $key + 1);
            $sheet->setCellValue('B' . $cell_num, $data->salary_group->group_name ?? '');
            $sheet->setCellValue('C' . $cell_num, $data->employee_uniq_id ?? '');
            $sheet->setCellValue('D' . $cell_num, $data->office->emp_office_name ?? '');
            $sheet->setCellValue('E' . $cell_num, $data->emp_name ?? '');
            // $sheet->setCellValue('F' . $cell_num, '');
            // $sheet->setCellValue('G' . $cell_num, '');
            $sheet->setCellValue('H' . $cell_num, $data->emp_aadhar_number ?? '');
            $sheet->setCellValue('I' . $cell_num, $data->emp_uan_no ?? '');
            $sheet->setCellValue('J' . $cell_num, $data->emp_esic_no ?? '');
            $sheet->setCellValue('K' . $cell_num, strlen($data->emp_bank_acc_number) > 15 ? "'" . $data->emp_bank_acc_number : $data->emp_bank_acc_number);
            $sheet->setCellValue('L' . $cell_num, $data->emp_bank_ifsc_code ?? '');
        }

        $nmonth = date("m", strtotime($pay_month));
        if ($nmonth > 3) {
            $f_year = $pay_year . '-' . ($pay_year + 1);
        } else {
            $f_year = ($pay_year - 1) . '-' . $pay_year;
        }

        $filename = $nmonth . '/' . $f_year . '/Payroll Wages Template.Xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename=' . $filename);
        header('Cache-Control: max-age=0');
        header('Cache-Control: max-age=1');



        $pay_roll_process = new payrollProcessHistory;
        $pay_roll_process->project_name = $proj_name;
        $pay_roll_process->download_upload = 'd';
        $pay_roll_process->status = 's';
        $pay_roll_process->insert_timestamp = date('Y-m-d H:i:s');
        $pay_roll_process->user_id = Auth::user()->id;
        $pay_roll_process->save();

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit();
    }

    public function uploadPayroll(Request $request)
    {
        $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
        $reader->setReadDataOnly(true);
        $spreadsheet = $reader->load($request->upload_file);
        $sheet_data = $spreadsheet->getActiveSheet()->toArray(null, true, true, true);

        foreach ($sheet_data as $key => $value) {

            if ($key != 1) {
                $neasted_data['emp_id'] = null;
                $neasted_data['emp_paymonth'] = $value['B'];
                $neasted_data['emp_sal_comp_id'] = null;
                $neasted_data['emp_sal_value'] = $value['D'];
                $neasted_data['salary_process_date'] = $value['E'];
                $data[] = $neasted_data;
            }
        }

        PayrollProcess::insert($data);
        return back();
    }

    /**
     * Increment or decrement the specified resource position.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function component_position_calculation($addMinusposition)
    {
        $components = SalaryCompany::all();

        foreach ($components as $key => $value) {
            $pre_numeric = $this->alpha2num($value->comp_position);
            $prasent_numeric = $pre_numeric + ($addMinusposition);
            $alpha_pos = $this->num2alpha($prasent_numeric);
            //dd($value->comp_id, $alpha_pos);
            // $data = $data['comp_id'=>$value->comp_id,];
            SalaryCompany::where("comp_id", $value->comp_id)->update(['comp_position' => $alpha_pos]);
        }

        // return redirect()->route('component.index')->with('success', 'Component deactivated successfully!');
    }

    function toNum($data)
    {
        $alphabet = array(
            'a', 'b', 'c', 'd', 'e',
            'f', 'g', 'h', 'i', 'j',
            'k', 'l', 'm', 'n', 'o',
            'p', 'q', 'r', 's', 't',
            'u', 'v', 'w', 'x', 'y',
            'z'
        );
        $alpha_flip = array_flip($alphabet);
        $return_value = -1;
        $length = strlen($data);
        for ($i = 0; $i < $length; $i++) {
            $return_value +=
                ($alpha_flip[$data[$i]] + 1) * pow(26, ($length - $i - 1));
        }
        return $return_value;
    }
    /**
     * Converts an integer into the alphabet base (A-Z).
     *
     * @param int $n This is the number to convert.
     * @return string The converted number.
     * @author Theriault
     *
     */
    function num2alpha($n)
    {
        $r = '';
        for ($i = 1; $n >= 0 && $i < 10; $i++) {
            $r = chr(0x41 + ($n % pow(26, $i) / pow(26, $i - 1))) . $r;
            $n -= pow(26, $i);
        }
        return $r;
    }

    /**
     * Converts an alphabetic string into an integer.
     *
     * @param int $n This is the number to convert.
     * @return string The converted number.
     * @author Theriault
     *
     */
    function alpha2num($a)
    {
        $r = 0;
        $l = strlen($a);
        for ($i = 0; $i < $l; $i++) {
            $r += pow(26, $i) * (ord($a[$l - $i - 1]) - 0x40);
        }
        return $r - 1;
    }
}
