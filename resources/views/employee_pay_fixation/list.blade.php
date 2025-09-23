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
                    <table id="pay_fixation_list" class="table table-bordered table-hover dataTable" role="grid" aria-describedby="example2_info">
                        <thead>
                            <tr role="row">
                                <th width="5%"> Sl No</th>
                                <th width="35%" class="sorting" tabindex="0" aria-controls="example2" rowspan="1" colspan="1" aria-label="Rendering engine: activate to sort column ascending">Component Name</th>
                                <th width="40%" class="sorting" tabindex="0" aria-controls="example2" rowspan="1" colspan="1" aria-label="Browser: activate to sort column ascending">Contribution Type</th>
                                <th width="40%" class="sorting" tabindex="0" aria-controls="example2" rowspan="1" colspan="1" aria-label="Browser: activate to sort column ascending">Employee Unique ID</th>
                                <th width="40%" class="sorting" tabindex="0" aria-controls="example2" rowspan="1" colspan="1" aria-label="Browser: activate to sort column ascending">Value</th>

                                <th width="20%">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($pay_fixation_lists as $pay_fixation_list)
                                <tr role="row" class="odd">
                                    <td>{{ $loop->iteration }}</td>
                                    <td class="">{{ $pay_fixation_list->comp_name }}</td>
                                    <td class="">{{ $pay_fixation_list->cont_type }}</td>
                                    <td class="">{{ $pay_fixation_list->employee_uniq_id }}</td>
                                    <td class="">{{ $pay_fixation_list->value }}</td>

                                    <td>
                                        <div class="_btn-group">
                                            <a href="{{ route('payfixation.edit', ['payfixation' => $pay_fixation_list->id]) }}" class="btn btn-warning btn-sm ml-1">Edit</a>
                                            {{-- <a href="{{ route('payfixation.show', ['payfixation' => $pay_fixation_list->id]) }}" class="btn btn-info btn-sm ml-1">View</a>
                                            <a href="{{ route('payfixation.destroy', ['payfixation' => $pay_fixation_list->id]) }}" class="btn btn-danger btn-sm ml-1" onclick="event.preventDefault(); document.getElementById('payfixation-del{{$pay_fixation_list->id}}').submit();">Deactivate</a>

                                            <form action="{{ route('payfixation.destroy', ['payfixation' => $pay_fixation_list->id])}}" method="post" style="display: none;" id="payfixation-del{{$pay_fixation_list->id}}">
                                                @csrf
                                                @method('DELETE')
                                            </form> --}}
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

            $("#pay_fixation_list").dataTable({
                "columnDefs": [
                { "orderable": false, "targets": 5 }
                ]
            });
        });
    </script>
@endpush
