@extends('layouts.app_sujanix')

@section('content')
<div class="_ad-body-main">
    <!-- Admin Body Header -->
    
    <!-- Div : Begin -->
    <div class="_card">
        <div class="row">
            <div class="col-lg-7 col-md-8">
            <form action="{{ route('employee.makePermanent', ['employee_master' => $emp_dtl->emp_id]) }}" method="POST" class="">
                @method('PUT')
                @csrf
                    <!-- Form Group  -->
                    <div class="form-group row">
                        <div class="col-md-4 _dForm-col-lft">
                            <label class="_dLabel">Payroll ID</label>
                        </div>
                        <div class="col-md-8 _dForm-col-right">
                        <input type="text" class="form-control" name="employee_uniq_id" value="{{$emp_dtl->employee_uniq_id}}" {{-- @isset($emp_dtl) readonly @endisset --}} readonly>
                        </div>
                    </div>
                     <!-- Form Group  -->
                    <div class="form-group row">
                        <div class="col-md-4 _dForm-col-lft">
                            <label class="_dLabel">Office Name</label>
                        </div>
                        <div class="col-md-8 _dForm-col-right">
                            <select name="office_id" id="office_id" class="form-control js-example-basic-single" readonly>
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
                                @foreach (\App\SalaryGroup::all() as $slalry_item)
                                    <option value="{{ $slalry_item->salary_id }}" @if (!isset($emp_dtl)){{ old('salary_id') == $slalry_item->salary_id ? 'selected' : ''}}@elseif(isset($emp_dtl)){{ $emp_dtl->salary_group_id == $slalry_item->salary_id ? 'selected' : '' }}@endif>{{ $slalry_item->group_name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                     <!-- Form Group  -->
                     <div class="form-group row">
                        <div class="col-md-4 _dForm-col-lft">
                            <label class="_dLabel">Designation</label>
                        </div>
                        <div class="col-md-8 _dForm-col-right">
                            <select name="desig_id" id="" class="form-control">
                                <option value="">Select Designation</option>
                                @foreach($designation_lists as $designation_list)
                                    <option value="{{ $designation_list->desig_id }}" {{ $emp_dtl->desig_id == $designation_list->desig_id ? 'selected' : ''}}>{{ $designation_list->desig_name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                     <!-- Form Group  -->
                     {{-- <div class="form-group row">
                        <div class="col-md-4 _dForm-col-lft">
                            <label class="_dLabel">Project Name</label>
                        </div>
                        <div class="col-md-8 _dForm-col-right">
                            <input type="text" class="form-control" name="">
                        </div>
                    </div> --}}
                     <!-- Form Group  -->
                     <div class="form-group row">
                        <div class="col-md-4 _dForm-col-lft">
                            <label class="_dLabel">Employee Name</label>
                        </div>
                        <div class="col-md-8 _dForm-col-right">
                        <input type="text" name="emp_name" class="form-control" value="{{ $emp_dtl->emp_name }}">
                        </div>
                    </div>
                     <!-- Form Group  -->
                     <div class="form-group row">
                        <div class="col-md-4 _dForm-col-lft">
                            <label class="_dLabel">Date of joining</label>
                        </div>
                        <div class="col-md-8 _dForm-col-right">
                        <input type="text" class="form-control datepicker" data-provide="datepicker" data-date-format="dd-mm-yyyy" name="emp_doj" value="{{ $emp_dtl->emp_doj }}">
                        </div>
                    </div>
                     <!-- Form Group  -->
                     <div class="form-group row">
                        <div class="col-md-4 _dForm-col-lft">
                            <label class="_dLabel">Mobile Number</label>
                        </div>
                        <div class="col-md-8 _dForm-col-right">
                            <input type="text" class="form-control" name="emp_contact_number" value="{{ $emp_dtl->emp_contact_number }}">
                        </div>
                    </div>
                    <!-- Form Group  -->
                    <div class="form-group row">
                        <div class="col-md-4 _dForm-col-lft">
                            <label class="_dLabel">Email Id</label>
                        </div>
                        <div class="col-md-8 _dForm-col-right">
                            <input type="email" name="emp_mail_id" class="form-control" value="{{ $emp_dtl->emp_mail_id }}">
                        </div>
                    </div>
                    <!-- Form Group  -->
                    <div class="form-group row">
                        <div class="col-md-4 _dForm-col-lft">
                            <label class="_dLabel">Date of birth</label>
                        </div>
                        <div class="col-md-8 _dForm-col-right">
                             <input type="text" name="emp_dob" class="form-control" data-provide="datepicker" data-date-format="dd-mm-yyyy" value="{{ $emp_dtl->emp_dob }}">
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
                                    <input type="radio" name="emp_gender" value="male" @if ($errors->any()){{ old('emp_gender') == 'male' ? 'checked' : ''}}@elseif(isset($emp_dtl)){{ $emp_dtl->emp_gender == 'male' ? 'checked' : ''}}@endif> Male
                                    <span></span>
                                </label>
                                <label class="_d-radio">
                                    <input type="radio" name="emp_gender" value="female" @if ($errors->any()){{ old('emp_gender') == 'female' ? 'checked' : ''}}@elseif(isset($emp_dtl)){{ $emp_dtl->emp_gender == 'female' ? 'checked' : ''}}@endif> Female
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
                            <select name="emp_blood_group" id="" class="form-control">
                                <option value="">Select Blood Group</option>
                                <option value="A+" @if ($errors->any()){{ old('emp_blood_group') == 'A+' ? 'selected' : ''}}@elseif(isset($emp_dtl)){{ $emp_dtl->emp_blood_group =='A+' ? 'selected' : '' }}@endif>A+</option>
                                <option value="A-" @if ($errors->any()){{ old('emp_blood_group') == 'A-' ? 'selected' : ''}}@elseif(isset($emp_dtl)){{ $emp_dtl->emp_blood_group == 'A-' ? 'selected' : ''}}@endif>A-</option>
                                <option value="B+" @if ($errors->any()){{ old('emp_blood_group') == 'B+' ? 'selected' : ''}}@elseif(isset($emp_dtl)){{ $emp_dtl->emp_blood_group == 'B+' ? 'selected' : ''}}@endif>B+</option>
                                <option value="B-" @if ($errors->any()){{ old('emp_blood_group') == 'B-' ? 'selected' : ''}}@elseif(isset($emp_dtl)){{ $emp_dtl->emp_blood_group == 'B-' ? 'selected' : ''}}@endif>B-</option>
                                <option value="O+" @if ($errors->any()){{ old('emp_blood_group') == 'O+' ? 'selected' : ''}}@elseif(isset($emp_dtl)){{ $emp_dtl->emp_blood_group == 'O+' ? 'selected' : ''}}@endif>O+</option>
                                <option value="O-" @if ($errors->any()){{ old('emp_blood_group') == 'O-' ? 'selected' : ''}}@elseif(isset($emp_dtl)){{ $emp_dtl->emp_blood_group == 'O-' ? 'selected' : ''}}@endif>O-</option>
                                <option value="AB+" @if ($errors->any()){{ old('emp_blood_group') == 'AB+' ? 'selected' : ''}}@elseif(isset($emp_dtl)){{ $emp_dtl->emp_blood_group == 'O-' ? 'selected' : ''}}@endif>AB+</option>
                                <option value="AB-" @if ($errors->any()){{ old('emp_blood_group') == 'AB-' ? 'selected' : ''}}@elseif(isset($emp_dtl)){{ $emp_dtl->emp_blood_group == 'O-' ? 'selected' : ''}}@endif>AB-</option>
                            </select>
                        </div>
                    </div>
                    <!-- Form Group  -->
                    <div class="form-group row">
                        <div class="col-md-4 _dForm-col-lft">
                            <label class="_dLabel">Marital status</label>
                        </div>
                        <div class="col-md-8 _dForm-col-right">
                            <input type="text" class="form-control" name="emp_marital_status">
                        </div>
                    </div>
                    <!-- Form Group  -->
                    <div class="form-group row">
                        <div class="col-md-4 _dForm-col-lft">
                            <label class="_dLabel">Aadhar number</label>
                        </div>
                        <div class="col-md-8 _dForm-col-right">
                            <input type="text" class="form-control" name="emp_aadhar_number" value="{{ $emp_dtl->emp_aadhar_number }}">
                        </div>
                    </div>
                    <!-- Form Group  -->
                    <div class="form-group row">
                        <div class="col-md-4 _dForm-col-lft">
                            <label class="_dLabel">Pan number</label>
                        </div>
                        <div class="col-md-8 _dForm-col-right">
                            <input type="text" class="form-control" name="emp_pan_number" value="{{ $emp_dtl->emp_pan_number }}">
                        </div>
                    </div>
                    <!-- Form Group  -->
                    <div class="form-group row">
                        <div class="col-md-4 _dForm-col-lft">
                            <label class="_dLabel">Address Line 1</label>
                        </div>
                        <div class="col-md-8 _dForm-col-right">
                        <input type="text" class="form-control" name="emp_add_line_one" value="@if ($errors->any()){{ old('emp_add_line_one') }}@elseif(isset($emp_dtl)){{$emp_dtl->emp_add_line_one}}@endif">
                        </div>
                    </div>
                    <!-- Form Group  -->
                    <div class="form-group row">
                        <div class="col-md-4 _dForm-col-lft">
                            <label class="_dLabel">Address line 2</label>
                        </div>
                        <div class="col-md-8 _dForm-col-right">
                            <input type="text" class="form-control" name="emp_add_line_two" value="{{ $emp_dtl->emp_add_line_two }}">
                        </div>
                    </div>
                    <!-- Form Group  -->
                    <div class="form-group row">
                        <div class="col-md-4 _dForm-col-lft">
                            <label class="_dLabel">Fathers name</label>
                        </div>
                        <div class="col-md-8 _dForm-col-right">
                            <input type="text" class="form-control" name="emp_father_name" value="{{ $emp_dtl->emp_father_name }}">
                        </div>
                    </div>
                    <!-- Form Group  -->
                    <div class="form-group row">
                        <div class="col-md-4 _dForm-col-lft">
                            <label class="_dLabel">Mothers name</label>
                        </div>
                        <div class="col-md-8 _dForm-col-right">
                            <input type="text" class="form-control" name="emp_mother_name" value="{{ $emp_dtl->emp_mother_name }}">
                        </div>
                    </div>
                    <!-- Form Group  -->
                    <div class="form-group row">
                        <div class="col-md-4 _dForm-col-lft">
                            <label class="_dLabel">Bank Account No.</label>
                        </div>
                        <div class="col-md-8 _dForm-col-right">
                        <input type="text" class="form-control" name="emp_bank_acc_number" value="{{ $emp_dtl->emp_bank_acc_number }}">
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
                            <input type="text" class="form-control" name="emp_bank_branch_name" value="{{ $emp_dtl->emp_bank_branch_name }}">
                        </div>
                    </div>
                    <!-- Form Group  -->
                    <div class="form-group row">
                        <div class="col-md-4 _dForm-col-lft">
                            <label class="_dLabel">Emergency Contact Person</label>
                        </div>
                        <div class="col-md-8 _dForm-col-right">
                            <input type="text" class="form-control" name="emp_emerg_name" value="{{ $emp_dtl->emp_emerg_name }}">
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
                            <input type="text" class="form-control" name="emp_first_emp_status">
                        </div>
                    </div>
                    <!-- Form Group  -->
                    <div class="form-group row">
                        <div class="col-md-4 _dForm-col-lft">
                            <label class="_dLabel">Name of Previous Organisation</label>
                        </div>
                        <div class="col-md-8 _dForm-col-right">
                            <input type="text" class="form-control" name="emp_prev_org_name">
                        </div>
                    </div>
                    <!-- Form Group  -->
                    <div class="form-group row">
                        <div class="col-md-4 _dForm-col-lft">
                            <label class="_dLabel">No. of years experienced</label>
                        </div>
                        <div class="col-md-8 _dForm-col-right">
                            <input type="text" class="form-control" name="emp_years_exp">
                        </div>
                    </div>
                    <!-- Form Group  -->
                    <div class="form-group row">
                        <div class="col-md-4 _dForm-col-lft">
                            <label class="_dLabel">Last Drawn Salary</label>
                        </div>
                        <div class="col-md-8 _dForm-col-right">
                            <input type="text" class="form-control" name="emp_last_drwn_salary">
                        </div>
                    </div>
                    <!-- Form Group  -->
                    <div class="form-group row">
                        <div class="col-md-4 _dForm-col-lft">
                            <label class="_dLabel">UAN No</label>
                        </div>
                        <div class="col-md-8 _dForm-col-right">
                            <input type="text" class="form-control" name="emp_uan_no">
                        </div>
                    </div>
                    <!-- Form Group  -->
                    <div class="form-group row">
                        <div class="col-md-4 _dForm-col-lft">
                            <label class="_dLabel">ESI no</label>
                        </div>
                        <div class="col-md-8 _dForm-col-right">
                            <input type="text" class="form-control" name="emp_esic_no">
                        </div>
                    </div>
                    <!-- Form Group  -->
                    <div class="form-group row">
                        <div class="col-md-4 _dForm-col-lft">
                            <label class="_dLabel">Trouser Size</label>
                        </div>
                        <div class="col-md-8 _dForm-col-right">
                            <input type="text" class="form-control" name="emp_trou_sz">
                        </div>
                    </div>
                    <!-- Form Group  -->
                    <div class="form-group row">
                        <div class="col-md-4 _dForm-col-lft">
                            <label class="_dLabel">Shirt Size</label>
                        </div>
                        <div class="col-md-8 _dForm-col-right">
                            <input type="text" class="form-control" name="emp_shrt_sz">
                        </div>
                    </div>
                    <!-- Form Group  -->
                    <div class="form-group row">
                        <div class="col-md-4 _dForm-col-lft">
                            <label class="_dLabel">Shoe Size</label>
                        </div>
                        <div class="col-md-8 _dForm-col-right">
                            <input type="text" class="form-control" name="emp_shoe_sz">
                        </div>
                    </div>
                    <!-- Form Group  -->
                    <div class="form-group row">
                        <div class="col-md-4 _dForm-col-lft">
                            <label class="_dLabel">Date of cessation</label>
                        </div>
                        <div class="col-md-8 _dForm-col-right">
                            <input type="text" class="form-control" data-provide="datepicker" data-date-format="dd-mm-yyyy" name="emp_date_cesation">
                        </div>
                    </div>
                    <!-- Form Group  -->
                    <div class="form-group row">
                        <div class="col-md-4 _dForm-col-lft">
                            <label class="_dLabel">Employee status</label>
                        </div>
                        <div class="col-md-8 _dForm-col-right">
                            <input type="text" class="form-control" name="emp_status">
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-md-4 _dForm-col-lft">
                            {{-- <label class="_dLabel">Employee status</label> --}}
                        </div>
                        <div class="col-md-8 _dForm-col-right text-left">
                            <button type="submit" class="btn _btn _btn-small">Submit</button>
                            <a href="{{ route('meter_reader.index') }}" class="btn _btn _btn-small">Cancel</a>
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
            console.log();
        });
    </script>
@endpush
