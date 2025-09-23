@extends('layouts.app_sujanix')

@section('content')
<div class="_ad-body-main">
    <div class="_card-hdr">
        <p class="_card-title">Employee master details</p>
    </div>
    <!-- Admin Body Header -->
    
    <!-- Div : Begin -->
    <div class="_card">
        @if(isset($emp_dtl))
        @else
        @endif
        <div class="row">
            <div class="col-lg-7 col-md-8">
                <div class="alert alert-success">
                    <p><strong>Last Payroll Id is {{ $payroll_id }}</strong></p>
                </div>
                <!-- Error msg -->
                    @include('errors.message')
                <!-- Error msg -->

                @if(isset($emp_dtl))
                <form action="{{ route('employee_master.update',['employee_master' => $emp_dtl->emp_id]) }}" method="POST" class="">
                    @method('PUT')
                        <input type="hidden" class="form-control" name="employee_uniq_id" id="employee_uniq_id" value="{{$emp_dtl->employee_uniq_id}}">
                @else
                <form action="{{ route('employee_master.store') }}" method="POST" >

                    <div class="_borderContainer">
                        @endif
                        @csrf
                        <!-- Form Group  -->
                        {{-- <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                <label class="_dLabel">Project Name</label>
                            </div>
                            <div class="col-md-8 _dForm-col-right">
                                <select name="proj_name" id="proj_name" class="form-control" required>
                                    <option value="" data-id ="">Select Project</option>

                                    @forelse(\App\Project::all() as $project_list)
                                        <option value="{{ $project_list->proj_name }}" data-id="{{ $project_list->proj_name }}" @if (isset($emp_dtl)  && $emp_dtl->office_id!=''){{ $emp_dtl->office->emp_proj_name == $project_list->proj_name? 'selected' : '' }}@endif >{{ $project_list->proj_name }}</option>
                                        @empty
                                    @endforelse
                                </select>
                            </div>
                        </div> --}}
                        
                        <!-- Form Group  -->
                        <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                <label class="_dLabel">Office Name</label>
                            </div>
                            <div class="col-md-8 _dForm-col-right">
                                <select name="office_id" id="office_id" class="form-control js-example-basic-single">
                                    <option value="" >Select office</option>
                                    @foreach (\App\Office::all() as $item)
                                        <option value="{{ $item->emp_office_id }}" {{ isset($emp_dtl) && $emp_dtl->office_id == $item->emp_office_id ? 'selected' : '' }}>  {{ $item->emp_office_name }} </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <!-- Form Group  -->
                        <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                <label class="_dLabel">Salary Group</label>
                            </div>
                            <div class="col-md-8 _dForm-col-right">
                                <select name="salary_group_id" id="salary_group_id" class="form-control">
                                    <option value="">Select Salary Group</option>
                                    @foreach ($salary_group as $slalry_item)
                                        <option value="{{ $slalry_item->salary_id }}" @if (!isset($emp_dtl)){{ old('salary_id') == $slalry_item->salary_id ? 'selected' : ''}}@elseif(isset($emp_dtl)){{ $emp_dtl->salary_group_id == $slalry_item->salary_id ? 'selected' : '' }}@endif>{{ $slalry_item->group_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <!-- Form Group  -->
                        <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                <label class="_dLabel">Payroll ID</label>
                            </div>
                            <div class="col-md-8 _dForm-col-right">
                            <input type="text" class="form-control" name="employee_uniq_id" id="employee_uniq_id" value="@if(!isset($emp_dtl)){{ old('employee_uniq_id') }}@elseif(isset($emp_dtl)){{ $emp_dtl->employee_uniq_id }}@endif" >
                            </div>
                        </div>

                        <!-- Form Group  -->
                        <div class="form-group row" style="display:none">
                            <div class="col-md-4 _dForm-col-lft">
                                <label class="_dLabel">Employee Code</label>
                            </div>
                            <div class="col-md-8 _dForm-col-right">
                            <input type="text" class="form-control" name="emp_code" id="emp_code" @isset($emp_dtl) value="{{$emp_dtl->emp_code}}"@endisset>
                            </div>
                        </div>

                        <!-- Form Group  -->
                        <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                <label class="_dLabel">Employee Name</label>
                            </div>
                            <div class="col-md-8 _dForm-col-right">
                            <input type="text" name="emp_name" id="emp_name" class="form-control" value="@if(!isset($emp_dtl)){{ old('emp_name') }}@elseif(isset($emp_dtl)){{ $emp_dtl->emp_name }}@endif">
                            </div>
                        </div>

                        <!-- Form Group  -->
                        <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                <label class="_dLabel">Designation</label>
                            </div>
                            <div class="col-md-8 _dForm-col-right">
                                <select name="desig_id" id="desig_id" class="form-control">
                                    <option value="">Select Designation</option>
                                    @foreach($designation_lists as $designation_list)
                                        <option value="{{ $designation_list->desig_id }}" @if(!isset($emp_dtl)){{ $designation_list->desig_id == old('desig_id') ? 'selected' : '' }}@elseif(isset($emp_dtl)){{  $emp_dtl->desig_id == $designation_list->desig_id ? 'selected' : ''}}@endif>{{ $designation_list->desig_name }}</option>
                                    @endforeach

                                </select>
                            </div>
                        </div>
                        <!-- Form Group  -->
                        <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                <label class="_dLabel">Date of joining</label>
                            </div>
                            <div class="col-md-8 _dForm-col-right">
                            <input type="text" class="form-control datepicker" data-provide="datepicker" data-date-format="dd-mm-yyyy" name="emp_doj" id="emp_doj" value="@if(!isset($emp_dtl)){{ old('emp_doj') }}@elseif(isset($emp_dtl)){{ $emp_dtl->emp_doj }}@endif">
                            </div>
                        </div>
                        <!-- Form Group  -->
                        <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                <label class="_dLabel">Mobile Number</label>
                            </div>
                            <div class="col-md-8 _dForm-col-right">
                                <input type="text" class="form-control" name="emp_contact_number" id="emp_contact_number" value="@if(!isset($emp_dtl)){{ old('emp_contact_number') }}@elseif(isset($emp_dtl)){{ $emp_dtl->emp_contact_number }}@endif">
                            </div>
                        </div>
                        <!-- Form Group  -->
                        <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                <label class="_dLabel">Email Id</label>
                            </div>
                            <div class="col-md-8 _dForm-col-right">
                                <input type="email" name="emp_mail_id" id="emp_mail_id" class="form-control" value="@if(!isset($emp_dtl)){{ old('emp_mail_id') }}@elseif(isset($emp_dtl)){{ $emp_dtl->emp_mail_id }}@endif">
                            </div>
                        </div>
                        <!-- Form Group  -->
                        <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                <label class="_dLabel">Date of birth</label>
                            </div>
                            <div class="col-md-8 _dForm-col-right">
                                <input type="text" name="emp_dob" id="emp_dob" class="form-control" data-provide="datepicker" data-date-format="dd-mm-yyyy" value="@if(!isset($emp_dtl)){{ old('emp_dob') }}@elseif(isset($emp_dtl)){{ $emp_dtl->emp_dob }}@endif">
                            </div>
                        </div>
                        <!-- Form Group  -->
                        <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                <label class="_dLabel">Gender</label>
                            </div>
                            <div class="col-md-8 _dForm-col-right">
                                <div class="_d-radioList">
                                    <label class="_d-radio">
                                        <input type="radio" name="emp_gender" id="male" value="male" @if (!isset($emp_dtl)){{ old('emp_gender') == 'male' ? 'checked' : ''}}@elseif(isset($emp_dtl)){{ $emp_dtl->emp_gender == 'male' ? 'checked' : ''}}@endif> Male
                                        <span></span>
                                    </label>
                                    <label class="_d-radio">
                                        <input type="radio" name="emp_gender" id="female" value="female" @if (!isset($emp_dtl)){{ old('emp_gender') == 'female' ? 'checked' : ''}}@elseif(isset($emp_dtl)){{ $emp_dtl->emp_gender == 'female' ? 'checked' : ''}}@endif> Female
                                        <span></span>
                                    </label>
                                </div>
                            </div>
                        </div>
                        <!-- Form Group  -->
                        <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                <label class="_dLabel">Blood Group</label>
                            </div>
                            <div class="col-md-8 _dForm-col-right">
                                <select name="emp_blood_group" id="emp_blood_group" class="form-control">
                                    <option value="">Select Blood Group</option>
                                    <option value="A+" @if (!isset($emp_dtl)){{ old('emp_blood_group') == 'A+' ? 'selected' : ''}}@elseif(isset($emp_dtl)){{ $emp_dtl->emp_blood_group =='A+' ? 'selected' : '' }}@endif>A+</option>
                                    <option value="A-" @if (!isset($emp_dtl)){{ old('emp_blood_group') == 'A-' ? 'selected' : ''}}@elseif(isset($emp_dtl)){{ $emp_dtl->emp_blood_group == 'A-' ? 'selected' : ''}}@endif>A-</option>
                                    <option value="B+" @if (!isset($emp_dtl)){{ old('emp_blood_group') == 'B+' ? 'selected' : ''}}@elseif(isset($emp_dtl)){{ $emp_dtl->emp_blood_group == 'B+' ? 'selected' : ''}}@endif>B+</option>
                                    <option value="B-" @if (!isset($emp_dtl)){{ old('emp_blood_group') == 'B-' ? 'selected' : ''}}@elseif(isset($emp_dtl)){{ $emp_dtl->emp_blood_group == 'B-' ? 'selected' : ''}}@endif>B-</option>
                                    <option value="O+" @if (!isset($emp_dtl)){{ old('emp_blood_group') == 'O+' ? 'selected' : ''}}@elseif(isset($emp_dtl)){{ $emp_dtl->emp_blood_group == 'O+' ? 'selected' : ''}}@endif>O+</option>
                                    <option value="O-" @if (!isset($emp_dtl)){{ old('emp_blood_group') == 'O-' ? 'selected' : ''}}@elseif(isset($emp_dtl)){{ $emp_dtl->emp_blood_group == 'O-' ? 'selected' : ''}}@endif>O-</option>
                                    <option value="AB+" @if (!isset($emp_dtl)){{ old('emp_blood_group') == 'AB+' ? 'selected' : ''}}@elseif(isset($emp_dtl)){{ $emp_dtl->emp_blood_group == 'O-' ? 'selected' : ''}}@endif>AB+</option>
                                    <option value="AB-" @if (!isset($emp_dtl)){{ old('emp_blood_group') == 'AB-' ? 'selected' : ''}}@elseif(isset($emp_dtl)){{ $emp_dtl->emp_blood_group == 'O-' ? 'selected' : ''}}@endif>AB-</option>
                                </select>
                            </div>
                        </div>
                        <!-- Form Group  -->
                        <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                <label class="_dLabel">Marital status</label>
                            </div>
                            <div class="col-md-8 _dForm-col-right">
                                <input type="text" class="form-control" name="emp_marital_status" value="@if(!isset($emp_dtl)){{ old('emp_marital_status') }}@elseif(isset($emp_dtl)){{ $emp_dtl->emp_marital_status }}@endif">
                            </div>
                        </div>
                        <!-- Form Group  -->
                        <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                <label class="_dLabel">Aadhar number</label>
                            </div>
                            <div class="col-md-8 _dForm-col-right">
                                <input type="text" class="form-control" name="emp_aadhar_number" id="emp_aadhar_number" value="@if(!isset($emp_dtl)){{ old('emp_aadhar_number') }}@elseif(isset($emp_dtl)){{ $emp_dtl->emp_aadhar_number }}@endif">
                            </div>
                        </div>
                        <!-- Form Group  -->
                        <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                <label class="_dLabel">Pan number</label>
                            </div>
                            <div class="col-md-8 _dForm-col-right">
                                <input type="text" class="form-control" name="emp_pan_number" id="emp_pan_number" value="@if(!isset($emp_dtl)){{ old('emp_pan_number') }}@elseif(isset($emp_dtl)){{ $emp_dtl->emp_pan_number }}@endif">
                            </div>
                        </div>
                        <!-- Form Group  -->
                        <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                <label class="_dLabel">Address Line 1</label>
                            </div>
                            <div class="col-md-8 _dForm-col-right">
                            <input type="text" class="form-control" name="emp_add_line_one" value="@if (!isset($emp_dtl)){{ old('emp_add_line_one') }}@elseif(isset($emp_dtl)){{$emp_dtl->emp_add_line_one}}@endif">
                            </div>
                        </div>
                        <!-- Form Group  -->
                        <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                <label class="_dLabel">Address line 2</label>
                            </div>
                            <div class="col-md-8 _dForm-col-right">
                                <input type="text" class="form-control" name="emp_add_line_two" id="emp_add_line_two" value="@if(!isset($emp_dtl)){{ old('emp_add_line_two') }}@elseif(isset($emp_dtl)){{ $emp_dtl->emp_add_line_two }}@endif">
                            </div>
                        </div>
                        <!-- Form Group  -->
                        <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                <label class="_dLabel">Fathers name</label>
                            </div>
                            <div class="col-md-8 _dForm-col-right">
                                <input type="text" class="form-control" name="emp_father_name" id="emp_father_name" value="@if(!isset($emp_dtl)){{ old('emp_father_name') }}@elseif(isset($emp_dtl)){{ $emp_dtl->emp_father_name }}@endif">
                            </div>
                        </div>
                        <!-- Form Group  -->
                        <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                <label class="_dLabel">Mothers name</label>
                            </div>
                            <div class="col-md-8 _dForm-col-right">
                                <input type="text" class="form-control" name="emp_mother_name" id="emp_mother_name" value="@if(!isset($emp_dtl)){{ old('emp_mother_name') }}@elseif(isset($emp_dtl)){{ $emp_dtl->emp_mother_name }}@endif">
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                <label class="_dLabel">Is SBI Account Holder</label>
                            </div>
                            <div class="col-md-8 _dForm-col-right">
                                <div class="_d-radioList">
                                    <label class="_d-radio">
                                        <input type="radio" name="is_sbi_account" value="yes" @if (!isset($emp_dtl)){{ old('is_sbi_account') == 'yes' ? 'checked' : ''}}@elseif(isset($emp_dtl)){{$emp_dtl->is_sbi_account == 'yes' ? 'checked' : ''}}@endif> Yes
                                        <span></span>
                                    </label>
                                    <label class="_d-radio">
                                        <input type="radio" name="is_sbi_account" value="no" @if (!isset($emp_dtl)){{ old('is_sbi_account') == 'no' ? 'checked' : ''}}@elseif(isset($emp_dtl)){{$emp_dtl->is_sbi_account == 'no' ? 'checked' : ''}}@endif> No
                                        <span></span>
                                    </label>
                                </div>
                            </div>
                        </div>
                        <!-- Form Group  -->
                        <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                <label class="_dLabel">Bank Account No.</label>
                            </div>
                            <div class="col-md-8 _dForm-col-right">
                            <input type="text" class="form-control" name="emp_bank_acc_number" id="emp_bank_acc_number" value="@if(!isset($emp_dtl)){{ old('emp_bank_acc_number') }}@elseif(isset($emp_dtl)){{ $emp_dtl->emp_bank_acc_number }}@endif">
                            </div>
                        </div>

                        <!-- Form Group  -->
                        <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                <label class="_dLabel">Bank Ifsc No.</label>
                            </div>
                            <div class="col-md-8 _dForm-col-right">
                            <input type="text" class="form-control" name="emp_bank_ifsc_code" id="emp_bank_ifsc_code" value="@if(!isset($emp_dtl)){{ old('emp_bank_ifsc_code') }}@elseif(isset($emp_dtl)){{ $emp_dtl->emp_bank_ifsc_code }}@endif">
                            </div>
                        </div>
                        <!-- Form Group  -->
                        <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                <label class="_dLabel">Bank Branch Name</label>
                            </div>
                            <div class="col-md-8 _dForm-col-right">
                                <input type="text" class="form-control" name="emp_bank_branch_name" id="emp_bank_branch_name" value="@if(!isset($emp_dtl)){{ old('emp_bank_branch_name') }}@elseif(isset($emp_dtl)){{ $emp_dtl->emp_bank_branch_name }}@endif">
                            </div>
                        </div>
                        <!-- Form Group  -->
                        <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                <label class="_dLabel">Emergency Contact Person</label>
                            </div>
                            <div class="col-md-8 _dForm-col-right">
                                <input type="text" class="form-control" name="emp_emerg_name" id="emp_emerg_name" value="@if(!isset($emp_dtl)){{ old('emp_emerg_name') }}@elseif(isset($emp_dtl)){{ $emp_dtl->emp_emerg_name }}@endif">
                            </div>
                        </div>
                        <!-- Form Group  -->
                        <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                <label class="_dLabel">Educational Quaification</label>
                            </div>
                            <div class="col-md-8 _dForm-col-right">
                                <input type="text" class="form-control" value="">
                            </div>
                        </div>
                        <!-- Form Group  -->
                        <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                <label class="_dLabel">First Time Employment </label>
                            </div>
                            <div class="col-md-8 _dForm-col-right">
                                <input type="text" class="form-control" name="emp_first_emp_status" value="@if(!isset($emp_dtl)){{ old('emp_first_emp_status') }}@elseif(isset($emp_dtl)){{ $emp_dtl->emp_first_emp_status }}@endif">
                            </div>
                        </div>
                        <!-- Form Group  -->
                        <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                <label class="_dLabel">Name of Previous Organisation</label>
                            </div>
                            <div class="col-md-8 _dForm-col-right">
                                <input type="text" class="form-control" name="emp_prev_org_name"  value="@if(!isset($emp_dtl)){{ old('emp_prev_org_name') }}@elseif(isset($emp_dtl)){{ $emp_dtl->emp_prev_org_name }}@endif">
                            </div>
                        </div>
                        <!-- Form Group  -->
                        <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                <label class="_dLabel">No. of years experienced</label>
                            </div>
                            <div class="col-md-8 _dForm-col-right">
                                <input type="text" class="form-control" name="emp_years_exp"  value="@if(!isset($emp_dtl)){{ old('emp_years_exp') }}@elseif(isset($emp_dtl)){{ $emp_dtl->emp_years_exp }}@endif">
                            </div>
                        </div>
                        <!-- Form Group  -->
                        <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                <label class="_dLabel">Last Drawn Salary</label>
                            </div>
                            <div class="col-md-8 _dForm-col-right">
                                <input type="text" class="form-control" name="emp_last_drwn_salary" value="@if(!isset($emp_dtl)){{ old('emp_last_drwn_salary') }}@elseif(isset($emp_dtl)){{ $emp_dtl->emp_last_drwn_salary }}@endif">
                            </div>
                        </div>
                        <!-- Form Group  -->
                        <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                <label class="_dLabel">UAN No</label>
                            </div>
                            <div class="col-md-8 _dForm-col-right">
                                <input type="text" class="form-control" name="emp_uan_no" value="@if(!isset($emp_dtl)){{ old('emp_uan_no') }}@elseif(isset($emp_dtl)){{ $emp_dtl->emp_uan_no }}@endif">
                            </div>
                        </div>
                        <!-- Form Group  -->
                        <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                <label class="_dLabel">ESI no</label>
                            </div>
                            <div class="col-md-8 _dForm-col-right">
                                <input type="text" class="form-control" name="emp_esic_no"  value="@if(!isset($emp_dtl)){{ old('emp_esic_no') }}@elseif(isset($emp_dtl)){{ $emp_dtl->emp_esic_no }}@endif">
                            </div>
                        </div>
                        <!-- Form Group  -->
                        <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                <label class="_dLabel">Trouser Size</label>
                            </div>
                            <div class="col-md-8 _dForm-col-right">
                                <input type="text" class="form-control" name="emp_trou_sz" value="@if(!isset($emp_dtl)){{ old('emp_trou_sz') }}@elseif(isset($emp_dtl)){{ $emp_dtl->emp_trou_sz }}@endif">
                            </div>
                        </div>
                        <!-- Form Group  -->
                        <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                <label class="_dLabel">Shirt Size</label>
                            </div>
                            <div class="col-md-8 _dForm-col-right">
                                <input type="text" class="form-control" name="emp_shrt_sz" value="@if(!isset($emp_dtl)){{ old('emp_shrt_sz') }}@elseif(isset($emp_dtl)){{ $emp_dtl->emp_shrt_sz }}@endif">
                            </div>
                        </div>
                        <!-- Form Group  -->
                        <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                <label class="_dLabel">Shoe Size</label>
                            </div>
                            <div class="col-md-8 _dForm-col-right">
                                <input type="text" class="form-control" name="emp_shoe_sz" value="@if(!isset($emp_dtl)){{ old('emp_shoe_sz') }}@elseif(isset($emp_dtl)){{ $emp_dtl->emp_shoe_sz }}@endif">
                            </div>
                        </div>
                        <!-- Form Group  -->
                        <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                <label class="_dLabel">Date of cessation</label>
                            </div>
                            <div class="col-md-8 _dForm-col-right">
                                <input type="text" class="form-control" data-provide="datepicker" data-date-format="dd-mm-yyyy" name="emp_date_cesation"  value="@if(!isset($emp_dtl)){{ old('emp_date_cesation') }}@elseif(isset($emp_dtl)){{ $emp_dtl->emp_date_cesation }}@endif">
                            </div>
                        </div>
                        <!-- Form Group  -->
                        <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                <label class="_dLabel">Employee status</label>
                            </div>
                            <div class="col-md-8 _dForm-col-right">
                                <input type="text" class="form-control" name="emp_status" value="@if(!isset($emp_dtl)){{ old('emp_status') }}@elseif(isset($emp_dtl)){{ $emp_dtl->emp_status }}@endif">
                            </div>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-md-4 _dForm-col-lft">
                            {{-- <label class="_dLabel">Employee status</label> --}}
                        </div>
                        <div class="col-md-8 _dForm-col-right text-left">
                            <button type="submit" class="btn _btn _btn-small">Submit</button>
                            {{-- <a href="{{ route('employee_master.index') }}" class="btn _btn _btn-small">Cancel</a> --}}
                        </div>
                    </div>
                    {{-- <div class="text-left">
                        <button href="#" class="btn _btn _btn-small">Submit</button>
                    </div> --}}
                    
                </form>
            </div>
        </div>
    </div>
    <!-- Div : Begin -->

</div>

{{-- @dd($emp_dtl); --}}
@endsection

@push('scripts')
    <script>
        $(document).ready(function(){
            $('.js-example-basic-single').select2();

            // $('#emp_uniq_nm').change(function() {
            //     // alert( "Handler for .click() called." );
            //     var emp_id = $('#emp_uniq_nm').val();
            //     console.log(emp_id);
            //     $.ajax({
            //         type: 'get',
            //         url: '{{ url("meter_reader_details") }}/' + emp_id,
            //         success: function(result) {
            //             console.log(result);
            //             // $("h11").html(result);
            //             $("#emp_id").val(result.emp_id);
            //             $('#emp_id').prop('readonly', true);
            //             $("#desig_id").val(result.desig_id);
            //             $("#emp_name").val(result.emp_name);
            //             $("#emp_doj").val(result.emp_doj);
            //             $("#emp_contact_number").val(result.emp_contact_number);
            //             $("#emp_mail_id").val(result.emp_mail_id);
            //             $("#emp_dob").val(result.emp_dob);
            //             $("#emp_blood_group").val(result.emp_blood_group);
            //             $("#emp_aadhar_number").val(result.emp_aadhar_number);
            //             $("#emp_pan_number").val(result.emp_pan_number);
            //             $("#emp_add_line_two").val(result.emp_add_line_two);
            //             $("#emp_father_name").val(result.emp_father_name);
            //             $("#emp_mother_name").val(result.emp_mother_name);
            //             $("#emp_bank_acc_number").val(result.emp_bank_acc_number);
            //             $("#emp_bank_branch_name").val(result.emp_bank_branch_name);
            //             $("#emp_emerg_name").val(result.emp_emerg_name);
            //             if (result.emp_gender == 'male') {
            //                 $("#male").prop("checked", true);
            //             } else if (result.emp_gender == 'female') {
            //                 $("#female").prop("checked", true);
            //             }

            //         }

            //     });
            // });
            $("#proj_name").change(function() {
                var proj_name = $(this).find(':selected').attr('data-id');
                // console.log(proj_id);
                    $.ajax({
                    type:'POST',
                    url:"{{url('get-office')}}",
                    data:{proj_name:proj_name, _token : '<?php echo csrf_token() ?>'},
                    success:function(data) {
                    console.log(data);
                        var des_j = '<option value="" disabled selected>Select office name</option>';
                        $.each( data, function( index, value ){
                        // console.log(value);
                            des_j += '<option value="'+value.emp_office_id+'" data-id="'+value.emp_office_id+'">'+value.emp_office_name+'</option>';
                        });
                        $("#office_id").html(des_j);
                    }
                });
            });
        });
    </script>
@endpush
