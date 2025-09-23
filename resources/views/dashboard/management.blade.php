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

    #pageloader
{
  background: rgba( 255, 255, 255, 0.8 );
  display: none;
  height: 100%;
  position: fixed;
  width: 100%;
  z-index: 9999;
}

#pageloader img
{
  left: 40%;
  margin-left: -32px;
  margin-top: -32px;
  position: absolute;
  top: 50%;
}
</style>
<div class="_ad-body-main">

<div id="pageloader">
   <img src="http://cdnjs.cloudflare.com/ajax/libs/semantic-ui/0.16.1/images/loader-large.gif" alt="processing..." />
</div>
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
                <form id="myform" action="{{ route('dashboard.management') }}" method="get">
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
                        <!-- ->where('active',1) -->
                        <div class="form-group row">
                            <div class="col-md-2 _dForm-col-lft">
                                <label class="_dLabel">Salary Group</label>
                            </div>
                            <div class="col-md-4 _dForm-col-right">
                                <select name="salary_group_id" id="salary_group_id" class="form-control" >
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
                            <button type="button" onclick="excelDownload('{{ $key }}')" class="btn  btn-sm" style="background-color: white"  >
                                <img src="{{ asset('images/excel.png') }}" width="33px" alt="">
                            </button> <br><br>
                            
                            <table class="table table-bordered table-hover" id="{{ $key }}" role="grid" aria-describedby="example2_info">
                                <thead style="background-color:#ff9900">
                                    <tr role="row">
                                        <th width="16%">
                                            
                                            {{ $key }}
                                        </th>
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
                                        <td style="font-weight:bolder">Total Employee Count</td>
                                        @foreach ($month_year as $item)
                                            @php
                                                $hold = isset($data[$item['Month']]) ? count($data[$item['Month']]) : 0;
                                            @endphp
                                            @if($hold != 0)
                                                <td><a class="black_font" href="{{ route('show_details.employee', ['month' => $item['Month'], 'year' => $item['Year'], 'salary_group' => $key, 'type' => 'Total_Employee_Count']) }}" target="_blank">{{$hold}}<a></td> 
                                            @else
                                                <td>{{ $hold }}</td>        
                                            @endif
                                        @endforeach
                                    </tr>
                                    <tr>
                                        <td style="font-weight:bolder;">Employee Paid</td>
                                        @foreach ($month_year as $item)
                                            @php
                                                $hold = !isset($data[$item['Month']]) ? 0 : count(collect($data[$item['Month']])->where('status','paid')->toArray());
                                            @endphp
                                            @if($hold != 0)
                                                <td><a class="black_font" href="{{ route('show_details.employee', ['month' => $item['Month'], 'year' => $item['Year'], 'salary_group' => $key, 'type' => 'Employee_Paid']) }}" target="_blank">{{$hold}}<a></td> 
                                            @else
                                                <td>{{ $hold }}</td>        
                                            @endif
                                        @endforeach
                                    </tr>
                                    <tr>
                                        <td style="font-weight:bolder;">Zero pay</td>
                                        @foreach ($month_year as $item)
                                            @php
                                                $hold = !isset($data[$item['Month']]) ? 0 : count(collect($data[$item['Month']])->where('status', 'zero')->toArray());
                                            @endphp
                                            @if($hold != 0)
                                                <td><a class="black_font" href="{{ route('show_details.employee', ['month' => $item['Month'], 'year' => $item['Year'], 'salary_group' => $key, 'type' => 'Zero_pay']) }}" target="_blank">{{$hold}}<a></td> 
                                            @else
                                                <td>{{ $hold }}</td>        
                                            @endif
                                        @endforeach
                                    </tr>
                                    <tr>
                                        <td class="red_bold">Employee Pending</td>
                                        
                                        @foreach ($month_year as $item)
                                            @php
                                                $total_pending = !isset($data[$item['Month']]) ? 0 : count(collect($data[$item['Month']])->whereIn('status', ['hold','not_remmited'])->toArray()) ;
                                            @endphp
                                            @if($total_pending != 0)
                                                <td><a class="red_bold" href="{{ route('show_details.employee', ['month' => $item['Month'], 'year' => $item['Year'], 'salary_group' => $key, 'type' => 'Employee_Pending']) }}" target="_blank">{{$total_pending}}<a></td> 
                                            @else
                                                <td>{{ $total_pending }}</td>        
                                            @endif
                                        @endforeach
                                    </tr>
                                    <tr>
                                        <td align="right" class="red_bold">On Hold</td>
                                        @foreach ($month_year as $item)
                                            @php
                                                $hold = !isset($data[$item['Month']]) ? 0 : count(collect($data[$item['Month']])->where('status', 'hold')->toArray());
                                            @endphp
                                            @if($hold != 0)
                                                <td><a class="red_bold" href="{{ route('show_details.employee', ['month' => $item['Month'], 'year' => $item['Year'], 'salary_group' => $key, 'type' => 'On_Hold']) }}" target="_blank">{{$hold}}<a></td> 
                                            @else
                                                <td>{{ $hold }}</td>
                                            @endif
                                        @endforeach
                                    </tr>
                                    <tr>
                                        <td align="right" class="red_bold"> Not Remmited</td>
                                        @foreach ($month_year as $item)
                                            @php
                                                $hold = !isset($data[$item['Month']]) ? 0 : count(collect($data[$item['Month']])->where('status', 'not_remmited')->toArray());
                                            @endphp
                                            @if($hold != 0)
                                                <td><a class="red_bold" href="{{ route('show_details.employee', ['month' => $item['Month'], 'year' => $item['Year'], 'salary_group' => $key, 'type' => 'Not_Remmited']) }}" target="_blank">{{$hold}}<a></td> 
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
                                                <td><a class="red_bold" href="{{ route('show_details.employee', ['month' => $item['Month'], 'year' => $item['Year'], 'salary_group' => $key, 'type' => 'Yet_to_reconcile_Count']) }}" target="_blank">{{$hold}}<a></td> 
                                            @else
                                                <td>{{ $hold }}</td>
                                            @endif
                                        @endforeach
                                    </tr>
                                    <tr>
                                        <th class="red_bold">Yet to reconcile Amount</th>
                                        @foreach ($month_list as $item)
                                            @php
                                                $hold = isset($data[$item]) ? array_sum(array_column(collect($data[$item])->whereIn('payroll_status', ['Bounce','Remittance Pending'])->toArray(), 'Net_amount')) : 0;
                                            @endphp
                                            <td class="{{ $hold > 0 ? 'red_bold': '' }}" >  {{  $hold }}  </td>
                                        @endforeach
                                    </tr>


                                    <tr>
                                        <td style="font-weight:bolder;">Total Amount Paid</td>
                                        @foreach ($month_list as $item)
                                            <td>  {{ isset($data[$item]) ? array_sum(array_column(collect($data[$item])->where('status', 'paid')->toArray(), 'Net_amount')) : 0  }}  </td>
                                        @endforeach
                                    </tr>
                                    <tr>
                                        <td class="red_bold">Total Amount Pending</td>
                                        @foreach ($month_list as $item)
                                            <td>  {{ isset($data[$item]) ? array_sum(array_column(collect($data[$item])->where('status', 'not_remmited')->toArray(), 'Net_amount')) : 0  }}  </td>
                                        @endforeach
                                    </tr>
                                    <tr>
                                        <td align="right" class="red_bold">On Hold</td>
                                        @foreach ($month_list as $item)
                                        @php
                                            $hold = isset($data[$item]) ? array_sum(array_column(collect($data[$item])->where('status', 'hold')->toArray(), 'Net_amount')) : 0;
                                        @endphp
                                            <td class="{{ $hold > 0 ? 'red_bold': '' }}" >  {{  $hold }}  </td>
                                        @endforeach
                                    </tr>
                                    <tr>
                                        <td align="right" class="red_bold"> Not Remmited</td>
                                        @foreach ($month_list as $item)
                                            @php
                                                $not_remmited = isset($data[$item]) ? array_sum(array_column(collect($data[$item])->where('status', 'not_remmited')->toArray(), 'Net_amount')) : 0;
                                            @endphp
                                            <td class="{{ $not_remmited > 0 ? 'red_bold': '' }}" >  {{  $not_remmited }}  </td>
                                        @endforeach
                                    </tr>
                                </tbody>

                            </table>
                        </div>
                        <br><br><br>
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
<script>
$(document).ready(function(){
  $("#myform").on("submit", function(){
    $("#pageloader").fadeIn();
  });//submit
});//document ready
</script>
<!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.0/umd/popper.min.js" integrity="sha384-cs/chFZiN24E4KMATLdqdvsezGxaGsi4hLGOzlXwp5UZB1LY//20VyM2taTB4QvJ" crossorigin="anonymous"></script>
<script src="{{ asset('js/BsMultiSelect.js') }}"></script>
<script>
    $(function(){
        $("#salary_group_id").bsMultiSelect();
        // $("#salary_component").bsMultiSelect();
    });
</script> -->

@endpush