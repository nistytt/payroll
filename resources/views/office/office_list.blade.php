@extends('layouts.app_sujanix')

@push('styles')
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.20/css/jquery.dataTables.min.css">



@endpush

@section('content')
<div class="_ad-body-main">
    <!-- Admin Body Header -->
    {{-- <div class="_adHead">
        <h2 class="_ad-title">Employee Office List</h2>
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
                    <table id="office_list" class="table table-bordered table-hover dataTable" role="grid" aria-describedby="example2_info">
                        <thead>
                            <tr role="row">
                                <th width="5%"> Sl No</th>
                                <th width="35%" class="sorting" tabindex="0" aria-controls="example2" rowspan="1" colspan="1" aria-label="Rendering engine: activate to sort column ascending">Office Name</th>
                                {{-- <th width="10%" class="sorting" tabindex="0" aria-controls="example2" rowspan="1" colspan="1" aria-label="Browser: activate to sort column ascending">Project Name</th> --}}
                                <th width="10%" class="sorting_asc" tabindex="0" aria-controls="example2" rowspan="1" colspan="1" aria-label="Platform(s): activate to sort column descending" aria-sort="ascending">Office Address</th>
                                <th width="10%">Contact Number</th>
                                <th width="20%">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($office_lists as $office_list)
                                <tr role="row" class="odd">
                                    <td>{{ $loop->iteration }}</td>
                                    <td class="">{{ $office_list->emp_office_name }}</td>
                                    {{-- <td class="">{{ $office_list->emp_proj_name }}</td> --}}
                                    <td class="sorting_1">{{ $office_list->emp_office_add }}</td>
                                    <td>{{ $office_list->emp_office_number }}</td>
                                    <td>
                                        <div class="_btn-group">
                                            @if (App\Helpers\PermissionHelper::check(["office-master-list-edit"],false))
                                                <a href="{{ route('office.edit', ['office' => $office_list->emp_office_id]) }}" class="btn btn-warning btn-sm ml-1">Edit</a>
                                            @endif

                                            @if (App\Helpers\PermissionHelper::check(["office-master-list-view"],false))
                                                <a href="{{ route('office.show', ['office' => $office_list->emp_office_id]) }}" class="btn btn-info btn-sm ml-1">View</a>
                                            @endif

                                            @if (App\Helpers\PermissionHelper::check(["office-master-list-deactive"],false))
                                                <a href="{{ route('office.destroy', ['office' => $office_list->emp_office_id]) }}" class="btn btn-danger btn-sm ml-1" onclick="event.preventDefault(); document.getElementById('office-del{{$office_list->emp_office_id}}').submit();">Deactivate</a>
                                            @endif
                                            <form action="{{ route('office.destroy', ['office' => $office_list->emp_office_id])}}" method="post" style="display: none;" id="office-del{{$office_list->emp_office_id}}">
                                                @csrf
                                                @method('DELETE')
                                            </form>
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

            $("#office_list").dataTable({
                // "columnDefs": [
                // { "orderable": false, "targets": 5 }
                // ]
            });
        });
    </script>
@endpush
