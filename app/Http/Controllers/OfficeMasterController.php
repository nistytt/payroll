<?php

namespace App\Http\Controllers;

use App\Helpers\PermissionHelper;
use Illuminate\Http\Request;
use App\Office;
use Spatie\Activitylog\Models\Activity;

class OfficeMasterController extends Controller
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
            'office-master-list-view',
            'office-master-list-edit',
            'office-master-list-deactive'
        ]);
        $header_title = 'Employee Office List';
        $office_lists = Office::all();
        return view('office.office_list', compact('office_lists', 'header_title'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        PermissionHelper::check(["office-master-create"]);
        $header_title = 'Employee Office';
        return view('office.office_create', compact('header_title'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        PermissionHelper::check(["office-master-create"]);
        $validatedData = $request->validate([
            'office_name' => 'required',
            // 'salary_group' => 'required',

        ]);

        $office_dtl = new Office();
        $office_dtl->emp_office_name = $request->office_name;
        $office_dtl->emp_proj_name = $request->proj_name;
        // $office_dtl->emp_salary_group = $request->salary_group;
        $office_dtl->emp_office_add = $request->office_add;
        $office_dtl->emp_office_number = $request->contact_num;
        $office_dtl->save();

        return redirect()->route('office.index')->with('success', 'Office saved successfully!');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        PermissionHelper::check(["office-master-list-view"]);
        $header_title = 'Employee Office Details';
        $office_dtl = Office::find($id);
        return view('office.office_view', compact('office_dtl', 'header_title'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        PermissionHelper::check(["office-master-list-edit"]);
        $header_title = 'Employee Office Update';
        $office_dtl = Office::find($id);
        return view('office.office_create', compact('office_dtl', 'header_title'));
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
        PermissionHelper::check(["office-master-list-edit"]);
        $validatedData = $request->validate([
            // 'proj_name' => 'required|string|max:191',
        ]);

        $office_dtl = Office::find($id);
        $office_dtl->emp_office_name = $request->office_name;
        $office_dtl->emp_proj_name = $request->proj_name;
        $office_dtl->emp_office_add = $request->office_add;
        $office_dtl->emp_office_number = $request->contact_num;
        $office_dtl->save();

        return redirect()->route('office.index')->with('success', 'Office updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $office = Office::find($id);
        $office->delete();

        return redirect()->route('office.index')->with('success', 'Office deactivated successfully!');
    }
}
