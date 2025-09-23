<?php

namespace App\Http\Controllers;

use App\EmployeeMaster;
use App\Helpers\PermissionHelper;
use App\Permission;
use App\Role;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\Spreadsheet;

class UserController extends Controller
{

    /**
     * create user view
     */
    public function create()
    {
        PermissionHelper::check(["settings-all"]);
        return view('user.create', [
            'roles' => Role::all(),
            'header_title' => 'Create User And Assign permissions'
        ]);
    }

    /**
     * show user view
     */
    public function show()
    {
        PermissionHelper::check(["settings-all"]);
        // dd(User::all()->toArray());
        return view('user.show', [
            'users' => User::all(),
            'header_title' => 'Create User And Assign permissions'
        ]);
    }

    /**
     * edit user view
     */
    public function edit($id)
    {
        PermissionHelper::check(["settings-all"]);
        return view('user.edit', [
            'user' => User::find($id),
            'roles' => Role::all(),
            'header_title' => 'Create User And Assign permissions'
        ]);
    }

    /**
     * create user view
     */
    public function store(Request $request)
    {
        PermissionHelper::check(["settings-all"]);
        $request->validate([
            'name' => ['required'],
            'email' => ['required', 'unique:users,email'],
            'password' => ['required'],
            'role' => ['required']
        ]);
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role_id' => $request->role,
        ]);

        return redirect()->back()->with('success', 'Created successfully.');
    }



    /**
     * edit user view
     */
    public function update(Request $request)
    {
        PermissionHelper::check(["settings-all"]);
        $request->validate([
            'name' => ['required'],
            'email' => ['required'],
            'role' => ['required']
        ]);
        if (User::where([['email', $request->email], ['id', '!=', $request->id]])->first()) {
            return redirect()->back()->with('error', 'Email already exists.');
        }

        if (isset($request->password) && $request->password != null) {
            User::where('id', $request->id)->update([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role_id' => $request->role,
            ]);
        } else {
            User::where('id', $request->id)->update([
                'name' => $request->name,
                'email' => $request->email,
                'role_id' => $request->role,
            ]);
        }
        return redirect()->back()->with('success', 'Updated successfully.');
    }

    /**
     * delete user view
     */
    public function destroy($id)
    {
        PermissionHelper::check(["settings-all"]);
        User::where('id', $id)->delete();
        return redirect()->route('user.show')->with('success', 'Deleted successfully.');
    }

    /**
     * change pass view
     */
    public function changePass()
    {
        return view('auth.changePass', ['header_title' => 'Change Password']);
    }

    /**
     * doChangePass
     */
    public function doChangePass(Request $request)
    {
        // dd($request->all());
        if (isset($request->password)) {
            User::where('id', Auth::id())->update([
                'password' => Hash::make($request->password),
            ]);
        }
        return redirect()->back()->with('success', 'Password Changed Successfully');
    }

    /**
     * doChangePass
     */
    public function testUpload(Request $request)
    {
        // "A" => "Payroll ID"
        // "B" => "DOJ"
        // "C" => "Aadhar"
        // "D" => "UAN"
        // "E" => "ESI"
        // "F" => "Salary Group New"
        // dd($request->all());

        $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($request->upload_file);
        $sheet_data = $spreadsheet->getActiveSheet()->toArray(null, true, true, true);
        array_shift($sheet_data);
        // dd($sheet_data);

        foreach ($sheet_data as $key => $value) {
            $check = EmployeeMaster::where('employee_uniq_id', $value['A'])->first();
            if (!empty($check)) {
                $check->emp_doj = $value['B'];
                $check->emp_aadhar_number = $value['C'];
                $check->emp_uan_no = $value['D'];
                $check->emp_esic_no = $value['E'];
                $check->salary_group_id = $request->op_Ch;
                $check->save();
                // $check->update([
                //     'emp_doj' => $value['B'],
                //     'emp_aadhar_number' => $value['C'],
                //     'emp_uan_no' => $value['D'],
                //     'emp_esic_no' => $value['E'],
                //     'salary_group_id' => $value['F'],
                // ]);
            }
            // dd($value['A'],);
        }
        return redirect()->back()->with('success', 'Password Changed Successfully');
    }
}