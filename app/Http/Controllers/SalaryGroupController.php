<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\SalaryGroup;
use App\Helpers\PermissionHelper;

class SalaryGroupController extends Controller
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
            'salary-group-master-list-view',
            'salary-group-master-list-edit',
            'salary-group-master-list-deactive'
        ]);
        $header_title = 'Salary Group List';
        $salary_group_lists = SalaryGroup::with('bank_master')->get();
        return view('salary_group.salarygroup_list', compact('salary_group_lists', 'header_title'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        PermissionHelper::check(["salary-group-master-create"]);
        $header_title = 'Salary Group Create';
        return view('salary_group.salarygroup_create', compact('header_title'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        PermissionHelper::check(["salary-group-master-create"]);
        $validatedData = $request->validate([
            'proj_name' => 'required',
            'group_name' => 'required',
        ]);

        $salary_group_dtl = new SalaryGroup();
        $salary_group_dtl->bank_id = $request->bank_id;
        $salary_group_dtl->proj_name = $request->proj_name;
        $salary_group_dtl->group_name = $request->group_name;
        $salary_group_dtl->description = $request->description;
        $salary_group_dtl->save();

        return redirect()->route('salary_group.index')->with('success', 'Salary Group saved successfully!');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        PermissionHelper::check(["salary-group-master-list-view"]);
        $header_title = 'Salary Group Details';
        $salary_group_dtl = SalaryGroup::find($id);
        return view('salary_group.salarygroup_view', compact('salary_group_dtl', 'header_title'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        PermissionHelper::check(["salary-group-master-list-edit"]);
        $header_title = 'Salary Group Update';
        $salary_group_dtl = SalaryGroup::find($id);
        return view('salary_group.salarygroup_create', compact('salary_group_dtl', 'header_title'));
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
        PermissionHelper::check(["salary-group-master-list-edit"]);
        $validatedData = $request->validate([
            'group_name' => 'required|string|max:191',
        ]);

        $salary_group_dtl = SalaryGroup::find($id);
        $salary_group_dtl->bank_id = $request->bank_id;
        $salary_group_dtl->proj_name = $request->proj_name;
        $salary_group_dtl->group_name = $request->group_name;
        $salary_group_dtl->description = $request->description;
        $salary_group_dtl->save();

        return redirect()->route('salary_group.index')->with('success', 'Salary Group updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $salary_group = SalaryGroup::find($id);
        $salary_group->delete();

        return redirect()->route('salary_group.index')->with('success', 'Salary Group deactivated successfully!');
    }
}
