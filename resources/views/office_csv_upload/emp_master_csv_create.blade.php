@extends('layouts.app_sujanix')

@section('content')
<div class="_ad-body-main">
    <!-- Div : Begin -->
    <div class="_card">
        <div class="row">
            <div class="col-lg-7 col-md-8">
                <form method="POST" action="{{ url('office_csv_upload_p') }}" enctype="multipart/form-data">

                        @csrf
                        <!-- Form Group  -->
                        
                        <div class="form-group row">
                            <div class="col-md-4 _dForm-col-lft">
                                <label class="_dLabel">Download template</label>
                            </div>
                            <div class="col-md-8 _dForm-col-right">
                                <a class="btn _btn" href="{{ url('sample_office_list') }}">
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
                            onclick="if(!confirm('Are you sure!')){return false;}window.location.href='{{ route('flushMeterEmploye',['id' => 3]) }}'"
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
