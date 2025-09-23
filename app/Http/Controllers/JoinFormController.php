<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\EmployeeMaster;
use App\EmployeeMasterChecklist;

class JoinFormController extends Controller
{
    public function joining()
    {
       return view('joining');
    }

    public function joiningForm(Request $request)
    {
        $validatedData = $request->validate([
            'emp_aadhar_number'=>['required','unique:tbl_employee_master','max:2000'],
            'emp_pan_number'=>['required','unique:tbl_employee_master','max:2000'],
        ]);

        $employee = new EmployeeMaster();
        $employee->emp_name = $request->emp_name;
        $employee->emp_doj = $request->emp_doj;
        $employee->emp_gender = $request->emp_gender;
        $employee->emp_aadhar_number = $request->emp_aadhar_number;
        $employee->emp_pan_number = $request->emp_pan_number;

        $employee->emp_father_name = $request->emp_father_name;
        $employee->emp_dob = $request->emp_dob;
        $employee->emp_add_line_one = $request->emp_add_line_one;
        $employee->emp_add_line_two = $request->emp_add_line_two;
        $employee->emp_contact_number = $request->emp_contact_number;

        $employee->emp_blood_group = $request->emp_blood_group;
        $employee->emp_mail_id = $request->emp_mail_id;
        $employee->emp_passbook_image = $request->emp_passbook_image;
        $employee->emp_bank_acc_number = $request->emp_bank_acc_number;
        $employee->emp_bank_ifsc_code = $request->emp_bank_ifsc_code;

        $employee->emp_bank_branch_name = $request->emp_bank_branch_name;
        $employee->emp_ref_name = $request->emp_ref_name;
        $employee->emp_ref_number = $request->emp_ref_number;
        $employee->emp_father_occupation = $request->emp_father_occupation;
        $employee->emp_father_number = $request->emp_father_number;

        $employee->emp_mother_name = $request->emp_mother_name;
        $employee->emp_mother_occupation = $request->emp_mother_occupation;
        $employee->emp_mother_number = $request->emp_mother_number;
        $employee->emp_emerg_name = $request->emp_emerg_name;
        $employee->emp_emerg_number = $request->emp_emerg_number;

        $employee->emp_emerg_rship = $request->emp_emerg_rship;
        $employee->emp_emerg_email = $request->emp_emerg_email;
        $employee->emp_tenth_regular = $request->emp_tenth_regular;
        $employee->emp_tenth_inst = $request->emp_tenth_inst;
        $employee->emp_tenth_year = $request->emp_tenth_year;

        $employee->emp_tenth_percent = $request->emp_tenth_percent;
        $employee->emp_twelth_regular = $request->emp_twelth_regular;
        $employee->emp_twelth_inst = $request->emp_twelth_inst;
        $employee->emp_twelth_year = $request->emp_twelth_year;
        $employee->emp_twelth_percent = $request->emp_twelth_percent;

        $employee->emp_degree_regular = $request->emp_degree_regular;
        $employee->emp_degree_inst = $request->emp_degree_inst;
        $employee->emp_degree_year = $request->emp_degree_year;
        $employee->emp_degree_percent = $request->emp_degree_percent;
        $employee->emp_addnl_qual = $request->emp_addnl_qual;

        $employee->emp_exp_org_name = $request->emp_exp_org_name;
        $employee->emp_exp_org_exp = $request->emp_exp_org_exp;
        $employee->emp_prof_ref_name = $request->emp_prof_ref_name;
        $employee->emp_prof_ref_number = $request->emp_prof_ref_number;
        $employee->emp_prof_ref_occup = $request->emp_prof_ref_occup;
        // if ($request->hasFile('sbi_passbook')) {

        //     $employee->emp_passbook_image = $request->sbi_passbook->store('passbook', 'public');
        // }
       $employee_save = $employee->save();
    //    dd($employee_save);
       $this->doc_chk_list($request, $employee->emp_id);

        return redirect('succeess')->with('status', 'Joining Form  Save successfully');
    }

