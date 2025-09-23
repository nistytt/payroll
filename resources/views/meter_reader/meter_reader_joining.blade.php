@extends('layouts.app_sujanix')
@push('angular')
    <script>
        var office_lists = {!! json_encode($office_lists) !!};
        var emp_list = {!! json_encode($emp_list) !!};
        var emp_chklist_details = {!! json_encode($emp_chklist_details) !!};
        var designation_lists = {!! json_encode($designation_lists->toArray()) !!};
        var header_title = {!! json_encode($header_title) !!};
        var salary_group = {!! json_encode($salary_group->toArray()) !!};
        var project_lists = {!! json_encode($project_lists) !!};
        var payroll_id = {!! json_encode($payroll_id) !!};
        var csrf = {!! json_encode(csrf_token()) !!};
        var BaseUrl = "{!! url('/') !!}";
    </script>
    <script src="{{ asset('/js/js/Angular/Assets/angular.js') }}"></script>
    <script src="{{ asset('/js/js/Angular/Controllers/AngularApp.js') }}"></script>
    <script src="{{ asset('/js/js/Angular/Controllers/MeterReaderJoiningController.js') }}"></script>
@endpush
@section('content')
<style>
    .hidden_div {
        /*display: none !important;*/
        opacity: 0 !important;
    }
