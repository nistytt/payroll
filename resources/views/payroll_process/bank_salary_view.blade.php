@extends('layouts.app_sujanix')

@push('styles')
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.20/css/jquery.dataTables.min.css"> 
@endpush

@section('content')
{{-- @dd($payroll[0]->toArray()) --}}
<div class="_ad-body-main">
    <!-- Admin Body Header -->
    <div class="_adHead">
        <h2 class="_ad-title">Salary Report for  <strong>{{ $payroll[0]->salary_group_name }} , {{ $payroll[0]->emp_paymonth ." - ". $payroll[0]->emp_payyear  }}</strong></h2>                   
    </div>
    <!-- Div : Begin -->
    <div class="_card">
        <div class="row">
            @include('errors.message')
        </div>
        <div class="row">
            <div class="col-sm-12">
                <div class="table-responsive" style="width: 100%;">
                    <table class="table table-bordered table-hover dataTable" role="grid" aria-describedby="example2_info">
                        <thead>

                            <tr role="row">
                                <th> Total Employee In The Payroll</th>
                                <th> Total Uploaded To Bank</th>
                                <th> Employee Remited </th>
                                <th> Employee Onhold </th>
                                <th> Employee Zero Salary </th>
                                <th> Employee Remittance Pending </th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr role="row" class="odd">
                                <td>{{ $grand_total }}</td>
                                <td>{{ $total }}</td>
                                <td>{{ $paid }}</td>
                                <td>{{ $hold }}</td>
                                <td>{{ $zero }}</td>
                                <td>{{ $not_remmited }}</td>
                            </tr>
                        </tbody>

                    </table>
                </div>

                <br><br>
                <button type="button" id="download" class="btn" style="padding: 3px;background-color: white"><img src="{{ asset('images/excel.png') }}" width="33px" alt=""></button>
                
                <div class="table-responsive" style="width: 100%;">
                    <table id="payroll" class="table table-bordered table-hover dataTable" role="grid" aria-describedby="example2_info">
                        <thead>
                            <tr role="row">
                                <th> Sl No </th>
                                <th> Employee Id </th>
                                <th> Employee Name </th>
                                <th> Salary Group </th>
                                <th> Payroll Status </th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($payroll as $key => $item)
                                <tr role="row" class="odd">
                                    <td>{{ $key + 1 }}</td>
                                    <td>
                                        <a href="{{ $item->employee_master->emp_flag == 0 ? 
                                                    route('meter_reader.show', ['meter_reader' => $item->employee_master->emp_id]) : 
                                                    route('employee_master.show', ['employee_master' => $item->employee_master->emp_id]) 
                                                }}" target="_blank">
                                            {{ $item->employee_master->employee_uniq_id ?? '' }}
                                        </a>
                                    </td>
                                    <td>{{ $item->employee_master->emp_name ?? '' }}</td>
                                    <td>{{ $item->salary_group_name }}</td>
                                    @if ($item->status == 'zero')
                                        <td> Zero Salary </td>
                                    @else
                                        <td>{{ $item->payroll_status }}</td>
                                    @endif
                                </tr>
                            @empty
                                <tr role="row" class="odd">
                                    <td class="" colspan="11">No data found</td>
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
        $(document).ready(function(){
            //data table
            $("#payroll").dataTable({
                aLengthMenu: [
                    [25, 50, 100, 200, -1],
                    [25, 50, 100, 200, "All"]
                ],
                iDisplayLength: 25
            });
        });
    </script>
    <script src="{{ asset('js/jquery.table2excel.js') }}"></script>
    <script>
        $("#download").click(function(){
            $("#payroll").table2excel({
                // exclude CSS class
                // exclude: ".noExl",
                // name: "",
                filename: "{{ $payroll[0]->salary_group_name . $payroll[0]->emp_paymonth .'-'. $payroll[0]->emp_payyear  }}.xls", //do not include extension
                fileext: ".xls" // file extension
            }); 
        });
    </script>
@endpush
