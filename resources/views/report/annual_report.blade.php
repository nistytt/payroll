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
            @include('report.filter.annual_filter')
            <div class="col-sm-12">
                <br><br>
                
                @if(count($total_data)>0)
                <button type="button" id="download" class="btn " style="padding: 3px;background-color: white"><img src="{{ asset('images/excel.png') }}" width="33px" alt=""></button>
                <button type="button" id="print" onclick="printData();" class="btn " style="padding: 3px;background-color: white"> <i class="fa fa-print" aria-hidden="true" style="font-size: 32px"></i></button>
                
                <h3 align="center">Annual Payroll Report {{ Request::get('financial_year') }}</h3><br>
                    <div class="col-sm-12" id="payroll">

                        @foreach($total_data as $key => $data)
                            <div class="table-responsive" style="width: 100%;">
                                {{-- <h4>
                                    <button type="button" onclick="excelDownload('{{ $key }}')" class="btn  btn-sm" style="background-color: white"  >
                                        <img src="{{ asset('images/excel.png') }}" width="33px" alt="">
                                    </button> 
                                    {{ $key }}
                                </h4> --}}
                                <table class="table table-bordered table-hover" >
                                    <thead style="background-color:#ff9900">
                                        <tr role="row">
                                            <th>{{ $key }} </th>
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
                                        @foreach (\App\SalaryCompany::find(Request::get('salary_component'))??[] as $sal_comp)
                                            <tr>
                                                <th>{{ $sal_comp->comp_name }}</th>
                                                @foreach ($month_list as $item)
                                                    <td> {{ isset($data[$item][$sal_comp->comp_name]) ? $data[$item][$sal_comp->comp_name] : 0 }}   </td>
                                                @endforeach
                                            </tr>
                                        @endforeach
                                        
                                    </tbody>

                                </table>
                            </div>
                            <table><tr><th></th></tr></table>
                        @endforeach
                    </div>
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
            filename: "annual_report_{{ Request::get('financial_year') }}.xls", //do not include extension
            fileext: ".xls" // file extension
        });
    });

    function printData()
    {
        var html = `<html>
                    <link rel="stylesheet" href="{{ asset('css/bootstrap.css') }}">
                    <body>
                        <h3 align="center">Annual Payroll Report {{ Request::get('financial_year') }}</h3><br>
                        `+document.getElementById("payroll").innerHTML+`
                    </body></html>`;

        var WindowObject = window.open("", "Paking");
        WindowObject.document.writeln(html);
        setTimeout(() => {
            WindowObject.document.close();
            WindowObject.focus();
            WindowObject.print();
            WindowObject.close();
        }, 2000);
    }
</script>
@endpush
