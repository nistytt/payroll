<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\EmployeeMaster;
use App\Office;
use App\DesignationMaster;
use App\Helpers\PermissionHelper;
use App\SalaryGroup;
use PhpOffice\PhpSpreadsheet\Reader\Csv;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Illuminate\Support\Facades\DB;

class EmployeeMasterCsvController extends Controller
{
    private $employee;

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function create()
    {
        PermissionHelper::check(["employee-master-file-upload"]);
        $header_title = 'Employee Master File Upload';
        $emp_lists = EmployeeMaster::select('emp_id', 'emp_name')->where('emp_flag', 0)->get();
        $designation_lists = DesignationMaster::all();
        return view('employee_master_csv_upload.emp_master_csv_create', compact('header_title', 'emp_lists', 'designation_lists'));
    }

    public function store(Request $request)
    {
        $office_lists = Office::select('emp_office_id',DB::raw('TRIM( emp_office_name ) AS emp_office_name'))->pluck('emp_office_id', 'emp_office_name')->toArray();
        $designation_lists = DesignationMaster::select('desig_id', 'desig_name')->pluck('desig_id', 'desig_name')->toArray();
        $salary_groups = SalaryGroup::select('salary_id', 'group_name')->pluck('salary_id', 'group_name')->toArray();

        $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
        // $reader->setReadDataOnly(true);
        $spreadsheet = $reader->load($request->upload_file);
        $sheet_data = $spreadsheet->getActiveSheet()->toArray(null, true, true, true);
        foreach ($sheet_data as $key => $value) {
            if ($key != 1) {
                //dd($value,$office_lists);
                $neasted_data['salary_group_id'] = array_key_exists($value['A'], $salary_groups) ? $salary_groups[$value['A']] : null;
                $neasted_data['office_id'] = array_key_exists($value['B'], $office_lists) ? $office_lists[$value['B']] : null;
                $neasted_data['desig_id'] = array_key_exists($value['C'], $designation_lists) ? $designation_lists[$value['C']] : null;
                $neasted_data['employee_uniq_id'] = $value['D'];
                $neasted_data['emp_name'] = $value['E'];
                $neasted_data['emp_gender'] = $value['F'];
                $neasted_data['emp_pan_number'] = $value['G'];
                $neasted_data['emp_aadhar_number'] = $value['H'];
                $neasted_data['emp_dob'] = $value['I'];
                $neasted_data['emp_doj'] = $value['J'];
                $neasted_data['emp_add_line_one'] = $value['K'];
                $neasted_data['emp_add_line_two'] = $value['L'];
                $neasted_data['emp_contact_number'] = $value['M'];
                $neasted_data['emp_blood_group'] = $value['N'];
                $neasted_data['emp_mail_id'] = $value['O'];
                $neasted_data['is_sbi_account'] = strtolower($value['P']);
                $neasted_data['emp_bank_acc_number'] = $value['Q'];
                $neasted_data['emp_bank_ifsc_code'] = $value['R'];
                $neasted_data['emp_bank_branch_name'] = $value['S'];
                $neasted_data['emp_ref_name'] = $value['T'];
                $neasted_data['emp_ref_number'] = $value['U'];
                $neasted_data['emp_father_name'] = $value['V'];
                $neasted_data['emp_father_number'] = $value['W'];
                $neasted_data['emp_father_occupation'] = $value['X'];
                $neasted_data['emp_mother_name'] = $value['Y'];
                $neasted_data['emp_mother_number'] = $value['Z'];
                $neasted_data['emp_mother_occupation'] = $value['AA'];
                $neasted_data['emp_emerg_name'] = $value['AB'];
                $neasted_data['emp_emerg_rship'] = $value['AC'];
                $neasted_data['emp_emerg_number'] = $value['AD'];
                $neasted_data['emp_emerg_email'] = $value['AE'];
                $neasted_data['emp_tenth_regular'] = $value['AF'];
                $neasted_data['emp_tenth_inst'] = $value['AG'];
                $neasted_data['emp_tenth_year'] = $value['AH'];
                $neasted_data['emp_tenth_percent'] = $value['AI'];
                $neasted_data['emp_twelth_regular'] = $value['AJ'];
                $neasted_data['emp_twelth_inst'] = $value['AK'];
                $neasted_data['emp_twelth_year'] = $value['AL'];
                $neasted_data['emp_twelth_percent'] = $value['AM'];
                $neasted_data['emp_degree_regular'] = $value['AN'];
                $neasted_data['emp_degree_inst'] = $value['AO'];
                $neasted_data['emp_degree_year'] = $value['AP'];
                $neasted_data['emp_degree_percent'] = $value['AQ'];
                $neasted_data['emp_addnl_qual'] = $value['AR'];
                $neasted_data['emp_exp_org_name'] = $value['AS'];
                $neasted_data['emp_exp_org_exp'] = $value['AT'];
                $neasted_data['emp_exp_desg'] = $value['AU'];
                $neasted_data['emp_exp_years'] = $value['AV'];
                $neasted_data['emp_prof_ref_name'] = $value['AW'];
                $neasted_data['emp_prof_ref_number'] = $value['AX'];
                $neasted_data['emp_prof_ref_occup'] = $value['AY'];
                $neasted_data['emp_uan_no'] = $value['AZ'];
                $neasted_data['emp_esic_no'] = $value['BA'];
                $neasted_data['emp_code'] = $value['BB'];
                $neasted_data['created_at'] = date(now());
                $neasted_data['updated_at'] = date(now());
                $neasted_data['emp_flag'] = 1;
                $data[] = $neasted_data;
            }
        }
        EmployeeMaster::insert($data);

        return redirect()->route('employee_master.index')->with('success', 'Employee added Successfully!');
    }


