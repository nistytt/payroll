<?php

namespace App\Http\Controllers;

use App\Helpers\PermissionHelper;
use Illuminate\Http\Request;
use App\SalaryCompany;

class ComponentController extends Controller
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
            'component-master-list-view',
            'component-master-list-edit',
            'component-master-list-deactive'
        ]);
        $header_title = 'Component List';
        $component_lists = SalaryCompany::all();
        return view('component.component_list', compact('component_lists', 'header_title'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        PermissionHelper::check(["component-master-create"]);
        $header_title = 'Component Master Add';
        return view('component.component_create', compact('header_title'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        PermissionHelper::check(["component-master-create"]);
        $validatedData = $request->validate([
            'comp_name' => 'required|string|max:191',
        ]);

        $data_position = (SalaryCompany::all()->count() + 11);
        $component_dtl = new SalaryCompany;
        $component_dtl->comp_name = $request->comp_name;
        $component_dtl->comp_type = $request->comp_type;
        $component_dtl->comp_position = $this->num2alpha($data_position);

        $component_dtl->save();

        return redirect()->route('component.index')->with('success', 'Component saved successfully!');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        PermissionHelper::check(["component-master-list-view"]);
        $header_title = 'Component View';
        $component_dtl = SalaryCompany::find($id);
        return view('component.component_view', compact('component_dtl', 'header_title'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        PermissionHelper::check(["component-master-list-edit"]);
        $header_title = 'Component Update';
        $component_dtl = SalaryCompany::find($id);
        return view('component.component_create', compact('component_dtl', 'header_title'));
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
        PermissionHelper::check(["component-master-list-edit"]);
        $validatedData = $request->validate([
            'comp_name' => 'required|string|max:191',
        ]);

        $component_dtl = SalaryCompany::find($id);
        $component_dtl->comp_name = $request->comp_name;
        $component_dtl->comp_type = $request->comp_type;

        $component_dtl->save();

        return redirect()->route('component.index')->with('success', 'Component updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $component = SalaryCompany::find($id);
        $component->delete();

        return redirect()->route('component.index')->with('success', 'Component deactivated successfully!');
    }

    function num2alpha($n)
    {
        $r = '';
        for ($i = 1; $n >= 0 && $i < 10; $i++) {
            $r = chr(0x41 + ($n % pow(26, $i) / pow(26, $i - 1))) . $r;
            $n -= pow(26, $i);
        }
        return $r;
    }
}
