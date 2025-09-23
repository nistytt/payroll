@extends('layouts.app_sujanix')

@push('styles')
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.20/css/jquery.dataTables.min.css">
@endpush

@section('content')
<div class="_ad-body-main">
    <!-- Admin Body Header -->
    {{-- <div class="_adHead">
        <h2 class="_ad-title">Designation List</h2>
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
                <div class="table-responsive" style="width: 100%;">
                    <table id="bank_list" class="table table-bordered table-hover dataTable" role="grid" aria-describedby="example2_info">
                        <thead>
                            <tr role="row">
                                <th> Sl No</th>
                                <th> Bank Name</th>
                                <th> Bank Account Number</th>
                                <th> Bank IFSC Code</th>
                                <th> Bank Upload Code</th>
                                <th> Bank Address</th>
                                <th width="20%">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($bank_lists as $bank_list)
                                <tr role="row" class="odd">
                                    <td>{{ $loop->iteration }}</td>
                                    <td class="">{{ $bank_list->bank_name }}</td>
                                    <td class="">{{ $bank_list->bank_account_number }}</td>
                                    <td class="">{{ $bank_list->bank_ifsc_code }}</td>
                                    <td class="">{{ $bank_list->bank_uploaded_code }}</td>
                                    <td class="">{{ $bank_list->bank_address }}</td>
                                    <td>
                                        <div class="_btn-group">

                                            @if (App\Helpers\PermissionHelper::check(["bank-master-list-edit"],false))
                                                <a href="{{ route('bank.edit', ['bank' => $bank_list->bank_id]) }}" class="btn btn-warning btn-sm ml-1">Edit</a>
                                            @endif

                                            @if (App\Helpers\PermissionHelper::check(["bank-master-list-view"],false))
                                                <a href="{{ route('bank.show', ['bank' => $bank_list->bank_id]) }}" class="btn btn-info btn-sm ml-1">View</a>
                                            @endif

                                            @if (App\Helpers\PermissionHelper::check(["bank-master-list-deactive"],false))
                                                <a href="{{ route('bank.destroy', ['bank' => $bank_list->bank_id]) }}" class="btn btn-danger btn-sm ml-1" onclick="event.preventDefault(); document.getElementById('bank-del{{$bank_list->bank_id}}').submit();">Deactivate</a>
                                            @endif
                                            <form action="{{ route('bank.destroy', ['bank' => $bank_list->bank_id])}}" method="post" style="display: none;" id="bank-del{{$bank_list->bank_id}}">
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
    <script>
        $(document).ready(function(){

            $("#bank_list").dataTable({
                // "columnDefs": [
                // { "orderable": false, "targets": 4 }
                // ]
            });
        });
    </script>
@endpush
