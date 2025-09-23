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

                    <p id="link_i_emp_mast" data-id = "2" data-open="1">Inactive Employee Master <span class="badge badge-warning">{{ $emp_count['inactive_employee_master'] }}</span></p>
                    <p id="link_a_emp_mast" data-id = "2" data-open="1">Activate Employee Master <span class="badge badge-warning">{{ $emp_count['active_employee_master'] }}</span></p>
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
        function confirmation(data)
        {
            var result = confirm("Are you sure to deactivate this record?");
            var $button = $(this);
            var table = $('#emp_list').DataTable();
            var data = data;
            if (result) {
                $.ajax(
                {
                    url: "employee_master/"+ data,
                    type: 'DELETE',
                    dataType: "JSON",
                    data: {
                        "_token": "{{ csrf_token() }}",
                    },
                    success: function (data)
                    {
                        // console.log(data);
                        $('#link_a_emp_mast span').html(data.data_count.active_employee_master);
                        $('#link_i_emp_mast span').html(data.data_count.inactive_employee_master);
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
                    url: "employee_master_active/"+ data,
                    type: 'POST',
                    dataType: "JSON",
                    data: {
                        "_token": "{{ csrf_token() }}",
                    },
                    success: function (data)
                    {
                        // console.log(data);
                        // console.log(data.data_count);
                        $('#link_a_emp_mast span').html(data.data_count.active_employee_master);
                        $('#link_i_emp_mast span').html(data.data_count.inactive_employee_master);
                        table.row( $button.parents('tr') ).remove().draw();
                        alert(data.success);
                    }
                });
            }
        }

    </script>
    <script>
    $(document).ready(function () {
        var i = 1;
        var del_data = 2;
        console.log(del_data);
        emp_mast_data(del_data);

        $('#link_a_emp_mast').click(function(){
            if ( $.fn.dataTable.isDataTable( '#emp_list' ) ) {
                table = $('#emp_list').DataTable();
                table.destroy();
            }

            // del_data = $(this).attr("data-open");
            // del_data_to_be = $(this).attr("data-id")
            // console.log(del_data);
            emp_mast_data(2);
            // if (del_data == 1) {
            //     $('#link_d_emp_mast').html('Activate Employee Master');
            // }else{
            //      $('#link_d_emp_mast').html('Deactivate Employee Master');
            // }
            // $('#link_d_emp_mast').attr("data-open",del_data_to_be);
            // $('#link_d_emp_mast').attr("data-id",del_data);
        });

        $('#link_i_emp_mast').click(function(){
            if ( $.fn.dataTable.isDataTable( '#emp_list' ) ) {
                table = $('#emp_list').DataTable();
                table.destroy();
            }
            emp_mast_data(1);
        });
        // $('#emp_list').DataTable({
        //     "processing": true,
        //     "serverSide": true,
        //     "ajax":{
        //              "url": "{{ route('allemp') }}",
        //              "dataType": "json",
        //              "type": "POST",
        //              "data":{del_data: del_data, _token: "{{csrf_token()}}"}
        //            },
        //     "columns": [
        //         {
        //             "searchable": false,
        //             render: function (data, type, row, meta) {
        //                 return meta.row + meta.settings._iDisplayStart + 1;
        //             }
        //         },
        //         { "data": "employee_uniq_id" },
        //         { "data": "emp_name" },
        //         { "data": "desig_id" },
        //         { "data": "office_id" },
        //         { "data": "emp_aadhar_number" },
        //         { "data": "emp_pan_number" },
        //         { "data": "emp_contact_number" },
        //         { "data": "options" }
        //     ],
        //     'columnDefs': [ {
        //         'targets': [8], /* column index */
        //         'orderable': false, /* true or false */
        //     }]
        // });

        $(".deleteProduct").click(function(){
            alert('hi');
            var id = $(this).data("id");
            $.ajax(
            {
                url: "user/delete/"+id,
                type: 'PUT',
                dataType: "JSON",
                data: {
                    "id": id,
                    "_method": 'DELETE',
                    "_token": token,
                },
                success: function ()
                {
                    console.log("it Work");
                }
            });

            console.log("It failed");
        });
    });
    function emp_mast_data(del_data) {
        var table = $('#emp_list').DataTable({
            "processing": true,
            "serverSide": true,
            "ajax":{
                     "url": "{{ route('allemp') }}",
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
            'columnDefs': [ {
                'targets': [8], /* column index */
                'orderable': false, /* true or false */
            }]
        });
    }
</script>
@endpush
