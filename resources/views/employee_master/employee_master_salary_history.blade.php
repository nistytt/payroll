@extends('layouts.app_sujanix')

@push('styles')
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.20/css/jquery.dataTables.min.css">

@endpush

@section('content')

<div class="_ad-body-main">
    <div class="_card">
        <div class="row">
            
        </div>
        <div class="row">
            <div class="col-sm-12">
                <form action="" method="GET">
                    <div class="row">
                        <div class="form-group col-md-3">
                            <label>Name</label>
                            <input type="text" placeholder="Name" id="emp_name" name="emp_name" value="{{ Request::get('emp_name') }}">
                        </div>
                        <div class="form-group col-md-3">
                            <label>Payroll ID</label>
                            <input type="text" placeholder="Payroll ID" id="emp_unique_id" name="emp_unique_id" value="{{ Request::get('emp_unique_id') }}">
                        </div>
                        <div class="form-group col-md-3">
                            <label>Salary Group</label>
                            <select name="salary_group" id="salary_group" class="form-control">
                                <option value="">Select Salary Group</option>
                                @foreach(\App\SalaryGroup::all() as $salary_group)
                                    <option value="{{ $salary_group->salary_id }}" {{ Request::get('salary_group')== $salary_group->salary_id ? 'selected' : '' }}>{{ $salary_group->group_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group col-md-3">
                            <label>Pay Month</label>
                            <select name="pay_month" id="pay_month" class="form-control">
                                <option value="">Select Month</option>
                                @foreach (range(1, 12) as $m)
                                        <option value="{{ date('F', mktime(0, 0, 0, $m, 1)) }}" {{ Request::get('pay_month')== date('F', mktime(0, 0, 0, $m, 1)) ? 'selected' : '' }}>{{ date('F', mktime(0, 0, 0, $m, 1)) }}</option>
                                    @endforeach
                            </select>
                        </div>
                        <div class="form-group col-md-3">
                            <label>Pay Year</label>
                            <select class="form-control" name="pay_year" id="pay_year">
                                <option value="">Select Year</option>
                                @for($i =2018; $i<=date('Y')+1; $i++)
                                    <option value="{{ $i }}" {{ Request::get('pay_year')== $i ? 'selected' : '' }}> {{ $i }} </option>
                                @endfor
                            </select>
                        </div>
                        <div class="form-group col-md-3" style="margin-top: auto;">
                            <label>&nbsp;&nbsp;</label>
                            {{-- <input type="text" placeholder="Name"> --}}
                            <button type="submit" class="btn _btn" id="search_btn">Search</button>
                        </div>
                    </div>
                </form>
            </div>
            
            
            <div class="col-sm-12" id = 'data_table_sec'>
                <hr>
                <button type="button" id="download" class="btn" style="padding: 3px;background-color: white" ><img src="{{ asset('images/excel.png') }}" width="33px" alt=""></button>

                <div class="table-responsive" style="width: 100%;">
                    <table id="emp_list" class="table table-bordered table-hover dataTable" role="grid" aria-describedby="example2_info">
                        <thead>
                            <tr role="row">
                                <th rowspan="2"> Sl No </th>
                                <th rowspan="2"> Salary group </th>
                                <th rowspan="2"> Payroll id </th>
                                <th rowspan="2"> Payment Month-Year </th>
                                <th rowspan="2"> Payroll upload id </th>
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
                                {{-- dd($item->toArray()) --}}
                                <tr>
                                    <td> {{ $key+1 }} </td>
                                    <td> {{ $item->salary_group_name }} </td>
                                    {{-- <td> {{ $item->employee_master->employee_uniq_id }} </td> --}}
                                    <td> 
                                        {{-- <a href="{{ route('meter_reader.show',['meter_reader'=>$item->employee_master->emp_id]) }}" target="_blank"> --}}
                                            {{ $item->employee_master->employee_uniq_id }}
                                        {{-- </a> --}}
                                    </td>
                                    <td> {{ $item->emp_paymonth .'-'. $item->emp_payyear }} </td>
                                    <td> {{ $item->Payroll_upload_id ?? null }} </td>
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
                                        <td>
                                            {{ $item->payroll_status}}
                                        </td>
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
    <!-- Div : Begin -->

</div>
@endsection

@push('scripts')
    <script src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js"></script>

    <script>
        $('#emp_list').DataTable({
            aLengthMenu: [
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
                filename: "salary_history-{{ mt_rand() }}.xls", //do not include extension
                fileext: ".xls" // file extension
            }); 
        });
    </script>
@endpush
