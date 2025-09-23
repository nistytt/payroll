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
                    <table id="designation_list" class="table table-bordered table-hover dataTable" role="grid" aria-describedby="example2_info">
                        <thead>
                            <tr role="row">
                                <th width="5%"> Sl No</th>
                                <th width="35%" class="sorting" tabindex="0" aria-controls="example2" rowspan="1" colspan="1" aria-label="Rendering engine: activate to sort column ascending">Designation Name</th>
                                <th width="10%" class="sorting" tabindex="0" aria-controls="example2" rowspan="1" colspan="1" aria-label="Browser: activate to sort column ascending">Type</th>
                                <th width="10%" class="sorting_asc" tabindex="0" aria-controls="example2" rowspan="1" colspan="1" aria-label="Platform(s): activate to sort column descending" aria-sort="ascending">Designation icon</th>
                                <th width="20%">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($designation_lists as $designation_list)
                                <tr role="row" class="odd">
                                    <td>{{ $loop->iteration }}</td>
                                    <td class="">{{ $designation_list->desig_name }}</td>
                                    <td class="">{{ $designation_list->desig_type }}</td>
                                    <td class="sorting_1">{{-- {{ $designation_list->desig_icon }} --}}@if($designation_list->desig_icon != '')<img src="{{ asset('storage/'.$designation_list->desig_icon) }}">@endif</td>
                                    <td>
                                        <div class="_btn-group">

                                            @if (App\Helpers\PermissionHelper::check(["designation-master-list-edit"],false))
                                                <a href="{{ route('designation.edit', ['designation' => $designation_list->desig_id]) }}" class="btn btn-warning btn-sm ml-1">Edit</a>
                                            @endif

                                            @if (App\Helpers\PermissionHelper::check(["designation-master-list-view"],false))
                                                <a href="{{ route('designation.show', ['designation' => $designation_list->desig_id]) }}" class="btn btn-info btn-sm ml-1">View</a>
                                            @endif

                                            @if (App\Helpers\PermissionHelper::check(["designation-master-list-deactive"],false))
                                                <a href="{{ route('designation.destroy', ['designation' => $designation_list->desig_id]) }}" class="btn btn-danger btn-sm ml-1" onclick="event.preventDefault(); document.getElementById('designation-del{{$designation_list->desig_id}}').submit();">Deactivate</a>
                                            @endif
                                            <form action="{{ route('designation.destroy', ['designation' => $designation_list->desig_id])}}" method="post" style="display: none;" id="designation-del{{$designation_list->desig_id}}">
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

            $("#designation_list").dataTable({
                "columnDefs": [
                { "orderable": false, "targets": 4 }
                ]
            });
        });
    </script>
@endpush
