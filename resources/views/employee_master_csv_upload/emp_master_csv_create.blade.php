@extends('layouts.app_sujanix')

@section('content')
<div class="_ad-body-main">
    <!-- Admin Body Header -->
    {{-- <div class="_adHead">
        <h2 class="_ad-title">Employee List Upload</h2>
    </div> --}}
    <!-- Div : Begin -->
    <div class="_card">
        <div class="row">
            <div class="col-lg-7 col-md-8">
                <form method="POST" action="{{ url('employee_csv_upload_p') }}" enctype="multipart/form-data">

                        @csrf
                        <!-- Form Group  -->
                        {{-- <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                <label class="_dLabel">Office</label>
                            </div>
                            <div class="col-md-8 _dForm-col-right">
                                <select name="office_name" id="office_name" class="form-control">
                                    <option value="">Select Office</option>
                                    @forelse($office_lists as $office_list)
                                       <option value="{{ $office_list->emp_office_id }}">{{ $office_list->emp_office_name }}</option>
                                    @empty
                                    @endforelse
                                </select>
                            </div>

                        </div> --}}
                        <!-- Form Group  -->
                        {{-- <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                <label class="_dLabel">Select Paymonth</label>
                            </div>
                            <div class="col-md-8 _dForm-col-right">
                                <select name="emp_paymonth" id="emp_paymonth" class="form-control">
                                    <option value="">Select month</option>
                                    @foreach (range(1, 12) as $m)
                                        <option value="{{ date('F', mktime(0, 0, 0, $m, 1)) }}">{{ date('F', mktime(0, 0, 0, $m, 1)) }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div> --}}
                        <!-- Form Group  -->
                        <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                <label class="_dLabel">Download template</label>
                            </div>
                            <div class="col-md-8 _dForm-col-right">
                                <a class="btn _btn" href="{{ url('sample_emp_list') }}">
                                    Download Sample File <i class="fa fa-download"></i>
                                </a>
                            </div>
                        </div>
                        <!-- Form Group  -->
                        <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                <label class="_dLabel">Upload wages sheet</label>
                            </div>
                            <div class="col-md-8 _dForm-col-right">

                                    <input type="file" class=" form-control" id="customFile" name="upload_file" required>
                                    {{-- <label class="custom-file-label" for="customFile"></label> --}}

                            </div>
                        </div>
                        <!-- Form Group  -->
                        {{-- <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                <label class="_dLabel">Project</label>
                            </div>
                            <div class="col-md-8 _dForm-col-right">
                                <input type="text" class="form-control" name="project_name">
                            </div>
                        </div> --}}
                        <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                {{-- <label class="_dLabel">Upload wages sheet</label> --}}
                            </div>
                             <div class="col-md-8 _dForm-col-right">

                                    <button type="submit" class="btn _btn _btn-small">

                                    {{ __('Upload') }}

                                    </button>

                            </div>
                    </form>
            </div>
            {{-- <div class="col-lg-7 col-md-8">
                <br><br><br><br>
                @include('errors.message')
                <div class="form-group row">
                    <div class="col-md-4 _dForm-col-lft">
                        <label class="_dLabel">Flush All Data</label>
                    </div>
                    <div class="col-md-8 _dForm-col-right">
                        <a class="btn _btn" 
                            onclick="if(!confirm('Are you sure!')){return false;}window.location.href='{{ route('flushMeterEmploye',['id' => 1]) }}'"
                            >
                            Flush All Data <i class="fa fa-trash"></i>
                        </a>
                    </div>
                </div>
            </div> --}}
        </div>
    </div>
    <!-- Div : Begin -->

</div>
@endsection

@push('scripts')
    <script>
        $(".custom-file-input").on("change", function() {
            var fileName = $(this).val().split("\\").pop();
            $(this).siblings(".custom-file-label").addClass("selected").html(fileName);
        });
    </script>
@endpush
