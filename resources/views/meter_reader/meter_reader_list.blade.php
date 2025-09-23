@extends('layouts.app_sujanix')

@push('styles')
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.20/css/jquery.dataTables.min.css">
@endpush

@section('content')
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
            <div class="col-sm-12 text-right">
                <!--data-id show the current result, 1 =>deactive record 2=> active record -->
                <div class="_countBox">

                    <p id="link_i_mr" data-id = "2" data-open="1">Inactive Meter Reader <span class="badge badge-warning">{{ $mr_count['inactive_mr'] }}</span></p>
                    <p id="link_a_mr" data-id = "2" data-open="1">Activate Meter Reader <span class="badge badge-warning">{{ $mr_count['active_mr'] }}</span></p>
                </div>

            </div>
        </div>
        <div class="row">
            <div class="col-sm-12">
                <div class="table-responsive" style="width: 100%;">
                    <table id="emp_list" class="table table-bordered table-hover dataTable" role="grid" aria-describedby="example2_info">
                        <thead>
                            <tr role="row">
                                <th> Sl No</th>
                                <th> Payroll Id</th>
                                <th> Employee Name</th>
                                <th> Designation</th>
                                <th> Office Name</th>
                                <th> Salary Group</th>
                                <th> Aadhar Number</th>
                                <th> Acc Number</th>
                                <th> Contact Number</th>
                                <th> Action</th>
                            </tr>
                        </thead>
                        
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
        // function confirmation(data)
        // {
        //     var result = confirm("Are you sure to deactivate this record?");
        //     if (result) {
        //         document.getElementById('meter_reader'+data).submit();
        //     }

        // }

        function confirmation(data)
        {
            var result = confirm("Are you sure to deactivate this record?");
            var $button = $(this);
            var table = $('#emp_list').DataTable();
            var data = data;
            if (result) {
                $.ajax(
                {
                    url: "meter_reader/"+ data,
                    type: 'DELETE',
                    dataType: "JSON",
                    data: {
                        "_token": "{{ csrf_token() }}",
                    },
                    success: function (data)
                    {
                        // console.log(data);
                        $('#link_a_mr span').html(data.data_count.active_mr);
                        $('#link_i_mr span').html(data.data_count.inactive_mr);
                        table.row( $button.parents('tr') ).remove().draw();
                        alert(data.success);
                    }
                });
            }
        }
        function confirmation_active(data)
        {
            var result = confirm("Are you sure to activate this record?");
            var $button = $(this);
            var table = $('#emp_list').DataTable();
            var data = data;
            if (result) {
                $.ajax(
                {
                    url: "meter_reader_active/"+ data,
                    type: 'POST',
                    dataType: "JSON",
                    data: {
                        "_token": "{{ csrf_token() }}",
                    },
                    success: function (data)
                    {
                        // console.log(data);
                        // console.log(data.data_count);
                        $('#link_a_mr span').html(data.data_count.active_mr);
                        $('#link_i_mr span').html(data.data_count.inactive_mr);
                        table.row( $button.parents('tr') ).remove().draw();
                        alert(data.success);
                    }
                });
            }
        }
        $(document).ready(function(){
            var i = 1;
            var del_data = 2;
            console.log(del_data);
            mr_data(del_data);

            // $("#emp_list").dataTable({
            //     "columnDefs": [
            //         { "orderable": false, "targets": 8 }
            //     ]
            // });
            $('#link_a_mr').click(function(){
                if ( $.fn.dataTable.isDataTable( '#emp_list' ) ) {
                    table = $('#emp_list').DataTable();
                    table.destroy();
                }
                mr_data(2);
            });
            $('#link_i_mr').click(function(){
                if ( $.fn.dataTable.isDataTable( '#emp_list' ) ) {
                    table = $('#emp_list').DataTable();
                    table.destroy();
                }
                mr_data(1);
            });
        });
    function mr_data(del_data) {
        var table = $('#emp_list').DataTable({
            "processing": true,
            "serverSide": true,
            "ajax":{
                     "url": "{{ route('allmr') }}",
                     "dataType": "json",
                     "type": "POST",
                     "data":{del_data: del_data, _token: "{{csrf_token()}}"}
                   },
            "columns": [
                {
                    "searchable": false,
                    render: function (data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }
                },
                { "data": "employee_uniq_id" },
                { "data": "emp_name" },
                { "data": "desig_id" },
                { "data": "office_id" },
                { "data": "salary_group_name" },
                { "data": "emp_aadhar_number" },
                { "data": "emp_bank_acc_number" },
                { "data": "emp_contact_number" },
                { "data": "options" }
            ],
            // 'columnDefs': [ {
            //     'targets': [8], /* column index */
            //     'orderable': false, /* true or false */
            // }]
        });
    }
    </script>
@endpush
