@extends('layouts.app_sujanix')

@push('styles')
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.20/css/jquery.dataTables.min.css">
@endpush

@section('content')
<div class="_ad-body-main">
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
                <button type="button" id="download" class="btn " style="padding: 3px;background-color: white"><img src="{{ asset('images/excel.png') }}" width="33px" alt=""></button>

                <div class="table-responsive" style="width: 100%;">
                    <table id="employees" class="table table-bordered table-hover dataTable" role="grid" aria-describedby="example2_info">
                        <thead>
                            <tr role="row">
                                <th>Sl No</th>
                                <th> Payroll id </th>
                                <th> Salary Group </th>
                                <th> Name </th>
                                <th> Aadhar No</th>
                                <th> Previous Bank Account no </th>
                                <th> Previous Bank Ifsc Code </th>
                                <th> Changed Bank Account No </th>
                                <th> Changed Bank Ifse Code </th>
                                <th> Done By </th>
                                <th> Date Time </th>
                                <th class="noExl" width="20%">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($employees as $emp)
                                <tr role="row" class="odd">
                                    <td> {{ $loop->iteration }}</td>
                                    <td> {{ $emp->old_data['employee_uniq_id'] ?? null}}</td>
                                    <td> {{ $emp->old_data['salary_group']['group_name'] ?? null}}</td>
                                    <td> {{ $emp->old_data['emp_name'] ?? null}}</td>
                                    <td> {{ $emp->old_data['emp_aadhar_number'] ?? null}}</td>
                                    <td> {{ $emp->old_data['emp_bank_acc_number'] ?? null}}</td>
                                    <td> {{ $emp->old_data['emp_bank_ifsc_code'] ?? null}}</td>
                                    <td> {{ $emp->new_data['emp_bank_acc_number'] ?? null}}</td>
                                    <td> {{ $emp->new_data['emp_bank_ifsc_code'] ?? null}}</td>
                                    <td> {{ $emp->done_by[1] ?? null}}</td>
                                    <td> {{ date("d-m-Y H:i:s", strtotime($emp->created_at)) ?? null}}</td>
                                    <td class="noExl">
                                        <div class="_btn-group">
                                            @if (App\Helpers\PermissionHelper::check(["bank-master-list-deactive"],false))
                                                <a href="{{ route('bank.empAccountDelete', ['id' => $emp->id]) }}" class="btn btn-danger btn-sm ml-1" onclick="event.preventDefault(); document.getElementById('bank-del{{$emp->id}}').submit();">Delete</a>
                                            @endif
                                            <form action="{{ route('bank.empAccountDelete', ['id' => $emp->id])}}" method="post" style="display: none;" id="bank-del{{$emp->id}}">
                                                @csrf
                                                @method('DELETE')
                                            </form>
                                        </div>
                                    </td>

                                </tr>
                            @empty
                                <tr role="row" class="odd">
                                    <td class="" colspan="5">No data found</td>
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
    <script src="{{ asset('js/jquery.table2excel.js') }}"></script>
    <script>
        $(document).ready(function(){
            //data table
            $("#employees").dataTable({
                aLengthMenu: [
                    [25, 50, 100, 200, -1],
                    [25, 50, 100, 200, "All"]
                ],
                iDisplayLength: 25
            });

            $("#download").click(function(){
                $("#employees").table2excel({
                    exclude: ".noExl",
                    filename: "acc-change-log-{{ time() }}.xls", //do not include extension
                    fileext: ".xls" // file extension
                }); 
            });
        });
        
    </script>
@endpush
