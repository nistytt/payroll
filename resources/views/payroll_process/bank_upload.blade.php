@extends('layouts.app_sujanix')

@push('styles')
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.20/css/jquery.dataTables.min.css"> 
@endpush

@section('content')
<div class="_ad-body-main">
    <!-- Admin Body Header -->
    <div class="_adHead">
        <h2 class="_ad-title">Bank Upload Generation</h2>                   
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
                                <th> Payroll Upload id</th>
                                <th> Uploaded Date</th>
                                <th> Created By</th>
                                <th> Pay Month and Year</th>
                                <th> Approved By</th>
                                <th> Salary Group</th>
                                <th> Total Amount To Be Paid</th>
                                <th> Total Amount Uploaded To Bank</th>
                                <th> Total Amount Uploaded</th>
                                <th> View Uploaded file</th>
                                <th> Status</th>
                                <th> Generate Bank Upload Sheet</th>
                                <th> Bank Upload Info</th>
                                <th> Bank Upload Sheet Download</th>
                                <th> Bank Upload Sheet Upload</th>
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
                                    <td>{{ $item->approved->name }}</td>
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
                                        @if ($item->bank_status == 1)
                                            Approve
                                        @elseif($item->bank_status == 2)
                                            Bank uploaded
                                        @elseif($item->recon_sbi_file != null || $item->recon_non_sbi_file != null)
                                            Bank reconciled
                                        @endif
                                    </td>
                                    <td>
                                        <div class="_btn-group">
                                            @if ($item->bank_status == 1)
                                                <a href="{{ route('payroll.bankUploadGenerate', ['id' => $item->id]) }}" class="btn btn-warning btn-sm ml-1"> 
                                                    Generate
                                                </a>
                                            @endif
                                        </div>
                                    </td>
                                    <td> 
                                        {!! 
                                            'sb_pid_' . $item->pay_upload_id . '_' . $item->salary_group . "_" . $item->emp_paymonth . "_" . $item->emp_payyear
                                            .'<br>  nsb_pid_' . $item->pay_upload_id . '_' . $item->salary_group . "_" . $item->emp_paymonth . "_" . $item->emp_payyear
                                         !!}
                                    </td>

                                    <td>
                                        <div class="_btn-group">
                                            @if ($item->bank_status >= 2)
                                                <a href="{{ route('payroll.downloadBankGen', ['id' => $item->id, 'is_sbi'=>'yes']) }}" class="btn btn-primary btn-sm ml-1"> 
                                                    SBI
                                                </a>
                                                <a href="{{ route('payroll.downloadBankGen', ['id' => $item->id, 'is_sbi'=>'no']) }}" class="btn btn-success btn-sm ml-1"> 
                                                    NON SBI
                                                </a>

                                                <a href="{{ route('payroll.downloadBankGenExcel', ['id' => $item->id]) }}" class="btn btn-warning btn-sm ml-1"> 
                                                    Excel Download
                                                </a>
												<a href="{{ route('payroll.downloadICICIBankGenExcel', ['id' => $item->id]) }}" class="btn btn-sm ml-1" style="background-color:#B12A30;color:#fff"> 
                                                    ICICI
                                                </a>
                                            @endif
                                        </div>
                                    </td>

                                    <td>
                                        <a href="https://corp.onlinesbi.com/" target="_blank">
                                            <img src="{{ asset('images/sbi.png') }}" class="img-thumbnail rounded mx-auto" width="50"  alt="SBI">
                                        </a>
										<a href="https://cibnext.icicibank.com/corp/" target="_blank">
                                            <img src="{{ asset('images/icici.jpg') }}" class="img-thumbnail rounded mx-auto" width="50"  alt="SBI">
                                        </a>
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
                                <p>Upload Your Bank Reconcile file</p>
                                <div class="custom-file">
                                    <input type="file" class="form-control" name="upload_file" required>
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
