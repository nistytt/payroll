@extends('layouts.app_sujanix')

@push('styles')
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.20/css/jquery.dataTables.min.css"> 
@endpush

@section('content')
<div class="_ad-body-main">
    <!-- Admin Body Header -->
    <div class="_adHead">
        <h2 class="_ad-title">Payroll Submit</h2>                   
    </div>
    <!-- Div : Begin -->
    <div class="_card">
        <div class="row">
            @include('errors.message')
        </div>
        <div class="row">
            @include('payroll_process.filter')
            <div class="col-sm-12">
                <div class="table-responsive" style="width: 100%;">
                    <table id="payroll" class="table table-bordered table-hover dataTable" role="grid" aria-describedby="example2_info">
                        <thead>
                            <tr role="row">
                                <th > Sl No</th>
                                <th> Payroll Upload id</th>
                                <th> Created By</th>
                                <th> Uploaded Date</th>
                                <th> Salary Group</th>
                                <th> Total Amount Uploaded</th>
                                <th> Pay Month and Year</th>
                                <th >View Error Report</th>
                                <th >View Uploaded file</th>
                                <th >Status</th>
                                <th >Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($payroll as $key => $item)
                                <tr role="row" class="odd">
                                    <td>{{ $key + 1 }}</td>
                                    <td>{{ $item->pay_upload_id }}</td>
                                    <td>{{ $item->user->name }}</td>
                                    <td>{{ $item->uploded_date }}</td>
                                    <td>{{ $item->salary_group }}</td>
                                    <td>{{ $item->total_amount_uploaded }}</td>
                                    <td>{{ $item->emp_paymonth ." - ". $item->emp_payyear }}</td>
                                    <td>
                                        @if ($item->error_file != null)
                                            <!-- <a href="{{ asset(Storage::url($item->error_file)) }}" class="btn btn-primary btn-sm ml-1">Click</a> -->
                            
                                            <a href="http://103.227.96.96:8083/payroll/storage/app/{{$item->error_file}}" class="btn btn-primary btn-sm ml-1">Click</a>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($item->error_file == null)
                                            <!-- <a href="{{ asset(Storage::url($item->uploaded_file)) }}" class="btn btn-primary btn-sm ml-1">Click</a> -->
                                            
                                            <a href="http://103.227.96.96:8083/payroll/storage/app/{{$item->uploaded_file}}" class="btn btn-primary btn-sm ml-1">Click</a>
                                        @endif
                                    </td>
                                    <td>{{ $item->status=='E' ? 'Error' : 'Uploaded' }}</td>
                                    <td>
                                        <div class="_btn-group">
                                            @if ($item->error_file == null)
                                                <a href="{{ route('payroll.edit', ['payroll' => $item->id]) }}" class="btn btn-warning btn-sm ml-1">Submit</a>
                                            @endif
                                            <a href="{{ route('parrollUploadDelete', ['id' => $item->id]) }}" class="btn btn-danger btn-sm ml-1" onclick="return confirm('Are you sure you want to delete?');">Delete</a>
                                        </div>
                                    </td>

                                </tr>
                            @empty
                                <tr role="row" class="odd">
                                    <td class="" colspan="6">No data found</td>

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

            $("#payroll").dataTable({
                "columnDefs": [
                { "orderable": false, "targets": 5 }
                ]
            });
        });
    </script>
@endpush
