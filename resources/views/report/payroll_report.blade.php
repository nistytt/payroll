@extends('layouts.app_sujanix')

@push('styles')
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.20/css/jquery.dataTables.min.css"> 
@endpush

@section('content')
<div class="_ad-body-main">
    <!-- Div : Begin -->
    <div class="_card">
        <div class="row">
            @include('errors.message')
        </div>
        <div class="row">
            @include('report.filter.payroll_filter')
            <div class="col-sm-12" id="payroll">
                <br><br>
                
                @if(count($employee)>0)
                <button type="button" id="download" class="btn " style="padding: 3px;background-color: white"><img src="{{ asset('images/excel.png') }}" width="33px" alt=""></button>
                {{-- <button type="button" id="print" onclick="printData();" class="btn " style="padding: 3px;background-color: white"> <i class="fa fa-print" aria-hidden="true" style="font-size: 32px"></i></button> --}}
                
                <h3 align="center">Payroll Report {{ Request::get('financial_year') }}</h3><br>

                @foreach ($employee as $keyval => $emp_data)
                <table>
                    <tr>
                        <th><strong>{{ $keyval }}</strong></th>
                    </tr>
                </table>
                {{-- <p></p> --}}
                <div class="table-responsive" id="printdata" style="width: 100%;">
                    <table  class="table table-bordered table-hover dataTable"  style="font-size: 12px !important;">
                        <thead>
                            <tr>
                                <th> Sl No </th>
                                <th> Office </th>
                                <th> Quantity </th>
                                <th> Epay </th>
                                <th> Payroll id </th>
                                <th> Name of Employee </th>
                                <th> Salary group </th>
                                <th> Aadhar No </th>
                                <th> Bank Name </th>
                                <th> Bank Account No </th>
                                <th> Bank IFSC Code </th>
                                <th> EPF No </th>
                                <th> ESIC No </th>
                                @foreach ($salary_comps as $key => $item)
                                @if ($item->comp_id == 24)
                                    @continue;
                                @endif
                                    <th style="padding: 5px">{{ 
                                            $item->comp_type != 'other' ? 
                                            $item->comp_type.'-'.$item->comp_name  : $item->comp_name
                                        
                                        }}
                                    </th>
                                @endforeach
                                <th> Status </th>
                                <th> UTR status </th>
                                <th> UTR no </th>
                            </tr>
                                
                        </thead>
                        <tbody>
                            
                            @foreach ($emp_data as $key1 => $emp)
                                <tr>
                                    <td>{{ $key1+1 }}</td>
                                    <td>{{ $emp->employee_master2->office->emp_office_name ?? null }}</td>
                                    <td>{{ $emp->emp_billed_qty ?? null }}</td>
                                    <td>{{ $emp->epay_order_number ?? null }}</td>
                                    <td>{{ $emp->employee_master2->employee_uniq_id ?? null }}</td>
                                    <td>{{ $emp->employee_master2->emp_name ?? null}}</td>
                                    <td>{{ $emp->salary_group_name ?? null}}</td>
                                    <td>{{ $emp->employee_master2->emp_aadhar_number ?? null}}</td>
                                    <td>{{ $emp->employee_master2->emp_bank_branch_name ?? null}}</td>
                                    <td>{{ $emp->employee_master2->emp_bank_acc_number ?? null}}</td>
                                    <td>{{ $emp->employee_master2->emp_bank_ifsc_code ?? null}}</td>
                                    <td>{{ $emp->employee_master2->emp_uan_no ?? null}}</td>
                                    <td>{{ $emp->employee_master2->emp_esic_no ?? null}}</td>
                                    @foreach ($salary_comps as $key => $item)
                                        @if ($item->comp_id == 24)
                                            @continue;
                                        @endif
                                        <td style="padding: 5px">{{ $emp->process_comp->where('comp_id',$item->comp_id)->first()->value }}</td>
                                    @endforeach
                                    <td>{{ $emp->payroll_status }}</td>
                                    <td>{{ $emp->UTR_status }}</td>
                                    <td>{{ $emp->UTR_number }}</td>
                                </tr>
                            @endforeach
                            <tr>
                                <th colspan="13" style="padding: 5px;color:green;font-weight:bold">Total </th>
                                @foreach ($salary_comps as $key => $item)
                                    @if ($item->comp_id == 24)
                                        @continue;
                                    @endif
                                    <td style="padding: 5px;color:green;font-weight:bold">
                                        {{ \App\PayrollProcessComp::whereIn('process_id',$emp_data->pluck('id')->toArray())->where('comp_id',$item->comp_id)->sum('value') }}
                                    </td>
                                @endforeach
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                        </tbody>

                    </table>
                </div>
                <br><br>
                @endforeach
                @endif
                
            </div>
        </div>
    </div>
    <!-- Div : Begin -->                      
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/jquery.table2excel.js') }}"></script>
<script>
    $("#download").click(function(){
        $("#payroll").table2excel({
            filename: "{{ time() }}_employee_report.xls", //do not include extension
            fileext: ".xls" // file extension
        });
    });
</script>
@endpush
