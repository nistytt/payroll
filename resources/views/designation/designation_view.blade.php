@extends('layouts.app_sujanix')

@section('content')
<div class="_ad-body-main">
    <!-- Admin Body Header -->
    {{-- <div class="_adHead">
        <h2 class="_ad-title">Designation Details</h2>
    </div> --}}
    <!-- Div : Begin -->
    <div class="_card">
        <div class="row">
            <div class="col-lg-7 col-md-8">

                <!-- Form Group  -->
                <div class="form-group row">
                    <div class="col-md-4 _dForm-col-lft">
                        <label class="_dLabel">Designation Name</label>
                    </div>
                    <div class="col-md-8 _dForm-col-right">
                        {{ $designation_dtl->desig_name }}
                    </div>

                </div>
                <!-- Form Group  -->
                <div class="form-group row">
                    <div class="col-md-4 _dForm-col-lft">
                        <label class="_dLabel">Type</label>
                    </div>
                    <div class="col-md-8 _dForm-col-right">
                        {{ $designation_dtl->desig_type }}
                    </div>
                </div>
                <!-- Form Group  -->
                <div class="form-group row">
                    <div class="col-md-4 _dForm-col-lft">
                        <label class="_dLabel">Designation icon</label>
                    </div>
                    <div class="col-md-8 _dForm-col-right">
                        {{-- {{ $designation_dtl->desig_icon }} --}}
                        @if($designation_dtl->desig_icon != '')<img src="{{ asset('storage/'.$designation_dtl->desig_icon) }}">@endif
                    </div>
                </div>
                 <!-- Form Group  -->
                 <div class="form-group row">
                    <div class="col-md-4 _dForm-col-lft">
                        {{-- <label class="_dLabel">Designation icon</label> --}}
                    </div>
                    <div class="col-md-8 _dForm-col-right">
                        <a href="{{ route('designation.index') }}" class="btn _btn _btn-small"> Back</a>
                    </div>
                </div>
                {{-- <div class="text-left">

                    <a href="{{ route('designation.index') }}" class="btn _btn _btn-small"> Back</a>
                </div> --}}
            </div>
        </div>
    </div>
    <!-- Div : Begin -->

</div>
@endsection
