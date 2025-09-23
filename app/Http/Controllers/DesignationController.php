<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\DesignationMaster;
use App\Helpers\PermissionHelper;

class DesignationController extends Controller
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
            'designation-master-list-view',
            'designation-master-list-edit',
            'designation-master-list-deactive'
        ]);
        $header_title = 'Designation List';
        $designation_lists = DesignationMaster::all();

        return view('designation.designation_list', compact('designation_lists', 'header_title'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        PermissionHelper::check(["designation-master-create"]);
        $header_title = 'Designation Create';
        return view('designation.designation_create', compact('header_title'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        PermissionHelper::check(["designation-master-create"]);
        $validatedData = $request->validate([
            'desig_name' => 'required|string|max:191',
        ]);

        $designation_dtl = new DesignationMaster();
        $designation_dtl->desig_name = $request->desig_name;
        $designation_dtl->desig_type = $request->desig_type;
        // $designation_dtl->desig_icon = $request->desig_icon;
        if ($request->has('desig_icon')) {
            $designation_dtl->desig_icon = $request->desig_icon->store('desig_icon', 'public');
        }
        $designation_dtl->save();

        return redirect()->route('designation.index')->with('success', 'Designation saved successfully!');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        PermissionHelper::check(["designation-master-list-view"]);
        $header_title = 'Designation Details';
        $designation_dtl = DesignationMaster::find($id);
        return view('designation.designation_view', compact('designation_dtl', 'header_title'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        PermissionHelper::check(["designation-master-list-edit"]);
        $header_title = 'Designation Update';
        $designation_dtl = DesignationMaster::find($id);
        return view('designation.designation_create', compact('designation_dtl', 'header_title'));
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
        PermissionHelper::check(["designation-master-list-edit"]);
        $validatedData = $request->validate([
            'desig_name' => 'required|string|max:191',
        ]);

        $designation_dtl = DesignationMaster::find($id);
        $designation_dtl->desig_name = $request->desig_name;
        $designation_dtl->desig_type = $request->desig_type;
        if ($request->desig_icon) {
            # code...
            $designation_dtl->desig_icon = $request->desig_icon->store('desig_icon', 'public');
        }
        $designation_dtl->save();

        return redirect()->route('designation.index')->with('success', 'Designation updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $designation = DesignationMaster::find($id);
        $designation->delete();

        return redirect()->route('designation.index')->with('success', 'Designation deactivated successfully!');
    }
}