    /**
     * add document collection check list 1
     *
     * @param Request $request
     */
    private function doc_chk_list(Request $request, $emp_id)
    {
        // dd($request->all());
        if ($request->resume_chk == 1) {

            $em_mast_chk_list = new EmployeeMasterChecklist();
            $em_mast_chk_list->emp_id = $emp_id;
            $em_mast_chk_list->emp_doc_name = 'resume';
            $em_mast_chk_list->emp_check_list_status = $request->resume_chk;
            $em_mast_chk_list->save();
        }

        if ($request->add_chk == 1) {
            $em_mast_chk_list = new EmployeeMasterChecklist();
            $em_mast_chk_list->emp_id = $emp_id;
            $em_mast_chk_list->emp_doc_name = 'address proof';
            $em_mast_chk_list->emp_check_list_status = $request->add_chk;
            $em_mast_chk_list->save();
        }

        if ($request->pan_chk == 1) {

            $em_mast_chk_list = new EmployeeMasterChecklist();
            $em_mast_chk_list->emp_id = $emp_id;
            $em_mast_chk_list->emp_doc_name = 'pan/driving card';
            $em_mast_chk_list->emp_check_list_status = $request->pan_chk;
            $em_mast_chk_list->save();
        }

        if ($request->aadahar_chk == 1) {

            $em_mast_chk_list = new EmployeeMasterChecklist();
            $em_mast_chk_list->emp_id = $emp_id;
            $em_mast_chk_list->emp_doc_name = 'aadhar card';
            $em_mast_chk_list->emp_check_list_status = $request->aadahar_chk;
            $em_mast_chk_list->save();
        }


        if ($request->mk_sheet_chk == 1) {
            $em_mast_chk_list = new EmployeeMasterChecklist();
            $em_mast_chk_list->emp_id = $emp_id;
            $em_mast_chk_list->emp_doc_name = 'academic mark sheet';
            $em_mast_chk_list->emp_check_list_status = $request->mk_sheet_chk;
            $em_mast_chk_list->save();
        }

       if ($request->uan_chk == 1) {

            $em_mast_chk_list = new EmployeeMasterChecklist();
            $em_mast_chk_list->emp_id = $emp_id;
            $em_mast_chk_list->emp_doc_name = 'uan card';
            $em_mast_chk_list->emp_check_list_status = $request->uan_chk;
            $em_mast_chk_list->save();
        }

        if ($request->offer_lealese == 1) {
            $em_mast_chk_list = new EmployeeMasterChecklist();
            $em_mast_chk_list->emp_id = $emp_id;
            $em_mast_chk_list->emp_doc_name = 'offer';
            $em_mast_chk_list->emp_check_list_status = $request->offer_lealese;
            $em_mast_chk_list->save();
        }

        if ($request->payslip_chk == 1) {
            $em_mast_chk_list = new EmployeeMasterChecklist();
            $em_mast_chk_list->emp_id = $emp_id;
            $em_mast_chk_list->emp_doc_name = 'pay sleep';
            $em_mast_chk_list->emp_check_list_status = $request->payslip_chk;
            $em_mast_chk_list->save();
        }

       if($request->from_1_chk == 1) {

            $em_mast_chk_list = new EmployeeMasterChecklist();
            $em_mast_chk_list->emp_id = $emp_id;
            $em_mast_chk_list->emp_doc_name = 'esi form 1';
            $em_mast_chk_list->emp_check_list_status = $request->from_1_chk;
            $em_mast_chk_list->save();
        }

        if($request->from_2_chk == 1) {

            $em_mast_chk_list = new EmployeeMasterChecklist();
            $em_mast_chk_list->emp_id = $emp_id;
            $em_mast_chk_list->emp_doc_name = 'epf form 2';
            $em_mast_chk_list->emp_check_list_status = $request->from_2_chk;
            $em_mast_chk_list->save();
        }

        if ($request->from_11_chk == 1) {

            $em_mast_chk_list = new EmployeeMasterChecklist();
            $em_mast_chk_list->emp_id = $emp_id;
            $em_mast_chk_list->emp_doc_name = 'epf form 11';
            $em_mast_chk_list->emp_check_list_status = $request->from_11_chk;
            $em_mast_chk_list->save();
        }

        if ($request->char_cert_chk == 1) {

            $em_mast_chk_list = new EmployeeMasterChecklist();
            $em_mast_chk_list->emp_id = $emp_id;
            $em_mast_chk_list->emp_doc_name = 'Character certificate';
            $em_mast_chk_list->emp_check_list_status = $request->char_cert_chk;
            $em_mast_chk_list->save();
        }

        if ($request->photo_chk == 1) {

            $em_mast_chk_list = new EmployeeMasterChecklist();
            $em_mast_chk_list->emp_id = $emp_id;
            $em_mast_chk_list->emp_doc_name = 'photograph';
            $em_mast_chk_list->emp_check_list_status = $request->photo_chk;
            $em_mast_chk_list->save();
        }
    }
}
