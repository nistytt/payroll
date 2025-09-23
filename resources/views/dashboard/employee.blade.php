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
    .black_font{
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
                <form action="{{ route('dashboard.employee') }}" method="get">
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
                                        <td style="font-weight:bolder">Total Uploaded To Bank</td>
                                        @foreach ($month_year as $item)
                                            @php
                                                $hold = isset($data[$item['Month']]) ? count(collect($data[$item['Month']])->whereNotIn('status',['hold','zero'])->toArray()) : 0;
                                            @endphp
                                            @if($hold != 0)
                                                <td><a class="black_font" href="{{ route('show_details.reconcilation', ['month' => $item['Month'], 'year' => $item['Year'], 'salary_group' => $key, 'type' => 'Total_Uploaded_To_Bank']) }}" target="_blank">{{$hold}}<a></td> 
                                            @else
                                                <td>{{ $hold }}</td>        
                                            @endif
                                        @endforeach
                                    </tr>
                                    <tr>
                                        <td style="font-weight:bolder">Remitted</td>
                                        @foreach ($month_year as $item)
                                            @php
                                                $hold = !isset($data[$item['Month']]) ? 0 : count(collect($data[$item['Month']])->where('status','paid')->toArray());
                                            @endphp
                                            @if($hold != 0)
                                                <td><a class="black_font" href="{{ route('show_details.reconcilation', ['month' => $item['Month'], 'year' => $item['Year'], 'salary_group' => $key, 'type' => 'Remitted']) }}" target="_blank">{{$hold}}<a></td> 
                                            @else
                                                <td>{{ $hold }}</td>        
                                            @endif
                                        @endforeach
                                    </tr>
                                    <tr>
                                        <td class="red_bold" >Bounced</td>
                                        @foreach ($month_year as $item)
                                            @php
                                                $hold = !isset($data[$item['Month']]) ? 0 : count(collect($data[$item['Month']])->where('payroll_status', 'Bounce')->toArray());
                                            @endphp
                                            @if($hold != 0)
                                                <td><a class="red_bold" href="{{ route('show_details.reconcilation', ['month' => $item['Month'], 'year' => $item['Year'], 'salary_group' => $key, 'type' => 'Bounced']) }}" target="_blank">{{$hold}}<a></td> 
                                            @else
                                                <td>{{ $hold }}</td>
                                            @endif
                                        @endforeach
                                    </tr>
                                    <tr>
                                        <td class="red_bold"  >Funds setteled by RBI</td>
                                        @foreach ($month_year as $item)
                                            @php
                                                $hold = !isset($data[$item['Month']]) ? 0 : count(collect($data[$item['Month']])->where('UTR_status', 'Fund settled by RBI with beneficiary Bank')->toArray());
                                            @endphp
                                            @if($hold != 0)
                                                <td><a class="red_bold" href="{{ route('show_details.reconcilation', ['month' => $item['Month'], 'year' => $item['Year'], 'salary_group' => $key, 'type' => 'Funds_setteled_by_RBI']) }}" target="_blank">{{$hold}}<a></td> 
                                            @else
                                                <td>{{ $hold }}</td>
                                            @endif
                                        @endforeach
                                    </tr>
                                    <tr>
                                        <th class="red_bold">Yet to reconcile Count</th>
                                        @foreach ($month_year as $item)
                                            @php
                                                $hold = !isset($data[$item['Month']]) ? 0 : count(collect($data[$item['Month']])->whereIn('payroll_status', ['Bounce','Remittance Pending'])->toArray());
                                            @endphp
                                            @if($hold != 0)
                                                <td><a class="red_bold" href="{{ route('show_details.reconcilation', ['month' => $item['Month'], 'year' => $item['Year'], 'salary_group' => $key, 'type' => 'Yet_to_reconcile_Count']) }}" target="_blank">{{$hold}}<a></td> 
                                            @else
                                                <td>{{ $hold }}</td>
                                            @endif
                                        @endforeach
                                    </tr>
                                    <tr>
                                        <th class="red_bold">Yet to reconcile Amount</th>
                                        @foreach ($month_list as $item)
                                            @php
                                                $not_remmited = isset($data[$item]) ? array_sum(array_column(collect($data[$item])->whereIn('payroll_status', ['Bounce','Remittance Pending'])->toArray(), 'Net_amount')) : 0;
                                            @endphp
                                            <td class="{{ $not_remmited > 0 ? 'red_bold': '' }}" >  {{  $not_remmited }}  </td>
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
