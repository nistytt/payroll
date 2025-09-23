@extends('layouts.app_sujanix')



@push('styles')

   {{--  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.20/css/jquery.dataTables.min.css"> --}}



@endpush



@section('content')

<style>

    /* .dataTables_filter {

        display: none;

    } */

    .red_bold{

        color:red;

        font-weight:bolder;

    }

    .font_black{

        color:#000;

    }

</style>

<div class="_ad-body-main">

    <!-- Admin Body Header -->

    {{-- <div class="_adHead">

        <h2 class="_ad-title">Meter Reader List</h2>

    </div> --}}

    <!-- Div : Begin -->

    <div class="_card">

        <div class="row">

            @if ($message = Session::get('success'))

                <div class="col-sm-12 alert alert-success alert-block">

                <button type="button" class="close" data-dismiss="alert">×</button>

                        <strong>{{ $message }}</strong>

                </div>

            @endif

        </div>

        <div class="row">

            <div class="col-sm-12">

                <form action="{{ route('dashboard.revisedupload') }}" method="get">

                    {{-- @csrf --}}

                    <div class="form-group row">

                        <label class="col-md-2 col-form-label">Select Financial year : </label>

                        <div class="col-sm-4">

                            <select class="form-control" name="financial_year" id="financial_year" required="">

                                <option value="">Select Year</option>

                                @for($i =(2018-date('Y')); $i<2; $i++)

                                    <option value="{{ date('Y')+$i }}-{{ date('Y')+$i+1 }}" 

                                        {{ Request::get('financial_year') == (date('Y')+$i)."-".(date('Y')+$i+1) ? 'selected':'' }}

                                    >

                                        {{ date('Y')+$i }}-{{ date('Y')+$i+1 }} 

                                    </option>

                                @endfor

                            </select>

                        </div>

                        

                    </div>



                    <div class="form-group row">

                        <div class="col-md-2 _dForm-col-lft">

                            <label class="_dLabel">Salary Group</label>

                        </div>

                        <div class="col-md-4 _dForm-col-right">

                            <select name="salary_group_id" id="salary_group_id" class="form-control">

                                <option value="">Select Salary Group</option>

                                @foreach (\App\SalaryGroup::all() as $slalry_item)

                                    <option value="{{ $slalry_item->salary_id }}" {{ Request::get('salary_group_id') == $slalry_item->salary_id ? 'selected' : ''}}>{{ $slalry_item->group_name }}</option>

                                @endforeach

                            </select>

                        </div>

                        <div class="col-sm-3">

                            <button type="submit" class="btn _btn">Search</button>

                        </div>

                    </div>

                </form>

            </div>

            <hr>

            @isset($total_data)

                <div class="col-sm-12">



                    @foreach($total_data as $key => $data)

                        <div class="table-responsive" style="width: 100%;">

                            <button type="button" onclick="excelDownload('{{ $key }}')" class="btn btn-sm" style="background-color: white">

                                <img src="{{ asset('images/excel.png') }}" width="33px" alt="">

                            </button> <br><br>



                            <table class="table table-bordered table-hover" id="{{ $key }}" role="grid" aria-describedby="example2_info">

                                <thead style="background-color:#ff9900">

                                    <tr role="row">

                                        <th width="16%">{{ $key }}</th>

                                        <th width="7%">Apr </th>

                                        <th width="7%">May </th>

                                        <th width="7%">Jun </th>

                                        <th width="7%">Jul </th>

                                        <th width="7%">Aug </th>

                                        <th width="7%">Sep </th>

                                        <th width="7%">Oct </th>

                                        <th width="7%">Nov </th>

                                        <th width="7%">Dec </th>

                                        <th width="7%">Jan </th>

                                        <th width="7%">Feb </th>

                                        <th width="7%">Mar </th>

                                    </tr>



                                </thead>

                                <tbody style="background-color:#ffebcc">

                                    <tr>

                                        <td style="font-weight:bolder">List of Payroll upload IDs</td>

                                        @foreach ($month_year as $item)

                                            @php

                                                $recons = isset($data[$item['Month']]) ? collect($data[$item['Month']])->whereIn('bank_status',['1','2','3'])->pluck('pay_upload_id')->toArray() : [];

                                                $salary_group_id = isset($data[$item['Month']]) ? collect($data[$item['Month']])->pluck('salary_group_id')->first() : '';

                                            @endphp

                                            <td>

                                                @forelse ($recons as $recon)

                                                    <a class="font_black" href="{{ route('payroll.reconcile', ['pay_year' => $item['FullYear'], 'pay_month' => $item['Month'], 'salary_group' => $salary_group_id, 'payroll_upload_id' => $recon]) }}" target="_blank">{{'['.$recon.'] '}}<a>

                                                @empty

                                                    {{'-'}}

                                                @endforelse

                                            </td>

                                        @endforeach

                                    </tr>


                                    <tr>

                                        <th class="red_bold">List of Payroll upload IDs pending for reconcilation</th>

                                        @foreach ($month_year as $item)

                                            @php

                                                $pending = \App\PayrollUpload::where('bank_status',2)

                                                    ->where('emp_paymonth',$item['Month'])

                                                    ->where('emp_payyear',$item['Year'])

                                                    ->where('salary_group',$key)

                                                    ->where(function($query){

                                                        $query->where(function($query1){

                                                            $query1->whereNull('recon_sbi_file');

                                                            $query1->where('total_amount_uploaded_to_bank->only_sbi_paid','!=',0);

                                                        });

                                                        $query->orWhere(function($query1){

                                                            $query1->whereNull('recon_non_sbi_file');

                                                            $query1->where('total_amount_uploaded_to_bank->only_non_sbi_paid','!=',0);

                                                        });

                                                    })->pluck('pay_upload_id')->toArray();

                                            @endphp

                                            <td>

                                                @forelse ($pending as $recon)

                                                    <a class="red_bold" href="{{ route('payroll.reconcile', ['pay_year' => $item['FullYear'], 'pay_month' => $item['Month'], 'salary_group' => $salary_group_id, 'payroll_upload_id' => $recon]) }}" target="_blank">{{'['.$recon.'] '}}<a>

                                                @empty

                                                    {{'-'}}

                                                @endforelse

                                            </td>

                                        @endforeach

                                    </tr>

                                </tbody>



                            </table>

                        </div><br><br><br>

                    @endforeach

                </div>

            @endisset

        </div>

    </div>

    <!-- Div : Begin -->



</div>

@endsection



@push('scripts')

<script>

    function excelDownload(params) {

        $('#'+params).table2excel({

            filename: "dashboard_report_"+params+".xls", //do not include extension

            fileext: ".xls" // file extension

        }); 

    }

</script>

@endpush

