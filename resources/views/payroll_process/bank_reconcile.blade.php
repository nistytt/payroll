@extends('layouts.app_sujanix')

@push('styles')
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.20/css/jquery.dataTables.min.css"> 
@endpush

@section('content')
<div class="_ad-body-main">
    <!-- Admin Body Header -->
    <div class="_adHead">
        <h2 class="_ad-title">Bank Reconciliation</h2>                   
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
                                <th> Sl No</th>
                                <th> Payroll Upload Id</th>
                                <th> Uploaded Date</th>
                                <th> Created By</th>
                                <th> Pay Month and Year</th>
                                <th> Salary Group</th>
                                <th> Total Amount To Be Paid</th>
                                <th> Total Amount Uploaded To Bank</th>
                                <th> Total Amount Uploaded</th>
                                <th> View Uploaded file</th>
                                <th> Reconcile upload</th>
                                <th> View Reconcile Report</th>
                                <th> View Salary Report</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($payroll as $key => $item)
                            @php
                                $item->total_amount_uploaded_to_bank = json_decode($item->total_amount_uploaded_to_bank,true);
                            @endphp
                                <tr role="row" class="odd">
                                    <td>{{ $key + 1 }}</td>
                                    <td>{{ $item->pay_upload_id }}</td>
                                    <td>{{ $item->uploded_date }}</td>
                                    <td>{{ $item->user->name }}</td>
                                    <td>{{ $item->emp_paymonth ." - ". $item->emp_payyear }}</td>
                                    <td>{{ $item->salary_group }}</td>
                                    <td>{{ $item->total_amount_to_be_paid }}</td>
                                    <td>
                                        <strong> SBI: &nbsp;</strong>{{ $item->total_amount_uploaded_to_bank['only_sbi_paid'] }} <br>
                                        <strong> NONSBI: &nbsp;</strong>{{ $item->total_amount_uploaded_to_bank['only_non_sbi_paid'] }} 
                                    </td>
                                    <td>{{ $item->total_amount_uploaded }}</td>
                                    <td>
                                       
                                        <a href="http://103.227.96.96:8083/payroll/storage/app/{{$item->uploaded_file}}" class="btn btn-primary btn-sm ml-1">Click</a>
                                    </td>

                                    <td>
                                        <div class="_btn-group">
                                            @if ($item->bank_status >= 2)
                                                <a href="{{ route('payroll.reconcileUpload', ['id' => $item->id, 'is_sbi' => 'yes']) }}" data-toggle="modal" data-target="#myModal" class="btn btn-warning btn-sm ml-1 recon"> 
                                                    SBI  {!! $item->recon_sbi_file != null ? '&#10004;': '' !!}
                                                </a>
                                                <a href="{{ route('payroll.reconcileUpload', ['id' => $item->id, 'is_sbi' => 'no']) }}" data-toggle="modal" data-target="#myModal" class="btn btn-success btn-sm ml-1 recon"> 
                                                    NON SBI {!! $item->recon_non_sbi_file != null ? '&#10004;': '' !!}
                                                </a>
                                            @endif
                                        </div>
                                    </td>

                                    <td>
                                        <div class="_btn-group">
                                            @if ($item->recon_sbi_file != null)
                                                {{-- <a href="{{ asset(Storage::url($item->recon_sbi_file)) }}" class="btn btn-warning btn-sm ml-1"> 
                                                    SBI
                                                </a> --}}
                                                <a href="{{ route('payroll.viewReconcile',['id' => $item->pay_upload_id , 'is_sbi'=>'yes']) }}" target="_blank" class="btn btn-warning btn-sm ml-1"> 
                                                    SBI
                                                </a>
                                                
                                            @endif
                                            @if ($item->recon_non_sbi_file != null)
                                                <a href="{{ route('payroll.viewReconcile',['id' => $item->pay_upload_id , 'is_sbi'=>'no']) }}" target="_blank" class="btn btn-success btn-sm ml-1"> 
                                                    NON SBI
                                                </a>
                                            @endif
                                        </div>
                                    </td>

                                    <td>
                                        <div class="_btn-group">
                                            @if ($item->recon_sbi_file != null || $item->recon_non_sbi_file != null)
                                                <a href="{{ route('payroll.viewSalary',['id' => $item->pay_upload_id]) }}" target="_blank" class="btn btn-success btn-sm ml-1"> 
                                                    View
                                                </a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr role="row" class="odd">
                                    <td class="" colspan="11">No data found</td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

                <!-- Upload recon file -->
                <div id="myModal" class="modal fade" role="dialog">
                    <div class="modal-dialog">
                  
                      <!-- Modal content-->
                      <div class="modal-content">
                        <div class="modal-header">
                          <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body">
                            
                            <form action="" method="post" id="recon_upload" enctype="multipart/form-data">
                                @csrf
                                <p>Upload Your Bank Reconcile file <b>(only .xlsx)</b></p>
                                <div class="custom-file">
                                    <input type="file" class="form-control" name="upload_file" accept=".xlsx" required>
                                </div>
                                <br><br>
                                <button type="submit" class="btn btn-warning">
                                    submit
                                 </button>

                            </form>
                            
                        </div>
                        <div class="modal-footer">
                          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        </div>
                      </div>
                  
                    </div>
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
            //data table
            $("#payroll").dataTable({
                "columnDefs": [
                { "orderable": false, "targets": 5 }
                ]
            });
        });

        //recon
        $(document).on('click','.recon',function(e) {
            console.log($(this).attr('href'));
            $('#recon_upload').attr('action',$(this).attr('href'));
        });
    </script>
@endpush
