@extends('layouts.app_sujanix')

@push('styles')
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.20/css/jquery.dataTables.min.css"> 
@endpush

@section('content')
<div class="_ad-body-main">
    <!-- Admin Body Header -->
    <div class="_adHead">
        <h2 class="_ad-title">Employee Report</h2>                   
    </div>
    <!-- Div : Begin -->
    <div class="_card">
        <div class="row">
            @include('errors.message')
        </div>
        <div class="row">
            @include('report.filter.emp_filter')
            <div class="col-sm-12">
                <br><br>
                <button type="button" id="download" class="btn " style="padding: 3px;background-color: white"><img src="{{ asset('images/excel.png') }}" width="33px" alt=""></button>
                <button type="button" id="print" onclick="printData();" class="btn " style="padding: 3px;background-color: white"> <i class="fa fa-print" aria-hidden="true" style="font-size: 32px"></i></button>

                <div class="table-responsive" id="printdata" style="width: 100%;">
                    <table id="payroll" class="table table-bordered table-hover dataTable"  style="font-size: 12px !important;">
                        <thead>
                            <tr>
                                <th style="padding: 5px">Sl No</th>
                                @foreach (Request::get('filters')??[] as $key => $item)
                                    <th style="padding: 5px">{{ $item }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($employee as $key1 => $emp)
                                <tr>
                                    <td>{{ $key1+1 }}</td>
                                    @foreach (Request::get('filters')??[] as $key => $fil)
                                        @switch($key)
                                            @case('salary_group_id')
                                                <td>{{ $emp['salary_group']['group_name'] }}</td>
                                                @break
                                            @case('office_id')
                                                <td>{{ $emp['office']['emp_office_name'] }}</td>
                                                @break
                                            @case('desig_id')
                                                <td>{{ $emp['designation']['desig_name'] }}</td>
                                                @break
                                            @default
                                                <td>{{ $emp[$key] }}</td>
                                        @endswitch

                                    @endforeach
                                </tr>
                            @endforeach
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
{{-- <script src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js"></script> --}}
<script>
    // $(document).ready(function(){
    //     //data table
    //     $("#payroll").dataTable({
    //         aLengthMenu: [
    //             [25, 50, 100, 200, -1],
    //             [25, 50, 100, 200, "All"]
    //         ],
    //         iDisplayLength: 25
    //     });
    // });
</script>
<script src="{{ asset('js/jquery.table2excel.js') }}"></script>
<script>
    $("#download").click(function(){
        $("#payroll").table2excel({
            filename: "{{ time() }}_employee_report.xls", //do not include extension
            fileext: ".xls" // file extension
        });
    });
    function printData()
    {
        var html = `<html><head><head>
                </head></head><body>
                    <link rel="stylesheet" href="{{ asset('css/bootstrap.css') }}">
                    <p>Employee Report</p>
                `+document.getElementById("printdata").innerHTML+`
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