    public function sampleEmployeeMaster()
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setCellValue('A1', 'Salary Group');
        $sheet->setCellValue('B1', 'Office name');
        $sheet->setCellValue('C1', 'Designation name');
        $sheet->setCellValue('D1', 'Payroll id');
        $sheet->setCellValue('E1', 'Employee name');
        $sheet->setCellValue('F1', 'Gender');
        $sheet->setCellValue('G1', 'Pan Number');
        $sheet->setCellValue('H1', 'Aadhar Number');
        $sheet->setCellValue('I1', 'Date Of Birth');
        $sheet->setCellValue('J1', 'Date Of Join');
        $sheet->setCellValue('K1', 'Address Line 1');
        $sheet->setCellValue('L1', 'Address Line 2');
        $sheet->setCellValue('M1', 'Contact Mobile Number');
        $sheet->setCellValue('N1', 'Blood Group');
        $sheet->setCellValue('O1', 'Email Id');
        $sheet->setCellValue('P1', 'Is SBI Account Holder');
        $sheet->setCellValue('Q1', 'Bank Account Number');
        $sheet->setCellValue('R1', 'IFSC Code');
        $sheet->setCellValue('S1', 'Branch Name');
        $sheet->setCellValue('T1', 'Name Of The Referance Person');
        $sheet->setCellValue('U1', 'Contact Of Referance Number');
        $sheet->setCellValue('V1', "Father's Name");
        $sheet->setCellValue('W1', 'Contact Number');
        $sheet->setCellValue('X1', 'Occupation');
        $sheet->setCellValue('Y1', "Mother's Name");
        $sheet->setCellValue('Z1', 'Contact Number');
        $sheet->setCellValue('AA1', 'Occupation');
        $sheet->setCellValue('AB1', 'Emergency Contact Name');
        $sheet->setCellValue('AC1', 'Relationship');
        $sheet->setCellValue('AD1', 'Mobile Number');
        $sheet->setCellValue('AE1', 'Email');
        $sheet->setCellValue('AF1', 'Xth Regular');
        $sheet->setCellValue('AG1', 'Xth Institute Name');
        $sheet->setCellValue('AH1', 'Xth Year Of Passing');
        $sheet->setCellValue('AI1', 'Xth Percentage Details');
        $sheet->setCellValue('AJ1', 'XIIth Regular');
        $sheet->setCellValue('AK1', 'XIIth Institute Name');
        $sheet->setCellValue('AL1', 'XIIth Year Of Passing');
        $sheet->setCellValue('AM1', 'XIIth Percentage Details');
        $sheet->setCellValue('AN1', 'Bachelor Degree Regular');
        $sheet->setCellValue('AO1', 'Bachelor Degree Institute Name');
        $sheet->setCellValue('AP1', 'Bachelor Degree Year Of Passing');
        $sheet->setCellValue('AQ1', 'Bachelor Degree Percentage Details');
        $sheet->setCellValue('AR1', 'Additional Qualification');
        $sheet->setCellValue('AS1', 'Name Of The Organization');
        $sheet->setCellValue('AT1', 'Address');
        $sheet->setCellValue('AU1', 'Designation Held');
        $sheet->setCellValue('AV1', 'Number Of Years Of Experience');
        $sheet->setCellValue('AW1', 'Name');
        $sheet->setCellValue('AX1', 'Mobile Number');
        $sheet->setCellValue('AY1', 'Occupation');
        $sheet->setCellValue('AZ1', 'Employee PF');
        $sheet->setCellValue('BA1', 'Employee ESI');
        $sheet->setCellValue('BB1', 'Employee Code');

