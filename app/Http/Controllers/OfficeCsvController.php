<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\EmployeeMaster;
use App\Office;
use App\DesignationMaster;
use App\Helpers\PermissionHelper;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Reader\Csv;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class OfficeCsvController extends Controller
{
    private $employee;

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function create()
    {
        PermissionHelper::check(["office-master-file-upload"]);
        $header_title = 'Office File Upload';
        return view('office_csv_upload.emp_master_csv_create', compact('header_title'));
    }

    public function sampleDownload()
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // $sheet->setCellValue('A1', 'emp_office_name');
        // $sheet->setCellValue('B1', 'emp_proj_name');
        // $sheet->setCellValue('C1', 'emp_office_add');
        // $sheet->setCellValue('D1', 'emp_office_number');

        $sheet->setCellValue('A1', 'office name');
        $sheet->setCellValue('B1', 'project name');
        $sheet->setCellValue('C1', 'office address');
        $sheet->setCellValue('D1', 'contact no');

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="office_sample.xlsx"');
        header('Cache-Control: max-age=0');
        header('Cache-Control: max-age=1');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit();
    }

    public function store(Request $request)
    {
        try {
            DB::beginTransaction();
            $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
            $spreadsheet = $reader->load($request->upload_file);
            $sheet_data = ($spreadsheet->getActiveSheet()->toArray(null, true, true, true));
            array_shift($sheet_data);
            $data = [];
            foreach ($sheet_data as $key => $value) {

                $neasted_data['emp_office_name'] = $value['A'];
                $neasted_data['emp_proj_name'] = $value['B'];
                $neasted_data['emp_office_add'] = $value['C'];
                $neasted_data['emp_office_number'] = $value['D'];
                $neasted_data['created_at'] = date(now());
                $neasted_data['updated_at'] = date(now());

                $data[] = $neasted_data;
            }

            if (!empty($data)) {
                Office::insert($data);
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Sorry something went wrong.');
        }

        return redirect()->route('office.index')->with('success', 'Office added Successfully!');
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
