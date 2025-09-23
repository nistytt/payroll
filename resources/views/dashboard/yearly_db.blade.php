@extends('layouts.app_sujanix')

@push('styles')
   {{--  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.20/css/jquery.dataTables.min.css"> --}}

@endpush

@section('content')
<style>
    .dataTables_filter {
        display: none;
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
                <form action="{{ url('report/yearly-db') }}" method="post">
                    @csrf
                    {{-- <div class="row"> --}}
                        {{-- <div class="form-group col-md-3"> <label>Pay Year</label></div> --}}
                        <div class="form-group row">
                            <label class="col-md-2 col-form-label">Select Financial year : </label>
                            <div class="col-sm-4">
                                <select class="form-control" name="financial_year" id="financial_year" required="">
{{-- @dd($financial_year) --}}
                                    <option value="">Select Year</option>
                                    @for($i =-10;$i<2;$i++)
                                        <option value="{{ date('Y')+$i }}-{{ date('Y')+$i+1 }}" @isset($financial_year)
                                        {{ $financial_year == (date('Y')+$i)."-".(date('Y')+$i+1) ? 'selected':'' }}
                                        @endisset>{{ date('Y')+$i }}-{{ date('Y')+$i+1 }} </option>
                                    @endfor
                                </select>
                            </div>
                            <div class="col-sm-3">
                                <button type="submit" class="btn _btn">Search</button>
                            </div>
                        </div>
                   {{--  </div> --}}
                </form>
            </div>
            <hr>
            @isset($data)
                <div class="col-sm-12">
                    <div class="table-responsive" style="width: 100%;">

                        @foreach($data as $project_list)
                            <table id="{{ $project_list['office'] }}" class="table table-bordered table-hover" role="grid" aria-describedby="example2_info" style="margin-top: 3.5em;">
                                <thead>
                                    <tr role="row">
                                        <th width="16%">{{ $project_list['office'] }}</th>
                                        <th width="7%">April</th>
                                        <th width="7%">May</th>
                                        <th width="7%">June</th>
                                        <th width="7%">July</th>
                                        <th width="7%">August</th>
                                        <th width="7%">September</th>
                                        <th width="7%">October</th>
                                        <th width="7%">November</th>
                                        <th width="7%">December</th>
                                        <th width="7%">January</th>
                                        <th width="7%">February</th>
                                        <th width="7%">March</th>
                                    </tr>

                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Employee Paid</td>
                                        @foreach (range(4, 12) as $m)


                                            <td>{{ $project_list['employee_paid_'.date('F', mktime(0, 0, 0, $m, 1))] }}</td>
                                        @endforeach
                                        @foreach (range(1, 3) as $m)


                                            <td>{{ $project_list['employee_paid_'.date('F', mktime(0, 0, 0, $m, 1))] }}</td>
                                        @endforeach

                                    </tr>
                                    <tr>
                                        <td>Employee Pending</td>
                                        @foreach (range(4, 12) as $m)


                                            <td>{{ $project_list['employee_pending_'.date('F', mktime(0, 0, 0, $m, 1))] }}</td>
                                        @endforeach
                                        @foreach (range(1, 3) as $m)


                                            <td>{{ $project_list['employee_pending_'.date('F', mktime(0, 0, 0, $m, 1))] }}</td>
                                        @endforeach
                                    </tr>
                                    <tr>
                                        <td>Total Amount Paid</td>
                                        @foreach (range(4, 12) as $m)


                                            <td>{{ $project_list['Total_amount_paid_'.date('F', mktime(0, 0, 0, $m, 1))] }}</td>
                                        @endforeach
                                        @foreach (range(1, 3) as $m)


                                            <td>{{ $project_list['Total_amount_paid_'.date('F', mktime(0, 0, 0, $m, 1))] }}</td>
                                        @endforeach
                                    </tr>
                                    <tr>
                                        <td>Total Amount Pending</td>
                                        @foreach (range(4, 12) as $m)


                                            <td>{{ $project_list['Total_amount_pending_'.date('F', mktime(0, 0, 0, $m, 1))] }}</td>
                                        @endforeach
                                        @foreach (range(1, 3) as $m)


                                            <td>{{ $project_list['Total_amount_pending_'.date('F', mktime(0, 0, 0, $m, 1))] }}</td>
                                        @endforeach
                                    </tr>
                                </tbody>

                            </table>
                        @endforeach
                    </div>
                </div>
            @endisset
        </div>
    </div>
    <!-- Div : Begin -->

</div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function () {

        });

    </script>
@endpush
