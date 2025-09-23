@extends('layouts.app_sujanix')

@push('styles')
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.20/css/jquery.dataTables.min.css">
@endpush

@section('content')
<div class="_ad-body-main">
    <!-- Admin Body Header -->
    {{-- <div class="_adHead">
        <h2 class="_ad-title">Salary Group List</h2>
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
                    <table id="salary_group_list" class="table table-bordered table-hover dataTable" role="grid" aria-describedby="example2_info">
                        <thead>
                            <tr role="row">
                                <th> Sl No</th>
                                <th> Bank Name</th>
                                <th> Project Name</th>
                                <th> Salary Group Name</th>
                                <th> Salary Group Description</th>
                                <th> Action</th>
                            </tr>
                        </thead>
                        {{-- ->bank_master->bank_name --}}
                        <tbody>
                            @forelse($salary_group_lists as $salary_group_list)
                                <tr role="row" class="odd">
                                    <td>{{ $loop->iteration }}</td>
                                    <td class="">{{ $salary_group_list->bank_master != null ? $salary_group_list->bank_master->bank_name : null }}</td>
                                    <td class="">{{ $salary_group_list->proj_name }}</td>
                                    <td class="">{{ $salary_group_list->group_name }}</td>
                                    <td class="">{{ $salary_group_list->description }}</td>
                                    <td>
                                        <div class="_btn-group">

                                            @if (App\Helpers\PermissionHelper::check(["salary-group-master-list-edit"],false))
                                                <a href="{{ route('salary_group.edit', ['salary_group' => $salary_group_list->salary_id]) }}" class="btn btn-warning btn-sm ml-1">Edit</a>
                                            @endif

                                            @if (App\Helpers\PermissionHelper::check(["salary-group-master-list-view"],false))
                                                <a href="{{ route('salary_group.show', ['salary_group' => $salary_group_list->salary_id]) }}" class="btn btn-info btn-sm ml-1">View</a>
                                            @endif

                                            @if (App\Helpers\PermissionHelper::check(["salary-group-master-list-deactive"],false))
                                                <a href="{{ route('salary_group.destroy', ['salary_group' => $salary_group_list->salary_id]) }}" class="btn btn-danger btn-sm ml-1" onclick="event.preventDefault(); document.getElementById('salary_group-del{{$salary_group_list->salary_id}}').submit();">Deactivate</a>
                                            @endif
                                            <form action="{{ route('salary_group.destroy', ['salary_group' => $salary_group_list->salary_id])}}" method="post" style="display: none;" id="salary_group-del{{$salary_group_list->salary_id}}">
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

            $("#salary_group_list").dataTable({
                "columnDefs": [
                { "orderable": false, "targets": 3 }
                ]
            });
        });
    </script>
@endpush