        //data for example
        $sheet->setCellValue('A2', 'azamgarh_urban');
        $sheet->setCellValue('B2', 'UP-AZAMGARH-EDC1AZAMGARH-EDDIIAZAMGARH-EDSD3MAHARAJGANJ');
        $sheet->setCellValue('C2', 'Meter Reader');
        $sheet->setCellValue('D2', '12345');
        $sheet->setCellValue('E2', 'ANIL KUMAR GUPTA');
        $sheet->setCellValue('F2', 'Male');
        $sheet->setCellValue('G2', 'APKPB8853T');
        $sheet->setCellValue('H2', '456321788');
        $sheet->setCellValue('I2', '19-02-2020');
        $sheet->setCellValue('J2', 'dd-mm-yyyy');
        $sheet->setCellValue('K2', 'AZAMGARH');
        $sheet->setCellValue('L2', 'VILL=PO- MITTUPUR AZH.276288');
        $sheet->setCellValue('M2', '7785900919');
        $sheet->setCellValue('N2', 'O+');
        $sheet->setCellValue('O2', 'shrma_34@gmail.com');
        $sheet->setCellValue('P2', 'Yes');
        $sheet->setCellValue('Q2', '33797802627');
        $sheet->setCellValue('R2', 'SBIN0008220');
        $sheet->setCellValue('S2', 'Phoolpur');
        $sheet->setCellValue('T2', 'HR - Gorakhpur Office');
        $sheet->setCellValue('U2', '7618097987');
        $sheet->setCellValue('V2', "RAMASHARAY SHARMA");
        $sheet->setCellValue('W2', '4563217890');
        $sheet->setCellValue('X2', 'Service');
        $sheet->setCellValue('Y2', "Sitarani Sharma");
        $sheet->setCellValue('Z2', '9632588741');
        $sheet->setCellValue('AA2', 'Home Maker');
        $sheet->setCellValue('AB2', 'RAMASHARAY SHARMA');
        $sheet->setCellValue('AC2', 'Father');
        $sheet->setCellValue('AD2', '5896321470');
        $sheet->setCellValue('AE2', 'shrma_34@gmail.com');
        $sheet->setCellValue('AF2', 'Yes');
        $sheet->setCellValue('AG2', 'PHOOLPUR SECONDARY SCHOOL');
        $sheet->setCellValue('AH2', '2000');
        $sheet->setCellValue('AI2', '70%');
        $sheet->setCellValue('AJ2', 'Yes');
        $sheet->setCellValue('AK2', 'PHOOLPUR High SECONDARY SCHOOL');
        $sheet->setCellValue('AL2', '2002');
        $sheet->setCellValue('AM2', '65%');
        $sheet->setCellValue('AN2', 'Bachelor Degree Regular');
        $sheet->setCellValue('AO2', 'PHOOLPUR College');
        $sheet->setCellValue('AP2', '2005');
        $sheet->setCellValue('AQ2', '60%');
        $sheet->setCellValue('AR2', 'None');
        $sheet->setCellValue('AS2', 'Intel');
        $sheet->setCellValue('AT2', 'Kolkata');
        $sheet->setCellValue('AU2', 'Manager');
        $sheet->setCellValue('AV2', '5 Years');
        $sheet->setCellValue('AW2', 'SANDEEP SHARMA');
        $sheet->setCellValue('AX2', '9638521470');
        $sheet->setCellValue('AY2', 'Manager');
        $sheet->setCellValue('AZ2', '');
        $sheet->setCellValue('BA2', '');
        $sheet->setCellValue('BB2', '');

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="employee_master_sample.xlsx"');
        header('Cache-Control: max-age=0');
        header('Cache-Control: max-age=1');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit();
    }

    public function array2csv($data, $delimiter = ',', $enclosure = '"', $escape_char = "\\")
    {
        $f = fopen('php://memory', 'r+');
        foreach ($data as $item) {
            fputcsv($f, $item, $delimiter, $enclosure, $escape_char);
        }
        rewind($f);
        return stream_get_contents($f);
    }

    function csv_to_array($filename = '', $delimiter = ',')
    {
        if (!file_exists($filename) || !is_readable($filename))
            return FALSE;

        $header = NULL;
        $data = array();
        if (($handle = fopen($filename, 'r')) !== FALSE) {
            while (($row = fgetcsv($handle, 1000, $delimiter)) !== FALSE) {
                if (!$header)
                    $header = $row;
                else
                    $data[] = array_combine($header, $row);
            }
            fclose($handle);
        }
        return $data;
    }
}
