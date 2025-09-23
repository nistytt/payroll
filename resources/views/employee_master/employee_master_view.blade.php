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
    <ul class="nav nav-tabs _d-tab">
        <li><a data-toggle="tab" href="#personalDetails"  class="active">Employee Details</a></li>

        <li><a data-toggle="tab" href="#salHist">Salary History</a></li>
    </ul>

    <!-- Div : Begin -->
    <div class="_card">
        <div class="tab-content">
            <div id="personalDetails" class="tab-pane fade fade in active show">
                <div class="_card-inner _p-0">

                    <div class="_card-body">
                        <div class="row">
                            <div class="col-lg-7 col-md-8">
                                <div class="_borderContainer">
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Project Name</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            {{ $emp_dtl->office->emp_proj_name ?? ''}}
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Office Name</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            {{ $emp_dtl->office->emp_office_name ?? ''}}

                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Salary Group</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            {{ $emp_dtl->salary_group->group_name ?? ''}}
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Payroll ID</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            {{$emp_dtl->employee_uniq_id?? ''}}
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row" style="display:none">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Employee Code</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            {{$emp_dtl->emp_code?? ''}}
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Employee Name</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            {{ $emp_dtl->emp_name ?? ''}}
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Designation</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            {{ $emp_dtl->designation->desig_name?? ''}}
                                        </div>
                                    </div>                                
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Date of joining</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            {{ $emp_dtl->emp_doj ?? ''}}
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Mobile Number</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            {{ $emp_dtl->emp_contact_number ?? ''}}
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Email Id</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            {{ $emp_dtl->emp_mail_id ?? ''}}
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Date of birth</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            {{ $emp_dtl->emp_dob ?? ''}}
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Gender</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            {{ ucfirst($emp_dtl->emp_gender) ?? ''}}
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Blood Group</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            {{ $emp_dtl->emp_blood_group ?? ''}}
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Marital status</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            {{ $emp_dtl->emp_marital_status ?? ''}}
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Aadhar number</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            {{ $emp_dtl->emp_aadhar_number ?? ''}}
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Pan number</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            {{ $emp_dtl->emp_pan_number ?? ''}}
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Address line 1</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            {{ $emp_dtl->emp_add_line_one ?? ''}}
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Address line 2</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            {{ $emp_dtl->emp_add_line_two ?? ''}}
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Fathers name</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            {{ $emp_dtl->emp_father_name ?? ''}}
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Mothers name</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            {{ $emp_dtl->emp_mother_name ?? ''}}
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Is SBI Account Holder</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            {{ ucfirst($emp_dtl->is_sbi_account) ?? '' }}
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Bank Account No.</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            {{ $emp_dtl->emp_bank_acc_number ?? ''}}
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Bank Ifsc No.</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            {{ $emp_dtl->emp_bank_ifsc_code ?? ''}}
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Bank Branch Name</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            {{ $emp_dtl->emp_bank_branch_name ?? ''}}
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Emergency Contact No</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            {{ $emp_dtl->emp_emerg_number ?? ''}}
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Educational Quaification</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">First Time Employment </label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            {{ $emp_dtl->emp_first_emp_status ?? ''}}
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Name of Previous Organisation</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            {{ $emp_dtl->emp_prev_org_name ?? ''}}
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">No. of years experienced</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            {{ $emp_dtl->emp_years_exp ?? ''}}
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Last Drawn Salary</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            {{ $emp_dtl->emp_last_drwn_salary ?? ''}}
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">UAN No</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            {{ $emp_dtl->emp_uan_no ?? ''}}
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">ESI no</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            {{ $emp_dtl->emp_esic_no ?? ''}}
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Trouser Size</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            {{ $emp_dtl->emp_trou_sz ?? ''}}
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Shirt Size</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            {{ $emp_dtl->emp_shrt_sz ?? ''}}
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Shoe Size</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            {{ $emp_dtl->emp_shoe_sz ?? ''}}
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Date of cessation</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            {{ $emp_dtl->emp_date_cesation ?? ''}}
                                        </div>
                                    </div>
                                    <!-- Form Group  -->
                                    <div class="form-group row">
                                        <div class="col-md-5 _dForm-col-lft">
                                            <label class="_dLabel">Employee status</label>
                                        </div>
                                        <div class="col-md-7 _dForm-col-right">
                                            {{ $emp_dtl->emp_status ?? ''}}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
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
                <div class="form-group row">
                    <div class="col-md-5 _dForm-col-lft">
                    </div>
                    <div class="col-md-7 _dForm-col-right text-left">

                        <a href="{{ route('employee_master.index') }}" class="btn _btn _btn-small">Back</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Div : Begin -->

</div>

@endsection

@push('scripts')
    <script src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js"></script>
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
                filename: "employee_master_salary.xls", //do not include extension
                fileext: ".xls" // file extension
            }); 
        });
    </script>
@endpush
