@extends('layouts.app_sujanix')

@push('styles')
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.20/css/jquery.dataTables.min.css"> 
@endpush

@section('content')
<div class="_ad-body-main">
    <!-- Admin Body Header -->
    <div class="_adHead">
        <h2 class="_ad-title">Bank Reconcile View {{ $is_sbi == 'yes' ? '(SBI)' :'(NON SBI)'  }}</h2>                   
    </div>
    <!-- Div : Begin -->
    <div class="_card">
        <div class="row">
            @include('errors.message')
        </div>
        <div class="row">
            <div class="col-sm-12">
                <button type="button" id="download" class="btn " style="padding: 3px;background-color: white"><img src="{{ asset('images/excel.png') }}" width="33px" alt=""></button>

                <div class="table-responsive" style="width: 100%;">
                    <table id="payroll" class="table table-bordered table-hover dataTable" role="grid" aria-describedby="example2_info">
                        <thead>

                            <tr role="row">
                                <th> Sl No </th>
                                <th> Upload id </th>
                                <th> Paymonthyear </th>
                                <th> employee id </th>
                                <th> Name </th>
                                <th> salaray_group </th>
                                <th> epay_order_number </th>
                                <th> isepay_emp_serialnumber_match </th>
                                <th> isnetpay_amount_match </th>
                                <th> is_account_number_match </th>
                                <th> bank_trans_date </th>
                                <th> bank_trans_time </th>
                                <th> UTR_number </th>
                                <th> UTR_posted_date </th>
                                <th> authoriser_id </th>
                                <th> Maker_id </th>
                                <th> bank_trans_status </th>
                                <th> status_description </th>
                                <th> UTR_status </th>
                                <th> Pyroll status </th>
                                <th> Remarks </th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($payroll as $key => $item)
                                <tr role="row" class="odd">
                                    <td>{{ $key + 1 }}</td>
                                    <td>{{ $item->Payroll_upload_id }}</td>
                                    <td>{{ $item->emp_paymonth ."-". $item->emp_payyear }}</td>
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
                                    <td>{{ $item->epay_order_number }}</td>
                                    <td>{{ $item->isepay_emp_serialnumber_match }}</td>
                                    <td>{{ $item->isnetpay_amount_match }}</td>
                                    <td>{{ $item->is_account_number_match }}</td>
                                    <td>{{ $item->bank_trans_date }}</td>
                                    <td>{{ $item->bank_trans_time }}</td>
                                    <td>{{ $item->UTR_number }}</td>
                                    <td>{{ $item->UTR_posted_date }}</td>
                                    <td>{{ $item->authoriser_id }}</td>
                                    <td>{{ $item->Maker_id }}</td>
                                    <td>{{ $item->bank_trans_status }}</td>
                                    <td>{{ $item->UTR_status_description }}</td>
                                    <td>{{ $item->UTR_status }}</td>
                                    <td>{{ $item->payroll_status }}</td>
                                    <td>{{ $item->Remarks }}</td>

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
                filename: "recon_{{ ($is_sbi == 'yes' ? 'sbi_' :'non_sbi_') .(isset($payroll[0]) ?  $payroll[0]->salary_group_name . $payroll[0]->emp_paymonth .'-'. $payroll[0]->emp_payyear : '_')  }}.xls", //do not include extension
                fileext: ".xls" // file extension
            }); 
        });
    </script>
@endpush
