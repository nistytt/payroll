@extends('layouts.app_sujanix')
@push('styles')
    <style>
        .progress { position:relative; width:100%; }
        .bar { background-color: ##5c9a6a; width:0%; height:20px; }
         .percent { position:absolute; display:inline-block; left:50%; color: #7F98B2;}
   </style>
@endpush

@section('content')
<div class="_ad-body-main">
        <!-- Div : Begin -->
    <div class="_card">

        <div class="row">
            <div class="col-lg-7 col-md-8">

                    <form method="POST" action="{{ route('payroll.store') }}" enctype="multipart/form-data">
                        @csrf
                        <!-- Form Group  -->
                        <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                <label class="_dLabel">Project</label>
                            </div>

                            <div class="col-md-8 _dForm-col-right">
                                <select name="proj_name" id="proj_name" class="form-control">
                                    <option value="" data-id ="">Select Project</option>

                                    @forelse($project_lists as $project_list)
                                        <option value="{{ $project_list->emp_proj_name }}" data-id="{{ $project_list->emp_proj_name }}" @if ($errors->any()){{ old('proj_name') == $project_list->emp_proj_name ? 'selected' : ''}}@elseif(isset($emp_list)  && $emp_list->office_id!=''){{ $emp_list->office->emp_proj_name == $project_list->emp_proj_name? 'selected' : '' }}@endif >{{ $project_list->emp_proj_name }}</option>
                                        @empty
                                    @endforelse
                                </select>
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                <label class="_dLabel">Salary Group</label>
                            </div>

                            <div class="col-md-8 _dForm-col-right">
                                <select name="salary_group_id" id="salary_group_id" class="form-control">
                                    <option value="" >Select Salary Group</option>

                                    @forelse($salary_groups as $salary_group)
                                        <option value="{{ $salary_group->salary_id }}" @if ($errors->any()){{ old('proj_name') == $salary_group->group_name ? 'selected' : ''}}@elseif(isset($emp_list)  && $emp_list->office_id!=''){{ $emp_list->office->group_name == $salary_group->group_name? 'selected' : '' }}@endif >{{ $salary_group->group_name }}</option>
                                        @empty
                                    @endforelse
                                </select>
                            </div>
                        </div>
                        <!-- Form Group  -->
                        {{-- <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                <label class="_dLabel">Office</label>
                            </div>
                            <div class="col-md-8 _dForm-col-right">
                                <select name="office_id" id="office_id" class="form-control js-example-basic-single">
                                    <option value="">Select Office</option>

                                </select>
                            </div>

                        </div> --}}
                        <!-- Form Group  -->
                        <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                <label class="_dLabel">Select Pay Month</label>
                            </div>
                            <div class="col-md-8 _dForm-col-right">
                                <select name="emp_paymonth" id="emp_paymonth" class="form-control" required="">
                                    <option value="">Select month</option>
                                    @foreach (range(1, 12) as $m)
                                        <option value="{{ date('F', mktime(0, 0, 0, $m, 1)) }}">{{ date('F', mktime(0, 0, 0, $m, 1)) }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Form Group  -->
                        <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                <label class="_dLabel">Select Pay Year</label>
                            </div>
                            <div class="col-md-8 _dForm-col-right">
                                <select name="emp_payyear" id="emp_payyear" class="form-control" required="">
                                    <option value="">Select Year</option>
                                    @for($i =-3;$i<2;$i++)
                                        
                                        @php 
                                            $selected = '';
                                            if(isset($f_year)){
                                                if($f_year == (date('Y')+$i)){ $selected = "selected";}
                                            }elseif(date('Y') ==(date('Y')+$i)){ $selected = "selected"; }
                                        @endphp 
                                    <option value="{{ date('Y')+$i }}" {{$selected}}> {{ date('Y')+$i }}</option>
                                    @endfor
                                </select>
                            </div>
                        </div>
                        <!-- Form Group  -->
                        <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                <label class="_dLabel">Download Wages Template</label>
                            </div>
                            <div class="col-md-8 _dForm-col-right">
                                <button class="btn _btn download-pay" type="button">
                                    Download Wages Template <i class="fa fa-download"></i>
                                </button>
                            </div>
                        </div>
                        <!-- Form Group  -->
                        <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                <label class="_dLabel">Upload wages sheet</label>
                            </div>
                            <div class="col-md-8 _dForm-col-right">
                                <div class="custom-file">
                                    <input type="file" class="form-control" name="upload_file" required="">

                                </div>
                            </div>
                        </div>

                        <!-- Form Group  -->
                        <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">

                            </div>
                            <div class="col-md-8 _dForm-col-right">
                                <button type="submit" class="btn _btn _btn-small" id="import">
                                    @if(isset($office_dtl))
                                            Update
                                    @else
                                        {{ __('Submit') }}
                                    @endif
                                </button>
                            </div>
                        </div>

                         <!-- Form Group  -->
                        {{-- <div class="form-group" id="progress_bar">

                            <div class="progress">
                                <div class="bar"></div >
                                <div class="percent">0%</div >
                            </div>

                        </div> --}}
                        <div class="text-left">

                        </div>
                    </form>

                        <div class="form-group" id="process" style="display:none;">
                            <div class="progress">
                                <div class="progress-bar progress-bar-striped active" role="progressbar" aria-valuemin="0" aria-valuemax="100">
                                  <span id="process_data">0</span>
                                </div>
                            </div>
                        </div>
                     <div class="row">
                        @if ($message = Session::get('success'))
                            <div class="col-sm-12 alert alert-success alert-block">
                            <button type="button" class="close" data-dismiss="alert">×</button>
                                    <strong>{{ $message }}</strong>
                            </div>
                        @endif

                    </div>
                    <div class="col-sm-12 alert alert-success alert-block"  style="display:none;" id="succ_msg">
                            <button type="button" class="close" data-dismiss="alert">×</button>
                                    <strong>Payroll saved successfully</strong>
                    </div>
            </div>
{{-- @dd($data) --}}
            <div class="col-lg-5 col-md-4">
                <div class="border border-dark">
                    <div class="row mx-3" id="download_link_button">
                        <div class="col-12">
                            Downloaded Wages Template <span class="badge badge-primary" id="download_sheet_count">{{ $data['download_count'] }}</span>
                        </div>

                    </div>
                    <div class="row mx-3" id="upload_link_button">
                        <div class="col-12">
                            Uploaded Wages Sheet <span class="badge badge-info" id="upload_sheet_count">{{ $data['upload_count'] }}</span>
                        </div>

                    </div>

                </div>
            </div>
        </div>
    </div>
    <!-- Div : Begin -->

</div>

<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel"></h5>
        {{-- Upload Wages Sheet History --}}
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="row">
            <div class="col-sm-12">
                <div class="table-responsive" style="width: 100%; overflow: scroll; height: 300px" >
                    <table id="emp_list" class="table table-bordered table-hover dataTable" role="grid" aria-describedby="example2_info">
                        <thead>
                            <tr role="row">
                                <th width="4%"> Sl No</th>
                                <th width="4%"> Project name</th>
                                <th width="30%" class="sorting" tabindex="0" aria-controls="example2" rowspan="1" colspan="1">Status</th>
                                <th width="30%" class="sorting" tabindex="0" aria-controls="example2" rowspan="1" colspan="1">Date</th>
                                <th width="12%" class="sorting" tabindex="0" aria-controls="example2" rowspan="1" colspan="1">Time</th>
                                <th width="12%" class="sorting" tabindex="0" aria-controls="example2" rowspan="1" colspan="1">Created By</th>

                            </tr>
                        </thead>
                        <tbody id="modal_body" >

                      </tbody>
                    </table>
                </div>
            </div>
        </div>


      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        {{-- <button type="button" class="btn btn-primary">Send message</button> --}}
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@9"></script>

    <script src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js"></script>
    <script>
        $(".custom-file-input").on("change", function() {
            var fileName = $(this).val().split("\\").pop();
            $(this).siblings(".custom-file-label").addClass("selected").html(fileName);
        });
        $(document).ready(function(){

            

                var bar = $('.bar');
                var percent = $('.percent');

                $('form').ajaxForm({
                    beforeSend: function() {
                    $('#progress_bar').show();
                        var percentVal = '0%';
                        bar.width(percentVal)
                        percent.html(percentVal);
                        $('#process').css('display', 'block');
                        $('#process_data').text('20%');
                        $('.progress-bar').css('width', '20%');
                    },
                    uploadProgress: function(event, position, total, percentComplete) {

                        var percentVal = percentComplete + '%';
                        bar.width(percentVal)
                        percent.html(percentVal);

                         var i = 25;

                            var progressBar = $("#bar");

                            countNumbers(i);

                    },
                    success: function(data) {

                    },
                    complete: function(xhr) {
                        // console.log(xhr);
                        // console.log(xhr.responseJSON);
                        cng_upload_down_count(xhr.responseJSON.u_d_count.upload_count, xhr.responseJSON.u_d_count.download_count);
                        clearTimeout(myVar);
                        if (xhr.responseJSON.errors) {
                            $('#process_data').text('0%');
                            $('.progress-bar').css('width','0%');

                            Swal.fire({
                              title: 'Error!',
                              text: xhr.responseJSON.errors,
                              icon: 'warning',
                              showCancelButton: true,
                              confirmButtonColor: '#3085d6',
                              cancelButtonColor: '#d33',
                              confirmButtonText: 'Ok'
                            }).then((result) => {
                              // if (result.value) {
                              //   Swal.fire(
                              //     'Deleted!',
                              //     'Your file has been deleted.',
                              //     'success'
                              //   )
                              // }
                            })
                        }else{
                            $('#process_data').text('100%');
                            $('.progress-bar').css('width','100%');
                            $('#succ_msg').css('display', 'block');
                        }

                    }
                });

            $('.download-pay').click(function(){
                var proj_name = $('#proj_name').val();
                var salary_group = $('#salary_group_id').val();
                var emp_payYear = $('#emp_payyear').val();
                var emp_paymonth = $('#emp_paymonth').val();
                if(proj_name == '')
                {
                    alert('Please select Project Name');
                }
                else if(salary_group == '')
                {
                    alert('Please select Salary Group');
                }
                else if(emp_paymonth == '')
                {
                    alert('Please select Paymonth');
                }
                else if(emp_payYear == '')
                {
                    alert('Please select Pay Year');
                }
                else{
                    var download_sheet_count = $("#download_sheet_count").html();
                    // alert(typeof(download_sheet_count));
                    download_sheet_count = parseInt(download_sheet_count) + 1;
                    $("#download_sheet_count").html(download_sheet_count);
                }
                if(proj_name == '' || emp_paymonth == '' || emp_payYear == ''){

                }
                else
                {
                    window.open("{{ url('sample_payroll') }}"+"/"+proj_name+"/"+salary_group+"/"+emp_paymonth+"/"+emp_payYear, '_parent');

                }

            });

            $('#download_link_button').click(function() {
                $.ajax({
                    type:'get',
                    url:'{{ url("get_download_data") }}',

                    success:function(data) {

                        $('#exampleModalLabel').html('Download Wages Sheet History');
                        var des_j = '';
                        $.each( data, function( index, value ){
                            var dateObj = new Date(value.insert_timestamp);
                            var date = dateObj.getDate() +"-"+dateObj.getMonth()+"-"+dateObj.getFullYear();
                            var time =dateObj.getHours() +":"+dateObj.getMinutes()+":"+dateObj.getSeconds();
                            var status = '';
                            if(value.status == 's'){
                                status = 'Success';
                            }

                            des_j += '<tr role="row"> <td>'+(index+1)+'</td><td>'+value.project_name+'</td><td>'+status+'</td><td style="white-space: nowrap;">'+date+'</td><td style="white-space: nowrap;">'+time+'</td><td style="white-space: nowrap;">'+value.user.name+'</td></tr>';
                        });
                        $("#modal_body").html(des_j);
                      $("#exampleModal").modal('show');
                   }
                });
            });

             $('#upload_link_button').click(function() {
                $.ajax({
                    type:'get',
                    url:'{{ url("get_upload_data") }}',

                    success:function(data) {

                        $('#exampleModalLabel').html('Upload Wages Sheet History');
                        var des_j = '';
                        $.each( data, function( index, value ){
                            var dateObj = new Date(value.insert_timestamp);
                            var date = dateObj.getDate() +"-"+dateObj.getMonth()+"-"+dateObj.getFullYear();
                            var time =dateObj.getHours() +":"+dateObj.getMinutes()+":"+dateObj.getSeconds();
                            var status = '';
                            if(value.status == 's'){
                                status = 'Success';
                            }else if(value.status == 'f'){
                                status = 'Failed';
                            }

                            des_j += '<tr role="row"> <td>'+(index+1)+'</td><td>'+value.project_name+'</td><td>'+status+'</td><td style="white-space: nowrap;">'+date+'</td><td style="white-space: nowrap;">'+time+'</td><td style="white-space: nowrap;">'+value.user.name+'</td></tr>';
                        });
                        $("#modal_body").html(des_j);
                      $("#exampleModal").modal('show');
                   }
                });
            });
        });

        var myVar;
        function countNumbers(i){
            if(i < 98){
                i = i + 2;
                // progressBar.css("width", i + "%");
                $('#process_data').text(i + '%');
                $('.progress-bar').css('width', i + '%');
            }
            // Wait for sometime before running this script again
            myVar = setTimeout("countNumbers("+i+")", 500);
        }

        function cng_upload_down_count(upload_count, download_count) {
            $("#download_sheet_count").html(download_count);
            $("#upload_sheet_count").html(upload_count);
        }
    </script>
@endpush