</style>
<div id="angular_div" class="_ad-body-main hidden_div" ng-app="demoApp" ng-controller="meterreaderjoiningcontroller" ng-init="init()">
    <div class="alert alert-danger" ng-if="error_msg.length>0">
        <p><strong>Opps Something went wrong</strong></p>
        <ul>
            <li ng-repeat="(key,val) in error_msg">@{{ val }}</li>
        </ul>
    </div>
    <div class="alert alert-danger" ng-if="exist_id">
        <ul>
            <li>Click here to view the employee 
            <a href="@{{BaseUrl + '/meter_reader/' + exist_id + '/edit'}}" target="_blank">
                    <button type="button" style="padding:6px" class="btn btn-primary btn-sm"> View </button> 
                </a>
            </li>
        </ul>
    </div>
    <!-- Admin Body Header -->
    <!-- <div class="_adHead">
        <h2 class="_ad-title">Employee master</h2>
    </div> -->
    <ul class="nav nav-tabs _d-tab">
        <li><a data-toggle="tab" href="#personalDetails"  class="active">Personal Details</a></li>
        <li><a data-toggle="tab" href="#extraDetails">Extra Details</a></li>
    </ul>
    {{-- <form name="meter_reader_joining" action="{{ isset($emp_list) ? route('meter_reader.update',['meter_reader'=> $emp_list->emp_id]) : route('meter_reader.store')}}" method="POST" class="_card" enctype="multipart/form-data"> --}}
    <form name="meter_reader_joining" class="_card">
        {{-- @method() --}}
        {{-- @isset($emp_list)
            <input type="hidden" name="_method" value="PUT">
            <input type="hidden" class="form-control" name="employee_uniq_id" value="{{$emp_list->employee_uniq_id}}"  >
        @endisset
        --}}
        @csrf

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
                            <div class="col-lg-7 col-md-8">
                                <div class="alert alert-success">
                                    <p><strong>Last Payroll Id is @{{ payroll_id }}</strong></p>
                                </div>
                                {{-- @include('errors.message') --}}
                                {{-- @dd(Session::get('error_arr')) --}}
                                <div class="_borderContainer">    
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
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Office Name</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            <select name="office_id" id="office_id" ng-model="emp_list.office_id" class="form-control" ng-options="item.emp_office_id as item.emp_office_name for item in office_lists">
                                                <option value="" >Select office</option>
                                            </select>
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Salary Group</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            <select name="salary_group_id" id="salary_group_id" ng-model="emp_list.salary_group_id" class="form-control" ng-options="item.salary_id as item.group_name for item in salary_group">
                                                <option value="">Select Salary Group</option>
                                            </select>
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Payroll ID</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            <input type="text" class="form-control" ng-model="emp_list.employee_uniq_id" ng-disabled="mode == 'edit'? true : false">
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row" style="display:none">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Employee Code</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            <input type="text" class="form-control" ng-model="emp_list.emp_code">
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Employee Name</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            <input type="text" class="form-control" ng-model="emp_list.emp_name">
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Designation</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            <select ng-model="emp_list.desig_id" id="desig_id" class="form-control" ng-options="item.desig_id as item.desig_name for item in designation_lists">
                                                <option value="">Select designation</option>
                                            </select>
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Date of joining</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            <input type="date" class="form-control" data-date-format="dd-mm-yyyy" name="emp_doj" id="emp_doj" ng-model="emp_list.emp_doj" placeholder="DD/MM/YYYY">
                                        </div>
                                    </div>
                                    

                                    
                                    
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Gender</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            <div class="_d-radioList">
                                                <label class="_d-radio">
                                                    <input type="radio" name="emp_gender" value="male" ng-model="emp_list.emp_gender"> Male
                                                    <span></span>
                                                </label>
                                                <label class="_d-radio">
                                                    <input type="radio" name="emp_gender" value="female" ng-model="emp_list.emp_gender"> Female
                                                    <span></span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Pan Number</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                        <input type="text" class="form-control" ng-model="emp_list.emp_pan_number">
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Aadhar Number</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            <input type="text" class="form-control" ng-change="AadharCheck()" ng-model="emp_list.emp_aadhar_number" maxlength="14" aadhar-input>
                                            <span ng-if="aadhar_error_msg" style="color:red">
                                                <strong>@{{ aadhar_error_msg }}</strong>
                                            </span>
                                            {{-- <input type="text" class="form-control" ng-model="emp_list.emp_aadhar_number"> --}}
                                            {{-- @error('emp_aadhar_number') 
                                                <span class="invalid-feedback" role="alert" ng-if="aadhar_error_msg">
                                                    <strong>@{{ aadhar_error_msg }}</strong>
                                                </span>
                                            @enderror --}}
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Date Of Birth</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            <input type="date" data-date-format="dd-mm-yyyy" class="form-control" name="emp_dob"  ng-model="emp_list.emp_dob" placeholder="DD/MM/YYYY" autocomplete="off">
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Address Line 1</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                        <input type="text" class="form-control" ng-model="emp_list.emp_add_line_one">
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Address Line 2</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            <input type="text" class="form-control" ng-model="emp_list.emp_add_line_two">
                                        </div>
                                    </div>
                                    {{-- <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Is This Current Address</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            <input type="text" class="form-control">
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Current Address Line 1</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            <input type="text" class="form-control">
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Current Address Line 2</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            <input type="text" class="form-control">
                                        </div>
                                    </div> --}}
                                        {{--form end  --}}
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
                                            {{-- <input type="text" class="form-control" ng-model="emp_list.emp_contact_number" maxlength="17" phone-input> --}}
                                            <input type="text" class="form-control" ng-model="emp_list.emp_contact_number" only-digits>
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Blood Group</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            <select ng-model="emp_list.emp_blood_group" id="emp_blood_group" class="form-control">
                                                <option value="">Select blood group</option>
                                                <option value="A+">A+</option>
                                                <option value="A-">A-</option>
                                                <option value="B+">B+</option>
                                                <option value="B-">B-</option>
                                                <option value="O+">O+</option>
                                                <option value="O-">O-</option>
                                                <option value="AB+">AB+</option>
                                                <option value="AB-">AB-</option>
                                            </select>
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Email Id</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            <input type="email" class="form-control" ng-model="emp_list.emp_mail_id">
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
                                            <div class="_d-radioList">
                                                <label class="_d-radio">
                                                    <input type="radio" name="is_sbi_account" value="yes" ng-model="emp_list.is_sbi_account"> Yes
                                                    <span></span>
                                                </label>
                                                <label class="_d-radio">
                                                    <input type="radio" name="is_sbi_account" value="no" ng-model="emp_list.is_sbi_account"> No
                                                    <span></span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Image Of Passbook</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            <input type="file" file-model="emp_list.emp_passbook_image" class="form-control">
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Bank Account Number</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            <input type="text" class="form-control" ng-model="emp_list.emp_bank_acc_number">
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">IFSC Code</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            <input type="text" class="form-control" ng-model="emp_list.emp_bank_ifsc_code">
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Branch Name</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            <input type="text" class="form-control" ng-model="emp_list.emp_bank_branch_name">
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Name Of The Referance Person</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            <input type="text" class="form-control" ng-model="emp_list.emp_ref_name">
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Contact Of Referance Number</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            <input type="text" class="form-control" ng-model="emp_list.emp_ref_number">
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
                                            <input type="text" class="form-control" ng-model="emp_list.emp_father_name">
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Contact Number</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            <input type="text" class="form-control" ng-model="emp_list.emp_father_number">
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Occupation</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            <input type="text" class="form-control" ng-model="emp_list.emp_father_occupation">
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Mother's Name</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            <input type="text" class="form-control" ng-model="emp_list.emp_mother_name">
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Contact Number</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            <input type="text" class="form-control" ng-model="emp_list.emp_mother_number">
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Occupation</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            <input type="text" class="form-control" ng-model="emp_list.emp_mother_occupation">
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Emergency Contact Name</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            <input type="text" class="form-control" ng-model="emp_list.emp_emerg_name">
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Relationship</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            <input type="text" class="form-control" ng-model="emp_list.emp_emerg_rship">
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Mobile Number</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            <input type="text" class="form-control" ng-model="emp_list.emp_emerg_number">
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Email</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            <input type="text" class="form-control" ng-model="emp_list.emp_emerg_email">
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
                                            <div class="_d-radioList">
                                                <label class="_d-radio">
                                                    <input type="radio" name="emp_tenth_regular" value="yes" ng-model="emp_list.emp_tenth_regular"> Yes
                                                    <span></span>
                                                </label>
                                                <label class="_d-radio">
                                                    <input type="radio" name="emp_tenth_regular" value="no" ng-model="emp_list.emp_tenth_regular"> No
                                                    <span></span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Institute Name</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            <input type="text" class="form-control" ng-model="emp_list.emp_tenth_inst">
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Year Of Passing</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            <input type="text" class="form-control" ng-model="emp_list.emp_tenth_year">
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Percentage Details</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            <input type="text" class="form-control" ng-model="emp_list.emp_tenth_percent">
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
                                            <div class="_d-radioList">
                                                <label class="_d-radio">
                                                    <input type="radio" name="emp_twelth_regular" value="yes" ng-model="emp_list.emp_twelth_regular"> Yes
                                                    <span></span>
                                                </label>
                                                <label class="_d-radio">
                                                    <input type="radio" name="emp_twelth_regular" value="no" ng-model="emp_list.emp_twelth_regular"> No
                                                    <span></span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Institute Name</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            <input type="text" class="form-control" ng-model="emp_list.emp_twelth_inst">
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Year Of Passing</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            <input type="text" class="form-control" ng-model="emp_list.emp_twelth_year">
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Percentage Details</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            <input type="text" class="form-control" ng-model="emp_list.emp_twelth_percent">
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
                                            <div class="_d-radioList">
                                                <label class="_d-radio">
                                                    <input type="radio" name="emp_degree_regular" value="yes" ng-model="emp_list.emp_degree_regular"> Yes
                                                    <span></span>
                                                </label>
                                                <label class="_d-radio">
                                                    <input type="radio" name="emp_degree_regular" value="no" ng-model="emp_list.emp_degree_regular"> No
                                                    <span></span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Institute Name</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            <input type="text" class="form-control" ng-model="emp_list.emp_degree_inst">
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Year Of Passing</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            <input type="text" class="form-control" ng-model="emp_list.emp_degree_year">
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Percentage Details</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            <input type="text" class="form-control" ng-model="emp_list.emp_degree_percent">
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Additional Qualification</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            <input type="text" class="form-control" ng-model="emp_list.emp_addnl_qual">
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
                                            <input type="text" class="form-control" ng-model="emp_list.emp_exp_org_name">
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Address</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            <input type="text" class="form-control" ng-model="emp_list.emp_exp_org_exp">
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Designation Held</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            <input type="text" class="form-control" ng-model="emp_list.emp_exp_desg">
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Number Of Years Of Experience</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            <input type="text" class="form-control" ng-model="emp_list.emp_exp_years">
                                        </div>
                                    </div>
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
                                            <input type="text" class="form-control" ng-model="emp_list.emp_prof_ref_name">
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Mobile Number</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            <input type="text" class="form-control" ng-model="emp_list.emp_prof_ref_number">
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Occupation</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            <input type="text" class="form-control" ng-model="emp_list.emp_prof_ref_occup">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="_card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="_checkDiv">
                                    <div class="_checkDiv-hdr">
                                        <p class="_card-title">Documents Collection Check List 1</p>
                                    </div>
                                    <div class="_checkDiv-body">
                                        {{-- @php
                                            // dd($emp_chklist_details);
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
                                        --}}
                                        <div class="_d-checkList-2 row">
                                            <div class="col-md-10"> 
                                                <span class="_d-list-title">
                                                    Resume {{-- @if(isset($doc_resume))<a href="{{ asset('storage/'.$doc_resume->doc_path) }}" target="_blank" data-toggle="tooltip" title="Resume"><i class="fas fa-link"></i></a>@endif --}}
                                                </span>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="row _cu-row">
                                                    <div class="col-2 _checkBox-col">
                                                        <label class="_cus-checkbox">
                                                            <input type="checkbox" name="resume_chk" value="1" ng-model="emp_list.resume_chk">
                                                            <span></span>
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                        <div class="_d-checkList-2 row">
                                            <div class="col-md-10"> <span class="_d-list-title">Address Proof  - Permanent & temporary </span></div>
                                            <div class="col-md-2">
                                                <div class="row _cu-row">
                                                    <div class="col-2 _checkBox-col">
                                                        <label class="_cus-checkbox">
                                                            <input type="checkbox" name="add_chk" value="1" ng-model="emp_list.add_chk">
                                                            <span></span>
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                        <div class="_d-checkList-2 row">
                                            <div class="col-md-10"> <span class="_d-list-title">Photo ID Proof – Pan Card/Driving License {{-- @if(isset($doc_pan))<a href="{{ asset('storage/'.$doc_pan->doc_path) }}" target="_blank" data-toggle="tooltip" title="Pan Card"><i class="fas fa-link"></i></a>@endif --}}</span></div>
                                            <div class="col-md-2">
                                                <div class="row _cu-row">
                                                    <div class="col-2 _checkBox-col">
                                                        <label class="_cus-checkbox">
                                                            <input type="checkbox" name="pan_chk" value="1" ng-model="emp_list.pan_chk">
                                                            <span></span>
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="_d-checkList-2 row">
                                            <div class="col-md-10"> <span class="_d-list-title">Print copy of UAN card (if PF is applicable) {{-- @if(isset($doc_uan))<a href="{{ asset('storage/'.$doc_uan->doc_path) }}" target="_blank" data-toggle="tooltip" title="UAN card"><i class="fas fa-link"></i></a>@endif --}}</span></div>
                                            <div class="col-md-2">
                                                {{-- <input type="file" class="form-control" name="uan_card"> --}}
                                                <div class="row _cu-row">
                                                    <div class="col-2 _checkBox-col">
                                                        <label class="_cus-checkbox">
                                                            <input type="checkbox" name="uan_chk" value="1" ng-model="emp_list.uan_chk">
                                                            <span></span>
                                                        </label>
                                                    </div>
                                                    
                                                </div>
                                            </div>
                                        </div>
                                        <div class="_d-checkList-2 row">
                                            <div class="col-md-10"> <span class="_d-list-title">Offer Letter & Release Letter of Previous company {{-- @if(isset($doc_offer))@foreach ($doc_offer as $item)

                                                <a href="{{ asset('storage/'.$item->doc_path) }}" target="_blank" data-toggle="tooltip" title="Offer Letter & Release Letter"><i class="fas fa-link"></i></a>
                                            @endforeach
                                            @endif --}}</span></div>
                                            <div class="col-md-2">
                                                {{-- <input type="file" class="form-control" name="offer_realese_letter[]" multiple> --}}
                                                <div class="row _cu-row">
                                                    <div class="col-2 _checkBox-col">
                                                        <label class="_cus-checkbox">
                                                            <input type="checkbox" name="offer_lealese" value="1" ng-model="emp_list.offer_lealese">
                                                            <span></span>
                                                        </label>
                                                    </div>
                                                    
                                                </div>
                                            </div>

                                        </div>
                                        <div class="_d-checkList-2 row">
                                            <div class="col-md-10"> <span class="_d-list-title">Payslips of last three month {{-- @if(isset($doc_pay_sleep))@foreach ($doc_pay_sleep as $item)

                                                <a href="{{ asset('storage/'.$item->doc_path) }}" target="_blank" data-toggle="tooltip" title="Payslips"><i class="fas fa-link"></i></a>
                                            @endforeach
                                            @endif --}}</span></div>
                                            <div class="col-md-2">
                                                {{-- <input type="file" class="form-control" name="payslip[]" multiple> --}}
                                                <div class="row _cu-row">
                                                    <div class="col-2 _checkBox-col">
                                                        <label class="_cus-checkbox">
                                                            <input type="checkbox" name="payslip_chk" value="1" ng-model="emp_list.payslip_chk">
                                                            <span></span>
                                                        </label>
                                                    </div>
                                                    
                                                </div>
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
                                            <div class="col-md-10"> <span class="_d-list-title"> ESI – Form 1 {{-- @if(isset($doc_esi_form_1))<a href="{{ asset('storage/'.$doc_esi_form_1->doc_path) }}" target="_blank" data-toggle="tooltip" title="ESI – Form 1"><i class="fas fa-link"></i></a>@endif --}}</span></div>
                                            <div class="col-md-2">

                                                <div class="row _cu-row">
                                                    <div class="col-2 _checkBox-col">
                                                        <label class="_cus-checkbox">
                                                            <input type="checkbox" name="from_1_chk" value="1" ng-model="emp_list.from_1_chk">
                                                            <span></span>
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="_d-checkList-2 row">
                                            <div class="col-md-10"> <span class="_d-list-title"> EPF – Form 2 {{-- @if(isset($doc_epf_form_2))<a href="{{ asset('storage/'.$doc_epf_form_2->doc_path) }}" target="_blank" data-toggle="tooltip" title="EPF – Form 2"><i class="fas fa-link"></i></a>@endif --}}</span></div>
                                            <div class="col-md-2">
                                                 {{-- <input type="file" class="form-control" name="epf_form_2"> --}}
                                                 <div class="row _cu-row">
                                                    <div class="col-2 _checkBox-col">
                                                        <label class="_cus-checkbox">
                                                            <input type="checkbox" name="from_2_chk" value="1" ng-model="emp_list.from_2_chk">
                                                            <span></span>
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                        <div class="_d-checkList-2 row">
                                            <div class="col-md-10"> <span class="_d-list-title"> EPF – Form 11 {{-- @if(isset($doc_epf_form_11))<a href="{{ asset('storage/'.$doc_epf_form_11->doc_path) }}" target="_blank" data-toggle="tooltip" title="EPF – Form 11"><i class="fas fa-link"></i></a>@endif --}}</span></div>
                                            <div class="col-md-2">
                                                {{-- <input type="file" class="form-control" name="epf_form_11"> --}}
                                                <div class="row _cu-row">
                                                    <div class="col-2 _checkBox-col">
                                                        <label class="_cus-checkbox">
                                                            <input type="checkbox" name="from_11_chk" value="1" ng-model="emp_list.from_11_chk">
                                                            <span></span>
                                                        </label>
                                                    </div>
                                                    {{-- <div class="col-10 _fileupload-col">
                                                        <div class="custom-file _customFileUplaod">
                                                            <input type="file" class="custom-file-input" name="epf_form_11">
                                                            <label class="custom-file-label" for="">No FIle Choosen</label>
                                                        </div>
                                                    </div> --}}
                                                </div>
                                            </div>

                                        </div>
                                        <div class="_d-checkList-2 row">
                                            <div class="col-md-10"> <span class="_d-list-title"> Character Certificate {{-- @if(isset($doc_Character_certificate))<a href="{{ asset('storage/'.$doc_Character_certificate->doc_path) }}" target="_blank" data-toggle="tooltip" title="Character Certificate"><i class="fas fa-link"></i></a>@endif --}}</span></div>
                                            <div class="col-md-2">
                                                {{-- <input type="file" class="form-control" name="Character_certificate"> --}}
                                                <div class="row _cu-row">
                                                    <div class="col-2 _checkBox-col">
                                                        <label class="_cus-checkbox">
                                                            <input type="checkbox" name="char_cert_chk" value="1" ng-model="emp_list.char_cert_chk">                                                          <span></span>
                                                        </label>
                                                    </div>
                                                    {{-- <div class="col-10 _fileupload-col">
                                                        <div class="custom-file _customFileUplaod">
                                                            <input type="file" class="custom-file-input" name="Character_certificate">
                                                            <label class="custom-file-label" for="">No FIle Choosen</label>
                                                        </div>
                                                    </div> --}}
                                                </div>
                                            </div>

                                        </div>
                                        <div class="_d-checkList-2 row">
                                            <div class="col-md-10"> <span class="_d-list-title">2 copies of Passport Size Photographs {{-- @if(isset($doc_photograph))<a href="{{ asset('storage/'.$doc_photograph->doc_path) }}" target="_blank" data-toggle="tooltip" title="Photographs"><i class="fas fa-link"></i></a>@endif --}}</span></div>
                                            <div class="col-md-2">
                                                {{-- <input type="file" class="form-control" name="photograph"> --}}
                                                <div class="row _cu-row">
                                                    <div class="col-2 _checkBox-col">
                                                        <label class="_cus-checkbox">
                                                            <input type="checkbox" name="photo_chk" value="1" ng-model="emp_list.photo_chk">
                                                            <span></span>
                                                        </label>
                                                    </div>
                                                    {{-- <div class="col-10 _fileupload-col">
                                                        <div class="custom-file _customFileUplaod">
                                                            <input type="file" class="custom-file-input" name="photograph">
                                                            <label class="custom-file-label" for="">No FIle Choosen</label>
                                                        </div>
                                                    </div> --}}
                                                </div>
                                            </div>

                                        </div>
                                        <div class="_d-checkList-2 row">
                                            <div class="col-md-10"> <span class="_d-list-title">Xerox Copy Of Aadhar Card {{-- @if(isset($doc_aadhar_card))<a href="{{ asset('storage/'.$doc_aadhar_card->doc_path) }}" target="_blank" data-toggle="tooltip" title="Aadhar Card"><i class="fas fa-link"></i></a>@endif --}}</span></div>
                                            <div class="col-md-2">
                                                <div class="row _cu-row">
                                                    <div class="col-2 _checkBox-col">
                                                        <label class="_cus-checkbox">
                                                            <input type="checkbox" name="aadahar_chk" value="1" ng-model="emp_list.photo_chk">
                                                            <span></span>
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="_d-checkList-2 row">
                                            <div class="col-md-10"> <span class="_d-list-title">Academic Mark Sheets </span></div>
                                            <div class="col-md-2">

                                                <div class="row _cu-row">
                                                    <div class="col-2 _checkBox-col">
                                                        <label class="_cus-checkbox">
                                                            <input type="checkbox" name="mk_sheet_chk" value="1"  ng-model="emp_list.mk_sheet_chk">
                                                            <span></span>
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- form end 2 --}}
                </div>
                <div class="_card-body _btn-div text-left">
                    <button type="submit" class="btn _btn _btn-small" ng-click="submitForm()">Submit</button>
                </div>
            </div>
        </div>

        <!-- Div : Begin -->

        {{-- <div class="_card-body _btn-div text-left">
            <button type="submit" class="btn _btn _btn-small">Submit</button>
        </div> --}}
    </form>
</div>
@endsection

@push('scripts')
<script>
    $('#angular_div').hide();
    $(document).ready(function() {
       $('#angular_div').show();
        //setTimeout(function () {
            $('#angular_div').removeClass( "hidden_div" );
        //}, 1000);
    });
    // Add the following code if you want the name of the file appear on select
    $(".custom-file-input").on("change", function() {
    var fileName = $(this).val().split("\\").pop();
    $(this).siblings(".custom-file-label").addClass("selected").html(fileName);
    });
    $(document).ready(function(){
        $('.js-example-basic-single').select2();
        

        /*$("#proj_name").change(function() {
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
        });*/
    });
</script>
@endpush
