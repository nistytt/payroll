<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Zone;
use App\Circle;
use App\Division;
use App\SubDivision;
use App\Office;
use App\payrollProcessHistory;

class AjaxController extends Controller
{
    /**
     * project wise zone select option
     */
    public function getZone(Request $request)
    {
        $zone_data = Zone::where('project_id', $request->project_id)->select('zone_id', 'zone_name')->get();
        return $zone_data;
    }

    /**
     * zone wise circle select option
     */
    public function getCircle(Request $request)
    {
        $circle_data = Circle::where('zone_id', $request->zone_id)->select('circle_id', 'circle_name')->get();
        return $circle_data;
    }

    /**
     * circle wise division select option
     */
    public function getDivision(Request $request)
    {
        $division_data = Division::where('circle_id', $request->circle_id)->select('division_id', 'division_name')->get();
        return $division_data;
    }

    /**
     * division wise sub-division select option
     */
    public function getSubDivision(Request $request)
    {
        $sub_division_data = SubDivision::where('division_id', $request->division_id)->select('sub_division_id', 'sub_division_name')->get();
        return $sub_division_data;
    }

    /**
     * project name wise office-name select option from tbl_office
     */
    public function getOffice(Request $request)
    {
        $office_data = Office::where('emp_proj_name', $request->proj_name)->select('emp_office_id', 'emp_office_name')->get();
        return $office_data;
    }

    public function download_data(Request $request)
    {
        $data = payrollProcessHistory::with(['user' => function ($query) {
            $query->select('id', 'name');
        }])->where('download_upload', 'd')->get();
        return $data;
    }

    public function upload_data(Request $request)
    {
        $data = payrollProcessHistory::with(['user' => function ($query) {
            $query->select('id', 'name');
        }])->where('download_upload', 'u')->get();
        return $data;
    }
}
