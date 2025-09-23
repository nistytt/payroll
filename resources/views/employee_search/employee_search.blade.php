@extends('layouts.app_sujanix')

@push('styles')
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.20/css/jquery.dataTables.min.css">
    <style>
        .red_bold{
            color:red;
            font-weight:bolder;
        }
    </style>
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
                            <label>Office Name</label>
                            <select name="office_name" id="office_name" class="form-control">
                                <option value="">Select Office</option>
                                @foreach(\App\Office::all() as $office_name)
                                    <option value="{{ $office_name->emp_office_id }}" {{ Request::get('office_name')== $office_name->emp_office_id ? 'selected' : '' }}>{{ $office_name->emp_office_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group col-md-3">
                            <label>Designation</label>
                            <select class="form-control" name="designation" id="designation">
                                <option value="">Select Designation</option>
                                @foreach(\App\DesignationMaster::all() as $designation)
                                    <option value="{{ $designation->desig_id }}" {{ Request::get('designation')== $designation->desig_id ? 'selected' : '' }}>{{ $designation->desig_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group col-md-3">
                            <label>Bank Acc No</label>
                            <input type="text" placeholder="accno" id="emp_bank_acc_number" name="emp_bank_acc_number" value="{{ Request::get('emp_bank_acc_number') }}">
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
                                <th> Sl No</th>
                                <th> Payroll Id</th>
                                <th> Employee Status</th>
                                <th> Employee Name</th>
                                <th> Designation</th>
                                <th> Office Name</th>
                                <th> Salary Group</th>
                                <th> Aadhar Number</th>
                                <th> Acc Number</th>
                                <th> IFSC code</th>
                                <th> EPF</th>
                                <th> ESIC</th>
                                <th> Contact Number</th>
                                {{-- <th> Action</th> --}}
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($data as $key => $item)
                                @php
                                    $mode = is_null($item->deleted_at)?'Active':'Inactive';
                                @endphp
                                <tr>
                                    <td> {{ $key+1 }} </td>
                                    <td> {{ $item->employee_uniq_id }} </td>
                                    <td @if($mode=='Inactive')class="red_bold"@endif> {{ $mode }} </td>
                                    <td> {{ $item->emp_name }} </td>
                                    <td> {{ $item->designation->desig_name }} </td>
                                    <td> {{ $item->office->emp_office_name }} </td>
                                    
                                    <td> {{ $item->salary_group->group_name }} </td>
                                    <td> {{ $item->emp_aadhar_number }} </td>
                                    <td> {{ $item->emp_bank_acc_number }} </td>
                                    <td> {{ $item->emp_bank_ifsc_code }} </td>
                                    <td> {{ $item->emp_uan_no }} </td>
                                    <td> {{ $item->emp_esic_no }} </td>
                                    <td> {{ $item->emp_contact_number }} </td>
                                    {{-- <td> <a href='{{ route('employee_master.show', $item->emp_id) }}' title='SHOW' class='btn btn-info btn-sm'>View</a> </td> --}}
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="12"> No data available in table. </td>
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
