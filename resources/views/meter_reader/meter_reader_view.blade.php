@extends('layouts.app_sujanix')

@push('styles')
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.20/css/jquery.dataTables.min.css">
@endpush

@section('content')
<style>
    .dataTables_filter {
        display: none;
    }
    #emp_list_length.dataTables_length{

    }
</style>
<div class="_ad-body-main">

    <!-- Admin Body Header -->
    <!-- <div class="_adHead">
        <h2 class="_ad-title">Employee master</h2>
    </div> -->
    <ul class="nav nav-tabs _d-tab">
        <li><a data-toggle="tab" href="#personalDetails"  class="active">Personal Details</a></li>
        <li><a data-toggle="tab" href="#extraDetails">Extra Details</a></li>
        <li><a data-toggle="tab" href="#chkList">Document Check Lists</a></li>
        <li><a data-toggle="tab" href="#salHist">Salary History</a></li>
    </ul>

        <div class="_card">

        <!-- Div : Begin -->
        <div class="tab-content">
            <!-- Tab : Cont 1  -->
            <div id="personalDetails" class="tab-pane fade fade in active show">
                <div class="_card-inner _p-0">
                    <div class="_card-hdr">
                        <p class="_card-title">Meter Reader Joining</p>
                    </div>
                    <div class="_card-body">
                        <div class="row">
                            @php
                                // dd($errors->all());
                                $office_project = $emp_dtls->office;
                                // dd($office_project);
                            @endphp
                            <div class="col-lg-7 col-md-8">
                                <div class="_borderContainer">    
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Project Name</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            @if(isset($office_project))
                                                {{ $office_project->emp_proj_name }}
                                            @endif
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Office Name</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            @if(isset($office_project))
                                                {{ $office_project->emp_office_name }}
                                            @endif
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Salary Group</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            {{ $emp_dtls->salary_group->group_name ?? ''}}
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Designation</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            {{ $desig_name }}
                                        </div>
                                    </div>                                
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Payroll ID</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">

                                            {{ $emp_dtls->employee_uniq_id }}
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row" style="display:none">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Employee Code</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">

                                            {{ $emp_dtls->emp_code }}
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Employee Name</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">

                                            {{ $emp_dtls->emp_name }}
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Gender</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">

                                            {{-- {{ $emp_dtls->emp_gender == 'male' ? 'Male' : $emp_dtls->emp_gender == 'female' ? 'Female' : '' }} --}}
                                            {{ ucfirst($emp_dtls->emp_gender) }}
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Pan Number</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">

                                            {{$emp_dtls->emp_pan_number}}
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Aadhar Number</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">

                                            {{ $emp_dtls->emp_aadhar_number }}
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Date Of Birth</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            {{-- <input type="text" data-provide="datepicker" data-date-format="dd-mm-yyyy" class="form-control" name="emp_dob" value="@if ($errors->any()){{ old('emp_dob') }}@elseif(isset($emp_list)){{$emp_list->emp_dob}}@endif" autocomplete="off"> --}}
                                            {{ $emp_dtls->emp_dob }}
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Address Line 1</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                        {{-- <input type="text" class="form-control" name="emp_add_line_one" value="@if ($errors->any()){{ old('emp_add_line_one') }}@elseif(isset($emp_list)){{$emp_list->emp_add_line_one}}@endif"> --}}
                                            {{ $emp_dtls->emp_add_line_one }}
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Address Line 2</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            {{ $emp_dtls->emp_add_line_two }}
                                            {{-- <input type="text" class="form-control" name="emp_add_line_two" value="@if ($errors->any()){{ old('emp_add_line_two') }}@elseif(isset($emp_list)){{$emp_list->emp_add_line_two}}@endif"> --}}
                                        </div>
                                    </div>
                                </div>        
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Tab : Cont 2  -->
            <div id="extraDetails" class="tab-pane">
                <div class="_card-inner _p-0">
                    <div class="_card-hdr">
                        <p class="_card-title">Meter Reader Details</p>
                    </div>
                    <div class="_card-body">
                        <div class="row">
                            <div class="col-lg-7 col-md-8">
                                <div class="_borderContainer">  
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Contact Mobile Number</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                        {{-- <input type="text" class="form-control" name="emp_contact_number" value="@if ($errors->any()){{ old('emp_contact_number') }}@elseif(isset($emp_list)){{$emp_list->emp_contact_number}}@endif"> --}}
                                            {{ $emp_dtls->emp_contact_number }}
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Blood Group</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">

                                            {{ $emp_dtls->emp_blood_group }}
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Email Id</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            {{-- <input type="email" class="form-control" name="emp_mail_id" value="@if ($errors->any()){{ old('emp_mail_id') }}@elseif(isset($emp_list)){{$emp_list->emp_mail_id}}@endif"> --}}
                                            {{ $emp_dtls->emp_mail_id }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="_card-hdr">
                        <p class="_card-title">Bank Details</p>
                    </div>
                    <div class="_card-body">
                        <div class="row">
                            <div class="col-lg-7 col-md-8">
                                <div class="_borderContainer">
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Is SBI Account Holder</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            {{-- <div class="_d-radioList">
                                                <label class="_d-radio">
                                                    <input type="radio" name="is_sbi_account" value="yes" @if ($errors->any()){{ old('is_sbi_account') == 'yes' ? 'checked' : ''}}@elseif(isset($emp_list)){{$emp_list->is_sbi_account == 'yes' ? 'checked' : ''}}@endif> Yes
                                                    <span></span>
                                                </label>
                                                <label class="_d-radio">
                                                    <input type="radio" name="is_sbi_account" value="no" @if ($errors->any()){{ old('is_sbi_account') == 'no' ? 'checked' : ''}}@elseif(isset($emp_list)){{$emp_list->is_sbi_account == 'no' ? 'checked' : ''}}@endif> No
                                                    <span></span>
                                                </label>
                                            </div> --}}
                                            {{ ucfirst($emp_dtls->is_sbi_account) }}
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    {{-- <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Image Of Passbook</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            <input type="file" class="form-control" name="emp_passbook_image" >
                                        </div>
                                    </div> --}}
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Bank Account Number</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            {{ $emp_dtls->emp_bank_acc_number }}
                                            {{-- <input type="text" class="form-control" name="emp_bank_acc_number" value="@if ($errors->any()){{ old('emp_bank_acc_number') }}@elseif(isset($emp_list)){{$emp_list->emp_bank_acc_number}}@endif"> --}}
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">IFSC Code</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            {{ $emp_dtls->emp_bank_ifsc_code }}
                                            {{-- <input type="text" class="form-control" name="emp_bank_ifsc_code" value="@if ($errors->any()){{ old('emp_bank_ifsc_code') }}@elseif(isset($emp_list)){{$emp_list->emp_bank_ifsc_code}}@endif"> --}}
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Branch Name</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            {{ $emp_dtls->emp_bank_branch_name }}
                                            {{-- <input type="text" class="form-control" name="emp_bank_branch_name" value="@if ($errors->any()){{ old('emp_bank_branch_name') }}@elseif(isset($emp_list)){{$emp_list->emp_bank_branch_name}}@endif"> --}}
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Name Of The Referance Person</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            {{ $emp_dtls->emp_ref_name }}
                                            {{-- <input type="text" class="form-control" name="emp_ref_name" value="@if ($errors->any()){{ old('emp_ref_name') }}@elseif(isset($emp_list)){{$emp_list->emp_ref_name}}@endif">  --}}
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Contact Of Referance Number</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            {{ $emp_dtls->emp_ref_number }}
                                            {{-- <input type="text" class="form-control" name="emp_ref_number" value="@if ($errors->any()){{ old('emp_ref_number') }}@elseif(isset($emp_list)){{$emp_list->emp_ref_number}}@endif"> --}}
                                        </div>
                                    </div>
                                </div>        
                            </div>
                        </div>
                    </div>
                    <div class="_card-hdr">
                        <p class="_card-title">Family Details</p>
                    </div>
                    <div class="_card-body">
                        <div class="row">
                            <div class="col-lg-7 col-md-8">
                                <div class="_borderContainer">
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Father's Name</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            {{ $emp_dtls->emp_father_name }}
                                            {{-- <input type="text" class="form-control" name="emp_father_name" value="@if ($errors->any()){{ old('emp_father_name') }}@elseif(isset($emp_list)){{$emp_list->emp_father_name}}@endif"> --}}
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Contact Number</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            {{ $emp_dtls->emp_father_number }}
                                            {{-- <input type="text" class="form-control" name="emp_father_number" value="@if ($errors->any()){{ old('emp_father_number') }}@elseif(isset($emp_list)){{$emp_list->emp_father_number}}@endif"> --}}
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Occupation</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            {{ $emp_dtls->emp_father_occupation }}
                                            {{-- <input type="text" class="form-control" name="emp_father_occupation" value="@if ($errors->any()){{ old('emp_father_occupation') }}@elseif(isset($emp_list)){{$emp_list->emp_father_occupation}}@endif"> --}}
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Mother's Name</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            {{ $emp_dtls->emp_mother_name }}
                                            {{-- <input type="text" class="form-control" name="emp_mother_name" value="@if ($errors->any()){{ old('emp_mother_name') }}@elseif(isset($emp_list)){{$emp_list->emp_mother_name}}@endif"> --}}
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Contact Number</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            {{ $emp_dtls->emp_mother_number }}
                                            {{-- <input type="text" class="form-control" name="emp_mother_number" value="@if ($errors->any()){{ old('emp_mother_number') }}@elseif(isset($emp_list)){{$emp_list->emp_mother_number}}@endif"> --}}
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Occupation</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            {{ $emp_dtls->emp_mother_occupation }}
                                            {{-- <input type="text" class="form-control" name="emp_mother_occupation" value="@if ($errors->any()){{ old('emp_mother_occupation') }}@elseif(isset($emp_list)){{$emp_list->emp_mother_occupation}}@endif"> --}}
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Emergency Contact Name</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            {{ $emp_dtls->emp_emerg_name }}
                                            {{-- <input type="text" class="form-control" name="emp_emerg_name" value="@if ($errors->any()){{ old('emp_emerg_name') }}@elseif(isset($emp_list)){{$emp_list->emp_emerg_name}}@endif"> --}}
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Relationship</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            {{ $emp_dtls->emp_emerg_rship }}
                                            {{-- <input type="text" class="form-control" name="emp_emerg_rship" value="@if ($errors->any()){{ old('emp_emerg_rship') }}@elseif(isset($emp_list)){{$emp_list->emp_emerg_rship}}@endif"> --}}
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Mobile Number</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            {{ $emp_dtls->emp_emerg_number }}
                                            {{-- <input type="text" class="form-control" name="emp_emerg_number" value="@if ($errors->any()){{ old('emp_emerg_number') }}@elseif(isset($emp_list)){{$emp_list->emp_emerg_number}}@endif"> --}}
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Email</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            {{ $emp_dtls->emp_emerg_email }}
                                            {{-- <input type="text" class="form-control" name="emp_emerg_email" value="@if ($errors->any()){{ old('emp_emerg_email') }}@elseif(isset($emp_list)){{$emp_list->emp_emerg_email}}@endif"> --}}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="_card-hdr">
                        <p class="_card-title">Academic Details</p>
                    </div>
                    <div class="_card-body">
                        <p class="_card-subtitle">Xth Details</p>
                        <div class="row">
                            <div class="col-lg-7 col-md-8">
                                <div class="_borderContainer">
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Regular</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            {{ ucfirst($emp_dtls->emp_tenth_regular) }}
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Institute Name</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            {{ $emp_dtls->emp_tenth_inst }}
                                            {{-- <input type="text" class="form-control" name="emp_tenth_inst" value="@if ($errors->any()){{ old('emp_tenth_inst') }}@elseif(isset($emp_list)){{$emp_list->emp_tenth_inst}}@endif"> --}}
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Year Of Passing</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            {{ $emp_dtls->emp_tenth_year }}
                                            {{-- <input type="text" class="form-control" name="emp_tenth_year" value="@if ($errors->any()){{ old('emp_tenth_year') }}@elseif(isset($emp_list)){{$emp_list->emp_tenth_year}}@endif"> --}}
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Percentage Details</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            {{ $emp_dtls->emp_tenth_percent }}
                                            {{-- <input type="text" class="form-control" name="emp_tenth_percent" value="@if ($errors->any()){{ old('emp_tenth_percent') }}@elseif(isset($emp_list)){{$emp_list->emp_tenth_percent}}@endif"> --}}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <p class="_card-subtitle">XIIth Details</p>
                        <div class="row">
                            <div class="col-lg-7 col-md-8">
                                <div class="_borderContainer">
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Regular</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">

                                            {{ ucfirst($emp_dtls->emp_twelth_regular) }}
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Institute Name</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            {{ $emp_dtls->emp_twelth_inst }}
                                            {{-- <input type="text" class="form-control" name="emp_twelth_inst" value="@if ($errors->any()){{ old('emp_twelth_inst') }}@elseif(isset($emp_list)){{$emp_list->emp_twelth_inst}}@endif"> --}}
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Year Of Passing</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            {{ $emp_dtls->emp_twelth_year }}
                                            {{-- <input type="text" class="form-control" name="emp_twelth_year" value="@if ($errors->any()){{ old('emp_twelth_year') }}@elseif(isset($emp_list)){{$emp_list->emp_twelth_year}}@endif"> --}}
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Percentage Details</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            {{ $emp_dtls->emp_twelth_percent }}
                                            {{-- <input type="text" class="form-control" name="emp_twelth_percent" value="@if ($errors->any()){{ old('emp_twelth_percent') }}@elseif(isset($emp_list)){{$emp_list->emp_twelth_percent}}@endif"> --}}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <p class="_card-subtitle">Bachelor Degree Details</p>
                        <div class="row">
                            <div class="col-lg-7 col-md-8">
                                <div class="_borderContainer">
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Regular</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">

                                            {{ ucfirst($emp_dtls->emp_degree_regular) }}
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Institute Name</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            {{ $emp_dtls->emp_degree_inst }}
                                            {{-- <input type="text" class="form-control" name="emp_degree_inst" value="@if ($errors->any()){{ old('emp_degree_inst') }}@elseif(isset($emp_list)){{$emp_list->emp_degree_inst}}@endif"> --}}
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Year Of Passing</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            {{ $emp_dtls->emp_degree_year }}
                                            {{-- <input type="text" class="form-control" name="emp_degree_year" value="@if ($errors->any()){{ old('emp_degree_year') }}@elseif(isset($emp_list)){{$emp_list->emp_degree_year}}@endif"> --}}
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Percentage Details</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            {{ $emp_dtls->emp_degree_percent }}
                                            {{-- <input type="text" class="form-control" name="emp_degree_percent" value="@if ($errors->any()){{ old('emp_degree_percent') }}@elseif(isset($emp_list)){{$emp_list->emp_degree_percent}}@endif"> --}}
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Additional Qualification</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            {{ $emp_dtls->emp_addnl_qual }}
                                            {{-- <input type="text" class="form-control" name="emp_addnl_qual" value="@if ($errors->any()){{ old('emp_addnl_qual') }}@elseif(isset($emp_list)){{$emp_list->emp_addnl_qual}}@endif"> --}}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <p class="_card-subtitle">If Experienced</p>
                        <div class="row">
                            <div class="col-lg-7 col-md-8">
                                <div class="_borderContainer">
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Name Of The Organization</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            {{ $emp_dtls->emp_exp_org_name }}
                                            {{-- <input type="text" class="form-control" name="emp_exp_org_name" value="@if ($errors->any()){{ old('emp_exp_org_name') }}@elseif(isset($emp_list)){{$emp_list->emp_exp_org_name}}@endif"> --}}
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Address</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            {{ $emp_dtls->emp_exp_org_exp }}
                                            {{-- <input type="text" class="form-control" name="emp_exp_org_exp" value="@if ($errors->any()){{ old('emp_exp_org_exp') }}@elseif(isset($emp_list)){{$emp_list->emp_exp_org_exp}}@endif"> --}}
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Designation Held</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            {{ $emp_dtls->emp_exp_desg }}
                                            {{-- <input type="text" class="form-control" name="emp_exp_desg" value="@if ($errors->any()){{ old('emp_exp_desg') }}@elseif(isset($emp_list)){{$emp_list->emp_exp_desg}}@endif"> --}}
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Number Of Years Of Experience</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            {{ $emp_dtls->emp_exp_years }}
                                            {{-- <input type="text" class="form-control" name="emp_exp_years" value="@if ($errors->any()){{ old('emp_exp_years') }}@elseif(isset($emp_list)){{$emp_list->emp_exp_years}}@endif"> --}}
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    {{-- <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Contact Person Number For Verification</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            <input type="text" class="form-control" name="">
                                        </div>
                                    </div> --}}
                                </div>
                            </div>
                        </div>
                        <p class="_card-subtitle">Professional Referances</p>
                        <div class="row">
                            <div class="col-lg-7 col-md-8">
                                <div class="_borderContainer">
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Name</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            {{ $emp_dtls->emp_prof_ref_name }}
                                            {{-- <input type="text" class="form-control" name="emp_prof_ref_name" value="@if ($errors->any()){{ old('emp_prof_ref_name') }}@elseif(isset($emp_list)){{$emp_list->emp_prof_ref_name}}@endif"> --}}
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Mobile Number</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            {{ $emp_dtls->emp_prof_ref_number }}
                                            {{-- <input type="text" class="form-control" name="emp_prof_ref_number" value="@if ($errors->any()){{ old('emp_prof_ref_number') }}@elseif(isset($emp_list)){{$emp_list->emp_prof_ref_number}}@endif"> --}}
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Occupation</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            {{ $emp_dtls->emp_prof_ref_occup }}
                                            {{-- <input type="text" class="form-control" name="emp_prof_ref_occup" value="@if ($errors->any()){{ old('emp_prof_ref_occup') }}@elseif(isset($emp_list)){{$emp_list->emp_prof_ref_occup}}@endif"> --}}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                   {{-- card body file upload div --}}
                    {{-- form end 2 --}}
                </div>
            </div>

            <!-- Tab : Cont 3  -->
            <div id="chkList" class="tab-pane">
                <div class="_card-inner _p-0">

                     <div class="_card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="_checkDiv">
                                    <div class="_checkDiv-hdr">
                                        <p class="_card-title">Documents Collection Check List 1</p>
                                    </div>
                                    <div class="_checkDiv-body">
                                        @php
                                            // dd($emp_chklist_details);$emp_dtls
                                            if(isset($emp_chklist_details))
                                            {
                                                $emp_chklist_details = collect($emp_chklist_details);
                                                $doc_resume = $emp_chklist_details->where('emp_doc_name','resume')->first();
                                                $doc_address_proof = $emp_chklist_details->where('emp_doc_name','address proof')->first();
                                                $doc_photograph = $emp_chklist_details->where('emp_doc_name','photograph')->first();
                                                $doc_pan = $emp_chklist_details->where('emp_doc_name','pan/driving card')->first();
                                                $doc_uan = $emp_chklist_details->where('emp_doc_name','uan card')->first();

                                                $doc_offer = $emp_chklist_details->where('emp_doc_name','offer')->first();
                                                $doc_pay_sleep = $emp_chklist_details->where('emp_doc_name','pay sleep')->first();

                                                $doc_esi_form_1 = $emp_chklist_details->where('emp_doc_name','esi form 1')->first();
                                                $doc_epf_form_2 = $emp_chklist_details->where('emp_doc_name','epf form 2')->first();
                                                $doc_epf_form_11 = $emp_chklist_details->where('emp_doc_name','epf form 11')->first();
                                                $doc_Character_certificate = $emp_chklist_details->where('emp_doc_name','Character certificate')->first();
                                                $doc_aadhar_card = $emp_chklist_details->where('emp_doc_name','aadhar card')->first();
                                                $doc_academic_mark_sheet = $emp_chklist_details->where('emp_doc_name','academic mark sheet')->first();

                                            }

                                        @endphp

                                        <div class="_d-checkList-2 row">
                                            <div class="col-md-10"> <span class="_d-list-title">Resume </span></div>
                                            <div class="col-md-2">
                                                @if(isset($doc_resume))
                                                    <div class="_icon-div">
                                                            <img src="{{ asset('images/check.png') }}" width="18px">
                                                    </div>
                                                @endif
                                            </div>

                                        </div>
                                        <div class="_d-checkList-2 row">
                                            <div class="col-md-10"> <span class="_d-list-title">Address Proof  - Permanent & temporary </span></div>
                                            <div class="col-md-2">
                                                @if(isset($doc_address_proof))
                                                    <div class="_icon-div">
                                                        <img src="{{ asset('images/check.png') }}" width="18px">
                                                    </div>
                                                @endif

                                            </div>

                                        </div>
                                        <div class="_d-checkList-2 row">
                                            <div class="col-md-10"> <span class="_d-list-title">Photo ID Proof – Pan Card/Driving License </span></div>
                                            <div class="col-md-2">
                                                @if(isset($doc_pan))
                                                    <div class="_icon-div">
                                                        <img src="{{ asset('images/check.png') }}" width="18px">
                                                    </div>
                                                @endif

                                            </div>

                                        </div>
                                        <div class="_d-checkList-2 row">
                                            <div class="col-md-10"> <span class="_d-list-title">Print copy of UAN card (if PF is applicable)</span></div>
                                            <div class="col-md-2">
                                                @if(isset($doc_uan))
                                                    <div class="_icon-div">
                                                        <img src="{{ asset('images/check.png') }}" width="18px">
                                                    </div>
                                                @endif

                                            </div>

                                        </div>
                                        <div class="_d-checkList-2 row">
                                            <div class="col-md-10"> <span class="_d-list-title">Offer Letter & Release Letter of Previous company </span></div>
                                            <div class="col-md-2">
                                                @if(isset($doc_offer))
                                                    <div class="_icon-div">
                                                        <img src="{{ asset('images/check.png') }}" width="18px">
                                                    </div>
                                                @endif
                                            </div>

                                        </div>
                                        <div class="_d-checkList-2 row">
                                            <div class="col-md-10"> <span class="_d-list-title">Payslips of last three month </span></div>
                                            <div class="col-md-2">
                                                @if(isset($doc_pay_sleep))
                                                    <div class="_icon-div">
                                                        <img src="{{ asset('images/check.png') }}" width="18px">
                                                    </div>
                                                @endif

                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="_checkDiv">
                                    <div class="_checkDiv-hdr">
                                        <p class="_card-title">Documents Collection Check List 2</p>
                                    </div>
                                    <div class="_checkDiv-body">

                                        <div class="_d-checkList-2 row">
                                            <div class="col-md-10"> <span class="_d-list-title"> ESI – Form 1 </span></div>
                                            <div class="col-md-2">
                                                @if(isset($doc_esi_form_1))
                                                    <div class="_icon-div">
                                                        <img src="{{ asset('images/check.png') }}" width="18px">
                                                    </div>
                                                @endif

                                            </div>
                                        </div>
                                        <div class="_d-checkList-2 row">
                                            <div class="col-md-10"> <span class="_d-list-title"> EPF – Form 2 </span></div>
                                            <div class="col-md-2">
                                                 @if(isset($doc_epf_form_2))
                                                    <div class="_icon-div">
                                                        <img src="{{ asset('images/check.png') }}" width="18px">
                                                    </div>
                                                @endif
                                            </div>

                                        </div>
                                        <div class="_d-checkList-2 row">
                                            <div class="col-md-10"> <span class="_d-list-title"> EPF – Form 11 </span></div>
                                            <div class="col-md-2">
                                                @if(isset($doc_epf_form_11))
                                                    <div class="_icon-div">
                                                        <img src="{{ asset('images/check.png') }}" width="18px">
                                                    </div>
                                                @endif

                                            </div>

                                        </div>
                                        <div class="_d-checkList-2 row">
                                            <div class="col-md-10"> <span class="_d-list-title"> Character Certificate </span></div>
                                            <div class="col-md-2">
                                                @if(isset($doc_Character_certificate))
                                                    <div class="_icon-div">
                                                        <img src="{{ asset('images/check.png') }}" width="18px">
                                                    </div>
                                                @endif
                                            </div>

                                        </div>
                                        <div class="_d-checkList-2 row">
                                            <div class="col-md-10"> <span class="_d-list-title">2 copies of Passport Size Photographs </span></div>
                                            <div class="col-md-2">
                                               @if(isset($doc_photograph))
                                                    <div class="_icon-div">
                                                        <img src="{{ asset('images/check.png') }}" width="18px">
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="_d-checkList-2 row">
                                            <div class="col-md-10"> <span class="_d-list-title">Xerox Copy Of Aadhar Card </span></div>
                                            <div class="col-md-2">
                                                @if(isset($doc_aadhar_card))
                                                    <div class="_icon-div">
                                                        <img src="{{ asset('images/check.png') }}" width="18px">
                                                    </div>
                                                @endif
                                            </div>

                                        </div>
                                        <div class="_d-checkList-2 row">
                                            <div class="col-md-10"> <span class="_d-list-title">Academic Mark Sheets </span></div>
                                            <div class="col-md-2">
                                                @if(isset($doc_academic_mark_sheet))
                                                    <div class="_icon-div">
                                                        <img src="{{ asset('images/check.png') }}" width="18px">
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                   {{-- card body file upload div --}}
                    {{-- form end 2 --}}
                </div>
            </div>

            <!-- Tab : Cont 4 -->
            <div id="salHist" class="tab-pane">
                <div class="_card-inner _p-0">

                    <div class="_card-body">
                        <div class="row">
                            <div class="col-sm-12">
                            <button type="button" id="download" class="btn " style="padding: 3px;background-color: white"><img src="{{ asset('images/excel.png') }}" width="33px" alt=""></button>
                                <div class="table-responsive" style="width: 100%;">
                                    <table id="emp_list" class="table table-bordered table-hover dataTable" role="grid" aria-describedby="example2_info">
                                        <thead>
                                            <tr role="row">
                                                <th rowspan="2"> Sl No </th>
                                                <th rowspan="2"> Pay Month-Year </th>
                                                <th rowspan="2"> Salary group </th>
                                                <th rowspan="2"> Payroll id </th>
                                                <th rowspan="2"> Supply Office </th>
                                                <th rowspan="2"> Name of Employee </th>
                                                <th rowspan="2"> Billed Quantity </th>
                                                <th rowspan="2"> No of days present </th>
                                                <th rowspan="2"> Aadhar No </th>
                                                <th rowspan="2"> EPF No </th>
                                                <th rowspan="2"> ESIC No </th>
                                                <th rowspan="2"> Bank Account No </th>
                                                <th rowspan="2"> Bank Ifsc </th>
                                                <th rowspan="2"> CTC</th>
                
                                                <th width="35%" colspan="6" rowspan="1" >Amount of Wages Earned</th>
                                                <th width="12%" rowspan="1" colspan="3">Employee Contribution</th>
                                                <th width="12%" rowspan="2" colspan="1">Total Employee Contribution</th>
                                                <th width="12%" rowspan="1" colspan="3">Employer Contribution</th>
                                                @foreach (\App\SalaryCompany::where('comp_id','>',14)->get() as $sal_comp)
                                                    @if ($sal_comp->comp_id == 24)
                                                        <th rowspan="2"> Status</th>
                                                    @else
                                                        <th rowspan="2"> {{ $sal_comp->comp_name }}</th>
                                                    @endif
                                                @endforeach
                                                {{-- <th rowspan="2"> Bonus Accumulated</th>
                                                <th rowspan="2"> Total Employer Contribution</th>
                                                <th rowspan="2"> Food Allowance</th>
                                                <th rowspan="2"> Incentive</th>
                                                <th rowspan="2"> Deduction</th>
                                                <th rowspan="2"> Net Amount Payable</th>
                                                <th rowspan="2"> Status</th> --}}
                                            </tr>
                                            <tr role="row">
                
                                                <th> Basic</th>
                                                <th> HRA</th>
                                                <th> Conveyance</th>
                                                <th> Medical Allowance</th>
                                                <th> Incentive</th>
                                                <th> Gross</th>
                
                                                <th> EPF</th>
                                                <th> ESIC</th>
                                                <th> Mediclaim</th>
                
                                                <th> EPF</th>
                                                <th> ESIC</th>
                                                <th> Mediclaim</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($data as $key => $item)
                                                
                                                <tr>
                                                    <td> {{ $key+1 }} </td>
                                                    <td> {{ $item->emp_paymonth."-".$item->emp_payyear }} </td>
                                                    <td> {{ $item->salary_group_name }} </td>
                                                    <td> 
                                                        <a href="{{ route('meter_reader.show',['meter_reader'=>$item->employee_master->emp_id]) }}" target="_blank">
                                                            {{ $item->employee_master->employee_uniq_id }}
                                                        </a>
                                                    </td>
                                                    <td> {{ $item->employee_master->office->emp_office_name ?? null }} </td>
                                                    <td> {{ $item->employee_master->emp_name }} </td>
                                                    <td> {{ $item->emp_billed_qty }} </td>
                                                    <td> {{ $item->emp_no_days_present }} </td>
                                                    <td> {{ $item->employee_master->emp_aadhar_number }} </td>
                                                    <td> {{ $item->employee_master->emp_uan_no }} </td>
                                                    <td> {{ $item->employee_master->emp_esic_no }} </td>
                                                    <td> {{ $item->employee_master->emp_bank_acc_number }} </td>
                                                    <td> {{ $item->employee_master->emp_bank_ifsc_code }} </td>
                                                    
                                                    @foreach ($item->process_comp as $data)
                                                        @if ($data->comp_id == 24)
                                                            @if ($item->status == 'zero')
                                                                <td> Zero Salary </td>
                                                            @else
                                                                <td>{{ $item->payroll_status }}</td>
                                                            @endif
                                                        @else
                                                            <td> {{ $data->value ?? null }} </td>
                                                        @endif
                                                    @endforeach
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="34"> No data available in table. </td>
                                                </tr>
                                            @endforelse
                
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-7 col-md-8">
                <div class="from-group row">
                    <div class="col-md-5"></div>
                    <div class="col-md-7">
                        <a href="{{ route('meter_reader.index') }}" class="btn _btn _btn-small">Back</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Div : Begin -->
    {{-- </form> --}}
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js"></script>
<script>
    // Add the following code if you want the name of the file appear on select
    $(".custom-file-input").on("change", function() {
    var fileName = $(this).val().split("\\").pop();
    $(this).siblings(".custom-file-label").addClass("selected").html(fileName);
    });
</script>


    <script>
        $('#emp_list').DataTable({aLengthMenu: [
                [25, 50, 100, 200, -1],
                [25, 50, 100, 200, "All"]
            ],
            iDisplayLength: 25
        });
    </script>
    <script src="{{ asset('js/jquery.table2excel.js') }}"></script>
    <script>
        $("#download").click(function(){
            $("#emp_list").table2excel({
                filename: "meater_reader_salary.xls", //do not include extension
                fileext: ".xls" // file extension
            }); 
        });
    </script>
@endpush
